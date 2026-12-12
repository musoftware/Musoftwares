<?php

namespace Modules\AppBuilder\Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Modules\AppBuilder\Models\BuilderIntake;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Models\BuilderRequest;
use Modules\AppBuilder\Notifications\BuilderOwnerAlert;
use Modules\AppBuilder\Services\AdminChats;
use Modules\AppBuilder\Services\Chat\ChatModel;
use Modules\AppBuilder\Services\Chat\ChatTurn;
use Modules\AppBuilder\Services\ChannelLink;
use Modules\AppBuilder\Services\CrashRetries;
use Modules\AppBuilder\Services\IntakeRequests;
use Modules\AppBuilder\Services\OwnerRollback;
use Modules\AppBuilder\Services\ProjectImports;
use Modules\AppBuilder\Services\ProjectRequests;
use Modules\AppBuilder\Services\OwnerFeed;
use Modules\AppBuilder\Services\UnpaidWorkWatch;
use Modules\AppBuilder\Services\WorkFiles;
use Tests\TestCase;

/** Requests from outside the site (a WhatsApp group): built by the normal job flow, seen by the owner only. */
class OutsideRequestsTest extends TestCase
{
    use \Modules\AppBuilder\Tests\SignsInWithGoogle, RefreshDatabase;

    private const TOKEN = 'worker-secret-token';

    private const WORDS = 'عدلوا التقفيل SECRET-WORDS';

    private const SPEC = "BRIEF-FROM-MACHINE\n<client_messages>عدلوا التقفيل</client_messages>";

    private const BRANCH_URL = 'https://github.com/acme/shop/compare/main...musoftware/wa-7';

    private BuilderProject $project;

    private User $owner;

    private object $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->signInWithGoogle();
        Storage::fake('local');
        Notification::fake();
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true])]);
        config(['builder.worker_token' => self::TOKEN, 'services.site_telegram.bot_token' => 'test-token', 'mail.default' => 'array', 'builder.retell_delivery' => true, 'builder.intake_batch_quiet_minutes' => 0, 'builder.group_works' => false]);
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->owner = User::factory()->google()->create(['onboarding_completed' => true, 'email_verified_at' => now()]);
        $this->owner->assignRole('admin');
        $this->owner->forceFill(['telegram_chat_id' => '12345'])->save();
        $this->customer->forceFill(['telegram_chat_id' => '777'])->save();
        // the customer's own program, brought in by the owner, with every release switch on and server access saved
        $this->project = BuilderProject::create([
            'ip' => '1.1.1.1', 'locale' => 'ar', 'currency' => 'USD', 'title' => 'Pharmacy', 'user_id' => $this->customer->id,
            'client_email' => 'client@example.com', 'push_token' => 'customer-device',
            'import_url' => 'https://drive.google.com/file/d/1AbCdEf/view', 'import_profile' => 'Laravel shop.', 'github_repo' => 'acme/shop',
            'status' => BuilderProject::READY, 'version' => 1, 'released_version' => 1, 'imported_at' => now(), 'warranty_until' => now()->addMonth(),
            'release_mode' => BuilderProject::RELEASE_EACH, 'deploy_enabled' => true,
        ]);
        $this->project->secrets()->create(['name' => 'ssh_host', 'value' => 'server.example.com', 'source' => 'team']);
        $this->model = new class implements ChatModel
        {
            /** @var list<string> everything the site's AI was ever given */
            public array $seen = [];

            public function reply(string $system, array $turns): ChatTurn
            {
                $this->seen[] = $system.json_encode($turns, JSON_UNESCAPED_UNICODE);

                return ChatTurn::fromArray(['reply' => 'أهلا', 'needs_team' => false]);
            }
        };
        $this->app->instance(ChatModel::class, $this->model);
        // the welcome mails of the new accounts are not what these tests look at
        app('mailer')->getSymfonyTransport()->flush();
    }

    private function machine(string $method, string $path, array $data = [])
    {
        return $this->json($method, '/api/builder/worker/'.$path, $data, ['Authorization' => 'Bearer '.self::TOKEN]);
    }

    private function send(array $more = [])
    {
        return $this->machine('POST', 'intake', $more + ['source' => 'whatsapp', 'id' => 7, 'status' => 'waiting', 'project' => $this->project->uuid, 'group' => 'Pharmacy group', 'text' => self::WORDS, 'spec' => self::SPEC, 'budget_usd' => 8]);
    }

    private function approve()
    {
        return $this->machine('POST', 'intake/whatsapp/7/approve');
    }

    private function work(): BuilderProject
    {
        return BuilderProject::where('outside_source', 'whatsapp')->firstOrFail();
    }

    private function claim(): array
    {
        return $this->machine('POST', 'claim')->assertOk()->json('job');
    }

    private function state(): array
    {
        return $this->machine('GET', 'intake?source=whatsapp')->assertOk()->json('requests.0');
    }

    private function complete(array $more = [])
    {
        return $this->machine('POST', 'jobs/'.$this->work()->uuid.'/complete', $more + ['summary' => 'DONE-SUMMARY', 'cost_usd' => 2, 'review_url' => self::BRANCH_URL]);
    }

    /** @return list<string> the Telegram messages sent to this chat */
    private function telegrams(string $chatId): array
    {
        return Http::recorded()->filter(fn (array $pair) => ($pair[0]['chat_id'] ?? null) === $chatId)->map(fn (array $pair) => $pair[0]['text'])->values()->all();
    }

    public function test_it_waits_for_the_owner_even_when_the_site_asks_no_approval(): void
    {
        config(['builder.owner_approval' => false]);

        $this->send()->assertOk()->assertJsonPath('request.status', 'waiting')->assertJsonPath('request.review_branch', 'musoftware/wa-7');
        $this->assertSame(0, app(ProjectRequests::class)->startAllWaiting());
        $this->machine('POST', 'claim')->assertNoContent();

        $telegrams = $this->telegrams('12345');
        $this->assertCount(1, $telegrams);
        $this->assertStringContainsString('نفذ 7', $telegrams[0]);
        Notification::assertSentTo($this->owner, BuilderOwnerAlert::class);
        $this->assertSame(0, app(UnpaidWorkWatch::class)->check());
    }

    public function test_the_claimed_job_is_marked_and_may_only_go_to_its_review_branch(): void
    {
        $this->send(['budget_usd' => 500]);
        $this->approve()->assertOk()->assertJsonPath('request.status', 'queued');

        $job = $this->claim();

        $this->assertSame($this->work()->uuid, $job['uuid']);
        $this->assertSame($this->project->uuid, $job['project_uuid']);
        $this->assertSame(['source' => 'whatsapp', 'id' => 7], $job['intake']);
        $this->assertSame('musoftware/wa-7', $job['review_branch']);
        $this->assertSame(self::SPEC, $job['spec']);
        $this->assertSame([false, false, true, true, 'build'], [$job['release_now'], $job['deploy'], $job['own_work'], $job['imported'], $job['kind']]);
        $this->assertSame([], $job['secrets']);
        $this->assertEquals(30, $job['budget_usd']);
        $this->assertStringNotContainsString('group', $job['title']);
        $this->assertSame('running', $this->state()['status']);
    }

    public function test_the_budget_is_never_below_one_dollar_and_the_switch_for_the_plan_counts(): void
    {
        $this->project->update(['own_work' => false]);
        $this->send(['budget_usd' => 0]);
        $this->approve();

        $job = $this->claim();

        $this->assertEquals(1, $job['budget_usd']);
        $this->assertFalse($job['own_work']);
    }

    public function test_a_delivery_is_never_released_deployed_or_rolled_back(): void
    {
        $this->project->update(['release_mode' => BuilderProject::RELEASE_BATCH, 'release_after_changes' => 1]);
        $this->send();
        $this->approve();
        $this->claim();
        $this->complete(['git_from' => 'aaaaaaa1', 'git_to' => 'bbbbbbb2'])->assertOk();

        $state = $this->state();
        $this->assertSame(['done', 'DONE-SUMMARY', self::BRANCH_URL], [$state['status'], $state['summary'], $state['branch_url']]);
        $work = $this->work();
        $imports = app(ProjectImports::class);
        $this->assertSame(0, $imports->queueDueReleases());
        $this->assertFalse($imports->queueRelease($work, again: true));
        $this->assertFalse($imports->askRelease($work));
        $this->assertFalse(app(OwnerRollback::class)->queue($work, $work->requests()->first()));
        $this->actingAs($this->owner)->post('/admin/builder/'.$work->uuid.'/release');
        $this->machine('POST', 'claim')->assertNoContent();
        $this->assertSame([1, 1, BuilderProject::READY], [$this->project->refresh()->version, $this->project->released_version, $this->project->status]);
        // the site's own AI never read any of it, not even to retell the delivery
        $this->assertSame([], $this->model->seen);
        $done = collect($this->telegrams('12345'))->filter(fn (string $text) => str_contains($text, 'تم الانتهاء'));
        $this->assertCount(1, $done);
    }

    public function test_a_worker_that_says_it_released_is_shown_to_the_owner(): void
    {
        $this->send();
        $this->approve();
        $this->claim();
        $this->complete(['released' => 1, 'deployed' => 1, 'pull_request_url' => 'https://github.com/acme/shop/pull/1'])->assertOk();

        $this->assertStringContainsString('must stay on its review branch', $this->state()['error']);
        $this->assertNull($this->work()->released_at);
    }

    public function test_questions_are_answered_by_the_owner_or_from_the_group(): void
    {
        $this->send();
        $this->approve();
        $this->claim();
        $job = 'jobs/'.$this->work()->uuid;
        $first = $this->machine('POST', $job.'/question', ['question' => 'QUESTION-ONE?'])->assertOk()->json('message_id');

        $state = $this->state();
        $this->assertSame(['asking', ['id' => $first, 'text' => 'QUESTION-ONE?']], [$state['status'], $state['question']]);
        $this->machine('POST', 'intake/whatsapp/7/answer', ['question_id' => $first + 100, 'text' => 'no', 'from' => 'owner'])->assertStatus(409);
        $this->machine('POST', 'intake/whatsapp/7/answer', ['question_id' => $first, 'text' => 'from the group', 'from' => 'group'])->assertOk()->assertJsonPath('request.status', 'running');
        $second = $this->machine('POST', $job.'/question', ['question' => 'QUESTION-TWO?'])->json('message_id');
        $this->machine('POST', 'intake/whatsapp/7/answer', ['question_id' => $second, 'text' => 'from the owner', 'from' => 'owner'])->assertOk();

        $answers = $this->machine('GET', $job.'/answers?after='.$first)->json('answers');
        $this->assertSame(['customer', 'team'], array_column($answers, 'from'));
        $this->assertCount(1, collect($this->telegrams('12345'))->filter(fn (string $text) => str_contains($text, 'بدأت الشغل')));
    }

    public function test_the_customer_sees_nothing_of_it_anywhere(): void
    {
        $this->send();
        $this->approve();
        $this->claim();
        $work = $this->work();
        $this->machine('POST', 'jobs/'.$work->uuid.'/progress', ['step' => 'writing', 'file' => 'SECRET-FILE.php'])->assertOk();
        $this->machine('POST', 'jobs/'.$work->uuid.'/snapshot', ['percent' => 40, 'caption' => 'SECRET-CAPTION', 'plan' => "- [x] SECRET-PHASE\n- [ ] SECRET-NEXT"])->assertCreated();
        $this->machine('POST', 'jobs/'.$work->uuid.'/question', ['question' => 'SECRET-QUESTION?'])->assertOk();
        $this->actingAs($this->customer);
        Cache::store('file')->put('telegram_builder_chat_777', $this->project->id, now()->addDay());

        $clean = function (): void {
            $state = $this->getJson('/ai/'.$this->project->uuid.'/state')->assertOk();
            $state->assertJsonPath('waiting_for_answer', false)->assertJsonPath('progress', null)->assertJsonPath('progress_percent', null)->assertJsonPath('failed', false);
            $this->assertSame([], $state->json('requests.items'));
            foreach ([$state->getContent(), $this->get('/ai/'.$this->project->uuid)->assertOk()->getContent(), $this->get('/ai')->getContent(), $this->getJson('/api/mobile/ai/projects')->getContent()] as $page) {
                $this->assertStringNotContainsString('SECRET', (string) $page);
                $this->assertStringNotContainsString('WhatsApp request', (string) $page);
            }
        };
        $clean();

        // what the customer writes now is a normal chat line, never the answer to the engineer, and the AI gets none of it
        $this->postJson('/ai/'.$this->project->uuid.'/messages', ['text' => 'hello'])->assertOk();
        $this->assertTrue($work->refresh()->awaiting_answer);
        $this->assertNotEmpty($this->model->seen);
        foreach ($this->model->seen as $given) {
            $this->assertStringNotContainsString('SECRET', $given);
            $this->assertStringNotContainsString('BRIEF-FROM-MACHINE', $given);
            $this->assertStringNotContainsString('WhatsApp request', $given);
        }

        $this->machine('POST', 'intake/whatsapp/7/answer', ['question_id' => $this->state()['question']['id'], 'text' => 'SECRET-ANSWER', 'from' => 'owner'])->assertOk();
        $this->complete(['summary' => 'SECRET-SUMMARY'])->assertOk();
        $this->actingAs($this->customer);
        $clean();

        // no mail, push or Telegram reached them
        $this->assertStringNotContainsString('SECRET', collect(app('mailer')->getSymfonyTransport()->messages())->map->toString()->implode(''));
        $this->assertCount(0, app('mailer')->getSymfonyTransport()->messages());
        Notification::assertNotSentTo($this->customer, BuilderOwnerAlert::class);
        foreach ($this->telegrams('777') as $text) {
            $this->assertStringNotContainsString('SECRET', $text);
        }
    }

    public function test_the_owner_sees_the_machines_activity_on_the_customers_chat_and_the_customer_does_not(): void
    {
        $this->send();
        $this->approve();

        $this->actingAs($this->owner)->get('/ai/'.$this->project->uuid)->assertOk()
            ->assertSee('ClaudeBuilder', false)->assertSee('Pharmacy group', false);

        $this->actingAs($this->customer)->get('/ai/'.$this->project->uuid)->assertOk()
            ->assertDontSee('Pharmacy group', false)->assertDontSee('SECRET-WORDS', false);
    }

    public function test_the_live_chat_state_carries_the_feed_for_the_owner_in_time_order_and_never_for_the_customer(): void
    {
        $this->send();
        $this->approve();

        $this->machine('POST', 'intake/whatsapp/7/events', ['events' => [
            ['at' => 1797000000000, 'kind' => 'client', 'from' => 'Medical', 'text' => 'الأيقونات فوق'],
            ['at' => 1797000060000, 'kind' => 'sent', 'from' => 'ClaudeBuilder', 'text' => 'تم استلام الطلب'],
        ]])->assertOk();

        $mine = $this->actingAs($this->owner)->getJson('/ai/'.$this->project->uuid.'/state')->assertOk()->json();
        $this->assertTrue($mine['owner_active']);
        $this->assertGreaterThanOrEqual(2, count($mine['owner_events']));
        $this->assertStringContainsString('الأيقونات فوق', $mine['owner_events'][0]['text']);
        $this->assertStringContainsString('Medical', $mine['owner_events'][0]['text']);
        $this->assertSame($mine['owner_events'], collect($mine['owner_events'])->sortBy('at')->values()->all());

        $theirs = $this->actingAs($this->customer)->getJson('/ai/'.$this->project->uuid.'/state')->assertOk();
        $theirs->assertJsonMissingPath('owner_events')->assertJsonMissingPath('owner_active');
        $this->assertStringNotContainsString('Pharmacy group', $theirs->getContent());
        $this->assertStringNotContainsString('الأيقونات', json_encode($theirs->json(), JSON_UNESCAPED_UNICODE));
    }

    public function test_the_owner_publishes_a_finished_change_with_a_typed_confirmation_and_only_the_owner(): void
    {
        $this->send();
        $this->approve();
        $claim = $this->claim();
        $this->machine('POST', 'jobs/'.$claim['uuid'].'/complete', ['summary' => 'Done.', 'cost_usd' => 1, 'ideas' => '', 'review_url' => self::BRANCH_URL])->assertOk();
        $publish = '/admin/builder/'.$this->project->uuid.'/publish/7';

        // a customer cannot; the owner cannot without typing the word
        $this->actingAs($this->customer)->postJson($publish, ['confirm' => 'PUBLISH'])->assertForbidden();
        $this->actingAs($this->owner)->postJson($publish, ['confirm' => 'yes'])->assertStatus(422);
        // from the admin page (not JSON): it stays on the page with the reason, and the address alone goes back to the project
        $this->post($publish, ['confirm' => 'yes'])->assertRedirect()->assertSessionHas('error');
        $this->get($publish)->assertRedirect(route('admin.builder.show', $this->project));
        $this->postJson($publish, ['confirm' => 'publish'])->assertOk();
        // once
        $this->postJson($publish, ['confirm' => 'PUBLISH'])->assertStatus(409);

        $todo = $this->machine('GET', 'publishes')->assertOk()->json('publishes');
        $this->assertSame([['source' => 'whatsapp', 'id' => 7, 'project' => $this->project->uuid, 'branch' => 'musoftware/wa-7', 'group' => 'Pharmacy group']], $todo);
        $this->machine('POST', 'publishes/whatsapp/7', ['status' => 'done', 'note' => 'ok'])->assertOk();
        $this->assertSame([], $this->machine('GET', 'publishes')->json('publishes'));
        $this->assertSame('done', BuilderIntake::sole()->publish_status);
    }

    public function test_the_owner_approves_or_ignores_from_the_request_card_and_only_the_owner(): void
    {
        $this->send();
        $cards = app(IntakeRequests::class)->forAdmin($this->project);
        $this->assertNotNull($cards[0]['approve_url']);
        $this->assertNotNull($cards[0]['ignore_url']);
        $path = '/admin/builder/'.$this->project->uuid.'/intake/7';

        $this->actingAs($this->customer)->postJson($path.'/approve')->assertForbidden();
        $this->actingAs($this->owner)->postJson($path.'/approve')->assertOk();
        $this->assertSame('queued', app(IntakeRequests::class)->status(BuilderIntake::sole()));
        $this->assertNull(app(IntakeRequests::class)->forAdmin($this->project)[0]['approve_url']);
        // approving again changes nothing; before the machine takes it, it can still be dropped
        $this->postJson($path.'/approve')->assertOk();
        $this->postJson($path.'/ignore')->assertOk();
        $this->assertSame('ignored', app(IntakeRequests::class)->status(BuilderIntake::sole()));
    }

    public function test_a_pre_approved_project_starts_its_requests_by_itself_and_in_order(): void
    {
        $this->actingAs($this->owner)->postJson('/admin/builder/'.$this->project->uuid.'/pre-approval', ['intake_pre_approved' => true])->assertRedirect();
        $this->assertTrue($this->project->fresh()->intake_pre_approved);
        $this->actingAs($this->customer)->postJson('/admin/builder/'.$this->project->uuid.'/pre-approval', ['intake_pre_approved' => false])->assertForbidden();

        // #2 reached the site first, so it was queued first
        $this->send(['id' => 2]);
        $this->send(['id' => 1]);
        $this->assertSame(['queued'], array_unique(BuilderIntake::all()->map(fn ($i) => app(IntakeRequests::class)->status($i))->all()));
        // but #1 is taken first, and #2 waits until it is done
        $first = $this->claim();
        $this->assertStringContainsString('request #1:', BuilderProject::where('uuid', $first['uuid'])->value('title'));
        $this->machine('POST', 'claim')->assertNoContent();
    }

    public function test_a_groups_requests_are_built_together_after_it_was_quiet_and_each_point_is_followed(): void
    {
        config(['builder.intake_batch_quiet_minutes' => 20]);
        $this->project->update(['intake_pre_approved' => true]);
        $this->send(['id' => 3]);
        $this->send(['id' => 4]);
        $chats = BuilderProject::where('outside_source', 'whatsapp')->get();
        $this->assertCount(1, $chats, 'both requests are in one work chat');

        // the group just wrote: nothing starts yet
        $this->machine('POST', 'claim')->assertNoContent();
        $this->travel(21)->minutes();
        app(ProjectRequests::class)->startAllWaiting();
        $job = $this->claim();
        $this->assertSame([['source' => 'whatsapp', 'id' => 3], ['source' => 'whatsapp', 'id' => 4]], $job['intakes']);
        $this->assertSame('musoftware/wa-3-4', $job['review_branch']);

        // the plan names each request: the first open one is being worked on, a ticked one is done
        $this->machine('POST', 'jobs/'.$job['uuid'].'/snapshot', ['percent' => 40, 'plan' => "- [x] wa-3: the report\n- [ ] wa-4: the button"])->assertCreated();
        $points = BuilderIntake::orderBy('local_id')->pluck('point')->all();
        $this->assertSame(['done', 'working'], $points);
        $this->assertSame('working', collect($this->machine('GET', 'intake?source=whatsapp')->json('requests'))->firstWhere('id', 4)['point']);

        // a new request while they are built goes to a new work chat
        $this->send(['id' => 5]);
        $this->assertSame(2, BuilderProject::where('outside_source', 'whatsapp')->count());
    }

    public function test_old_talk_is_listed_for_the_owner_but_never_started_by_the_standing_approval(): void
    {
        $this->project->update(['intake_pre_approved' => true]);
        $this->send(['id' => 1, 'old' => true])->assertOk();
        $this->assertSame('waiting', app(IntakeRequests::class)->status(BuilderIntake::sole()));
    }

    public function test_the_pictures_voice_notes_and_videos_are_signed_addresses_on_the_build_machine(): void
    {
        $this->send();
        $this->machine('POST', 'intake/whatsapp/7/events', [
            'media_base' => 'https://files-1a2b3c4d.musoftwares.com',
            'events' => [['at' => 1000, 'kind' => 'client', 'from' => 'Ali', 'text' => null, 'media' => [['kind' => 'audio', 'file' => 'ABC123.ogg']]]],
        ])->assertOk();
        $this->machine('POST', 'intake/whatsapp/7/events', ['events' => [['at' => 1, 'kind' => 'client', 'text' => 'x', 'media' => [['kind' => 'audio', 'file' => '../secret.ogg']]]]])->assertStatus(422);
        $this->machine('POST', 'intake/whatsapp/7/events', ['media_base' => 'https://evil.example.com', 'events' => [['at' => 1, 'kind' => 'client', 'text' => 'x']]])->assertStatus(422);

        $media = app(IntakeRequests::class)->forAdmin($this->project)[0]['messages'][0]['media'][0];
        $this->assertSame('audio', $media['kind']);
        $this->assertMatchesRegularExpression('#^https://files-1a2b3c4d\.musoftwares\.com/signed/ABC123\.ogg\?e=\d+&s=[a-f0-9]{64}$#', $media['url']);
        // the build machine checks the same signature with the key it derives from the worker token
        parse_str(parse_url($media['url'], PHP_URL_QUERY), $query);
        $key = hash_hmac('sha256', 'whatsapp-media', self::TOKEN);
        $this->assertSame(hash_hmac('sha256', 'ABC123.ogg|'.$query['e'], $key), $query['s']);
    }

    public function test_one_request_of_a_batch_is_approved_from_its_card_after_the_others_were_ignored(): void
    {
        foreach ([1, 2, 6] as $id) {
            $this->send(['id' => $id, 'old' => true]);
        }
        $this->machine('POST', 'intake/whatsapp/1/ignore')->assertOk();
        $this->machine('POST', 'intake/whatsapp/2/ignore')->assertOk();
        $this->actingAs($this->owner)->post('/admin/builder/'.$this->project->uuid.'/intake/6/approve')->assertRedirect()->assertSessionMissing('error');
        $this->assertSame('queued', app(IntakeRequests::class)->status(BuilderIntake::where('local_id', 6)->sole()));
    }

    public function test_requests_ignored_in_the_same_chat_never_hold_back_the_one_that_is_left(): void
    {
        foreach ([1, 2, 6] as $id) {
            $this->send(['id' => $id, 'old' => true]);
        }
        $this->machine('POST', 'intake/whatsapp/1/ignore')->assertOk();
        $this->machine('POST', 'intake/whatsapp/2/ignore')->assertOk();
        $this->machine('POST', 'intake/whatsapp/6/approve')->assertOk();
        app(ProjectRequests::class)->startAllWaiting();

        // #6 is the only live request: it is taken at once, not held for the ignored #1 and #2 of its own chat
        $job = $this->claim();
        $this->assertSame(['whatsapp' => 6], ['whatsapp' => $job['intake']['id']]);
    }

    public function test_requests_about_the_same_part_join_one_work_file_with_one_timeline_and_each_line_says_its_channel(): void
    {
        config(['builder.group_works' => true]);
        $answers = ['NEW قايمة الشاشة', 'FILE 1', 'NEW ملف المبيعات'];
        $this->app->instance(ChatModel::class, new class($answers) implements ChatModel
        {
            public function __construct(private array $answers) {}

            public function reply(string $system, array $turns): ChatTurn
            {
                return ChatTurn::fromArray(['reply' => array_shift($this->answers) ?? 'NEW x', 'needs_team' => false]);
            }
        });

        $this->send(['id' => 11, 'text' => 'الأيقونات فوق']);
        $this->send(['id' => 12, 'text' => 'والقايمة تبقى أصغر']);
        $this->send(['id' => 13, 'text' => 'ملف مبيعات', 'group' => 'Pharmacy group']);
        $this->actingAs($this->owner)->post('/admin/builder/'.$this->project->uuid.'/intake/11/approve')->assertRedirect();
        $this->machine('POST', 'intake/whatsapp/12/events', ['events' => [['at' => 5000, 'kind' => 'client', 'from' => 'Ali', 'text' => 'صغّرها']]])->assertOk();
        $this->machine('POST', 'intake/whatsapp/12/events', ['events' => [['at' => 6000, 'kind' => 'system', 'text' => 'رد من Instinct', 'channel' => 'telegram']]])->assertOk();

        $works = app(WorkFiles::class)->forAdmin($this->project, app(OwnerFeed::class), app(IntakeRequests::class));
        // #12 joined #11's file (the AI said FILE 1); #13 has its own, named by the AI
        $this->assertCount(2, $works);
        $menu = collect($works)->first(fn ($w) => count($w['requests']) === 2);
        $this->assertSame('قايمة الشاشة', $menu['title']);
        $this->assertSame([11, 12], collect($menu['requests'])->pluck('id')->all());
        $channels = collect($menu['timeline'])->pluck('channel')->unique()->values()->all();
        $this->assertContains('whatsapp', $channels);
        $this->assertContains('telegram', $channels);
        $this->assertContains('site', $channels);
        $this->assertContains('Pharmacy group', collect($menu['timeline'])->pluck('channel_label')->map(fn ($l) => trim(explode('·', $l)[1] ?? ''))->all());

        // the owner moves #13 into the menu file, and the file it left is gone
        $this->actingAs($this->owner)->post('/admin/builder/'.$this->project->uuid.'/works/move', ['request' => 13, 'work_id' => $menu['id']])->assertRedirect();
        $this->assertCount(1, app(WorkFiles::class)->forAdmin($this->project, app(OwnerFeed::class), app(IntakeRequests::class)));
        $this->actingAs($this->customer)->post('/admin/builder/'.$this->project->uuid.'/works/move', ['request' => 13, 'work_id' => null, 'title' => 'x'])->assertForbidden();
    }

    public function test_talk_from_before_the_system_worked_is_kept_but_never_listed(): void
    {
        $this->send(['id' => 1, 'old' => true])->assertOk();
        $this->send(['id' => 2])->assertOk();

        $this->assertTrue(BuilderIntake::where("local_id", 1)->sole()->hidden);
        $cards = app(IntakeRequests::class)->forAdmin($this->project);
        $this->assertSame([2], collect($cards)->pluck('id')->all());
        $works = app(WorkFiles::class)->forAdmin($this->project, app(OwnerFeed::class), app(IntakeRequests::class));
        $this->assertCount(1, $works);
        $this->assertSame([2], collect($works[0]['requests'])->pluck('id')->all());
    }

    public function test_plain_conversation_is_never_a_request_and_stays_in_the_ignored_list(): void
    {
        config(['builder.group_works' => true]);
        $this->project->update(['intake_pre_approved' => true]);
        $answers = ['TALK', 'NEW الشاشة الرئيسية'];
        $this->app->instance(ChatModel::class, new class($answers) implements ChatModel
        {
            public function __construct(private array $answers) {}

            public function reply(string $system, array $turns): ChatTurn
            {
                return ChatTurn::fromArray(['reply' => array_shift($this->answers) ?? 'NEW x', 'needs_team' => false]);
            }
        });

        $this->send(['id' => 21, 'text' => 'المالك: محتاج صلاحية اليوزر اي']);
        $this->assertSame('ignored', app(IntakeRequests::class)->status(BuilderIntake::where('local_id', 21)->sole()));
        // not started by the standing approval, no alert, no work file
        $this->assertNull(BuilderIntake::where('local_id', 21)->sole()->work_id);
        $this->assertSame([], app(WorkFiles::class)->forAdmin($this->project, app(OwnerFeed::class), app(IntakeRequests::class)));
        $this->send(['id' => 22, 'text' => 'عايز الأيقونات فوق']);
        $this->assertSame('queued', app(IntakeRequests::class)->status(BuilderIntake::where('local_id', 22)->sole()));
    }

    public function test_the_channels_tab_shows_what_the_build_pc_reported_and_queues_the_owners_changes_for_it(): void
    {
        $this->machine('POST', 'channels', [
            'whatsapp' => ['connected' => true, 'groups' => [['id' => '120363001@g.us', 'name' => 'Pharmacy group']], 'followed' => [], 'projects' => [['uuid' => $this->project->uuid, 'name' => 'Pharmacy']]],
            'telegram' => ['reachable' => true],
        ])->assertOk();
        $channels = app(ChannelLink::class)->forAdmin();
        $this->assertTrue($channels['machine_up']);
        $this->assertTrue($channels['whatsapp']['connected']);
        $this->assertTrue($channels['telegram']['reachable']);

        $command = '/admin/builder/'.$this->project->uuid.'/channels/command';
        // only the owner, and only a real group of a real imported project
        $this->actingAs($this->customer)->post($command, ['action' => 'unfollow', 'group' => '120363001@g.us'])->assertForbidden();
        $this->actingAs($this->owner)->postJson($command, ['action' => 'follow', 'group' => 'not-a-group', 'project' => $this->project->uuid])->assertStatus(422);
        $this->postJson($command, ['action' => 'drop_database'])->assertStatus(422);
        $this->postJson($command, ['action' => 'follow', 'group' => '120363001@g.us', 'name' => 'Pharmacy group', 'project' => '00000000-0000-4000-8000-000000000000', 'budget' => 99, 'announce' => false])->assertOk();

        // the build PC takes it once, then says how it went
        $taken = $this->machine('GET', 'channel-commands')->assertOk()->json('commands');
        $this->assertCount(1, $taken);
        $this->assertSame('follow', $taken[0]['action']);
        $this->assertSame(30, $taken[0]['payload']['budget']);
        // a group followed from this project's page is this project's, whatever project the form named
        $this->assertSame($this->project->uuid, $taken[0]['payload']['project']);
        $this->assertFalse($taken[0]['payload']['announce']);
        $this->assertSame([], $this->machine('GET', 'channel-commands')->json('commands'));
        $this->machine('POST', 'channel-commands/'.$taken[0]['id'], ['ok' => false, 'note' => 'WhatsApp is not connected'])->assertOk();
        $this->assertSame('failed', app(ChannelLink::class)->forAdmin()['commands'][0]['status']);
    }

    public function test_a_work_file_gets_a_proper_title_and_the_owners_own_name_is_never_replaced(): void
    {
        $this->send(['id' => 31, 'text' => 'Ali: صبحكم الله بالخير'.PHP_EOL.'هستأذنك تفتح للمستخدم عندي اعتماد المصروفات']);
        $work = \Modules\AppBuilder\Models\BuilderWork::sole();
        $this->assertTrue($work->auto_title);
        $this->app->instance(ChatModel::class, new class implements ChatModel
        {
            public function reply(string $system, array $turns): ChatTurn
            {
                return ChatTurn::fromArray(['reply' => "TITLE اعتماد المصروفات بنفسك.\nشرح", 'needs_team' => false]);
            }
        });

        $this->assertTrue(app(WorkFiles::class)->retitle($work->load('intakes')));
        $this->assertSame('اعتماد المصروفات بنفسك', $work->fresh()->title);

        // once the owner names it, the command leaves it alone
        app(WorkFiles::class)->rename($work, 'اسمي أنا');
        $this->artisan('builder:work-titles');
        $this->assertSame('اسمي أنا', $work->fresh()->title);
    }

    public function test_the_owner_publishes_the_whole_project_to_production_and_the_build_pc_takes_it_once(): void
    {
        $url = '/admin/builder/'.$this->project->uuid.'/production';
        $this->actingAs($this->customer)->postJson($url, ['confirm' => 'PUBLISH'])->assertForbidden();
        $this->actingAs($this->owner)->postJson($url, ['confirm' => 'yes'])->assertStatus(422);
        $this->postJson($url, ['confirm' => 'publish'])->assertOk();
        $this->postJson($url, ['confirm' => 'PUBLISH'])->assertStatus(409);

        $asks = collect($this->machine('GET', 'publishes')->assertOk()->json('publishes'))->where('source', 'project')->values();
        $this->assertSame([['source' => 'project', 'id' => $this->project->id, 'project' => $this->project->uuid, 'branch' => 'main', 'group' => '']], $asks->all());
        $this->machine('POST', 'publishes/project/'.$this->project->id, ['status' => 'running'])->assertOk();
        $this->machine('POST', 'publishes/project/'.$this->project->id, ['status' => 'done', 'note' => 'PUBLISHED: abc123'])->assertOk();
        $this->assertSame('done', $this->project->fresh()->production_status);
        $this->assertNotNull($this->project->fresh()->production_finished_at);
        $this->assertSame([], collect($this->machine('GET', 'publishes')->json('publishes'))->where('source', 'project')->values()->all());
    }

    public function test_the_work_chat_has_no_customer_page_for_anyone(): void
    {
        $this->send();
        $work = $this->work();

        foreach ([null, $this->customer, $this->owner] as $viewer) {
            $viewer ? $this->actingAs($viewer) : auth()->logout();
            foreach (['', '/state', '/download', '/app', '/study', '/files/1'] as $path) {
                $response = $this->getJson('/ai/'.$work->uuid.$path);
                $this->assertContains($response->status(), $viewer ? [404] : [401, 404], $path);
            }
            if ($viewer) {
                $this->postJson('/ai/'.$work->uuid.'/messages', ['text' => 'hi'])->assertNotFound();
                $this->getJson('/api/mobile/ai/projects/'.$work->uuid)->assertNotFound();
            }
        }
        $this->assertNull($work->refresh()->user_id);
        $this->actingAs($this->customer)->get('/admin/builder/'.$work->uuid)->assertForbidden();
        $this->get('/admin/builder/'.$this->project->uuid)->assertForbidden();
    }

    public function test_the_owner_reads_it_on_the_admin_pages_and_approves_there(): void
    {
        $this->send();
        $work = $this->work();
        $request = $work->requests()->first();
        $this->actingAs($this->owner);

        $this->get('/admin/builder/'.$this->project->uuid)->assertOk()
            ->assertInertia(fn ($page) => $page->where('outsideWork', false)->where('outside.0.status', 'waiting')->where('outside.0.text', self::WORDS)->where('outside.0.url', route('admin.builder.show', $work)));
        $this->get('/admin/builder/'.$work->uuid)->assertOk()
            ->assertInertia(fn ($page) => $page->where('outsideWork', true)->where('import', null)->where('requests.0.id', $request->id)->where('outside.0.group', 'Pharmacy group'));
        $this->assertFalse(app(AdminChats::class)->tab(BuilderProject::query(), 'customers')->pluck('id')->contains($work->id));
        $this->assertFalse(app(AdminChats::class)->tab(BuilderProject::query(), 'paid')->pluck('id')->contains($work->id));

        $this->post('/admin/builder/'.$work->uuid.'/requests/'.$request->id.'/approve', ['spec' => self::SPEC])->assertRedirect();

        $this->assertSame('queued', $this->state()['status']);
        $this->assertSame(self::SPEC, $this->claim()['spec']);
    }

    public function test_later_messages_change_a_waiting_request_but_not_an_approved_one(): void
    {
        $this->send();
        $this->send(['text' => self::WORDS."\nكمان حاجة", 'spec' => 'Brief two'])->assertOk();
        $this->assertSame('Brief two', BuilderRequest::first()->spec);
        $this->assertCount(2, $this->telegrams('12345'));

        $this->approve();
        $this->send(['spec' => 'Sneaked in'])->assertOk()->assertJsonPath('request.status', 'queued');

        $this->assertSame('Brief two', $this->claim()['spec']);
        $this->assertSame(1, BuilderIntake::count());
        $this->assertSame(1, BuilderRequest::count());
    }

    public function test_ignoring_and_a_failed_build(): void
    {
        $this->send(['id' => 8]);
        $this->machine('POST', 'intake/whatsapp/8/ignore')->assertOk()->assertJsonPath('request.status', 'ignored');
        $this->machine('POST', 'intake/whatsapp/8/approve')->assertStatus(409);
        $this->send(['id' => 8])->assertOk()->assertJsonPath('request.status', 'ignored');
        $this->machine('POST', 'claim')->assertNoContent();

        $this->send();
        $this->approve();
        $this->claim();
        $this->machine('POST', 'intake/whatsapp/7/ignore')->assertStatus(409);
        $work = BuilderProject::where('outside_source', 'whatsapp')->latest('id')->first();
        $this->machine('POST', 'jobs/'.$work->uuid.'/fail', ['error' => 'it broke', 'cost_usd' => 1])->assertOk();
        $this->machine('GET', 'intake?source=whatsapp')->assertJsonPath('requests.0.status', 'failed')->assertJsonPath('requests.0.error', 'it broke');

        $this->approve()->assertJsonPath('request.status', 'queued');
        $this->claim();
        $this->machine('POST', 'jobs/'.$work->uuid.'/fail', ['error' => 'again', 'cost_usd' => 1])->assertOk();
        $this->machine('POST', 'intake/whatsapp/7/ignore')->assertOk();
        $this->travel(1)->days();
        $this->assertSame(0, app(CrashRetries::class)->retryAll());
        $this->assertCount(0, app('mailer')->getSymfonyTransport()->messages());
    }

    public function test_it_waits_while_its_project_is_being_built(): void
    {
        $this->send();
        $this->approve();
        $this->project->update(['status' => BuilderProject::BUILDING, 'lease_expires_at' => now()->addHour()]);

        $this->machine('POST', 'claim')->assertNoContent();

        $this->project->update(['status' => BuilderProject::READY]);
        $this->assertSame($this->work()->uuid, $this->claim()['uuid']);
    }

    public function test_only_the_worker_and_only_an_imported_project(): void
    {
        $this->postJson('/api/builder/worker/intake', [])->assertUnauthorized();
        $this->getJson('/api/builder/worker/intake?source=whatsapp')->assertUnauthorized();
        $this->postJson('/api/builder/worker/intake/whatsapp/7/approve')->assertUnauthorized();
        $this->postJson('/api/builder/worker/intake/whatsapp/7/ignore')->assertUnauthorized();
        $this->postJson('/api/builder/worker/intake/whatsapp/7/answer')->assertUnauthorized();
        $built = BuilderProject::create(['ip' => '1.1.1.1', 'locale' => 'en', 'currency' => 'USD', 'status' => BuilderProject::READY, 'version' => 1]);

        $this->send(['project' => $built->uuid])->assertStatus(422);

        $this->assertSame(0, BuilderIntake::count());
    }
}

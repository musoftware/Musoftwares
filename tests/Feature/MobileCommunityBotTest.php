<?php

namespace Tests\Feature;

use App\Jobs\CommunityBotReply;
use App\Models\CommunityComment;
use App\Models\CommunityPost;
use App\Models\User;
use App\Services\CommunityBot;
use App\Services\MobileSignIn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** The community's AI member. Only the Anthropic API is faked; everything else is real. */
class MobileCommunityBotTest extends TestCase
{
    use RefreshDatabase;

    private const API = 'api.anthropic.com/*';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.anthropic.key' => 'test-key',
            'community.ai.enabled' => true,
            'community.ai.replies_per_day' => 200,
            'community.ai.replies_per_member' => 3,
        ]);
        $this->claudeSays('أهلا بيك في المجتمع، بالتوفيق في مشروعك.');
        $this->fakeClaude();
    }

    /** @var array{0: string, 1: int, 2: string} what the faked API answers next */
    private array $answer = ['', 200, 'end_turn'];

    private function claudeSays(string $text, int $status = 200, string $stop = 'end_turn'): void
    {
        $this->answer = [$text, $status, $stop];
    }

    private function fakeClaude(): void
    {
        Http::fake([self::API => fn () => Http::response([
            'model' => 'claude-haiku-5-5',
            'content' => [['type' => 'text', 'text' => $this->answer[0]]],
            'stop_reason' => $this->answer[2],
        ], $this->answer[1])]);
    }

    /** @return array<string, string> */
    private function bearer(User $user): array
    {
        $this->app['auth']->forgetGuards();

        return ['Authorization' => 'Bearer '.app(MobileSignIn::class)->token($user, 'test'), 'Accept-Language' => 'en'];
    }

    private function member(string $name = 'Mona Adel'): User
    {
        $user = User::factory()->create(['name' => $name, 'email_verified_at' => now(), 'onboarding_completed' => true]);
        $this->postJson('/api/mobile/community/join', [], $this->bearer($user))->assertOk();

        return $user->refresh();
    }

    private function write(User $user, string $body = 'بدأت مشروع صغير النهارده'): int
    {
        return $this->postJson('/api/mobile/community/posts', ['body' => $body], $this->bearer($user))->assertCreated()->json('id');
    }

    private function botReplies(int $postId): int
    {
        $bot = User::where('community_bot', true)->first();

        return $bot ? CommunityComment::where('community_post_id', $postId)->where('user_id', $bot->id)->count() : 0;
    }

    private function runBot(int $postId, bool $followUp = false): void
    {
        app(CommunityBot::class)->reply($postId, $followUp);
    }

    public function test_a_new_post_gets_one_reply_from_the_marked_ai_member(): void
    {
        $writer = $this->member();
        $id = $this->write($writer);

        $this->assertSame(1, $this->botReplies($id));
        $this->runBot($id);
        $this->assertSame(1, $this->botReplies($id));
        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request['model'] === config('services.anthropic.community_model')
            && $request['max_tokens'] === 200 && $request->hasHeader('x-api-key', 'test-key'));

        $this->getJson("/api/mobile/community/posts/{$id}/comments", $this->bearer($writer))
            ->assertJsonPath('rows.0.author.name', config('community.ai.name'))
            ->assertJsonPath('rows.0.author.bot', true)
            ->assertJsonPath('rows.0.author.badges', ['bot', 'verified'])
            ->assertJsonPath('rows.0.body', 'أهلا بيك في المجتمع، بالتوفيق في مشروعك.');
    }

    public function test_the_reply_is_queued_with_a_short_wait(): void
    {
        Queue::fake();
        $id = $this->write($this->member());

        Queue::assertPushed(CommunityBotReply::class, fn (CommunityBotReply $job) => $job->postId === $id && ! $job->followUp
            && $job->delay >= 60 && $job->delay <= 180);
    }

    public function test_the_daily_cap_and_the_member_cap_are_kept(): void
    {
        Queue::fake();
        config(['community.ai.replies_per_member' => 1]);
        $mona = $this->member();
        $first = $this->write($mona, 'أول بوست ليا');
        $second = $this->write($mona, 'تاني بوست ليا');
        $this->runBot($first);
        $this->runBot($second);
        $this->assertSame([1, 0], [$this->botReplies($first), $this->botReplies($second)]);

        config(['community.ai.replies_per_day' => 1, 'community.ai.replies_per_member' => 5]);
        $other = $this->write($this->member('Samy'), 'مساء الخير يا جماعة');
        $this->runBot($other);
        $this->assertSame(0, $this->botReplies($other));
    }

    public function test_nothing_happens_when_switched_off_or_without_a_key(): void
    {
        config(['community.ai.enabled' => false]);
        $off = $this->write($this->member());
        $this->runBot($off);

        config(['community.ai.enabled' => true, 'services.anthropic.key' => null]);
        $noKey = $this->write($this->member('Samy'));

        $this->assertSame([0, 0], [$this->botReplies($off), $this->botReplies($noKey)]);
        Http::assertNothingSent();
    }

    public function test_a_reply_with_a_phone_or_link_is_not_saved(): void
    {
        $this->claudeSays('كلمنا على 01012345678 أو زور example.com');
        $id = $this->write($this->member());

        $this->assertSame(0, $this->botReplies($id));
        Http::assertSentCount(1);
    }

    public function test_skip_answers_failed_calls_and_cut_answers_post_nothing(): void
    {
        $writer = $this->member();
        foreach ([['SKIP', 200, 'end_turn'], ['خطأ', 500, 'end_turn'], ['رد طويل', 200, 'max_tokens']] as [$text, $status, $stop]) {
            $this->claudeSays($text, $status, $stop);
            $this->assertSame(0, $this->botReplies($this->write($writer, "بوست {$text}")), $text);
        }
    }

    public function test_hidden_reported_and_its_own_posts_get_no_reply(): void
    {
        Queue::fake();
        $writer = $this->member();
        $reported = $this->write($writer, 'بوست هيتبلغ عنه');
        $this->postJson("/api/mobile/community/posts/{$reported}/report", [], $this->bearer($this->member('Samy')))->assertOk();
        $hidden = $this->write($writer, 'بوست مستخبي');
        CommunityPost::whereKey($hidden)->update(['hidden_at' => now()]);
        $bot = app(CommunityBot::class)->account();
        $own = CommunityPost::create(['user_id' => $bot->id, 'body' => 'أهلا بيكم'])->id;

        foreach ([$reported, $hidden, $own] as $id) {
            $this->runBot($id);
            $this->assertSame(0, $this->botReplies($id));
        }
        Http::assertNothingSent();
    }

    public function test_the_writer_gets_one_follow_up_only(): void
    {
        $writer = $this->member();
        $id = $this->write($writer);
        $this->claudeSays('تمام، ربنا يوفقك.');

        $this->postJson("/api/mobile/community/posts/{$id}/comments", ['body' => 'شكرا يا مساعد'], $this->bearer($writer))->assertCreated();
        $this->assertSame(2, $this->botReplies($id));
        Http::assertSent(fn ($request) => count($request['messages']) === 3 && $request['messages'][1]['role'] === 'assistant');

        $this->postJson("/api/mobile/community/posts/{$id}/comments", ['body' => 'تاني شكرا'], $this->bearer($writer))->assertCreated();
        $this->postJson("/api/mobile/community/posts/{$id}/comments", ['body' => 'وأنا كمان'], $this->bearer($this->member('Samy')))->assertCreated();
        $this->assertSame(2, $this->botReplies($id));
        Http::assertSentCount(2);
    }

    public function test_the_admin_marks_a_member_verified(): void
    {
        Queue::fake();
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = $this->member('Owner');
        $admin->assignRole('admin');
        $mona = $this->member();
        $this->write($mona);

        $this->postJson("/api/mobile/community/members/{$mona->id}/verify", [], $this->bearer($mona))->assertForbidden();
        $this->postJson("/api/mobile/community/members/{$mona->id}/verify", [], $this->bearer($admin))->assertJsonPath('verified', true);
        $this->getJson('/api/mobile/community', $this->bearer($admin))->assertJsonPath('rows.0.author.badges', ['verified']);
        $this->postJson("/api/mobile/community/members/{$mona->id}/verify", [], $this->bearer($admin))->assertJsonPath('verified', false);
        // the feed's authors are kept per request, and tests reuse one controller, so the saved value is read here
        $this->assertFalse($mona->refresh()->community_verified);
    }
}

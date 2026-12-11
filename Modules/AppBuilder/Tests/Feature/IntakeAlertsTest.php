<?php

namespace Modules\AppBuilder\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Modules\AppBuilder\Models\BuilderIntake;
use Modules\AppBuilder\Notifications\BuilderOwnerAlert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** The build machine's own requests reach the owner's phone. */
class IntakeAlertsTest extends TestCase
{
    use RefreshDatabase;

    private const TOKEN = 'worker-secret-token';

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true])]);
        config(['builder.worker_token' => self::TOKEN, 'services.site_telegram.bot_token' => 'test-token']);
        Role::findOrCreate('admin');
        $owner = User::factory()->google()->create(['email_verified_at' => now()]);
        $owner->assignRole('admin');
        $owner->forceFill(['telegram_chat_id' => '12345'])->save();
    }

    private function report(string $status, array $more = [])
    {
        return $this->postJson('/api/builder/worker/intake', $more + ['source' => 'whatsapp', 'id' => 7, 'status' => $status, 'group' => 'Pharmacy', 'text' => 'عدلوا التقفيل'], ['Authorization' => 'Bearer '.self::TOKEN]);
    }

    private function sentTexts(): array
    {
        return Http::recorded()->map(fn (array $pair) => $pair[0]['text'] ?? '')->all();
    }

    public function test_a_new_request_is_told_with_how_to_approve_it(): void
    {
        $this->report('waiting')->assertOk();

        Http::assertSent(fn ($request) => str_contains($request['text'], 'طلب جديد') && str_contains($request['text'], 'نفذ 7'));
        Notification::assertSentTimes(BuilderOwnerAlert::class, 1);
        $this->assertSame(1, BuilderIntake::count());
    }

    public function test_the_start_and_the_end_are_each_told_once(): void
    {
        $this->report('waiting');
        $this->report('running');
        $this->report('running');
        $this->report('done', ['summary' => 'Done.', 'branch' => 'https://github.com/a/b/compare/main...x']);

        $texts = $this->sentTexts();
        $this->assertCount(3, $texts);
        $this->assertStringContainsString('بدأت الشغل', $texts[1]);
        $this->assertStringContainsString('تم الانتهاء', $texts[2]);
    }

    public function test_only_the_worker_may_report(): void
    {
        $this->postJson('/api/builder/worker/intake', ['source' => 'whatsapp', 'id' => 1, 'status' => 'waiting'])->assertUnauthorized();
    }
}

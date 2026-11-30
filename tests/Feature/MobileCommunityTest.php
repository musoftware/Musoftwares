<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\MobileSignIn;
use App\Support\CommunityText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MobileCommunityTest extends TestCase
{
    use RefreshDatabase;

    private function client(string $name = 'Mona Adel'): User
    {
        return User::factory()->create(['name' => $name, 'email_verified_at' => now(), 'onboarding_completed' => true]);
    }

    /** @return array<string, string> */
    private function bearer(User $user): array
    {
        $this->app['auth']->forgetGuards();

        return ['Authorization' => 'Bearer '.app(MobileSignIn::class)->token($user, 'test'), 'Accept-Language' => 'en'];
    }

    private function member(string $name = 'Mona Adel'): User
    {
        $user = $this->client($name);
        $this->postJson('/api/mobile/community/join', [], $this->bearer($user))->assertOk()->assertJsonPath('me.joined', true);

        return $user->refresh();
    }

    private function admin(): User
    {
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = $this->member('Owner');
        $admin->assignRole('admin');

        return $admin;
    }

    private function write(User $user, string $body = 'Hello everyone'): int
    {
        return $this->postJson('/api/mobile/community/posts', ['body' => $body], $this->bearer($user))->assertCreated()->json('id');
    }

    /** @return list<int> */
    private function feedFor(User $user): array
    {
        return $this->getJson('/api/mobile/community', $this->bearer($user))->assertOk()->json('rows.*.id');
    }

    public function test_writing_needs_joining_first(): void
    {
        $this->postJson('/api/mobile/community/posts', ['body' => 'Hello'], $this->bearer($this->client()))->assertForbidden();
    }

    public function test_everyone_sees_a_post_with_the_first_name_and_badge_only(): void
    {
        $writer = $this->member();
        $id = $this->write($writer);

        $response = $this->getJson('/api/mobile/community', $this->bearer($this->client('Reader')))->assertOk()
            ->assertJsonPath('rows.0.id', $id)->assertJsonPath('rows.0.author.name', 'Mona')
            ->assertJsonPath('rows.0.author.badge.slug', 'bronze')->assertJsonPath('rows.0.mine', false);
        $this->assertStringNotContainsString($writer->email, $response->getContent());
        $this->assertStringNotContainsString('Adel', $response->getContent());
    }

    public function test_links_emails_and_phone_numbers_are_refused(): void
    {
        foreach (['see example.com now', 'https://x.test/a', 'mail me a@b.com', 'call 010 1234 5678', 'كلمني ٠١٠١٢٣٤٥٦٧٨'] as $text) {
            $this->assertNotNull(CommunityText::problem($text), $text);
        }
        foreach (['I sold 1500 pieces in 2026', 'مبيعاتي زادت 20% الشهر ده', 'Version 2.5 is great'] as $text) {
            $this->assertNull(CommunityText::problem($text), $text);
        }
        $this->postJson('/api/mobile/community/posts', ['body' => 'buy at shop.com'], $this->bearer($this->member()))->assertStatus(422);
    }

    public function test_likes_and_comments_are_counted(): void
    {
        $id = $this->write($this->member());
        $headers = $this->bearer($this->member('Samy'));

        $this->postJson("/api/mobile/community/posts/{$id}/like", [], $headers)->assertJsonPath('likes', 1)->assertJsonPath('liked', true);
        $this->postJson("/api/mobile/community/posts/{$id}/like", [], $headers)->assertJsonPath('likes', 0)->assertJsonPath('liked', false);
        $comment = $this->postJson("/api/mobile/community/posts/{$id}/comments", ['body' => 'Nice'], $headers)->assertCreated()->json('rows.0.id');
        $this->getJson('/api/mobile/community', $headers)->assertJsonPath('rows.0.comments', 1);
        $this->deleteJson("/api/mobile/community/comments/{$comment}", [], $headers)->assertOk();
        $this->getJson('/api/mobile/community', $headers)->assertJsonPath('rows.0.comments', 0);
    }

    public function test_three_reports_hide_a_post_and_the_admin_can_show_it_again(): void
    {
        $writer = $this->member();
        $id = $this->write($writer);
        $reader = $this->client('Reader');

        foreach ([1, 2, 3] as $number) {
            $this->postJson("/api/mobile/community/posts/{$id}/report", [], $this->bearer($this->client("R{$number}")))->assertOk();
        }
        $this->assertSame([], $this->feedFor($reader));
        $this->assertSame([$id], $this->feedFor($writer));
        $admin = $this->admin();
        $this->assertSame([$id], $this->feedFor($admin));
        $this->postJson("/api/mobile/community/posts/{$id}/restore", [], $this->bearer($admin))->assertOk();
        $this->assertSame([$id], $this->feedFor($reader));
    }

    public function test_a_client_blocks_another_and_only_the_owner_or_admin_deletes(): void
    {
        $writer = $this->member();
        $id = $this->write($writer);
        $reader = $this->member('Reader');

        $this->deleteJson("/api/mobile/community/posts/{$id}", [], $this->bearer($reader))->assertForbidden();
        $this->postJson("/api/mobile/community/members/{$writer->id}/block", [], $this->bearer($reader))->assertOk();
        $this->assertSame([], $this->feedFor($reader));
        $this->deleteJson('/api/mobile/community/blocks', [], $this->bearer($reader))->assertOk();
        $this->assertSame([$id], $this->feedFor($reader));
        $this->deleteJson("/api/mobile/community/posts/{$id}", [], $this->bearer($this->admin()))->assertOk();
        $this->assertSame([], $this->feedFor($reader));
    }

    public function test_a_banned_client_cannot_write_and_their_posts_go(): void
    {
        $writer = $this->member();
        $this->write($writer);
        $admin = $this->admin();

        $this->postJson("/api/mobile/community/members/{$writer->id}/ban", [], $this->bearer($this->client()))->assertForbidden();
        $this->postJson("/api/mobile/community/members/{$writer->id}/ban", [], $this->bearer($admin))->assertOk();
        $this->postJson('/api/mobile/community/posts', ['body' => 'again'], $this->bearer($writer->refresh()))->assertForbidden();
        $this->assertSame([], $this->feedFor($this->client('Reader')));
    }

    public function test_five_posts_a_day_is_the_limit(): void
    {
        $writer = $this->member();
        foreach (range(1, 5) as $number) {
            $this->write($writer, "Post {$number}");
        }

        $this->postJson('/api/mobile/community/posts', ['body' => 'one more'], $this->bearer($writer))->assertStatus(422);
    }
}

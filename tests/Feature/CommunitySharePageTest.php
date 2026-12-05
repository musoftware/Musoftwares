<?php

namespace Tests\Feature;

use App\Models\CommunityPost;
use App\Models\User;
use App\Services\MobileSignIn;
use App\Support\CommunityShareLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The public page of one shared community post. */
class CommunitySharePageTest extends TestCase
{
    use RefreshDatabase;

    private function sharedPost(string $body = 'أول يوم في المحل الجديد والحمد لله'): CommunityPost
    {
        config(['community.ai.enabled' => false]);
        $writer = User::factory()->create(['name' => 'Mona Adel', 'community_joined_at' => now()]);

        return CommunityPost::create(['user_id' => $writer->id, 'body' => $body]);
    }

    public function test_a_shared_post_shows_with_open_graph_tags_and_the_app_button(): void
    {
        $post = $this->sharedPost();
        $post->forceFill(['comments_count' => 4])->saveQuietly();

        $response = $this->get(CommunityShareLink::for($post))->assertOk()
            ->assertSee('أول يوم في المحل الجديد والحمد لله')
            ->assertSee('Mona')
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description" content="أول يوم في المحل الجديد والحمد لله"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false)
            ->assertSee(route('download-app'), false);
        $this->assertStringNotContainsString('Adel', $response->getContent());
        $this->assertStringNotContainsString($post->author->email, $response->getContent());
    }

    public function test_hidden_deleted_and_guessed_links_are_not_found(): void
    {
        $hidden = $this->sharedPost();
        $link = CommunityShareLink::for($hidden);
        $hidden->forceFill(['hidden_at' => now()])->saveQuietly();
        $this->get($link)->assertNotFound();

        $deleted = $this->sharedPost();
        $link = CommunityShareLink::for($deleted);
        $deleted->delete();
        $this->get($link)->assertNotFound();

        $other = $this->sharedPost();
        $this->get("/community/p/{$other->id}/0123456789abcdef")->assertNotFound();
    }

    public function test_the_app_gets_the_share_link_of_each_visible_post(): void
    {
        $post = $this->sharedPost();
        $reader = User::factory()->create(['email_verified_at' => now(), 'onboarding_completed' => true]);
        $token = app(MobileSignIn::class)->token($reader, 'test');

        $this->getJson('/api/mobile/community', ['Authorization' => "Bearer {$token}"])
            ->assertOk()->assertJsonPath('rows.0.share_url', CommunityShareLink::for($post));
    }
}

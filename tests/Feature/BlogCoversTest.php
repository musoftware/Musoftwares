<?php

namespace Tests\Feature;

use App\Models\BlogArticle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Marketplace\Database\Seeders\HandsOnServices;
use Modules\Marketplace\Models\Service;
use Tests\TestCase;

class BlogCoversTest extends TestCase
{
    use RefreshDatabase;

    private function article(array $attributes = []): BlogArticle
    {
        return BlogArticle::create($attributes + [
            'language' => 'ar',
            'group_id' => 'g-'.uniqid(),
            'title' => 'مقال',
            'slug' => 'post-'.uniqid(),
            'content' => '<p>'.str_repeat('كلمة ', 50).'</p>',
            'excerpt' => 'ملخص.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
    }

    public function test_every_blog_topic_and_angle_has_a_cover_and_there_is_a_general_one(): void
    {
        $keys = array_merge(array_column(config('blog_topics'), 'key'), array_column(config('blog_angles'), 'key'), ['blog']);

        foreach ($keys as $key) {
            $this->assertFileExists(public_path("images/blog/{$key}.webp"));
        }
    }

    public function test_an_article_gets_its_own_picture_then_its_topic_cover_then_the_general_cover(): void
    {
        $own = $this->article(['featured_image' => 'https://cdn.example.com/own.jpg']);
        $topicAr = $this->article(['group_id' => 'auto-clinic-appointments-no-shows', 'slug' => 'clinic-appointments-no-shows']);
        $topicEn = $this->article(['group_id' => 'auto-clinic-appointments-no-shows', 'slug' => 'clinic-appointments-no-shows-en', 'language' => 'en']);
        $angle = $this->article(['group_id' => 'auto-angle-excel-to-program-ab12cd34ef', 'slug' => 'stop-using-excel']);
        $plain = $this->article(['slug' => 'something-else']);

        $this->assertSame('https://cdn.example.com/own.jpg', $own->coverUrl());
        $this->assertSame(asset('images/blog/clinic-appointments-no-shows.webp'), $topicAr->coverUrl());
        $this->assertSame(asset('images/blog/clinic-appointments-no-shows.webp'), $topicEn->coverUrl());
        $this->assertSame(asset('images/blog/excel-to-program.webp'), $angle->coverUrl());
        $this->assertSame(asset('images/blog/blog.webp'), $plain->coverUrl());
    }

    public function test_the_blog_list_and_the_article_page_show_the_cover(): void
    {
        $this->article(['group_id' => 'auto-lab-results-delivery', 'slug' => 'lab-results-delivery']);
        $cover = e(asset('images/blog/lab-results-delivery.webp'));

        $this->get('/blog?lang=ar')->assertOk()->assertSee($cover, false);
        $this->get('/blog/lab-results-delivery?lang=ar')->assertOk()->assertSee('<img src="'.$cover.'"', false);
    }

    public function test_the_migration_unpublishes_posts_of_closed_services_and_can_publish_them_again(): void
    {
        HandsOnServices::install(User::factory()->create()->id);
        [$banned, $suspended, $active] = Service::orderBy('id')->take(3)->get()->all();
        $banned->update(['status' => 'banned']);
        $suspended->update(['status' => 'suspended']);

        $closedPosts = [$this->article(['service_id' => $banned->id]), $this->article(['service_id' => $suspended->id])];
        $kept = [$this->article(['service_id' => $active->id]), $this->article()];

        $migration = require base_path('database/migrations/2026_12_10_120000_unpublish_blog_posts_of_closed_services.php');
        $migration->up();

        foreach ($closedPosts as $post) {
            $this->assertFalse($post->fresh()->is_published);
            $this->get('/blog/'.$post->slug)->assertStatus(410);
        }
        foreach ($kept as $post) {
            $this->assertTrue($post->fresh()->is_published);
        }

        $migration->down();
        $this->assertTrue(collect($closedPosts)->every(fn ($post) => $post->fresh()->is_published));
        @unlink(storage_path('app/blog-posts-unpublished-2026-12-10.json'));
    }
}

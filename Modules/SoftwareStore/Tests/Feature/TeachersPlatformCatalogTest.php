<?php

namespace Modules\SoftwareStore\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SoftwareStore\Database\Seeders\SoftwareProductSeeder;
use Modules\SoftwareStore\Database\Seeders\SystemsCatalog;
use Modules\SoftwareStore\Database\Seeders\SystemsCatalogExtra;
use Modules\SoftwareStore\Database\Seeders\SystemsCatalogTeachers;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Tests\Feature\Concerns\SeedsUsdEgpRates;
use Tests\TestCase;

/** The video course platform for teachers: same page blocks as the other systems, Node.js plans, its limits said plainly. */
class TeachersPlatformCatalogTest extends TestCase
{
    use RefreshDatabase;
    use SeedsUsdEgpRates;

    private const SLUG = 'teachers-video-platform';

    public function test_it_has_the_same_copy_blocks_as_the_other_systems(): void
    {
        $system = SystemsCatalogTeachers::system();
        $reference = SystemsCatalogExtra::systems()[0];

        $this->assertSame(self::SLUG, $system['slug']);
        foreach (['ar', 'en'] as $lang) {
            foreach (array_keys($reference[$lang]) as $key) {
                $this->assertArrayHasKey($key, $system[$lang], "$lang is missing $key");
            }
            $this->assertCount(3, $system[$lang]['problems']);
            $this->assertCount(3, $system[$lang]['showcase']);
            $this->assertCount(4, $system[$lang]['pillars']);
            $this->assertCount(3, $system[$lang]['metrics']);
        }
        $this->assertFileExists(public_path('images/software/'.self::SLUG.'.svg'));
    }

    public function test_it_is_sold_as_node_source_code_and_states_its_limits(): void
    {
        $program = collect(SystemsCatalog::programs())->firstWhere('slug', self::SLUG);

        $this->assertSame([5000, 20000], array_column($program['plans'], 'price'));
        $this->assertSame('Full Node.js source code, install guide, as it is. No modifications. You host it yourself.', $program['plans'][0]['description']);
        // owner's rule: the phone app's code comes only with the 20,000 plan
        $this->assertStringContainsString('Flutter phone app code', $program['plans'][1]['description']);
        $this->assertStringContainsString('تطبيق الموبايل', $program['plans'][1]['description_ar']);

        $page = json_encode($program['landing']['en'], JSON_UNESCAPED_UNICODE);
        foreach (['Node.js 20', 'ffmpeg', 'Arabic only', 'no website anywhere can block it fully', 'no payment gateway'] as $fact) {
            $this->assertStringContainsString($fact, $page, $fact);
        }
        $this->assertStringNotContainsString('PHP 8.3', $page);
        $this->assertStringNotContainsString('cPanel) with no Redis', $page);
        $this->assertSame(0, preg_match('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', $page), 'no emojis');
    }

    public function test_a_new_product_starts_hidden_with_its_screenshots(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);

        $product = SoftwareProduct::where('slug', self::SLUG)->firstOrFail();
        $this->assertFalse($product->is_active);
        $this->assertSame('systems', $product->group(), 'a website, listed with the systems, not the desktop programs');
        $this->assertCount(4, $product->galleryPaths());
        foreach ([...$product->galleryPaths(), ...$product->theme['gallery_en']] as $path) {
            $this->assertFileExists(public_path($path));
        }
    }
}

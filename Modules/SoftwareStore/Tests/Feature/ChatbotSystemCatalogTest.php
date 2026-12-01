<?php

namespace Modules\SoftwareStore\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SoftwareStore\Database\Seeders\SoftwareProductSeeder;
use Modules\SoftwareStore\Database\Seeders\SystemsCatalog;
use Modules\SoftwareStore\Database\Seeders\SystemsCatalogChatbot;
use Modules\SoftwareStore\Database\Seeders\SystemsCatalogExtra;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Tests\Feature\Concerns\SeedsUsdEgpRates;
use Tests\TestCase;

/** The AI chatbot system: same page blocks as the other systems, Node.js plans, its limits said plainly. */
class ChatbotSystemCatalogTest extends TestCase
{
    use RefreshDatabase;
    use SeedsUsdEgpRates;

    private const SLUG = 'ai-chatbot-system';

    public function test_it_has_the_same_copy_blocks_as_the_other_systems(): void
    {
        $system = SystemsCatalogChatbot::system();
        $reference = SystemsCatalogExtra::systems()[0];

        foreach (['ar', 'en'] as $lang) {
            foreach (array_keys($reference[$lang]) as $key) {
                $this->assertArrayHasKey($key, $system[$lang], "$lang is missing $key");
            }
            $this->assertCount(3, $system[$lang]['problems']);
            $this->assertCount(4, $system[$lang]['pillars']);
        }
        $this->assertFileExists(public_path('images/software/'.self::SLUG.'.svg'));
    }

    public function test_it_is_sold_as_node_source_code_and_states_its_limits(): void
    {
        $program = collect(SystemsCatalog::programs())->firstWhere('slug', self::SLUG);

        $this->assertSame([5000, 20000], array_column($program['plans'], 'price'));
        $this->assertStringContainsString('Node.js source code', $program['plans'][0]['description']);
        $page = json_encode($program['landing']['en'], JSON_UNESCAPED_UNICODE);
        foreach (['not Meta\'s official way', 'Text messages only', 'You do, directly', 'not run on normal cPanel'] as $fact) {
            $this->assertStringContainsString($fact, $page, $fact);
        }
        $this->assertSame(0, preg_match('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', $page), 'no emojis');
    }

    public function test_a_new_product_starts_hidden_with_its_screenshots_and_sits_with_the_systems(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);

        $product = SoftwareProduct::where('slug', self::SLUG)->firstOrFail();
        $this->assertFalse($product->is_active);
        $this->assertSame('systems', $product->group());
        foreach ([...$product->galleryPaths(), ...$product->theme['gallery_en']] as $path) {
            $this->assertFileExists(public_path($path));
        }
        // the setup service stays a service
        $this->assertSame('services', SoftwareProduct::where('slug', 'ai-chatbot-whatsapp-automation')->firstOrFail()->group());
    }
}

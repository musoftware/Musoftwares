<?php

namespace Modules\SoftwareStore\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SoftwareStore\Database\Seeders\SoftwareProductSeeder;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Tests\Feature\Concerns\SeedsUsdEgpRates;
use Tests\TestCase;

/** A /services link shared on Facebook shows the store, not the words and picture of the whole site. */
class StoreShareTagsTest extends TestCase
{
    use RefreshDatabase;
    use SeedsUsdEgpRates;

    public function test_the_store_has_its_own_title_description_with_real_counts_and_picture_in_each_language(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
        SoftwareProduct::query()->update(['is_active' => true]);
        $active = SoftwareProduct::where('is_active', true)->get();
        $systems = $active->filter(fn ($p) => $p->group() === 'systems')->count();
        $apps = $active->filter(fn ($p) => $p->group() === 'apps')->count();

        foreach (['ar', 'en'] as $lang) {
            $html = $this->get("/services?lang={$lang}")->assertOk()->getContent();
            $title = e(__('software.share_title', [], $lang));
            $description = e(__('software.meta_description', ['systems' => $systems, 'apps' => $apps], $lang));

            $this->assertStringContainsString("<title>{$title}</title>", $html);
            $this->assertStringContainsString('property="og:title" content="'.$title.'"', $html);
            $this->assertStringContainsString('property="og:description" content="'.$description.'"', $html);
            $this->assertStringContainsString('property="og:image" content="'.asset("images/share/services-{$lang}.png").'"', $html);
            $this->assertFileExists(public_path("images/share/services-{$lang}.png"));
        }
    }

    public function test_an_app_page_shares_its_own_card_and_says_the_app_is_free_and_what_the_code_costs(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
        $product = SoftwareProduct::where('slug', 'debt-book-app')->firstOrFail();
        $product->update(['is_active' => true]);

        foreach (['ar', 'en'] as $lang) {
            $html = $this->get("/services/debt-book-app?lang={$lang}")->assertOk()->getContent();
            $note = e(__('software.app_share_note', ['price' => '3,000'], $lang));

            $this->assertStringContainsString('property="og:image" content="'.asset("images/share/products/debt-book-app-{$lang}.png").'"', $html);
            $this->assertMatchesRegularExpression('/property="og:description" content="[^"]*'.preg_quote($note, '/').'"/u', $html);
        }
    }

    public function test_a_product_without_a_card_keeps_its_first_screenshot(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
        SoftwareProduct::where('slug', 'crm-accounting-system')->update(['is_active' => true]);

        $this->get('/services/crm-accounting-system?lang=ar')->assertOk()
            ->assertSee('property="og:image" content="'.asset('images/software/crm-accounting-system/1.webp').'"', false);
    }
}

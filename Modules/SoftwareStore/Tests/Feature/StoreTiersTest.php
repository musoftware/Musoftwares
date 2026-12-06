<?php

namespace Modules\SoftwareStore\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SoftwareStore\Database\Seeders\SoftwareProductSeeder;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Tests\TestCase;

class StoreTiersTest extends TestCase
{
    use RefreshDatabase;

    public function test_simple_and_pro_are_two_linked_pages_with_their_own_canonical(): void
    {
        $simple = $this->get('/services')->assertOk();
        $simple->assertSee('href="'.route('services.pro').'"', false);
        $simple->assertSee('rel="canonical" href="'.route('services.index').'"', false);
        $simple->assertSee('id="tools"', false);

        $pro = $this->get('/services/pro')->assertOk();
        $pro->assertSee('href="'.route('services.index').'"', false);
        $pro->assertSee('rel="canonical" href="'.route('services.pro').'"', false);
        $pro->assertSee(__('software.choose.pro_page_title'), false);
        $pro->assertDontSee('id="tools"', false);
    }

    public function test_pro_page_shows_the_coming_erp_until_a_pro_product_is_live(): void
    {
        $this->get('/services/pro')->assertSee(__('software.choose.pro_soon_title'));

        $this->seed(SoftwareProductSeeder::class);
        $product = SoftwareProduct::where('is_active', false)->firstOrFail();
        $product->forceFill(['slug' => 'pro-erp', 'is_active' => true])->save();

        $this->get('/services/pro')
            ->assertSee($product->localized('name'))
            ->assertDontSee(__('software.choose.pro_soon_title'));
        $this->get('/services')->assertDontSee(route('website-services.show', 'pro-erp'));
    }

    public function test_sitemap_lists_the_pro_page(): void
    {
        $this->get('/sitemaps/pages.xml')->assertOk()->assertSee(route('services.pro'));
    }
}

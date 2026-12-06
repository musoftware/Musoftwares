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

    public function test_pro_tab_lists_each_pro_system_and_pro_products(): void
    {
        $this->get('/services/pro')
            ->assertSee('href="'.route('services.pro.show', 'erp').'"', false)
            ->assertSee(__('pro_erp.headline'));

        $this->seed(SoftwareProductSeeder::class);
        $product = SoftwareProduct::where('is_active', false)->firstOrFail();
        $product->forceFill(['slug' => 'pro-erp', 'is_active' => true])->save();

        $this->get('/services/pro')->assertSee($product->localized('name'));
        $this->get('/services')->assertDontSee(route('website-services.show', 'pro-erp'));
    }

    public function test_each_pro_system_has_its_own_full_page(): void
    {
        $this->get('/services/pro/erp')->assertOk()
            ->assertSee('rel="canonical" href="'.route('services.pro.show', 'erp').'"', false)
            ->assertSee(__('pro_erp.page_title'), false)
            ->assertSee(__('pro_erp.trial_soon'))
            ->assertSee('"FAQPage"', false)
            ->assertSee('href="'.route('services.pro').'"', false);

        $this->get('/services/pro/nothing-here')->assertNotFound();
    }

    public function test_sitemap_lists_the_pro_page(): void
    {
        $this->get('/sitemaps/pages.xml')->assertOk()->assertSee(route('services.pro'))->assertSee(route('services.pro.show', 'erp'));
    }
}

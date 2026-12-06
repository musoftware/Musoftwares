<?php

namespace Modules\SoftwareStore\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SoftwareStore\Database\Seeders\SoftwareProductSeeder;
use Modules\SoftwareStore\Models\SoftwareOrder;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Modules\SoftwareStore\Services\SoftwareOrderService;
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

    public function test_the_live_demo_is_booked_with_a_deposit_paid_online_and_never_listed(): void
    {
        config(['services.kashier.merchant_id' => 'MID-1', 'services.kashier.secret_key' => 'secret', 'services.kashier.mode' => 'test']);

        $this->get('/services/pro/erp')->assertSee('action="'.route('software.orders.store', 'pro-erp-deposit').'"', false)->assertSee('10,000');
        $deposit = SoftwareProduct::where('slug', 'pro-erp-deposit')->firstOrFail();
        $this->assertFalse($deposit->is_active);
        $this->assertSame(10000.0, $deposit->salePrice());

        $this->post('/services/pro-erp-deposit/order', ['client_name' => 'Sara', 'client_email' => 'sara@example.com', 'client_whatsapp' => '+201000000000'])
            ->assertRedirect();
        $order = SoftwareOrder::where('software_product_id', $deposit->id)->firstOrFail();
        $this->assertSame(10000.0, (float) $order->amount);

        app(SoftwareOrderService::class)->markPaid($order, 'TX-1');
        $this->get(route('software.orders.success', $order->uuid))->assertOk();

        $this->get('/services/pro')->assertDontSee(route('website-services.show', 'pro-erp-deposit'));
        $this->get('/services/pro-erp-deposit')->assertNotFound();
        $this->get('/sitemaps/pages.xml')->assertDontSee('pro-erp-deposit');
    }

    public function test_sitemap_lists_the_pro_page(): void
    {
        $this->get('/sitemaps/pages.xml')->assertOk()->assertSee(route('services.pro'))->assertSee(route('services.pro.show', 'erp'));
    }
}

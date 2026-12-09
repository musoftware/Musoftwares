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
            ->assertSee(__('pro_erp.headline'))
            ->assertSee('href="'.route('services.pro.show', 'market').'"', false)
            ->assertSee(__('pro_market.headline'));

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

    public function test_pro_market_has_its_own_page_with_an_optional_link_to_pro_erp(): void
    {
        $this->get('/services/pro/market')->assertOk()
            ->assertSee('rel="canonical" href="'.route('services.pro.show', 'market').'"', false)
            ->assertSee(__('pro_market.page_title'), false)
            ->assertSee(__('pro_market.price'))
            ->assertSee('"FAQPage"', false)
            ->assertSee(__('pro_market.link.title'))
            ->assertSee('href="'.route('services.pro.show', 'erp').'"', false)
            ->assertSee(route('services.pro.docs', 'market'));

        $this->get('/services/pro/erp')->assertOk()->assertDontSee('id="link"', false);
    }

    public function test_pro_market_demo_is_booked_with_its_own_deposit(): void
    {
        config(['services.kashier.merchant_id' => 'MID-1', 'services.kashier.secret_key' => 'secret', 'services.kashier.mode' => 'test']);

        $this->get('/services/pro/market')->assertSee('action="'.route('software.orders.store', 'pro-market-deposit').'"', false)->assertSee('10,000');
        $deposit = SoftwareProduct::where('slug', 'pro-market-deposit')->firstOrFail();
        $this->assertFalse($deposit->is_active);
        $this->assertSame(10000.0, $deposit->salePrice());
        $this->assertSame(trans('pro_market.deposit_name', [], 'en'), $deposit->name_en);

        $this->post('/services/pro-market-deposit/order', ['client_name' => 'Sara', 'client_email' => 'sara@example.com', 'client_whatsapp' => '+201000000000'])
            ->assertRedirect();
        $order = SoftwareOrder::where('software_product_id', $deposit->id)->firstOrFail();
        $this->assertSame(10000.0, (float) $order->amount);

        $this->get('/services/pro-market-deposit')->assertNotFound();
        $this->get('/sitemaps/pages.xml')->assertDontSee('pro-market-deposit');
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
        $this->get('/sitemaps/pages.xml')->assertOk()->assertSee(route('services.pro'))->assertSee(route('services.pro.show', 'erp'))->assertSee(route('services.pro.show', 'market'));
    }

    public function test_pro_system_pages_render_coverflow_gallery_with_info_links_to_docs(): void
    {
        $erp = $this->gallerySection($this->get('/services/pro/erp?lang=ar')->assertOk()->getContent(), 'erp');
        $this->assertStringContainsString(asset('images/pro/erp/accounting.webp'), $erp);
        $this->assertStringContainsString('href="'.route('services.pro.docs.show', ['erp', 'accounting-and-finance']).'"', $erp);
        $this->assertStringContainsString('ri-information-line', $erp);

        $market = $this->gallerySection($this->get('/services/pro/market?lang=en')->assertOk()->getContent(), 'market');
        $this->assertStringContainsString(asset('images/pro/market/customer-app.webp'), $market);
        $this->assertStringContainsString('href="'.route('services.pro.docs.show', ['market', 'customer-app']).'"', $market);
    }

    public function test_pro_gallery_shows_only_modules_that_have_a_real_picture(): void
    {
        foreach (['erp' => 'pro_erp', 'market' => 'pro_market'] as $system => $lang) {
            $withPicture = collect(__($lang.'.modules'))->filter(fn (array $mod) => is_file(public_path("images/pro/{$system}/{$mod['slug']}.webp")));
            $section = $this->gallerySection($this->get("/services/pro/{$system}?lang=ar")->assertOk()->getContent(), $system);

            $this->assertSame($withPicture->count(), substr_count($section, 'data-slide="'));
            $this->assertSame($withPicture->count(), substr_count($section, 'data-tab="'));
            $this->assertSame($withPicture->count(), substr_count($section, 'data-dot="'));
            $this->assertStringNotContainsString('images/apple/erp-pro.jpg', $section);
        }

        $erp = $this->gallerySection($this->get('/services/pro/erp?lang=ar')->getContent(), 'erp');
        $this->assertStringNotContainsString(route('services.pro.docs.show', ['erp', 'pos']), $erp);
    }

    public function test_pro_gallery_is_hidden_when_no_module_has_a_picture(): void
    {
        $html = view('softwarestore::landing.pro-gallery', ['lang' => 'pro_erp', 'system' => 'no-such-system', 'hasDocs' => true])->render();

        $this->assertStringNotContainsString('data-pro-gallery', $html);
    }

    private function gallerySection(string $html, string $system): string
    {
        $start = strpos($html, 'data-pro-gallery="pro-gallery-'.$system.'"');
        $this->assertNotFalse($start, "The {$system} gallery is missing");

        return substr($html, $start, strpos($html, '</section>', $start) - $start);
    }
}

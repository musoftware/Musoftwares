<?php

namespace Modules\SoftwareStore\Tests\Feature;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SoftwareStore\Models\SoftwareOrder;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Modules\SoftwareStore\Services\RecoveryDiscount;
use Modules\SoftwareStore\Services\SoftwareOrderService;
use Modules\SoftwareStore\Services\StoreDiscount;
use Tests\TestCase;

class StoreDiscountTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0 Safari/537.36';

    private function cairo(string $at): CarbonImmutable
    {
        return CarbonImmutable::parse($at, 'Africa/Cairo');
    }

    private function system(): SoftwareProduct
    {
        return SoftwareProduct::create([
            'slug' => 'clinic-system', 'name_en' => 'Clinic System', 'name_ar' => 'نظام العيادة', 'price' => 5000, 'currency' => 'EGP', 'is_active' => true,
            'plans' => [['key' => 'source', 'name' => 'Source code', 'price' => 5000], ['key' => 'custom', 'name' => 'Custom', 'price' => 20000]],
        ]);
    }

    private function order(string $slug): SoftwareOrder
    {
        config(['services.kashier.merchant_id' => 'MID-1', 'services.kashier.secret_key' => 'secret', 'services.kashier.mode' => 'test']);
        $this->withHeader('User-Agent', self::BROWSER)
            ->post("/services/{$slug}/order", ['client_name' => 'Sara', 'client_email' => 'sara@example.com', 'client_whatsapp' => '+201000000000', 'plan_key' => 'source'])
            ->assertRedirect();

        return SoftwareOrder::latest('id')->firstOrFail();
    }

    public function test_eid_adds_its_extra_discount_on_top_of_the_base_until_its_last_day_ends(): void
    {
        $discount = app(StoreDiscount::class);
        $deal = $discount->today($this->cairo('2026-03-21 12:00'));

        $this->assertSame([90, 50, 95], [$deal['base'], $deal['extra'], $deal['percent']]);
        $this->assertSame(15000.0, $discount->discounted(300000, $this->cairo('2026-03-21 12:00')));
        $this->assertSame('eid_al_fitr', $deal['occasion']);
        $this->assertTrue($deal['ends_at']->equalTo($this->cairo('2026-03-23 00:00')));
    }

    public function test_yearly_and_rule_based_occasions_are_found(): void
    {
        $discount = app(StoreDiscount::class);

        $this->assertSame('uae_national_day', $discount->today($this->cairo('2026-12-03 09:00'))['occasion']);
        $this->assertSame('saudi_national_day', $discount->today($this->cairo('2027-09-23 09:00'))['occasion']);
        // the last Friday of November 2026 is the 27th; White Friday lasts four days
        $this->assertSame('white_friday', $discount->today($this->cairo('2026-11-30 22:00'))['occasion']);
    }

    public function test_each_month_has_the_same_fifteen_random_sale_days_for_everyone(): void
    {
        config(['store_discounts.occasions' => []]);
        $discount = app(StoreDiscount::class);
        $saleDays = fn () => collect(range(1, 31))->filter(fn (int $day) => $discount->today($this->cairo("2026-08-{$day} 10:00"))['occasion'] === 'random')->values()->all();

        $this->assertCount(15, $saleDays());
        $this->assertSame($saleDays(), $saleDays());
    }

    public function test_other_days_get_only_the_base_discount(): void
    {
        config(['store_discounts.occasions' => [], 'store_discounts.random_days_per_month' => 0]);
        $discount = app(StoreDiscount::class);

        $deal = $discount->today($this->cairo('2026-08-10 10:00'));

        $this->assertSame(['percent' => 90, 'base' => 90, 'extra' => 0, 'occasion' => null, 'ends_at' => null], $deal);
        $this->assertSame(30000.0, $discount->discounted(300000, $this->cairo('2026-08-10 10:00')));
        $this->assertSame(500.0, $discount->discounted(5000, $this->cairo('2026-08-10 10:00')));
    }

    public function test_the_page_shows_the_full_price_struck_and_the_order_charges_the_discounted_price(): void
    {
        $this->travelTo($this->cairo('2026-03-21 12:00'));
        $this->system();

        $this->withHeader('User-Agent', self::BROWSER)->get('/services/clinic-system?lang=en')
            ->assertOk()->assertSee('line-through', false)->assertSee('500')->assertSee('250')->assertSee('50% off')->assertSee('Eid al-Fitr')
            ->assertDontSee('90% off')->assertDontSee('5,000');
        $order = $this->order('clinic-system');

        $this->assertSame(250.0, (float) $order->amount);
    }

    public function test_a_plain_day_shows_the_price_with_no_struck_number_and_no_percent_and_no_decoration(): void
    {
        config(['store_discounts.occasions' => [], 'store_discounts.random_days_per_month' => 0]);
        $this->travelTo($this->cairo('2026-08-10 10:00'));
        $this->system();

        $this->withHeader('User-Agent', self::BROWSER)->get('/services/clinic-system?lang=en')
            ->assertOk()->assertDontSee('line-through', false)->assertDontSee('% off')->assertDontSee('cbx-scene', false)->assertSee('500');
        // the price charged is unchanged: the full price less the base discount
        $this->assertSame(250.0, round((float) app(StoreDiscount::class)->priceFor(SoftwareProduct::first(), 'source') / 2, 2));
    }

    public function test_the_plan_with_changes_is_never_discounted(): void
    {
        $this->travelTo($this->cairo('2026-03-21 12:00'));
        $product = $this->system();
        $discount = app(StoreDiscount::class);

        $this->assertSame(250.0, $discount->priceFor($product, 'source'));
        $this->assertSame(20000.0, $discount->priceFor($product, 'custom'));
        $this->assertFalse($discount->appliesTo($product, 'custom'));
    }

    public function test_each_occasion_has_its_own_decoration_and_only_on_that_day(): void
    {
        $this->system();
        foreach (['2026-02-18 12:00' => 'cbx-lantern', '2026-05-26 12:00' => 'cbx-sheep', '2026-10-06 12:00' => 'cbx-cannon'] as $day => $class) {
            $this->travelTo($this->cairo($day));
            $this->withHeader('User-Agent', self::BROWSER)->get('/services/clinic-system?lang=en')->assertOk()->assertSee($class, false);
        }
        // Eid al-Fitr has none of the three
        $this->travelTo($this->cairo('2026-03-21 12:00'));
        $this->withHeader('User-Agent', self::BROWSER)->get('/services/clinic-system?lang=en')->assertOk()->assertDontSee('cbx-scene', false);
    }

    public function test_programs_outside_the_code_systems_keep_their_price(): void
    {
        $this->travelTo($this->cairo('2026-03-21 12:00'));
        SoftwareProduct::create(['slug' => 'grid-reader', 'name_en' => 'Grid Reader', 'name_ar' => 'جريد', 'price' => 1000, 'currency' => 'EGP', 'is_active' => true]);

        $this->assertSame(1000.0, (float) $this->order('grid-reader')->amount);
    }

    public function test_the_pro_pages_show_the_discount_on_the_full_price(): void
    {
        $this->travelTo($this->cairo('2026-03-21 12:00'));

        $this->get('/services/pro/erp?lang=en')->assertOk()->assertSee('EGP 300,000')->assertSee('EGP 15,000')->assertSee('Eid al-Fitr');
    }

    public function test_the_reminder_discount_never_raises_an_order_already_cheaper(): void
    {
        $this->travelTo($this->cairo('2026-03-21 12:00'));
        $this->system();
        $order = $this->order('clinic-system');
        $order->forceFill(['reminder_sent_at' => now()])->save();
        \App\Models\AdminSettings::SetValue(RecoveryDiscount::SETTING, '10');

        app(RecoveryDiscount::class)->apply($order->fresh());

        $this->assertSame(250.0, (float) $order->fresh()->amount);
    }

    public function test_people_are_counted_as_views_and_bots_are_not(): void
    {
        $product = $this->system();

        $this->withHeader('User-Agent', self::BROWSER)->get('/services/clinic-system')->assertOk();
        $this->withHeader('User-Agent', 'Googlebot/2.1 (+http://www.google.com/bot.html)')->get('/services/clinic-system')->assertOk();

        $this->assertSame(1, (int) $product->fresh()->views_count);
    }

    public function test_paid_orders_show_as_sales_on_the_card_and_the_page(): void
    {
        $this->system();
        app(SoftwareOrderService::class)->markPaid($this->order('clinic-system'), 'TX-1');

        $this->get('/services?lang=en')->assertSee('Sales: 1');
        $this->withHeader('User-Agent', self::BROWSER)->get('/services/clinic-system?lang=en')->assertSee('Sales: 1');
    }
}

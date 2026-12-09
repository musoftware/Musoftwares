<?php

namespace Modules\Marketplace\Tests\Feature;

use App\Models\User;
use App\Models\Currency;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Marketplace\Models\Service;
use Modules\Marketplace\Models\ServiceCategory;
use Modules\Marketplace\Models\ServiceOrder;
use Modules\Marketplace\Models\ServicePackage;
use Modules\Marketplace\Models\MarketplaceEscrow;
use Modules\Marketplace\Enums\ServiceOrderStatus;
use Modules\Marketplace\Enums\EscrowStatus;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SellerPortalTest extends TestCase
{
    use RefreshDatabase;

    protected User $seller;
    protected User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        
        Role::firstOrCreate(['name' => 'seller']);

        $this->seller = User::factory()->create();
        $this->seller->assignRole('seller');

        $this->buyer = User::factory()->create();
        
        // Needed for some models
        Currency::firstOrCreate(['currency' => 'USD'], [
            'symbol' => '$',
            'string_format' => '$ %s'
        ]);
    }

    public function test_seller_can_access_dashboard_and_see_stats()
    {
        $category = ServiceCategory::create(['name' => 'Test', 'slug' => 'test']);
        $service = Service::create([
            'seller_id' => $this->seller->id,
            'category_id' => $category->id,
            'title' => 'Test Service',
            'description' => 'Test Description',
            'status' => 'active',
        ]);
        $package = ServicePackage::create([
            'service_id' => $service->id,
            'name' => 'Basic',
            'description' => 'Basic Description',
            'price' => 100,
            'delivery_days' => 1,
        ]);

        $order = ServiceOrder::create([
            'buyer_id' => $this->buyer->id,
            'seller_id' => $this->seller->id,
            'package_id' => $package->id,
            'amount' => 100,
            'currency_id' => 1,
            'commission_amount' => 10,
            'status' => ServiceOrderStatus::COMPLETED,
        ]);

        MarketplaceEscrow::create([
            'order_id' => $order->id,
            'amount' => 100,
            'currency_id' => 1,
            'business_amount' => 100,
            'exchange_rate' => 1.0,
            'exchange_rate_date' => now()->toDateString(),
            'status' => EscrowStatus::HELD,
        ]);

        $response = $this->actingAs($this->seller)
            ->get(route('seller.dashboard'));

        $response->assertStatus(200);
        
        // Let's assert Inertia response
        $response->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
            ->component('Marketplace/Seller/Dashboard')
            ->where('stats.total_sales', 100)
            ->where('stats.active_products', 1)
            ->where('stats.pending_payouts', 100)
            ->has('recent_orders', 1)
        );
    }

    public function test_any_signed_in_user_opens_the_dashboard_and_sees_only_their_own_orders()
    {
        $this->sellerOrder(ServiceOrderStatus::IN_PROGRESS);
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('seller.dashboard'))->assertOk()
            ->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
                ->component('Marketplace/Seller/Dashboard')
                ->where('stats.to_do', 0)
                ->has('recent_orders', 0));
        $this->get(route('seller.orders'))->assertOk()
            ->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page->has('orders.data', 0));
    }

    public function test_the_orders_tab_shows_each_order_as_a_simple_step_and_filters_the_work_to_do()
    {
        $working = $this->sellerOrder(ServiceOrderStatus::IN_PROGRESS);
        $this->sellerOrder(ServiceOrderStatus::COMPLETED);

        $this->actingAs($this->seller)->get(route('seller.orders'))->assertOk()
            ->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
                ->component('Marketplace/Seller/Orders')
                ->has('orders.data', 2));
        $this->get(route('seller.orders', ['show' => 'todo']))->assertOk()
            ->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
                ->has('orders.data', 1)
                ->where('orders.data.0.id', $working->id)
                ->where('orders.data.0.step', 'working')
                ->where('orders.data.0.needs_action', true)
                ->where('orders.data.0.url', route('marketplace.orders.show', $working->id)));
        $this->get(route('seller.dashboard'))->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page->where('stats.to_do', 1));
    }

    public function test_the_old_dashboard_sends_sellers_to_the_seller_dashboard_and_buyers_to_their_orders()
    {
        $this->sellerOrder(ServiceOrderStatus::IN_PROGRESS);

        $this->actingAs($this->seller)->get(route('marketplace.home'))->assertRedirect(route('seller.dashboard'));
        $this->actingAs($this->buyer)->get(route('marketplace.home'))->assertRedirect(route('marketplace.orders.index'));
        $this->get('/seller/payouts')->assertRedirect('/seller/withdraw');
    }

    private function sellerOrder(ServiceOrderStatus $status): ServiceOrder
    {
        $category = ServiceCategory::firstOrCreate(['slug' => 'test'], ['name' => 'Test']);
        $service = Service::create(['seller_id' => $this->seller->id, 'category_id' => $category->id, 'title' => 'Logo '.$status->value, 'description' => 'Logo work', 'status' => 'active']);
        $package = ServicePackage::create(['service_id' => $service->id, 'name' => 'Basic', 'description' => 'One logo', 'price' => 100, 'delivery_days' => 1]);

        return ServiceOrder::create([
            'buyer_id' => $this->buyer->id, 'seller_id' => $this->seller->id, 'package_id' => $package->id,
            'amount' => 100, 'currency_id' => 1, 'commission_amount' => 10, 'status' => $status,
        ]);
    }

    public function test_seller_can_access_products_page()
    {
        $response = $this->actingAs($this->seller)
            ->get(route('seller.products'));

        $response->assertStatus(200);
        $response->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
            ->component('Marketplace/Seller/Products')
            ->has('products.data', 0)
        );
    }

    public function test_the_withdraw_tab_shows_the_wallet_and_the_money_still_held()
    {
        $this->actingAs($this->seller)->get(route('seller.withdraw'))->assertOk()
            ->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
                ->component('Marketplace/Seller/Withdraw')
                ->has('wallet.earned_balance')
                ->has('payoutMethods', 0)
                ->has('withdrawals.data', 0)
                ->where('held', 0));
    }
}

<?php

namespace Modules\SoftwareStore\Tests\Feature;

use App\Models\Currency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Marketplace\Models\Service;
use Modules\Marketplace\Models\ServiceCategory;
use Modules\Marketplace\Models\ServicePackage;
use Tests\TestCase;

class ExtraServicesTest extends TestCase
{
    use RefreshDatabase;

    private Currency $currency;

    protected function setUp(): void
    {
        parent::setUp();
        $this->currency = Currency::firstOrCreate(['currency' => 'USD', 'symbol' => '$'], ['exchange_rate' => 1.0]);
    }

    private function service(string $title, string $category, string $status = 'active', array $prices = [100]): Service
    {
        $seller = User::factory()->create(['email_verified_at' => now(), 'onboarding_completed' => true]);
        $service = Service::create([
            'seller_id' => $seller->id, 'title' => $title, 'description' => $title.' done for you.', 'status' => $status,
            'category_id' => ServiceCategory::firstOrCreate(['slug' => $category], ['name' => ucfirst($category)])->id,
        ]);
        foreach ($prices as $price) {
            ServicePackage::create([
                'service_id' => $service->id, 'name' => 'Package '.$price, 'description' => 'Work', 'price' => $price,
                'currency_id' => $this->currency->id, 'delivery_days' => 3, 'revisions' => 1, 'features' => [],
            ]);
        }

        return $service;
    }

    public function test_the_extras_tab_lists_active_marketplace_services_by_category(): void
    {
        $logo = $this->service('Logo design', 'design', prices: [250, 80]);
        $this->service('Facebook ads', 'marketing');
        $this->service('Hidden draft', 'design', 'draft');

        $this->get('/services/extras?lang=en')->assertOk()
            ->assertSee('Extra services')
            ->assertSee('Logo design')->assertSee('Facebook ads')->assertDontSee('Hidden draft')
            ->assertSee('id="design"', false)->assertSee('id="marketing"', false)
            ->assertSee($logo->url, false)
            ->assertSee('$80')->assertDontSee('$250');
    }

    public function test_the_page_says_so_when_there_are_no_services(): void
    {
        $this->get('/services/extras?lang=en')->assertOk()->assertSee('No services are available right now.');
    }

    public function test_all_three_store_tabs_link_to_each_other(): void
    {
        foreach (['/services', '/services/pro', '/services/extras'] as $page) {
            $this->get($page.'?lang=en')->assertOk()
                ->assertSee(route('services.index'), false)->assertSee(route('services.pro'), false)->assertSee(route('services.extras'), false);
        }
    }
}

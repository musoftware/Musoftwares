<?php

namespace Modules\Marketplace\Tests\Feature;

use App\Models\Currency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Marketplace\Database\Seeders\HandsOnServices;
use Modules\Marketplace\Models\Service;
use Modules\Marketplace\Models\ServiceCategory;
use Tests\TestCase;

class HandsOnServicesCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_catalog_replaces_the_old_services_with_cheap_hands_on_ones(): void
    {
        $usd = Currency::firstOrCreate(['currency' => 'USD', 'symbol' => '$'], ['exchange_rate' => 1.0]);
        $owner = User::factory()->create();
        $old = Service::create([
            'seller_id' => $owner->id, 'title' => 'AI image bulk tool', 'description' => 'Old one.', 'status' => 'active',
            'category_id' => ServiceCategory::create(['name' => 'Automation', 'slug' => 'automation'])->id,
        ]);

        $this->assertSame(18, HandsOnServices::install($owner->id));
        $this->assertSame(0, HandsOnServices::install($owner->id));

        $this->assertSame('suspended', $old->fresh()->status);
        $services = Service::where('status', 'active')->with('packages')->get();
        $this->assertCount(18, $services);
        foreach ($services as $service) {
            $this->assertSame($owner->id, (int) $service->seller_id);
            $this->assertCount(3, $service->packages);
            $this->assertLessThanOrEqual(15, (float) $service->packages->min('price'));
            $this->assertTrue($service->packages->every(fn ($package) => (int) $package->currency_id === $usd->id));
            $this->assertNotEmpty($service->title_translations['ar']);
            $this->assertNotEmpty($service->description_translations['ar']);
        }
    }

    public function test_the_catalog_page_lists_the_new_services_under_arabic_category_names(): void
    {
        Currency::firstOrCreate(['currency' => 'USD', 'symbol' => '$'], ['exchange_rate' => 1.0]);
        ServiceCategory::create(['name' => 'Graphic Design', 'slug' => 'graphic-design']);
        HandsOnServices::install(User::factory()->create()->id);

        // 18 services, 15 a page: the catalog is read across its two pages
        $first = $this->get('/marketplace/catalog?lang=ar')->assertOk()->assertDontSee('category=graphic-design', false);
        $both = $first->getContent().$this->get('/marketplace/catalog?lang=ar&page=2')->assertOk()->getContent();
        foreach (['ربط بوابة دفع مصرية بموقعك', 'ربط WhatsApp Business API الرسمي وتوثيق حساب Meta', 'السيرفرات وإنقاذ المواقع', 'الربط البرمجي والأجهزة', 'إنقاذ الكود والأمان البرمجي'] as $text) {
            $this->assertStringContainsString(e($text), $both);
        }

        $this->get('/services/extras?lang=ar')->assertOk()
            ->assertSee('إنقاذ الكود والأمان البرمجي')
            ->assertSee('الربط البرمجي والأجهزة')
            ->assertSee('إنقاذ وتكملة مشروع متعمل بالذكاء الاصطناعي')
            ->assertSee('ربط WhatsApp Business API الرسمي وتوثيق حساب Meta');
    }

    public function test_uninstalling_takes_the_catalog_away(): void
    {
        Currency::firstOrCreate(['currency' => 'USD', 'symbol' => '$'], ['exchange_rate' => 1.0]);
        HandsOnServices::install(User::factory()->create()->id);

        HandsOnServices::uninstall();

        $this->assertSame(0, Service::count());
        $this->assertSame(18, Service::onlyTrashed()->count());
    }
}

<?php

namespace Modules\Marketplace\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Marketplace\Database\Seeders\HandsOnServices;
use Modules\Marketplace\Models\Service;
use Tests\TestCase;

class HandsOnServicePicturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_hands_on_service_has_a_picture_file(): void
    {
        foreach (HandsOnServices::SERVICES as $service) {
            $this->assertFileExists(public_path('uploads/marketplace-services/'.$service['slug'].'.webp'));
        }
    }

    public function test_the_migration_attaches_pictures_and_keeps_a_sellers_own_picture(): void
    {
        HandsOnServices::install(User::factory()->create()->id);
        Service::where('slug', 'clean-hacked-wordpress')->update(['gallery' => json_encode(['services/my-own.jpg'])]);

        $this->migration()->up();

        $this->assertStringEndsWith(
            '/uploads/marketplace-services/fix-website-down-or-error.webp',
            Service::where('slug', 'fix-website-down-or-error')->first()->cover_image,
        );
        $this->assertSame(['services/my-own.jpg'], Service::where('slug', 'clean-hacked-wordpress')->first()->gallery);
        $this->assertSame(0, Service::whereNull('gallery')->count());
    }

    private function migration(): object
    {
        return require base_path('Modules/Marketplace/Database/Migrations/2026_12_09_220000_add_hands_on_service_pictures.php');
    }
}

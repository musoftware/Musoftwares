<?php

namespace Modules\SoftwareStore\Tests\Feature;

use App\Services\IndexNowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Modules\SoftwareStore\Services\StoreSeo;
use Tests\TestCase;

class ServicesSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_pro_index_outputs_pro_collection_schema_and_breadcrumbs(): void
    {
        $html = $this->get('/services/pro?lang=en')->assertOk()->getContent();

        $this->assertStringContainsString('"@type":"CollectionPage"', $html);
        $this->assertStringContainsString('"url":"'.route('services.pro').'"', $html);
        $this->assertStringContainsString(route('services.pro.show', 'erp'), $html);
        $this->assertStringContainsString(route('services.pro.show', 'market'), $html);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $html);
        $this->assertStringContainsString('hreflang="ar" href="'.route('services.pro').'?lang=ar"', $html);
    }

    public function test_pro_system_pages_output_software_application_breadcrumb_and_faq_schemas(): void
    {
        foreach (['erp', 'market'] as $system) {
            $html = $this->get("/services/pro/{$system}?lang=ar")->assertOk()->getContent();

            $this->assertStringContainsString('"@type":"SoftwareApplication"', $html);
            $this->assertStringContainsString('"price":"300000.00"', $html);
            $this->assertStringContainsString('"priceCurrency":"EGP"', $html);
            $this->assertStringContainsString('"@type":"BreadcrumbList"', $html);
            $this->assertStringContainsString('"@type":"FAQPage"', $html);
            $this->assertStringContainsString('<meta name="robots" content="index,follow,max-image-preview:large">', $html);
            $this->assertStringContainsString('rel="canonical" href="'.route('services.pro.show', $system).'?lang=ar"', $html);
        }
    }

    public function test_pro_docs_index_and_chapter_output_structured_data_and_robots_meta(): void
    {
        $indexHtml = $this->get('/services/pro/erp/docs?lang=en')->assertOk()->getContent();
        $this->assertStringContainsString('"@type":"CollectionPage"', $indexHtml);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $indexHtml);
        $this->assertStringContainsString('<meta name="robots" content="index,follow,max-image-preview:large">', $indexHtml);

        $chapterHtml = $this->get('/services/pro/market/docs/overview?lang=ar')->assertOk()->getContent();
        $this->assertStringContainsString('"@type":"TechArticle"', $chapterHtml);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $chapterHtml);
        $this->assertStringContainsString('property="og:type" content="article"', $chapterHtml);
        $this->assertStringContainsString('<meta name="robots" content="index,follow,max-image-preview:large">', $chapterHtml);
    }

    public function test_phone_games_have_search_titles_and_android_game_schema(): void
    {
        $product = new SoftwareProduct([
            'slug' => 'rassa-app',
            'name_ar' => 'رُصّة',
            'name_en' => 'Rassa',
            'tagline_ar' => 'لعبة ترتيب المكعبات',
            'tagline_en' => 'Block board puzzle game',
            'price' => 4000,
            'currency' => 'EGP',
        ]);

        $seo = app(StoreSeo::class);
        app()->setLocale('ar');
        $this->assertStringContainsString('لعبة ترتيب المكعبات بدون إنترنت', $seo->title($product));

        $graph = $seo->productGraph($product);
        $this->assertSame('SoftwareApplication', $graph[0]['@type']);
        $this->assertSame('Android', $graph[0]['operatingSystem']);
        $this->assertSame('GameApplication', $graph[0]['applicationCategory']);
    }

    public function test_game_leaderboard_has_locale_canonical_hreflang_and_schema(): void
    {
        $arHtml = $this->get('/games/rassa/leaderboard?lang=ar')->assertOk()->getContent();
        $this->assertStringContainsString('rel="canonical" href="'.route('games.leaderboard', 'rassa').'?lang=ar"', $arHtml);
        $this->assertStringContainsString('hreflang="en" href="'.route('games.leaderboard', 'rassa').'"', $arHtml);
        $this->assertStringContainsString('"@type":"WebPage"', $arHtml);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $arHtml);
    }

    public function test_sitemap_and_indexnow_include_pro_docs_index_and_game_leaderboards(): void
    {
        $sitemap = $this->get('/sitemaps/pages.xml')->assertOk()->getContent();
        $this->assertStringContainsString('<loc>'.route('services.pro').'</loc>', $sitemap);
        $this->assertStringContainsString('<loc>'.route('services.pro.docs', 'erp').'</loc>', $sitemap);
        $this->assertStringContainsString('<loc>'.route('services.pro.docs', 'market').'</loc>', $sitemap);
        $this->assertStringContainsString('<loc>'.route('games.leaderboard', 'rassa').'</loc>', $sitemap);
        $this->assertStringContainsString('<loc>'.route('games.leaderboard', 'hafez').'</loc>', $sitemap);

        $pages = app(IndexNowService::class)->publicPages();
        $this->assertArrayHasKey(route('services.pro'), $pages);
        $this->assertArrayHasKey(route('services.pro.show', 'erp'), $pages);
        $this->assertArrayHasKey(route('services.pro.show', 'market'), $pages);
        $this->assertArrayHasKey(route('services.pro.docs', 'erp'), $pages);
        $this->assertArrayHasKey(route('services.pro.docs', 'market'), $pages);
        $this->assertArrayHasKey(route('services.tools.index'), $pages);
        $this->assertArrayHasKey(route('games.leaderboard', 'rassa'), $pages);
    }

    public function test_retired_locale_prefixes_and_legacy_public_paths_return_410_gone(): void
    {
        $this->get('/da/blog/recenzje-map-google-gdy-wybor-sie-myli')->assertStatus(410);
        $this->get('/it/blog/risolvere-problemi')->assertStatus(410);
        $this->get('/pl/blog/pws-mia-mikri-php')->assertStatus(410);
        $this->get('/ru/blog/sravnenie-metodov')->assertStatus(410);
        $this->get('/public/it/blog/risolvere-problemi')->assertStatus(301);
    }

    public function test_legacy_services_search_and_free_download_redirect_cleanly(): void
    {
        $this->get('/services?q=Mobile+Development')->assertRedirect(route('services.index'))->assertStatus(301);
        $this->get('/services?q=E-commerce&lang=ar')->assertRedirect(route('services.index').'?lang=ar')->assertStatus(301);
        $this->get('/free-download')->assertRedirect('/services')->assertStatus(301);
    }

    public function test_auth_pages_are_noindex_and_library_returns_ok(): void
    {
        $this->get('/register?redirect=services/foo')->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $this->get('/login')->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $this->get('/library')->assertOk();
    }
}

<?php

namespace Modules\SoftwareStore\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SoftwareStore\Services\ProDocs;
use Tests\TestCase;

class ProDocsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['pro_systems_docs.path' => base_path('tests/Fixtures/pro-docs')]);
    }

    public function test_contents_page_lists_every_chapter_in_order(): void
    {
        $this->get('/services/pro/erp/docs?lang=en')->assertOk()
            ->assertSeeInOrder(['Overview', 'First chapter summary.', 'Accounting'])
            ->assertSee('rel="canonical" href="'.route('services.pro.docs', 'erp').'"', false);
    }

    public function test_a_chapter_renders_markdown_safely_with_sections_and_next_link(): void
    {
        $this->get('/services/pro/erp/docs/overview?lang=ar')->assertOk()
            ->assertSee('<table>', false)
            ->assertSee('<h2 id="s-1">الوحدات</h2>', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee(route('services.pro.docs.show', ['erp', 'accounting']), false);
    }

    public function test_missing_chapter_system_or_docs_give_not_found(): void
    {
        $this->get('/services/pro/erp/docs/nothing')->assertNotFound();
        $this->get('/services/pro/nothing/docs')->assertNotFound();
        config(['pro_systems_docs.path' => base_path('tests/Fixtures/no-docs-here')]);
        $this->get('/services/pro/erp/docs')->assertNotFound();
        $this->get('/services/pro/erp')->assertOk()->assertDontSee(route('services.pro.docs', 'erp'));
    }

    public function test_system_page_and_sitemap_link_the_docs(): void
    {
        $this->get('/services/pro/erp')->assertSee(route('services.pro.docs', 'erp'));
        $this->get('/sitemaps/pages.xml')->assertSee(route('services.pro.docs.show', ['erp', 'accounting']));
    }

    public function test_every_pro_system_ships_matching_arabic_and_english_docs(): void
    {
        config(['pro_systems_docs.path' => resource_path('pro-docs')]);
        $docs = app(ProDocs::class);

        foreach (array_keys(config('pro_systems')) as $system) {
            $arabic = $docs->chapters($system, 'ar');
            $english = $docs->chapters($system, 'en');
            $this->assertNotEmpty($english, "{$system} has no docs");
            $this->assertSame(array_column($english, 'slug'), array_column($arabic, 'slug'), "{$system} chapters differ between ar and en");
            foreach (array_merge($arabic, $english) as $chapter) {
                $this->assertNotSame('', $chapter['title'], "{$system}/{$chapter['slug']} has no title");
                $this->assertNotSame('', $chapter['summary'], "{$system}/{$chapter['slug']} has no summary");
            }
        }
    }

    public function test_pro_market_docs_open_in_both_languages_and_are_in_the_sitemap(): void
    {
        config(['pro_systems_docs.path' => resource_path('pro-docs')]);

        $this->get('/services/pro/market/docs?lang=en')->assertOk()->assertSee('ProMarket Overview')->assertSee('The ProERP Link');
        $this->get('/services/pro/market/docs/proerp-link?lang=ar')->assertOk()->assertSee('الربط مع ProERP');
        $this->get('/services/pro/market/docs/proerp-link?lang=en')->assertOk()
            ->assertSee(route('services.pro.docs.show', ['market', 'reports-and-exports']), false);
        $this->get('/sitemaps/pages.xml')->assertSee(route('services.pro.docs.show', ['market', 'faq']));
    }
}

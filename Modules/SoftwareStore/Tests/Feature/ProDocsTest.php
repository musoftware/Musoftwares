<?php

namespace Modules\SoftwareStore\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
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
}

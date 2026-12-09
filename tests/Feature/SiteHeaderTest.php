<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class SiteHeaderTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = ['/', '/services', '/how-we-work', '/portfolio', '/library'];

    private const HEADER_LINKS = ['/#services', '/#work', '/#how', '/#contact', '/about/mahmoud-amin'];

    public function test_every_public_page_shows_the_same_simple_header(): void
    {
        foreach (self::PAGES as $page) {
            $html = $this->get($page.'?lang=ar')->assertOk()->getContent();

            $this->assertSame(1, substr_count($html, '<header'), $page.' must have one header');
            $this->assertStringContainsString('id="site-mobile-menu"', $html, $page);
            $this->assertStringContainsString('اللي أقدر أعمله', $html, $page);
            $this->assertStringContainsString('كلمني', $html, $page);
            foreach (self::HEADER_LINKS as $link) {
                $this->assertStringContainsString('href="'.$link.'"', $html, $page.' '.$link);
            }
            // the old mega menu and stores menu are gone
            $this->assertStringNotContainsString('id="mega-menu"', $html, $page);
            $this->assertStringNotContainsString('id="stores-menu"', $html, $page);
        }
    }

    public function test_main_links_point_to_the_new_pages_and_the_old_home_only_header_is_gone(): void
    {
        $html = $this->get('/?lang=en')->assertOk()->getContent();

        $this->assertStringContainsString('href="/services"', $html);
        $this->assertStringContainsString('href="/portfolio"', $html);
        $this->assertStringContainsString('href="/login"', $html);
        $this->assertStringNotContainsString('mobile-home-menu', $html);
        $this->assertStringNotContainsString('STUDIO', $html);
    }

    public function test_a_signed_in_user_still_sees_the_homepage_with_a_dashboard_link(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/?lang=en')->assertOk()->assertSee('href="/dashboard"', false);
    }

    public function test_the_footer_follows_the_language_of_the_page(): void
    {
        $arabic = $this->footerOf('/?lang=ar');
        $english = $this->footerOf('/?lang=en');

        $this->assertStringContainsString('الخصوصية', $arabic);
        $this->assertStringContainsString('جميع الحقوق محفوظة', $arabic);
        $this->assertStringNotContainsString('All rights reserved', $arabic);

        $this->assertStringContainsString('Privacy', $english);
        $this->assertStringContainsString('All rights reserved', $english);
        $this->assertStringNotContainsString('جميع الحقوق محفوظة', $english);
    }

    public function test_react_public_pages_get_the_same_menu_links_from_the_server(): void
    {
        $this->get('/estimator?lang=ar')->assertOk()->assertInertia(
            fn (AssertableInertia $page) => $page
                ->has('siteNav.main', 3)
                ->where('siteNav.main.0.url', '/portfolio')
                ->where('siteNav.mega.0.key', 'custom')
                ->where('siteNav.mega.0.links.0.url', '/ai')
                ->where('siteNav.intro.url', '/ai')
                ->has('siteNav.stores', 4)
                ->where('siteNav.stores.0.name', 'شغلانة')
                ->where('siteNav.stores.1.url', 'https://dokkana.musoftwares.com')
        );
    }

    public function test_the_main_message_says_what_we_do_and_the_first_step_is_the_ai_chat(): void
    {
        $html = $this->get('/?lang=ar')->assertOk()->getContent();

        $this->assertStringContainsString('بعملك البرنامج اللي شغلك محتاجه', $html);
        $this->assertStringContainsString('href="/ai"', $html);
        $this->assertLessThan(strpos($html, 'id="work"'), strpos($html, 'href="/ai"'));
    }

    private function footerOf(string $url): string
    {
        $html = $this->get($url)->assertOk()->getContent();
        $start = strpos($html, '<footer');
        $this->assertNotFalse($start, $url.' must have a footer');

        return substr($html, $start, strpos($html, '</footer>', $start) - $start);
    }
}

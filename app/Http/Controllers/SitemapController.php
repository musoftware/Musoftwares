<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;
use App\Models\WebsiteService;
use App\Services\PortfolioData;
use App\Support\LocaleUrl;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use Modules\DigitalProducts\Models\DigitalProduct;
use Modules\Marketplace\Models\Service as MarketplaceService;
use Modules\Marketplace\Models\ServiceCategory as MarketplaceCategory;
use Modules\Marketplace\Models\ServiceLandingPage;
use Modules\Shop\Models\ShopProduct;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Modules\SoftwareStore\Services\FreeTools;

/**
 * /sitemap.xml is a sitemap index (as large marketplaces do) that points to small parts:
 * pages, marketplace, and the blog split by language (blog-ar-N, blog-en-N) in pages of BLOG_PAGE_SIZE articles.
 * Each part stays small and fast, so one slow or broken part never takes the whole sitemap down, and the
 * Arabic and English articles can be followed apart in Search Console.
 */
class SitemapController extends Controller
{
    public const BLOG_PAGE_SIZE = 1000;

    public const BLOG_LANGUAGES = ['ar', 'en'];

    public function index(): Response
    {
        $today = now()->startOfDay();
        $marketplaceUpdated = $this->latest(MarketplaceService::class);
        $parts = [
            ['name' => 'pages', 'lastmod' => $today],
            ['name' => 'pages-ar', 'lastmod' => $today],
            ['name' => 'marketplace', 'lastmod' => $marketplaceUpdated],
            ['name' => 'marketplace-ar', 'lastmod' => $marketplaceUpdated],
        ];

        foreach (self::BLOG_LANGUAGES as $language) {
            $parts = [...$parts, ...$this->blogParts($language)];
        }

        return response()->view('sitemap-index', ['parts' => $parts])->header('Content-Type', 'application/xml');
    }

    public function part(string $name): Response
    {
        if ($name === 'pages') {
            $urls = $this->pageUrls();
        } elseif ($name === 'pages-ar') {
            $urls = $this->arabicEntries($this->pageUrls());
        } elseif ($name === 'marketplace') {
            $urls = $this->marketplaceUrls();
        } elseif ($name === 'marketplace-ar') {
            $urls = $this->arabicEntries($this->marketplaceUrls());
        } elseif (preg_match('/^blog-(ar|en)-([1-9]\d*)$/', $name, $m)) {
            $urls = $this->blogUrls($m[1], (int) $m[2]);
            abort_if($urls === [], 404);
        } else {
            abort(404);
        }

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    /** Turns English page/marketplace entries into Arabic ?lang=ar <loc> entries with reciprocal hreflang alternates. */
    private function arabicEntries(array $entries): array
    {
        return array_map(fn (array $entry) => [
            ...$entry,
            'loc' => LocaleUrl::arabic($entry['loc']),
            'alternates' => $entry['alternates'] ?? LocaleUrl::alternates($entry['loc']),
        ], $entries);
    }

    /** Fixed pages, website services, store products and free tools. */
    private function pageUrls(): array
    {
        $urls = [];
        $today = now()->startOfDay();

        $staticRoutes = [
            'home' => '1.0',
            'marketplace.services.index' => '0.9',
            'services.index' => '0.9',
            'services.pro' => '0.8',
            'services.extras' => '0.8',
            'micro-services.index' => '0.8',
            'portfolio' => '0.8',
            'how-we-work' => '0.9',
            'download-app' => '0.6',
            'white-label' => '0.7',
            'about.mahmoud-amin' => '0.8',
            'company.about' => '0.7',
            'company.careers' => '0.7',
            'company.contact' => '0.7',
            'legal.privacy' => '0.5',
            'legal.terms' => '0.5',
            'legal.cookies' => '0.5',
            'estimator' => '0.8',
            'blog.index' => '0.8',
            'library.index' => '0.8',
        ];
        foreach ($staticRoutes as $route => $priority) {
            if (Route::has($route)) {
                $daily = in_array($route, ['home', 'marketplace.services.index'], true);
                $urls[] = $this->url(route($route), $today, $daily ? 'daily' : 'weekly', $priority);
            }
        }

        $proDocs = app(\Modules\SoftwareStore\Services\ProDocs::class);
        foreach (array_keys(config('pro_systems', [])) as $system) {
            $urls[] = $this->url(route('services.pro.show', $system), $today, 'weekly', '0.8');
            $chapters = $proDocs->chapters($system, 'ar');
            if ($chapters !== []) {
                $urls[] = $this->url(route('services.pro.docs', $system), $today, 'weekly', '0.7');
                foreach ($chapters as $chapter) {
                    $urls[] = $this->url(route('services.pro.docs.show', [$system, $chapter['slug']]), $today, 'monthly', '0.6');
                }
            }
        }

        if (Route::has('games.leaderboard')) {
            foreach (array_keys(config('game_scores.games', [])) as $game) {
                $urls[] = $this->url(route('games.leaderboard', $game), $today, 'daily', '0.6');
            }
        }

        // Each client project is a page of real work, the best proof a visitor can find in search.
        foreach (array_keys(PortfolioData::all()) as $slug) {
            $urls[] = $this->url(url('/portfolio/'.$slug), $today, 'monthly', '0.8');
        }

        if (class_exists(WebsiteService::class) && Route::has('website-services.show')) {
            foreach (WebsiteService::all() as $service) {
                if (! empty($service->slug)) {
                    $urls[] = $this->url(route('website-services.show', $service->slug), $service->updated_at, 'weekly', '0.9');
                }
            }
        }

        if (class_exists(SoftwareProduct::class)) {
            foreach (SoftwareProduct::where('is_active', true)->orderBy('sort_order')->get() as $product) {
                $urls[] = $this->url($product->purchaseUrl(), $product->updated_at, 'weekly', '0.9');
            }
        }

        if (Route::has('library.show')) {
            foreach (DigitalProduct::where('is_published', true)->get(['slug', 'updated_at']) as $book) {
                $urls[] = $this->url(route('library.show', $book->slug), $book->updated_at, 'weekly', '0.8');
            }
        }

        if (Route::has('services.tools.show')) {
            $urls[] = $this->url(route('services.tools.index'), $today, 'weekly', '0.9');

            foreach (FreeTools::slugs() as $slug) {
                $urls[] = $this->url(FreeTools::url($slug), $today, 'monthly', '0.8');
            }
        }

        return $urls;
    }

    /** Active marketplace services, category pages and seller landing pages. */
    private function marketplaceUrls(): array
    {
        $urls = [];

        if (class_exists(MarketplaceService::class) && Route::has('marketplace.services.show')) {
            foreach (MarketplaceService::where('status', 'active')->latest()->get(['id', 'slug', 'updated_at']) as $service) {
                $loc = route('marketplace.services.show', ['id' => $service->id, 'slug' => $service->slug ?: 'service']);
                $urls[] = $this->url($loc, $service->updated_at, 'daily', '0.9');
            }
        }

        // category pages of their own, not the ?category= filter of the catalog
        if (class_exists(MarketplaceCategory::class) && Route::has('marketplace.categories.show')) {
            foreach (MarketplaceCategory::whereNotNull('slug')->get() as $category) {
                $urls[] = $this->url(route('marketplace.categories.show', ['slug' => $category->slug]), $category->updated_at, 'weekly', '0.8');
            }
        }

        if (class_exists(ServiceLandingPage::class) && Route::has('services.landing-page.show')) {
            foreach (ServiceLandingPage::where('is_active', true)->whereNull('parent_variant_id')->get() as $page) {
                if (! empty($page->slug)) {
                    $urls[] = $this->url(route('services.landing-page.show', ['slug' => $page->slug]), $page->updated_at, 'weekly', '0.9');
                }
            }
        }

        return $urls;
    }

    /** @return array<int, array{name: string, lastmod: Carbon}> one part per BLOG_PAGE_SIZE articles in this language */
    private function blogParts(string $language): array
    {
        $articles = $this->publishedArticles($language);
        $pages = (int) ceil((clone $articles)->count() / self::BLOG_PAGE_SIZE);
        $latest = $articles->max('updated_at');
        $lastmod = $latest ? Carbon::parse($latest) : now();

        return array_map(fn (int $page) => ['name' => "blog-{$language}-{$page}", 'lastmod' => $lastmod], $pages > 0 ? range(1, $pages) : []);
    }

    /** One page of published articles in one language, each linked to its versions in the other languages. */
    private function blogUrls(string $language, int $page): array
    {
        if (! Route::has('blog.show')) {
            return [];
        }

        // only the columns needed, never the article bodies
        $articles = $this->publishedArticles($language)
            ->orderBy('id')
            ->forPage($page, self::BLOG_PAGE_SIZE)
            ->get(['id', 'slug', 'language', 'group_id', 'updated_at']);

        $groupIds = $articles->pluck('group_id')->filter()->unique()->values();
        $groups = $groupIds->isEmpty() ? collect() : $this->publishedArticles()
            ->whereIn('group_id', $groupIds)
            ->get(['slug', 'language', 'group_id'])
            ->filter(fn (BlogArticle $a) => filled($a->language))
            ->groupBy('group_id');

        return $articles->map(function (BlogArticle $article) use ($groups) {
            $loc = route('blog.show', $article->slug);
            $languages = filled($article->group_id) && isset($groups[$article->group_id])
                ? $groups[$article->group_id]->mapWithKeys(fn (BlogArticle $a) => [$a->language => route('blog.show', $a->slug)])->all()
                : (filled($article->language) ? [$article->language => $loc] : []);

            return $this->url($loc, $article->updated_at, 'weekly', '0.8')
                + ['alternates' => $languages + ['x-default' => $languages['en'] ?? $loc]];
        })->all();
    }

    /** Published articles; strictly ar or en with valid slugs so broken or auto-translated URLs never pollute the sitemap. */
    private function publishedArticles(?string $language = null): Builder
    {
        return BlogArticle::published()
            ->whereNotNull('slug')->where('slug', '!=', '')
            ->where('slug', 'not like', '-%')
            ->when($language === 'ar', fn (Builder $q) => $q->where('language', 'ar'))
            ->when($language === 'en', fn (Builder $q) => $q->where('language', 'en'))
            ->when($language === null, fn (Builder $q) => $q->whereIn('language', self::BLOG_LANGUAGES));
    }

    private function latest(string $model): Carbon
    {
        $latest = class_exists($model) ? $model::max('updated_at') : null;

        return $latest ? Carbon::parse($latest) : now();
    }

    private function url(string $loc, $lastmod, string $changefreq, string $priority): array
    {
        return [
            'loc' => $loc,
            'lastmod' => ($lastmod ? Carbon::parse($lastmod) : now())->toAtomString(),
            'changefreq' => $changefreq,
            'priority' => $priority,
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;
use App\Models\CurrenciesExchange;
use App\Helpers\FinanceHelper;
use App\Support\BlogSeo;
use Inertia\Inertia;

class BlogController extends Controller
{
    /**
     * Display a listing of the blog articles publicly.
     */
    public function index()
    {
        $search = request('search');
        $locale = app()->getLocale();

        $articles = BlogArticle::with('service.seller')
            ->published()
            ->where('language', $locale)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderBy('published_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        $isAr = $locale === 'ar';

        return view('public.blog.index', [
            'articles' => $articles,
            'title' => $isAr ? 'المدونة | موسوفت' : 'Blog | Musoftware',
            'description' => $isAr
                ? 'مقالات عملية بالعربي عن اختيار برنامج الكاشير والمخزون، وتكلفة المواقع، والفاتورة الإلكترونية، وتسويق الأعمال في مصر.'
                : 'Practical guides on choosing POS and inventory software, website costs, the Egyptian e-receipt and business marketing.',
        ]);
    }

    /**
     * Display the specified blog article publicly.
     */
    public function show(string $slug)
    {
        $article = BlogArticle::with(['service.seller', 'service.packages.currency'])
            ->published()
            ->where('slug', $slug)
            ->first();

        $currentLocale = app()->getLocale();

        $arabicUrl = $this->arabicVersionForLockedVisitor($article);
        if ($arabicUrl) {
            return redirect($arabicUrl);
        }

        // Each language version has its own URL and is linked by hreflang, so an
        // existing article is always shown as is. Redirecting by the visitor's
        // language hid the Arabic articles from Google (it crawls in English).
        if ($article) {
            app()->setLocale($article->language === 'ar' ? 'ar' : 'en');
        } else {
            $translationArticle = BlogArticle::published()
                ->whereHas('translations', function ($q) use ($slug) {
                    $q->where('slug', $slug);
                })
                ->where('language', $currentLocale)
                ->first();

            if (! $translationArticle) {
                $translationArticle = BlogArticle::published()
                    ->whereHas('translations', function ($q) use ($slug) {
                        $q->where('slug', $slug);
                    })
                    ->first();
            }

            if ($translationArticle) {
                return redirect()->route('blog.show', $translationArticle->slug, 301);
            }

            return $this->removedArticle($slug);
        }

        if ($article->service) {
            $viewerCurrency = FinanceHelper::instance()->getViewerCurrency(request());
            $article->service->packages->transform(function ($package) use ($viewerCurrency) {
                if ($package->currency_id && $package->currency_id != $viewerCurrency->id) {
                    $package->price = CurrenciesExchange::RateToday(
                        $package->price,
                        $package->currency_id,
                        $viewerCurrency->id
                    );
                    $package->currency_id = $viewerCurrency->id;
                    $package->setRelation('currency', $viewerCurrency);
                }

                return $package;
            });
        }

        $imageUrl = $article->featured_image
            ? (str_starts_with($article->featured_image, 'http') ? $article->featured_image : asset('storage/'.$article->featured_image))
            : ($article->service?->cover_image ?: asset('images/default-meta.png'));

        $seo = app(BlogSeo::class);
        $isIndexable = in_array($article->language, ['ar', 'en'], true)
            && ! str_starts_with((string) $article->slug, '-');

        $response = response()->view('public.blog.show', [
            'article' => $article,
            'title' => ($article->meta_title ?: $article->title).' | Musoftware',
            'description' => $article->meta_description ?: $article->excerpt,
            'image' => $imageUrl,
            'canonical' => route('blog.show', $article->slug),
            'alternates' => $isIndexable ? $seo->alternates($article) : collect(),
            'articleJson' => $seo->toJson($seo->articleGraph($article, $imageUrl)),
            'readingMinutes' => $seo->readingMinutes($article),
            'robots' => $isIndexable ? null : 'noindex, nofollow',
        ]);

        if (! $isIndexable) {
            $response->header('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }

    /** The Arabic address of an English article, for visitors who can only see Arabic. */
    private function arabicVersionForLockedVisitor(?BlogArticle $article): ?string
    {
        if (! $article || $article->language === 'ar' || ! request()->attributes->getBoolean('locale_locked')) {
            return null;
        }

        return app(BlogSeo::class)->alternates($article)->get('ar');
    }

    /**
     * An article that was taken off the blog (the old auto-generated ones were unpublished or
     * soft-deleted when the blog was curated). Send visitors to the service it was about when that
     * service is still listed; otherwise answer 410 so search engines drop the address.
     */
    private function removedArticle(string $slug)
    {
        $old = BlogArticle::withTrashed()->with('service')->where('slug', $slug)->first();
        // drafts and scheduled articles were never public: keep them a plain 404
        abort_unless($old && $old->published_at && $old->published_at->isPast(), 404);

        $service = $old->service;
        if ($service && $service->status === 'active' && \Route::has('marketplace.services.show')) {
            return redirect()->route('marketplace.services.show', ['id' => $service->id, 'slug' => $service->slug ?: 'service'], 301);
        }

        abort(410);
    }
}


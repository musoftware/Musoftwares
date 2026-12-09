<?php

namespace Modules\SoftwareStore\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Helpers\FinanceHelper;
use Illuminate\Http\Request;
use Modules\SoftwareStore\Services\ExtraServices;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Modules\SoftwareStore\Services\ProDeposit;
use Modules\SoftwareStore\Services\ProDocs;
use Modules\SoftwareStore\Services\StoreSeo;

class SoftwareProductController extends Controller
{
    /** Old address of a program that was renamed. */
    private const RENAMED = ['amc-tasks' => 'marketing-suite'];

    /** The store's two tabs: each is its own page, so search engines can list both. */
    private const TIERS = [
        'simple' => ['systems', 'apps', 'programs', 'services'],
        'pro' => ['pro'],
    ];

    /** Simple: the cheap ready systems you can try first. */
    public function index(Request $request)
    {
        if ($request->has('q')) {
            return redirect(\App\Support\LocaleUrl::canonical(route('services.index')), 301);
        }

        return $this->tierPage('simple');
    }

    /** PRO: the large systems for companies, starting with the ERP. */
    public function pro(Request $request)
    {
        if ($request->has('q')) {
            return redirect(\App\Support\LocaleUrl::canonical(route('services.pro')), 301);
        }

        return $this->tierPage('pro');
    }

    /** Extra services: the marketplace services, grouped by category; each one is ordered on its own marketplace page. */
    public function extras(Request $request, ExtraServices $extras)
    {
        return view('softwarestore::extras', [
            'groups' => $extras->grouped(FinanceHelper::instance()->getViewerCurrency($request)),
        ]);
    }

    /** The full page of one PRO system from config/pro_systems.php. */
    public function proSystem(string $system)
    {
        $config = config('pro_systems.'.$system);
        abort_unless(is_array($config), 404);

        return view('softwarestore::pro-system', [
            'system' => $system, 'lang' => $config['lang'], 'deposit' => ProDeposit::product($system),
            'hasDocs' => app(ProDocs::class)->has($system, app()->getLocale()),
        ]);
    }

    private function tierPage(string $tier)
    {
        $products = SoftwareProduct::where('is_active', true)
            ->withSalesCount()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->filter(fn (SoftwareProduct $product) => in_array($product->group(), self::TIERS[$tier], true));

        $groups = collect(self::TIERS[$tier])
            ->mapWithKeys(fn (string $key) => [$key => $products->filter(fn (SoftwareProduct $product) => $product->group() === $key)])
            ->filter(fn ($items) => $items->isNotEmpty());

        return view('softwarestore::index', compact('products', 'groups', 'tier'));
    }

    /**
     * The admin's time-limited link: shows the page even when the program is hidden, and lets this
     * visitor order it until the link expires. An expired or edited link is refused.
     */
    public function shared(Request $request, string $slug)
    {
        abort_unless($request->hasValidSignature(), 410, __('software.share_expired'));

        $product = SoftwareProduct::where('slug', $slug)->firstOrFail();
        $product->rememberShare((int) $request->query('expires'));

        return view('softwarestore::show', ['product' => $product, 'latest' => $product->latestRelease(), 'shared' => true]);
    }

    /** The page as plain Markdown, for AI assistants. */
    public function markdown(string $slug, StoreSeo $seo)
    {
        $product = SoftwareProduct::where('is_active', true)->where('slug', $slug)->firstOrFail();

        return response($seo->markdown($product), 200, [
            'Content-Type' => 'text/markdown; charset=utf-8',
            'Link' => '<'.$product->purchaseUrl().'>; rel="canonical"',
        ]);
    }

    public function show(Request $request, string $slug)
    {
        if (isset(self::RENAMED[$slug])) {
            return redirect()->route('website-services.show', self::RENAMED[$slug], 301);
        }

        $product = SoftwareProduct::where('is_active', true)->where('slug', $slug)->first();

        // The older company-services page shares this URL pattern, so fall back to it.
        if (! $product) {
            return app(HomeController::class)->websiteServiceShow($slug);
        }

        $product->recordView($request->userAgent());
        $product->loadCount(SoftwareProduct::salesCount());

        return view('softwarestore::show', ['product' => $product, 'latest' => $product->latestRelease()]);
    }
}

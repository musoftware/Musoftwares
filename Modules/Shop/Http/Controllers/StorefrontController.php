<?php

namespace Modules\Shop\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Modules\Shop\Models\ShopCategory;
use Modules\Shop\Models\ShopProduct;
use Modules\Shop\Services\ProductFilters;
use Modules\Shop\Services\ShopSeo;
use Modules\Shop\Support\ShopUrls;

class StorefrontController extends Controller
{
    private const SORTS = [
        'featured' => [['sort_order', 'asc'], ['id', 'desc']],
        'newest' => [['id', 'desc']],
        'price_low' => [['price', 'asc'], ['id', 'desc']],
        'price_high' => [['price', 'desc'], ['id', 'desc']],
    ];

    public function __construct(private readonly ShopSeo $seo) {}

    public function home(): View
    {
        $categories = ShopCategory::visible()->withVisibleProducts()->get();
        $products = ShopProduct::visible()->orderBy('sort_order')->latest('id')->limit(12)->get();

        return view('shop::home', [
            'seo' => $this->homeSeo($categories, $products),
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    /** Every collection that has something to show, for a visitor who opens /store/collections itself. */
    public function collections(): View
    {
        $categories = ShopCategory::visible()->withVisibleProducts()->get();

        return view('shop::collections', [
            'seo' => $this->seo->page('الأقسام', $this->seo->shareImage($categories->first()?->image_path, config('shop.name')) + [
                'description' => $this->seo->homeDescription($categories),
                'canonical' => ShopUrls::to('collections'),
                'schemas' => [$this->seo->breadcrumbs([config('shop.name') => ShopUrls::to('home'), 'الأقسام' => ShopUrls::to('collections')])],
            ]),
            'categories' => $categories,
        ]);
    }

    public function collection(Request $request, ShopCategory $category): View
    {
        abort_unless($category->is_active, 404);

        $sort = $this->sortKey($request);
        $filters = new ProductFilters($request);
        $all = fn (): Builder => $category->products()->getQuery()->visible();
        $products = $this->paginate($filters->apply($all()), $sort);
        abort_if($products->isEmpty() && $products->currentPage() > 1, 404);

        return view('shop::collection', [
            'seo' => $this->collectionSeo($category, $products, $sort === 'featured' && $filters->count() === 0),
            'category' => $category,
            'products' => $products,
            'sort' => $sort,
            'filters' => $filters,
            'choices' => $filters->choices($all()),
        ]);
    }

    public function search(Request $request): View
    {
        $term = trim((string) $request->query('q'));
        $sort = $this->sortKey($request);
        $query = ShopProduct::visible()->where('name', 'like', '%'.addcslashes($term, '%_\\').'%');
        $products = $term === '' ? null : $this->paginate($query, $sort);

        return view('shop::search', [
            'seo' => $this->seo->privatePage('البحث'),
            'term' => $term,
            'products' => $products,
            'sort' => $sort,
        ]);
    }

    public function product(ShopProduct $product): View
    {
        abort_unless($product->is_active, 404);
        $product->load('category');

        return view('shop::product', [
            'seo' => $this->productSeo($product),
            'product' => $product,
            'related' => $this->related($product),
        ]);
    }

    private function sortKey(Request $request): string
    {
        $sort = (string) $request->query('sort');

        return array_key_exists($sort, self::SORTS) ? $sort : 'featured';
    }

    private function paginate(Builder $query, string $sort): LengthAwarePaginator
    {
        foreach (self::SORTS[$sort] as [$column, $direction]) {
            $query->orderBy($column, $direction);
        }

        return $query->paginate((int) config('shop.per_page'))->withQueryString();
    }

    private function homeSeo(Collection $categories, Collection $products): array
    {
        $first = $products->first();

        return $this->seo->page(config('shop.tagline'), $this->seo->shareImage($first?->images[0] ?? null, config('shop.name')) + [
            'title' => config('shop.name').' | '.config('shop.tagline'),
            'description' => $this->seo->homeDescription($categories),
            'canonical' => ShopUrls::to('home'),
            'schemas' => [$this->seo->onlineStore(), $this->seo->website(), $this->seo->itemList($products)],
        ]);
    }

    /** A sorted or filtered list, or an empty category, adds nothing to search results, so only the plain list is indexed. */
    private function collectionSeo(ShopCategory $category, LengthAwarePaginator $products, bool $plainList): array
    {
        $page = $products->currentPage();
        $canonical = $page > 1 ? $category->url().'?page='.$page : $category->url();
        $suffix = $page > 1 ? ' - صفحة '.$page : '';
        $robots = $plainList && $products->isNotEmpty() ? ShopSeo::INDEXABLE : 'noindex,follow';
        $imagePath = $category->image_path ?? $products->first()?->images[0] ?? null;
        $baseTitle = $category->seo_title ?: $category->name;
        $description = $category->seo_description
            ?: $this->seo->excerpt($category->description)
            ?: $category->name.' من '.config('shop.name').'. '.config('shop.announcement').'.';
        $prev = $plainList && $page > 1 ? ($page === 2 ? $category->url() : $category->url().'?page='.($page - 1)) : null;
        $next = $plainList && $products->hasMorePages() ? $category->url().'?page='.($page + 1) : null;

        return $this->seo->page($baseTitle.$suffix, $this->seo->shareImage($imagePath, $category->name) + [
            'description' => $description,
            'canonical' => $canonical,
            'prev' => $prev,
            'next' => $next,
            'robots' => $robots,
            'schemas' => [
                $this->seo->collection($category, $products->getCollection()),
                $this->seo->breadcrumbs([config('shop.name') => ShopUrls::to('home'), $category->name => $category->url()]),
            ],
        ]);
    }

    private function productSeo(ShopProduct $product): array
    {
        $trail = [config('shop.name') => ShopUrls::to('home')];
        if ($product->category?->is_active) {
            $trail[$product->category->name] = $product->category->url();
        }
        $trail[$product->name] = $product->url();

        return $this->seo->page($product->seo_title ?: $product->name, $this->seo->productCard($product) + $this->seo->shareImage($product->images[0] ?? null, $product->name) + [
            'description' => $product->seo_description ?: $this->seo->productDescription($product),
            'canonical' => $product->url(),
            'type' => 'product',
            'schemas' => [$this->seo->product($product), $this->seo->breadcrumbs($trail)],
        ]);
    }

    private function related(ShopProduct $product)
    {
        return ShopProduct::visible()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->latest('id')
            ->limit(4)
            ->get();
    }
}

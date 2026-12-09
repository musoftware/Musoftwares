<?php

namespace Modules\Shop\Tests\Feature;

use App\Services\IndexNowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Modules\Shop\Models\ShopCategory;
use Modules\Shop\Models\ShopOrder;
use Modules\Shop\Models\ShopProduct;
use Modules\Shop\Services\Cart;
use Modules\Shop\Services\ShopSeo;
use Tests\TestCase;

class ShopStorefrontTest extends TestCase
{
    use RefreshDatabase;

    private function category(array $overrides = []): ShopCategory
    {
        return ShopCategory::firstOrCreate(['slug' => 'shoes'], $overrides + ['name' => 'أحذية', 'is_active' => true]);
    }

    private function product(array $overrides = []): ShopProduct
    {
        return ShopProduct::create($overrides + [
            'category_id' => $this->category()->id,
            'name' => 'حذاء جلد',
            'slug' => 'حذاء-جلد',
            'description' => 'وصف الحذاء',
            'price' => 500,
            'compare_at_price' => 800,
            'images' => ['shop/products/a.jpg'],
            'sizes' => ['40', '41'],
            'colors' => [],
            'in_stock' => true,
            'is_active' => true,
        ]);
    }

    private function validCustomer(array $overrides = []): array
    {
        return $overrides + [
            'customer_name' => 'أحمد علي',
            'phone' => '01012345678',
            'governorate' => 'القاهرة',
            'address' => 'شارع النيل، عمارة 5',
        ];
    }

    public function test_the_product_page_is_full_html_with_search_data(): void
    {
        $product = $this->product();

        $response = $this->get($product->url())->assertOk();

        $response->assertSee('<h1 class="title">حذاء جلد</h1>', false);
        $response->assertSee('<link rel="canonical" href="'.$product->url().'">', false);
        $response->assertSee('"@type":"Product"', false);
        $response->assertSee('"priceCurrency":"EGP"', false);
        $response->assertSee('"@type":"BreadcrumbList"', false);
        $response->assertSee('index,follow', false);
        $response->assertDontSee('data-page=', false);
    }

    public function test_a_hidden_product_or_category_is_not_found(): void
    {
        $product = $this->product(['is_active' => false]);
        $hidden = ShopCategory::create(['name' => 'مخفي', 'slug' => 'hidden', 'is_active' => false]);

        $this->get($product->url())->assertNotFound();
        $this->get($hidden->url())->assertNotFound();
    }

    public function test_a_collection_lists_its_products_and_only_the_default_order_is_indexed(): void
    {
        $product = $this->product();
        $url = $product->category->url();

        $this->get($url)->assertOk()->assertSee('حذاء جلد')->assertSee('"@type":"ItemList"', false)->assertSee('content="index,follow', false);
        $this->get($url.'?sort=price_low')->assertOk()->assertSee('content="noindex,follow"', false)->assertSee('rel="canonical" href="'.$url.'"', false);
        $this->get($url.'?page=9')->assertNotFound();
    }

    public function test_the_cart_and_checkout_stay_out_of_search_results(): void
    {
        $this->get(route('shop.cart'))->assertOk()->assertSee('noindex,nofollow', false);
    }

    public function test_a_customer_must_choose_a_size_that_exists(): void
    {
        $product = $this->product();

        $this->post(route('shop.cart.add', $product->id), ['quantity' => 1])->assertSessionHasErrors('size');
        $this->post(route('shop.cart.add', $product->id), ['quantity' => 1, 'size' => '99'])->assertSessionHasErrors('size');
    }

    public function test_a_sold_out_product_can_not_be_added(): void
    {
        $product = $this->product(['in_stock' => false]);

        $this->post(route('shop.cart.add', $product->id), ['quantity' => 1, 'size' => '40'])->assertNotFound();
    }

    public function test_a_guest_can_place_a_cash_on_delivery_order_at_the_real_price(): void
    {
        $product = $this->product();

        $this->post(route('shop.cart.add', $product->id), ['quantity' => 2, 'size' => '41', 'price' => 1])
            ->assertRedirect(route('shop.cart'));
        $this->get(route('shop.checkout'))->assertOk()->assertSee('1,000');

        $response = $this->post(route('shop.checkout.store'), $this->validCustomer(['phone' => '٠١٠ ١٢٣٤ ٥٦٧٨']));

        $order = ShopOrder::with('items')->sole();
        $response->assertRedirect(route('shop.thanks', $order->uuid));
        $this->assertSame('01012345678', $order->phone);
        $this->assertSame('1000.00', $order->total);
        $this->assertSame('41', $order->items->sole()->size);
        $this->assertSame(2, $order->items->sole()->quantity);
        $this->get(route('shop.thanks', $order->uuid))->assertOk()->assertSee($order->number());
        $this->get(route('shop.checkout'))->assertRedirect(route('shop.cart'));
    }

    public function test_one_phone_cannot_flood_the_store_with_orders(): void
    {
        $product = $this->product();
        $order = fn () => $this->post(route('shop.cart.add', $product->id), ['quantity' => 1, 'size' => '40'])
            && $this->post(route('shop.checkout.store'), $this->validCustomer());

        $order();
        // the same order sent again in the same moment is not saved twice
        $this->post(route('shop.cart.add', $product->id), ['quantity' => 1, 'size' => '40']);
        $this->post(route('shop.checkout.store'), $this->validCustomer())->assertSessionHasErrors('phone');
        $this->assertSame(1, ShopOrder::count());

        // later orders pass, up to what a real customer makes in a day
        foreach ([1, 2] as $minutes) {
            $this->travel($minutes)->minutes();
            $order();
        }
        $this->assertSame(3, ShopOrder::count());
        $this->travel(5)->minutes();
        $this->post(route('shop.cart.add', $product->id), ['quantity' => 1, 'size' => '40']);
        $this->post(route('shop.checkout.store'), $this->validCustomer())->assertSessionHasErrors('phone');
        $this->assertSame(3, ShopOrder::count());
    }

    public function test_the_checkout_asks_for_the_captcha_when_the_site_has_its_keys(): void
    {
        config(['shop.orders.captcha' => true, 'services.recaptcha.site_key' => 'site-key', 'services.recaptcha.secret_key' => 'secret']);
        Http::fake(['www.google.com/recaptcha/*' => fn ($request) => Http::response(['success' => $request['response'] === 'solved'])]);
        $product = $this->product();
        $this->post(route('shop.cart.add', $product->id), ['quantity' => 1, 'size' => '40']);

        $this->get(route('shop.checkout'))->assertOk()->assertSee('data-sitekey="site-key"', false);
        $this->post(route('shop.checkout.store'), $this->validCustomer())->assertSessionHasErrors('g-recaptcha-response');
        $this->post(route('shop.checkout.store'), $this->validCustomer(['g-recaptcha-response' => 'wrong']))->assertSessionHasErrors('g-recaptcha-response');
        $this->assertSame(0, ShopOrder::count());

        $this->post(route('shop.checkout.store'), $this->validCustomer(['g-recaptcha-response' => 'solved']))->assertSessionHasNoErrors();
        $this->assertSame(1, ShopOrder::count());
    }

    public function test_a_collection_is_filtered_by_size_colour_and_price(): void
    {
        $category = $this->category();
        $this->product(['name' => 'حذاء أسود', 'slug' => 'black', 'price' => 400, 'sizes' => ['40', '41'], 'colors' => ['أسود']]);
        $this->product(['name' => 'حذاء بني', 'slug' => 'brown', 'price' => 900, 'sizes' => ['42'], 'colors' => ['بني']]);
        $this->product(['name' => 'حذاء غالي', 'slug' => 'dear', 'price' => 2500, 'sizes' => ['41', '42'], 'colors' => ['أسود', 'بني']]);
        $names = fn (array $query) => $this->get($category->url().'?'.http_build_query($query))->assertOk()->viewData('products')->pluck('name')->sort()->values()->all();

        // the choices offered are the list's own sizes, colours and the price ranges its prices reach
        $page = $this->get($category->url())->assertOk()->assertSee('index,follow', false);
        $this->assertSame(['40', '41', '42'], $page->viewData('choices')['sizes']);
        $this->assertSame(['250-500', '500-1000', '2000-'], array_column($page->viewData('choices')['prices'], 'key'));

        $this->assertSame(['حذاء أسود', 'حذاء غالي'], $names(['size' => ['41']]));
        // any of the chosen sizes, and the chosen colour too
        $this->assertSame(['حذاء بني', 'حذاء غالي'], $names(['size' => ['40', '42'], 'color' => ['بني']]));
        $this->assertSame(['حذاء بني'], $names(['price' => '500-1000']));
        $this->assertSame(['حذاء غالي'], $names(['price' => '2000-', 'color' => ['أسود']]));
        $this->assertSame([], $names(['size' => ['40'], 'price' => '2000-']));
        // a filtered list is not a page for search results
        $this->get($category->url().'?size[]=41')->assertSee('noindex,follow', false);
    }

    public function test_the_customer_changes_the_size_of_a_line_in_the_cart(): void
    {
        $product = $this->product();
        $this->post(route('shop.cart.add', $product->id), ['quantity' => 2, 'size' => '40']);
        $this->post(route('shop.cart.add', $product->id), ['quantity' => 1, 'size' => '41']);
        $key = app(Cart::class)->lines()->firstWhere('size', '40')['key'];
        $lines = fn () => app(Cart::class)->lines()->map(fn (array $line) => $line['size'].'x'.$line['quantity'])->all();

        $this->patch(route('shop.cart.options', $key), ['size' => '99'])->assertSessionHasErrors('size');
        $this->assertSame(['40x2', '41x1'], $lines());

        // the same size as another line: the two lines become one
        $this->patch(route('shop.cart.options', $key), ['size' => '41'])->assertRedirect(route('shop.cart'));
        $this->assertSame(['41x3'], $lines());
    }

    public function test_adding_from_the_product_page_keeps_the_customer_there_with_the_cart_open(): void
    {
        $product = $this->product();

        $this->from($product->url())->post(route('shop.cart.add', $product->id), ['quantity' => 1, 'size' => '40', 'panel' => 1])
            ->assertRedirect($product->url())->assertSessionHas('cart_open', true);
        $this->get($product->url())->assertOk()->assertSee('id="cart-panel"', false)->assertSee('data-open', false);
        // the cart page shows the cart itself, so it has no panel
        $this->get(route('shop.cart'))->assertOk()->assertDontSee('id="cart-panel"', false);
    }

    public function test_buy_now_goes_straight_to_checkout(): void
    {
        $product = $this->product();

        $this->post(route('shop.cart.add', $product->id), ['quantity' => 1, 'size' => '40', 'buy_now' => 1])
            ->assertRedirect(route('shop.checkout'));
    }

    public function test_a_wrong_phone_number_or_a_filled_trap_field_stops_the_order(): void
    {
        $product = $this->product();
        $this->post(route('shop.cart.add', $product->id), ['quantity' => 1, 'size' => '40']);

        $this->post(route('shop.checkout.store'), $this->validCustomer(['phone' => '12345']))->assertSessionHasErrors('phone');
        $this->post(route('shop.checkout.store'), $this->validCustomer(['website' => 'spam']))->assertSessionHasErrors('website');
        $this->assertSame(0, ShopOrder::count());
    }

    public function test_a_product_sold_out_after_adding_is_not_ordered(): void
    {
        $product = $this->product();
        $this->post(route('shop.cart.add', $product->id), ['quantity' => 1, 'size' => '40']);
        $product->update(['in_stock' => false]);

        $this->post(route('shop.checkout.store'), $this->validCustomer())->assertRedirect(route('shop.cart'));
        $this->assertSame(0, ShopOrder::count());
    }

    public function test_search_finds_products_and_treats_percent_as_plain_text(): void
    {
        $this->product();

        $this->get(route('shop.search', ['q' => 'جلد']))->assertOk()->assertSee('حذاء جلد')->assertSee('noindex,nofollow', false);
        $this->get(route('shop.search', ['q' => '%']))->assertOk()->assertDontSee('حذاء جلد');
    }

    public function test_the_header_keeps_extra_categories_in_a_more_menu(): void
    {
        foreach (range(1, 7) as $number) {
            $category = ShopCategory::create(['name' => 'قسم '.$number, 'slug' => 'section-'.$number]);
            $this->product(['category_id' => $category->id, 'name' => 'منتج '.$number, 'slug' => 'item-'.$number]);
        }

        $html = $this->get('/store')->assertOk()->getContent();
        preg_match('~<nav class="nav".*?</nav>~su', $html, $nav);

        $this->assertSame(5, substr_count((string) strstr($nav[0], '<details', true), '<a '));
        $this->assertSame(2, substr_count((string) strstr($nav[0], '<details'), '<a '));
    }

    public function test_the_store_has_its_own_sitemap_with_images_and_only_indexable_pages(): void
    {
        $visible = $this->product();
        $hidden = $this->product(['name' => 'مخفي', 'slug' => 'hidden-product', 'is_active' => false]);
        $empty = ShopCategory::create(['name' => 'فاضي', 'slug' => 'empty-section']);

        $this->get('/store/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('xmlns:image=', false)
            ->assertSee('<image:loc>'.$visible->mainImageUrl().'</image:loc>', false)
            ->assertSee(rawurlencode('حذاء-جلد'), false)
            ->assertSee($visible->category->url(), false)
            ->assertDontSee('hreflang', false)
            ->assertDontSee($hidden->slug, false)
            ->assertDontSee($empty->slug, false);
    }

    public function test_the_store_sitemap_is_isolated_from_the_software_sitemap_and_serves_on_dokkana_subdomain(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertDontSee(route('shop.sitemap'), false);
        $this->get('/sitemaps/store.xml')->assertRedirect('/store/sitemap.xml')->assertStatus(301);
        $this->get('/store')->assertOk()->assertSee('content="noindex,follow"', false);
        $this->get('http://dokkana.musoftwares.com/')->assertOk()->assertSee('content="'.ShopSeo::INDEXABLE.'"', false);
        $this->get('http://dokkana.musoftwares.com/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function test_a_shared_product_has_full_social_details(): void
    {
        $product = $this->product();

        $this->get($product->url())->assertOk()
            ->assertSee('<meta property="og:type" content="product">', false)
            ->assertSee('<meta property="og:image" content="'.$product->mainImageUrl().'">', false)
            ->assertSee('<meta property="og:image:alt" content="حذاء جلد">', false)
            ->assertSee('<meta property="product:price:amount" content="500.00">', false)
            ->assertSee('<meta property="product:price:currency" content="EGP">', false)
            ->assertSee('<meta property="product:availability" content="in stock">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('<meta name="twitter:site" content="@MusoftwareUno">', false)
            ->assertSee('<meta name="twitter:title"', false)
            ->assertSee('<meta name="twitter:label1" content="السعر">', false)
            ->assertSee('حذاء جلد بسعر 500', false);
    }

    public function test_a_shared_product_reports_the_real_size_of_its_image(): void
    {
        Storage::fake('public_uploads')->putFileAs('shop/products', UploadedFile::fake()->image('a.jpg', 800, 600), 'a.jpg');

        $this->get($this->product()->url())->assertOk()
            ->assertSee('<meta property="og:image:width" content="800">', false)
            ->assertSee('<meta property="og:image:height" content="600">', false)
            ->assertSee('<meta property="og:image:type" content="image/jpeg">', false);
    }

    public function test_product_data_is_complete_and_makes_no_false_brand_claim(): void
    {
        $product = $this->product();

        $this->get($product->url())->assertOk()
            ->assertDontSee('"brand"', false)
            ->assertSee('"@type":"OfferShippingDetails"', false)
            ->assertSee('"addressCountry":"EG"', false)
            ->assertSee('"seller"', false)
            ->assertSee('"size":"40، 41"', false);
    }

    public function test_the_page_of_all_collections_lists_only_the_ones_with_products(): void
    {
        $this->product();
        ShopCategory::create(['name' => 'قسم فاضي', 'slug' => 'empty', 'is_active' => true]);

        $this->get('/store/collections')->assertOk()
            ->assertSee($this->category()->url(), false)
            ->assertSee('أحذية')
            ->assertDontSee('قسم فاضي')
            ->assertSee('<link rel="canonical" href="'.route('shop.collections').'">', false);
    }

    public function test_the_store_home_has_a_share_image_and_store_data(): void
    {
        $product = $this->product();

        $this->get('/store')->assertOk()
            ->assertSee('<meta property="og:image" content="'.$product->mainImageUrl().'">', false)
            ->assertSee('"@type":"OnlineStore"', false)
            ->assertSee('"@type":"ItemList"', false)
            ->assertSee('<meta name="twitter:title"', false);
    }

    public function test_a_category_with_no_visible_products_is_hidden_from_search_and_the_menu(): void
    {
        $this->product();
        $empty = ShopCategory::create(['name' => 'فاضي', 'slug' => 'empty-section']);

        $this->get($empty->url())->assertOk()->assertSee('content="noindex,follow"', false);
        $this->get('/store')->assertOk()->assertDontSee($empty->url(), false);
    }

    public function test_dokkana_subdomain_uses_clean_root_urls_canonicals_robots_sitemap_and_rich_schema(): void
    {
        $category = $this->category([
            'seo_title' => 'أحذية رجالي مريحة في مصر',
            'seo_description' => 'تسوق أفضل الأحذية الرجالي الجلدية في مصر مع الدفع عند الاستلام والتوصيل السريع.',
        ]);
        $product = $this->product(['category_id' => $category->id]);

        $this->get('http://dokkana.musoftwares.com/')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="http://dokkana.musoftwares.com">', false)
            ->assertSee('http://dokkana.musoftwares.com/collections/shoes', false)
            ->assertDontSee('http://dokkana.musoftwares.com/store', false);

        $this->get('http://dokkana.musoftwares.com/collections/shoes')
            ->assertOk()
            ->assertSee('<title>أحذية رجالي مريحة في مصر | دكّانة</title>', false)
            ->assertSee('<link rel="canonical" href="http://dokkana.musoftwares.com/collections/shoes">', false);

        $this->get('http://dokkana.musoftwares.com/products/'.rawurlencode($product->slug))
            ->assertOk()
            ->assertSee('"hasMerchantReturnPolicy"', false)
            ->assertSee('"priceValidUntil"', false)
            ->assertSee('"deliveryTime"', false)
            ->assertSee('<link rel="canonical" href="http://dokkana.musoftwares.com/products/'.rawurlencode($product->slug).'">', false);

        $this->get('http://dokkana.musoftwares.com/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>http://dokkana.musoftwares.com</loc>', false)
            ->assertSee('<loc>http://dokkana.musoftwares.com/collections/shoes</loc>', false)
            ->assertDontSee('/store/', false);

        $this->get('http://dokkana.musoftwares.com/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /cart', false)
            ->assertSee('Disallow: /checkout', false)
            ->assertSee('Sitemap: http://dokkana.musoftwares.com/sitemap.xml', false);

        $key = app(IndexNowService::class)->key();
        $this->get("http://dokkana.musoftwares.com/{$key}.txt")
            ->assertOk()
            ->assertSee($key, false);
    }

    public function test_old_store_pages_move_to_the_subdomain_and_open_orders_still_work(): void
    {
        config(['shop.redirect_store' => true]);
        $product = $this->product();
        $slug = rawurlencode($product->slug);

        $this->get('/store')->assertStatus(301)->assertRedirect('https://dokkana.musoftwares.com/');
        $this->get('/store/products/'.$slug.'?color=red')
            ->assertStatus(301)
            ->assertRedirect('https://dokkana.musoftwares.com/products/'.$slug.'?color=red');
        $this->get('/store/sitemap.xml')->assertRedirect('https://dokkana.musoftwares.com/sitemap.xml');

        $this->post('/store/cart/'.$product->id, ['quantity' => 1, 'size' => '40'])->assertRedirect();
        $this->get('http://dokkana.musoftwares.com/products/'.$slug)->assertOk();
    }

    public function test_dokkana_serves_policy_pages_and_google_shopping_xml_feed(): void
    {
        $visible = $this->product(['compare_at_price' => 650, 'angazny_id' => 101]);
        $hidden = $this->product(['name' => 'مخفي', 'slug' => 'hidden-feed-item', 'is_active' => false]);
        $noPhoto = $this->product(['name' => 'بدون صورة', 'slug' => 'no-photo-item', 'images' => []]);

        $this->get('http://dokkana.musoftwares.com/return-policy')
            ->assertOk()
            ->assertSee('سياسة الاستبدال والاسترجاع')
            ->assertSee('14 يوماً')
            ->assertSee('<link rel="canonical" href="http://dokkana.musoftwares.com/return-policy">', false);

        $this->get('http://dokkana.musoftwares.com/shipping-policy')
            ->assertOk()
            ->assertSee('سياسة الشحن والتوصيل')
            ->assertSee('80')
            ->assertSee('<link rel="canonical" href="http://dokkana.musoftwares.com/shipping-policy">', false);

        $this->get('http://dokkana.musoftwares.com/products/'.rawurlencode($visible->slug))
            ->assertOk()
            ->assertSee('"merchantReturnLink":"http://dokkana.musoftwares.com/return-policy"', false);

        $this->get('http://dokkana.musoftwares.com/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>http://dokkana.musoftwares.com/return-policy</loc>', false)
            ->assertSee('<loc>http://dokkana.musoftwares.com/shipping-policy</loc>', false);

        $feed = $this->get('http://dokkana.musoftwares.com/google-shopping.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('xmlns:g="http://base.google.com/ns/1.0"', false)
            ->assertSee('<g:id>SHOP-'.$visible->id.'</g:id>', false)
            ->assertSee('<g:price>650.00 EGP</g:price>', false)
            ->assertSee('<g:sale_price>500.00 EGP</g:sale_price>', false)
            ->assertSee('<g:availability>in_stock</g:availability>', false)
            ->assertSee('<g:price>80.00 EGP</g:price>', false)
            ->assertDontSee('SHOP-'.$hidden->id, false)
            ->assertDontSee('SHOP-'.$noPhoto->id, false);

        $this->assertNotFalse(simplexml_load_string($feed->getContent()));
    }
}

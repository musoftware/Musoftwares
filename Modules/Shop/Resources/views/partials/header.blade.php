<p class="announce">{{ config('shop.announcement') }}</p>
<header class="head">
    <div class="wrap head-row">
        <details class="menu">
            <summary class="icon-link" aria-label="القائمة">@include('shop::partials.icon', ['name' => 'menu'])</summary>
            <nav class="menu-panel" aria-label="الأقسام">
                <a href="{{ \Modules\Shop\Support\ShopUrls::to('home') }}">الرئيسية</a>
                @foreach ($navCategories as $navCategory)
                    <a href="{{ $navCategory->url() }}">{{ $navCategory->name }}</a>
                @endforeach
            </nav>
        </details>
        <a class="logo" href="{{ \Modules\Shop\Support\ShopUrls::to('home') }}">{{ config('shop.name') }}</a>
        <nav class="nav" aria-label="الأقسام">
            @foreach ($navCategories->take(config('shop.nav_items')) as $navCategory)
                <a href="{{ $navCategory->url() }}">{{ $navCategory->name }}</a>
            @endforeach
            @if ($navCategories->count() > config('shop.nav_items'))
                <details class="more">
                    <summary>المزيد</summary>
                    <div class="more-panel">
                        @foreach ($navCategories->skip(config('shop.nav_items')) as $navCategory)
                            <a href="{{ $navCategory->url() }}">{{ $navCategory->name }}</a>
                        @endforeach
                    </div>
                </details>
            @endif
        </nav>
        <div class="head-icons">
            <a class="icon-link" href="{{ \Modules\Shop\Support\ShopUrls::to('search') }}" aria-label="بحث">@include('shop::partials.icon', ['name' => 'search'])</a>
            <a class="icon-link" href="{{ \Modules\Shop\Support\ShopUrls::to('cart') }}" data-cart-open aria-label="السلة، فيها {{ $cartCount }} قطعة">
                @include('shop::partials.icon', ['name' => 'bag'])
                @if ($cartCount > 0)
                    <span class="count" aria-hidden="true">{{ $cartCount }}</span>
                @endif
            </a>
        </div>
    </div>
</header>

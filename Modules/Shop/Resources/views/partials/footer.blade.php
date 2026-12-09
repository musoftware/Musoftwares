<footer class="foot">
    <div class="wrap">
        <strong>{{ config('shop.name') }}</strong>
        <p>{{ config('shop.announcement') }}</p>
        @if ($navCategories->isNotEmpty())
            <nav class="foot-links" aria-label="الأقسام">
                @foreach ($navCategories as $navCategory)
                    <a href="{{ $navCategory->url() }}">{{ $navCategory->name }}</a>
                @endforeach
            </nav>
        @endif
        <nav class="foot-links" aria-label="سياسات المتجر">
            <a href="{{ \Modules\Shop\Support\ShopUrls::to('return-policy') }}">سياسة الاستبدال والاسترجاع</a>
            <a href="{{ \Modules\Shop\Support\ShopUrls::to('shipping-policy') }}">سياسة الشحن والتوصيل</a>
        </nav>
        <small>&copy; {{ now('Africa/Cairo')->year }} {{ config('shop.name') }}</small>
    </div>
</footer>

@php
    $seo = app(\Modules\SoftwareStore\Services\StoreSeo::class);
    $graph = ($isPro ?? false) ? $seo->proIndexGraph($products) : $seo->indexGraph($products);
@endphp
@push('head')
    <meta name="robots" content="index,follow,max-image-preview:large">
    @foreach ($seo->alternates($pageUrl ?? route('services.index')) as $lang => $href)
        <link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}">
    @endforeach
    <script type="application/ld+json">{!! $seo->toJson($graph) !!}</script>
@endpush

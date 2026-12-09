@php
    $storeSeo = app(\Modules\SoftwareStore\Services\StoreSeo::class);
    $isPro = $tier === 'pro';
    $pageRoute = $isPro ? 'services.pro' : 'services.index';
@endphp
@extends('layouts.public', [
    'title' => $isPro ? __('software.choose.pro_page_title') : __('software.share_title'),
    'description' => $isPro ? __('software.choose.pro_meta_description') : $storeSeo->indexDescription($products),
    'image' => $storeSeo->indexImage(),
    'canonical' => \App\Support\LocaleUrl::canonical(route($pageRoute)),
])

@include('softwarestore::landing.seo-index', ['products' => $products, 'pageUrl' => route($pageRoute), 'isPro' => $isPro])

@section('content')
@include('softwarestore::landing.language')
<div class="w-full overflow-x-clip bg-[#fbfbfd] text-[#1d1d1f] pt-16 sm:pt-24 pb-24">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center mb-12">
        <h1 class="text-3xl sm:text-5xl font-bold tracking-tight">{{ __('software.title') }}</h1>
        <p class="mt-4 text-base text-[#1d1d1f]/60">{{ __('software.subtitle') }}</p>
    </div>

    {{-- Two ways in, each its own page: a cheap ready system you can try, or a PRO system for companies --}}
    <nav class="px-4 sm:px-6 mb-10 flex justify-center" aria-label="{{ __('software.choose.tabs_label') }}">
        <div class="grid grid-cols-2 w-full max-w-xl rounded-full bg-black/5 p-1.5">
            <a href="{{ route('services.index') }}" @if (! $isPro) aria-current="page" @endif
               class="flex min-h-12 py-2 flex-col items-center justify-center rounded-full px-3 text-center {{ $isPro ? 'text-[#1d1d1f]/70 hover:text-[#1d1d1f]' : 'bg-white text-[#1d1d1f] shadow-sm' }}">
                <span class="text-base sm:text-lg font-bold">{{ __('software.choose.simple_title') }}</span>
                <span class="text-xs sm:text-sm">{{ __('software.choose.simple_tag') }}</span>
            </a>
            <a href="{{ route('services.pro') }}" @if ($isPro) aria-current="page" @endif
               class="flex min-h-12 py-2 flex-col items-center justify-center rounded-full px-3 text-center {{ $isPro ? 'bg-[#1d1d1f] text-white shadow-sm' : 'text-[#1d1d1f]/70 hover:text-[#1d1d1f]' }}">
                <span class="text-base sm:text-lg font-bold">{{ __('software.choose.pro_title') }}</span>
                <span class="text-xs sm:text-sm">{{ __('software.choose.pro_price') }}</span>
            </a>
        </div>
    </nav>

    @unless ($isPro)
        <p class="max-w-2xl mx-auto px-4 sm:px-6 -mt-4 mb-10 text-center text-base text-[#1d1d1f]/70 leading-relaxed">{{ __('software.choose.simple_text') }}</p>
        <nav class="max-w-[1100px] mx-auto px-4 sm:px-6 mb-10 flex flex-wrap justify-center gap-x-8 gap-y-2 text-sm font-semibold" aria-label="{{ __('software.title') }}">
            @foreach ($groups as $key => $items)
                <a href="#{{ $key }}" class="text-[#0071e3] hover:underline">{{ __('software.groups.'.$key) }} ({{ $items->count() }})</a>
            @endforeach
            <a href="#tools" class="text-emerald-700 hover:underline">{{ __('free_tools.section.title') }} ({{ count(\Modules\SoftwareStore\Services\FreeTools::TOOLS) }})</a>
        </nav>
    @endunless

    @if ($isPro)
        <section id="pro" class="max-w-[1100px] mx-auto px-4 sm:px-6 scroll-mt-24">
            @include('softwarestore::landing.section-title', ['id' => 'pro', 'title' => __('software.groups.pro')])
            <p class="mt-2 mb-6 text-sm text-[#1d1d1f]/60">{{ __('software.group_hint.pro') }}</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach (config('pro_systems', []) as $system => $config)
                    <a href="{{ route('services.pro.show', $system) }}" class="rounded-[28px] bg-[#1d1d1f] text-white p-6 sm:p-8 flex flex-col gap-3 hover:bg-black transition-colors">
                        <span class="flex w-12 h-12 items-center justify-center rounded-2xl bg-white/10 text-2xl"><i class="{{ $config['icon'] }}" aria-hidden="true"></i></span>
                        <span class="text-2xl font-bold">{{ __($config['lang'].'.name') }}</span>
                        <span class="text-base font-semibold">{{ __($config['lang'].'.headline') }}</span>
                        <span class="text-sm text-white/70 leading-relaxed">{{ __($config['lang'].'.lead') }}</span>
                        <span class="mt-auto pt-2 flex flex-wrap items-center justify-between gap-3">
                            <span class="text-xl font-bold">@include('softwarestore::landing.deal', ['full' => (float) $config['price'], 'format' => fn ($amount) => __('software.deal.egp', ['amount' => number_format($amount)]), 'noteColor' => '#ffb4ab'])</span>
                            <span class="inline-flex min-h-11 items-center rounded-full bg-white px-5 text-sm font-semibold text-[#1d1d1f]">{{ __('software.details') }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @forelse ($groups as $key => $items)
        <section id="{{ $key === 'pro' ? 'pro-more' : $key }}" class="max-w-[1100px] mx-auto px-4 sm:px-6 {{ $loop->first && ! $isPro ? '' : 'mt-16' }} scroll-mt-24">
            @include('softwarestore::landing.section-title', ['id' => $key, 'title' => __('software.groups.'.$key)])
            <p class="mt-2 mb-6 text-sm text-[#1d1d1f]/60">{{ __('software.group_hint.'.$key) }}</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($items as $product)
                    <a href="{{ route('website-services.show', $product->slug) }}"
                       class="bg-white border border-black/5 rounded-[24px] shadow-sm hover:shadow-md transition-shadow p-6 flex flex-col gap-4">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->localized('name') }}"
                             class="w-20 h-20 object-contain" loading="lazy">
                        <div class="flex-1">
                            <h3 class="text-xl font-bold">{{ $product->localized('name') }}</h3>
                            <p class="mt-2 text-sm text-[#1d1d1f]/60">{{ $product->localized('tagline') }}</p>
                            <span class="mt-3 block">@include('softwarestore::landing.stats')</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-lg font-semibold">@if ($product->hasPlans())<span class="text-sm font-normal text-[#1d1d1f]/60">{{ __('software.from') }}</span> @endif @include('softwarestore::landing.deal', ['full' => (float) $product->startingPrice(), 'format' => fn ($amount) => $product->money($amount).' '.$product->saleCurrency(), 'applies' => app(\Modules\SoftwareStore\Services\StoreDiscount::class)->appliesTo($product)]) <span class="text-sm font-normal text-[#1d1d1f]/60">{{ $product->approxUsdLabel(app(\Modules\SoftwareStore\Services\StoreDiscount::class)->appliesTo($product) ? app(\Modules\SoftwareStore\Services\StoreDiscount::class)->discounted((float) $product->startingPrice()) : $product->startingPrice()) }} {{ $product->periodLabel() }}</span></span>
                            <span class="shrink-0 whitespace-nowrap text-sm font-semibold text-[#0071e3]">{{ __('software.details') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
            @if ($key === 'programs')
                {{-- White label: sell these programs under your own name --}}
                <a href="{{ route('white-label') }}" class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-[24px] bg-[#1d1d1f] text-white p-6 hover:bg-black transition-colors">
                    <span class="flex items-center gap-4 min-w-0">
                        <span class="flex w-11 h-11 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-xl"><i class="ri-price-tag-3-line" aria-hidden="true"></i></span>
                        <span class="min-w-0">
                            <span class="block font-bold">{{ __('white_label.banner_title') }}</span>
                            <span class="block text-sm text-white/70">{{ __('white_label.banner_text') }}</span>
                        </span>
                    </span>
                    <span class="inline-flex h-10 items-center rounded-full bg-white px-5 text-sm font-semibold text-[#1d1d1f]">{{ __('white_label.banner_action') }}</span>
                </a>
            @endif
        </section>
    @empty
        @unless ($isPro)
            <p class="text-center text-[#1d1d1f]/60">{{ __('software.empty') }}</p>
        @endunless
    @endforelse

    @unless ($isPro)
    <section id="tools" class="max-w-[1100px] mx-auto px-4 sm:px-6 mt-16 scroll-mt-24">
        @include('softwarestore::landing.section-title', ['id' => 'tools', 'title' => __('free_tools.section.title')])
        <p class="mt-2 text-sm text-[#1d1d1f]/60">{{ __('free_tools.section.hint') }}</p>
        @include('softwarestore::tools.grid')
    </section>
    @endunless
</div>
@endsection

@push('scripts')
<script>
    // a section title is its own link: tapping it puts the section in the address and copies the link to share
    (function () {
        document.querySelectorAll('[data-section-link]').forEach(function (link) {
            link.addEventListener('click', function () {
                var url = location.origin + location.pathname + location.search + '#' + link.dataset.sectionLink;
                var done = function () {
                    var note = document.getElementById('copied-' + link.dataset.sectionLink);
                    if (!note) return;
                    note.hidden = false;
                    setTimeout(function () { note.hidden = true; }, 2000);
                };
                if (navigator.clipboard) navigator.clipboard.writeText(url).then(done, function () {});
            });
        });
    })();
</script>
@endpush

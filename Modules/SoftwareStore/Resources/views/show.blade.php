@extends('layouts.public', [
    'title' => app(\Modules\SoftwareStore\Services\StoreSeo::class)->title($product),
    'description' => app(\Modules\SoftwareStore\Services\StoreSeo::class)->description($product),
    'canonical' => \App\Support\LocaleUrl::canonical($product->purchaseUrl()),
    'image' => app(\Modules\SoftwareStore\Services\StoreSeo::class)->ogImage($product),
])

@include('softwarestore::landing.seo')

@php
    $copy = $product->landingCopy();
    $colors = $product->themeColors();
    $gallery = $product->galleryUrlsFor();
    $inquiryLink = 'https://wa.me/'.app(\Modules\SoftwareStore\Services\SoftwareOrderService::class)->ownerWhatsappNumber($product)
        .'?text='.rawurlencode('Hello, I have a question about '.$product->name_en);
@endphp

@section('content')
@include('softwarestore::landing.language')
<div class="w-full overflow-x-clip bg-[#fafbfc] text-[#111827]"
     style="--sw-accent: {{ $colors['accent'] }}; --sw-ink: {{ $colors['ink'] }};">

    {{-- Hero: dark, one message, one action --}}
    <section class="bg-[var(--sw-ink)] text-white">
        <div class="max-w-[1100px] mx-auto px-4 sm:px-6 py-16 sm:py-24 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div class="space-y-6 min-w-0">
                <p class="text-sm font-semibold text-[var(--sw-accent)]">{{ $copy['kicker'] ?? $product->localized('tagline') }}</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight">{{ $copy['headline'] ?? $product->localized('name') }}</h1>
                <p class="text-lg text-white/70 leading-relaxed">{{ $copy['subheadline'] ?? $product->localized('tagline') }}</p>
                <div class="h-1 w-24 rounded bg-[var(--sw-accent)]"></div>
                @php($freeApk = $product->freeApk())
                <div class="flex flex-col sm:flex-row flex-wrap gap-3 pt-2">
                    @if ($freeApk)
                        <a href="{{ route('free-apk.download', $freeApk->slug) }}" rel="nofollow" download
                           class="h-12 px-6 inline-flex items-center justify-center gap-2.5 whitespace-nowrap rounded-xl bg-white text-[var(--sw-ink)] font-semibold hover:bg-white/90">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 15V3"/><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/></svg>
                            {{ __('software.download_apk') }}
                            <span class="rounded-md px-2 py-0.5 text-sm font-bold" style="background-color: #e6f7ec; color: #0a7a35;">{{ __('software.free') }}</span>
                        </a>
                    @endif
                    <a href="#order" class="h-12 px-6 inline-flex items-center justify-center whitespace-nowrap rounded-xl bg-[var(--sw-accent)] text-white font-semibold">
                        {{ __('software.buy') }}
                    </a>
                    @php($subscriptions = app(\Modules\AppBuilder\Services\SystemSubscriptions::class))
                    @if ($subscriptions->shownFor($product))
                        <a href="{{ route('system-subscriptions.show', $product->slug) }}" rel="nofollow"
                           class="h-12 px-6 inline-flex items-center justify-center whitespace-nowrap rounded-xl bg-white text-[var(--sw-ink)] font-semibold hover:bg-white/90">
                            {{ $subscriptions->trialDays() > 0
                                ? __('software.subscribe_system_trial', ['days' => $subscriptions->trialDays()])
                                : __('software.subscribe_system', ['price' => $product->money($subscriptions->monthlyPrice($product)).' '.$product->saleCurrency()]) }}
                        </a>
                    @endif
                    {{-- the build PC makes the trial copy, so the button hides while no worker is calling --}}
                    @if (app(\Modules\AppBuilder\Services\SystemTrials::class)->offers($product->slug) && app(\Modules\AppBuilder\Services\WorkerRoles::class)->anyAlive())
                        <a href="{{ route('system-trials.show', $product->slug) }}" rel="nofollow"
                           class="h-12 px-6 inline-flex items-center justify-center whitespace-nowrap rounded-xl bg-white text-[var(--sw-ink)] font-semibold hover:bg-white/90">
                            {{ __('software.try_system') }}
                        </a>
                    @endif
                    <a href="{{ $inquiryLink }}" target="_blank" rel="noopener noreferrer"
                       class="h-12 px-6 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-white/25 text-white font-semibold hover:bg-white/10">
                        {{ __('software.ask_whatsapp') }}
                    </a>
                </div>
                @include('softwarestore::landing.stats', ['tone' => 'dark'])
                @if ($freeApk)
                    <p class="text-sm text-white/60">{{ __('software.apk_details', ['size' => round($freeApk->apk_size / 1048576, 1), 'version' => $freeApk->version_name]) }}</p>
                @endif
            </div>
            <div class="min-w-0">
                @if ($gallery)
                    <img src="{{ $gallery[0] }}" alt="{{ $product->localized('name') }}" class="w-full rounded-2xl border border-white/10 shadow-2xl">
                @else
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-10 flex items-center justify-center">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->localized('name') }}" class="w-40 h-40 object-contain">
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Body: each program picks its own section order --}}
    @foreach ($product->sectionOrder() as $section)
        @includeIf('softwarestore::landing.sections.'.$section)
    @endforeach

    {{-- Share links, tracked with utm parameters --}}
    <div class="bg-white text-[#1d1d1f] px-4 sm:px-8 py-8 border-t border-black/5">
        <div class="max-w-[1100px] mx-auto">
            @include('layouts.share', ['shareUrl' => $product->purchaseUrl(), 'shareTitle' => $product->localized('name').': '.$product->localized('tagline'), 'shareCampaign' => $product->slug])
        </div>
    </div>

    {{-- Final call to action with the order form --}}
    @include('softwarestore::landing.order')
</div>
@endsection

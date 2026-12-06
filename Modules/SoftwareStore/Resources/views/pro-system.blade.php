@php
    $storeSeo = app(\Modules\SoftwareStore\Services\StoreSeo::class);
    $canonical = \App\Support\LocaleUrl::canonical(route('services.pro.show', $system));
@endphp
@extends('layouts.public', [
    'title' => __($lang.'.page_title'),
    'description' => __($lang.'.meta_description'),
    'image' => $storeSeo->indexImage(),
    'canonical' => $canonical,
])

@push('head')
    <meta name="robots" content="index,follow,max-image-preview:large">
    @foreach ($storeSeo->alternates(route('services.pro.show', $system)) as $hreflang => $href)
        <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $href }}">
    @endforeach
    <script type="application/ld+json">{!! $storeSeo->toJson($storeSeo->proSystemGraph($system, config('pro_systems.'.$system))) !!}</script>
@endpush

@section('content')
@include('softwarestore::landing.language')
<div class="w-full overflow-x-clip bg-[#fbfbfd] text-[#1d1d1f] pt-10 sm:pt-16 pb-24">
    <nav class="max-w-[1100px] mx-auto px-4 sm:px-6 mb-6 flex flex-wrap items-center gap-2 text-sm" aria-label="{{ __('software.home') }}">
        <a href="{{ route('services.index') }}" class="text-[#0071e3] hover:underline">{{ __('software.title') }}</a>
        <span class="text-[#1d1d1f]/40" aria-hidden="true">/</span>
        <a href="{{ route('services.pro') }}" class="text-[#0071e3] hover:underline">{{ __('software.groups.pro') }}</a>
        <span class="text-[#1d1d1f]/40" aria-hidden="true">/</span>
        <span class="text-[#1d1d1f]/60" aria-current="page">{{ __($lang.'.name') }}</span>
    </nav>
    @include('softwarestore::landing.pro-system', ['lang' => $lang, 'system' => $system, 'hasDocs' => $hasDocs])
</div>
@endsection

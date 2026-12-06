@php
    $storeSeo = app(\Modules\SoftwareStore\Services\StoreSeo::class);
    $name = __($lang.'.name');
@endphp
@extends('layouts.public', [
    'title' => __('software.docs.page_title', ['name' => $name]),
    'description' => __('software.docs.meta_description', ['name' => $name]),
    'image' => $storeSeo->indexImage(),
    'canonical' => \App\Support\LocaleUrl::canonical(route('services.pro.docs', $system)),
])

@push('head')
    <meta name="robots" content="index,follow,max-image-preview:large">
    @foreach ($storeSeo->alternates(route('services.pro.docs', $system)) as $hreflang => $href)
        <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $href }}">
    @endforeach
    <script type="application/ld+json">{!! $storeSeo->toJson($storeSeo->proDocsIndexGraph($system, $lang, $chapters)) !!}</script>
@endpush

@section('content')
@include('softwarestore::landing.language')
@component('softwarestore::pro-docs.shell', compact('system', 'lang', 'chapters'))
    <h1 class="text-3xl sm:text-5xl font-bold tracking-tight">{{ $name }}: {{ __('software.docs.title') }}</h1>
    <p class="mt-4 max-w-2xl text-base text-[#1d1d1f]/70 leading-relaxed">{{ __('software.docs.lead') }}</p>
    <ol class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach ($chapters as $chapter)
            <li>
                <a href="{{ route('services.pro.docs.show', [$system, $chapter['slug']]) }}" class="block h-full rounded-[24px] bg-white border border-black/5 shadow-sm hover:shadow-md transition-shadow p-5">
                    <span class="text-sm font-semibold text-[#0071e3]">{{ $loop->iteration }}</span>
                    <span class="mt-1 block text-lg font-bold">{{ $chapter['title'] }}</span>
                    <span class="mt-2 block text-sm text-[#1d1d1f]/60 leading-relaxed">{{ $chapter['summary'] }}</span>
                </a>
            </li>
        @endforeach
    </ol>
    <a href="{{ route('services.pro.show', $system) }}" class="mt-10 inline-flex min-h-12 items-center rounded-full bg-[#1d1d1f] px-6 text-base font-semibold text-white hover:bg-black">{{ __('software.docs.back') }}</a>
@endcomponent
@endsection

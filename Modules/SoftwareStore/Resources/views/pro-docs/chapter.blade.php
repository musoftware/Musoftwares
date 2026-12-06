@php
    $storeSeo = app(\Modules\SoftwareStore\Services\StoreSeo::class);
    $name = __($lang.'.name');
@endphp
@extends('layouts.public', [
    'title' => $page['title'].' | '.__('software.docs.page_title', ['name' => $name]),
    'description' => $page['summary'] ?: __('software.docs.meta_description', ['name' => $name]),
    'image' => $storeSeo->indexImage(),
    'ogType' => 'article',
    'canonical' => \App\Support\LocaleUrl::canonical(route('services.pro.docs.show', [$system, $slug])),
])

@push('head')
    <meta name="robots" content="index,follow,max-image-preview:large">
    @foreach ($storeSeo->alternates(route('services.pro.docs.show', [$system, $slug])) as $hreflang => $href)
        <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $href }}">
    @endforeach
    <script type="application/ld+json">{!! $storeSeo->toJson($storeSeo->proDocsChapterGraph($system, $lang, $slug, $page)) !!}</script>
@endpush

@section('content')
@include('softwarestore::landing.language')
@component('softwarestore::pro-docs.shell', compact('system', 'lang', 'chapters', 'slug'))
    <article>
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">{{ $page['title'] }}</h1>
        @if ($page['sections'] !== [])
            <nav class="mt-6 rounded-2xl bg-white border border-black/5 p-4 print:hidden" aria-label="{{ __('software.docs.in_chapter') }}">
                <p class="text-sm font-semibold text-[#1d1d1f]/60">{{ __('software.docs.in_chapter') }}</p>
                <ul class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1 text-sm">
                    @foreach ($page['sections'] as $section)
                        <li><a href="#{{ $section['id'] }}" class="text-[#0071e3] hover:underline">{{ $section['title'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif
        <div class="prose prose-slate max-w-none mt-8">{!! $page['html'] !!}</div>
    </article>

    <nav class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-4 print:hidden" aria-label="{{ __('software.docs.contents') }}">
        @if ($previous)
            <a href="{{ route('services.pro.docs.show', [$system, $previous['slug']]) }}" class="rounded-2xl bg-white border border-black/5 p-4 hover:shadow-md transition-shadow">
                <span class="block text-sm text-[#1d1d1f]/60">{{ __('software.docs.previous') }}</span>
                <span class="block font-semibold">{{ $previous['title'] }}</span>
            </a>
        @else
            <span></span>
        @endif
        @if ($next)
            <a href="{{ route('services.pro.docs.show', [$system, $next['slug']]) }}" class="rounded-2xl bg-white border border-black/5 p-4 hover:shadow-md transition-shadow">
                <span class="block text-sm text-[#1d1d1f]/60">{{ __('software.docs.next') }}</span>
                <span class="block font-semibold">{{ $next['title'] }}</span>
            </a>
        @endif
    </nav>
    <button type="button" onclick="window.print()" class="mt-6 inline-flex min-h-11 items-center rounded-full border border-black/15 px-5 text-sm font-semibold hover:bg-black/5 print:hidden">{{ __('software.docs.print') }}</button>
@endcomponent
@endsection

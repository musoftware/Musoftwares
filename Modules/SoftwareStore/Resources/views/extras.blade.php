@extends('layouts.public', [
    'title' => __('software.extras.page_title'),
    'description' => __('software.extras.meta_description'),
    'canonical' => \App\Support\LocaleUrl::canonical(route('services.extras')),
])

@section('content')
@include('softwarestore::landing.language')
<div class="w-full overflow-x-clip bg-[#fbfbfd] text-[#1d1d1f] pt-16 sm:pt-24 pb-24">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center mb-12">
        <h1 class="text-3xl sm:text-5xl font-bold tracking-tight">{{ __('software.title') }}</h1>
        <p class="mt-4 text-base text-[#1d1d1f]/60">{{ __('software.subtitle') }}</p>
    </div>

    @include('softwarestore::landing.tabs', ['current' => 'extras'])

    <p class="max-w-2xl mx-auto px-4 sm:px-6 -mt-4 mb-10 text-center text-base text-[#1d1d1f]/70 leading-relaxed">{{ __('software.extras.lead') }}</p>

    @if ($groups->count() > 1)
        <nav class="max-w-[1100px] mx-auto px-4 sm:px-6 mb-10 flex flex-wrap justify-center gap-x-8 gap-y-2 text-sm font-semibold" aria-label="{{ __('software.extras.tab_title') }}">
            @foreach ($groups as $slug => $group)
                <a href="#{{ $slug }}" class="text-[#0071e3] hover:underline">{{ $group['category'] }} ({{ $group['services']->count() }})</a>
            @endforeach
        </nav>
    @endif

    @forelse ($groups as $slug => $group)
        <section id="{{ $slug }}" class="max-w-[1100px] mx-auto px-4 sm:px-6 {{ $loop->first ? '' : 'mt-16' }} scroll-mt-24">
            @include('softwarestore::landing.section-title', ['id' => $slug, 'title' => $group['category']])
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($group['services'] as $service)
                    <a href="{{ $service['url'] }}" class="bg-white border border-black/5 rounded-[24px] shadow-sm hover:shadow-md transition-shadow overflow-hidden flex flex-col">
                        @if ($service['image'])
                            <img src="{{ $service['image'] }}" alt="" class="w-full aspect-[16/9] object-cover bg-black/5" loading="lazy">
                        @else
                            <span class="flex w-full aspect-[16/9] items-center justify-center bg-black/5 text-4xl text-[#1d1d1f]/30"><i class="ri-service-line" aria-hidden="true"></i></span>
                        @endif
                        <span class="p-6 flex flex-1 flex-col gap-3">
                            <span class="text-lg font-bold leading-snug">{{ $service['title'] }}</span>
                            @if ($service['tagline'])
                                <span class="text-sm text-[#1d1d1f]/60 leading-relaxed">{{ $service['tagline'] }}</span>
                            @endif
                            @if ($service['rating'])
                                <span class="inline-flex items-center gap-1 text-sm text-[#1d1d1f]/70">
                                    <i class="ri-star-fill text-amber-500" aria-hidden="true"></i>{{ __('software.extras.rating', ['rating' => $service['rating'], 'count' => $service['reviews']]) }}
                                </span>
                            @endif
                            <span class="mt-auto pt-2 flex items-center justify-between gap-3">
                                <span class="text-lg font-semibold" dir="auto" style="white-space: nowrap;">
                                    @if ($service['price'])<span class="text-sm font-normal text-[#1d1d1f]/60">{{ __('software.from') }}</span> {{ $service['price'] }}@endif
                                </span>
                                <span class="shrink-0 whitespace-nowrap text-sm font-semibold text-[#0071e3]">{{ __('software.details') }}</span>
                            </span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @empty
        <p class="text-center text-[#1d1d1f]/60">{{ __('software.extras.empty') }}</p>
    @endforelse

    <div class="max-w-[1100px] mx-auto px-4 sm:px-6 mt-16 flex justify-center">
        <a href="{{ route('marketplace.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-[#1d1d1f] px-6 text-sm font-semibold text-white hover:bg-black">
            <i class="ri-store-2-line" aria-hidden="true"></i>{{ __('software.extras.all') }}
        </a>
    </div>
</div>
@endsection

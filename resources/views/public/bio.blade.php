@extends('layouts.public')

@php
    $whatsapp = \App\Support\SiteNav::whatsAppChatUrl();

    $sections = [
        ['story', __('landing_bio.nav_story')],
        ['experience', __('landing_bio.nav_experience')],
        ['skills', __('landing_bio.nav_skills')],
        ['why', __('landing_bio.nav_why')],
    ];

    $sectionTitle = 'text-[26px] sm:text-[30px] font-bold tracking-tight';
    $prose = 'text-[16px] leading-[1.95] text-[#4a4a4f]';
    $primaryButton = 'calm-press inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg text-[15px] font-semibold hover:opacity-90';
    $tag = 'inline-flex items-center rounded-md border border-black/[0.09] bg-white px-2.5 py-1 text-[13px] text-[#4a4a4f]';
@endphp

@section('content')
<div class="w-full overflow-x-clip bg-white text-[#1d1d1f] antialiased">

    {{-- Jumps between the sections, so a long page stays walkable --}}
    <nav class="sticky top-16 z-30 border-b border-black/[0.06] bg-white/90 backdrop-blur-md" aria-label="{{ __('landing_bio.nav_story') }}">
        <div class="site-shell flex gap-6 overflow-x-auto px-4 py-2.5 text-[13px] sm:px-8">
            @foreach ($sections as [$sectionId, $sectionLabel])
                <a href="#{{ $sectionId }}" class="whitespace-nowrap text-[#6e6e73] transition-colors hover:text-[#0071e3]">{{ $sectionLabel }}</a>
            @endforeach
        </div>
    </nav>

    <header class="px-4 pt-16 pb-12 text-center sm:px-8">
        <img src="{{ asset('images/mahmoud-photo.jpg') }}"
             alt="{{ __('landing_bio.name') }}"
             width="112" height="112"
             fetchpriority="high"
             class="calm-rise mx-auto h-[112px] w-[112px] rounded-full border-4 border-white bg-[#f5f5f7] object-cover object-center ring-1 ring-black/[0.08] shadow-[0_6px_24px_rgba(0,0,0,0.13)]">

        <h1 class="calm-rise mt-6 text-[34px] font-bold tracking-tight sm:text-[40px]" style="--i: 1">
            {{ __('landing_bio.page_title_a') }} <span class="text-[#0071e3]">{{ __('landing_bio.page_title_b') }}</span>
        </h1>
        <p class="calm-rise mt-3 text-[16px] text-[#6e6e73]" style="--i: 2">{{ __('landing_bio.page_lead') }}</p>
    </header>

    <section id="story" class="scroll-mt-28 border-t border-black/[0.06] px-4 py-14 sm:px-8">
        <div class="site-shell max-w-[720px]">
            <h2 class="{{ $sectionTitle }}">{{ __('landing_bio.story_title') }}</h2>
            <div class="mt-6 space-y-5 {{ $prose }}">
                <p>{{ __('landing_bio.intro_1') }}</p>
                <p>{{ __('landing_bio.intro_2') }}</p>
                <p>{{ __('landing_bio.intro_3') }}</p>
                <p>{{ __('landing_bio.belief_body') }}</p>
            </div>
        </div>
    </section>

    <section id="experience" class="scroll-mt-28 border-t border-black/[0.06] px-4 py-14 sm:px-8">
        <div class="site-shell max-w-[760px]">
            <h2 class="{{ $sectionTitle }}">{{ __('landing_bio.experience_title') }}</h2>

            <ol class="mt-8">
                @foreach (__('landing_bio.roles') as $role)
                    <li class="apple-reveal relative flex gap-5 pb-9 last:pb-0" style="--i: {{ $loop->index }}">
                        @if (! $loop->last)
                            <span class="absolute bottom-0 top-4 start-[5px] w-px bg-black/10" aria-hidden="true"></span>
                        @endif
                        <span class="relative z-10 mt-1.5 h-[11px] w-[11px] shrink-0 rounded-full bg-[#0071e3] ring-4 ring-white" aria-hidden="true"></span>
                        <div class="min-w-0">
                            <p class="text-[12px] font-semibold uppercase tracking-wide text-[#0071e3]">{{ $role['year'] }}</p>
                            <h3 class="mt-1 text-[17px] font-bold">
                                {{ $role['title'] }}
                                <span class="font-normal text-[#6e6e73]">&middot; {{ $role['org'] }}</span>
                            </h3>
                            <p class="mt-0.5 text-[13px] text-[#86868b]">{{ $role['place'] }}</p>
                            <ul class="mt-3 space-y-2">
                                @foreach ($role['points'] as $point)
                                    <li class="flex gap-2.5 text-[15px] leading-[1.8] text-[#4a4a4f]">
                                        <span class="mt-[9px] h-[3px] w-[3px] shrink-0 rounded-full bg-[#c7c7cc]" aria-hidden="true"></span>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section id="skills" class="scroll-mt-28 border-t border-black/[0.06] px-4 py-14 sm:px-8">
        <div class="site-shell max-w-[760px]">
            <h2 class="{{ $sectionTitle }}">{{ __('landing_bio.skills_title') }}</h2>
            <p class="mt-3 text-[15px] text-[#6e6e73]">{{ __('landing_bio.skills_lead') }}</p>

            <div class="mt-8 space-y-6">
                @foreach (__('landing_bio.stacks') as $stack)
                    <div class="apple-reveal" style="--i: {{ $loop->index }}">
                        <p class="text-[12px] font-semibold uppercase tracking-wide text-[#86868b]">{{ $stack['label'] }}</p>
                        <ul class="mt-2.5 flex flex-wrap gap-2">
                            @foreach ($stack['items'] as $item)
                                <li class="{{ $tag }}">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="why" class="scroll-mt-28 border-t border-black/[0.06] px-4 py-14 sm:px-8">
        <div class="site-shell max-w-[760px]">
            <h2 class="{{ $sectionTitle }}">{{ __('landing_bio.why_title') }}</h2>

            <div class="mt-8 grid gap-7 sm:grid-cols-2">
                @foreach ([1, 2, 3, 4] as $reason)
                    <div class="apple-reveal" style="--i: {{ $loop->index }}">
                        <h3 class="text-[16px] font-bold">{{ __("landing_bio.why_{$reason}_title") }}</h3>
                        <p class="mt-2 text-[15px] leading-[1.8] text-[#6e6e73]">{{ __("landing_bio.why_{$reason}_body") }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-black/[0.06] px-4 py-16 text-center sm:px-8">
        <div class="site-shell max-w-[520px]">
            <h2 class="{{ $sectionTitle }}">{{ __('landing_bio.cta_title') }}</h2>
            <p class="mt-3 text-[16px] leading-[1.8] text-[#6e6e73]">{{ __('landing_bio.cta_body') }}</p>
            <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="/ai" style="background-color: #0071e3; color: #ffffff;" class="{{ $primaryButton }}">
                    <x-icon name="sparkles" class="w-5 h-5" />
                    {{ __('landing_bio.cta_ai') }}
                </a>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" style="background-color: #25D366; color: #ffffff;" class="{{ $primaryButton }}">
                    <x-icon name="message-circle" class="w-5 h-5" />
                    {{ __('landing_bio.cta_whatsapp') }}
                </a>
            </div>
        </div>
    </section>

</div>
@endsection

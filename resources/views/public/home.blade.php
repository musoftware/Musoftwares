@extends('layouts.public')

@php
    $isAr = app()->getLocale() === 'ar';
    $t = fn (string $ar, string $en) => $isAr ? $ar : $en;
    $whatsapp = \App\Support\SiteNav::whatsAppChatUrl();

    $primaryButton = 'inline-flex items-center justify-center px-7 py-3.5 rounded-lg text-[15px] font-semibold hover:bg-[#0077ed] transition-colors';
    $secondaryButton = 'inline-flex items-center justify-center px-7 py-3.5 rounded-lg border border-black/15 text-[15px] font-semibold text-[#1d1d1f] hover:bg-[#f5f5f7] transition-colors';
@endphp

@section('content')
<div class="w-full overflow-x-clip bg-white text-[#1d1d1f] antialiased">

    {{-- Identity --}}
    <section class="px-4 pt-24 sm:pt-32 pb-16 bg-white text-center">
        <div class="max-w-[480px] mx-auto">
            <img src="{{ asset('images/mahmoud-photo.jpg') }}"
                 alt="{{ $t('محمود أمين', 'Mahmoud Amin') }}"
                 width="120" height="120"
                 fetchpriority="high"
                 class="mx-auto w-[120px] h-[120px] rounded-full object-cover object-top border border-black/10 shadow-md">
            <h1 class="mt-5 text-[22px] font-bold text-[#1d1d1f]">{{ $t('محمود أمين', 'Mahmoud Amin') }}</h1>
            <p class="mt-1 text-[16px] text-[#515154]">{{ $t('مبرمج — السويس، مصر', 'Developer — Suez, Egypt') }}</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                <a href="/ai" style="background-color: #0071e3; color: #ffffff;" class="{{ $primaryButton }}">{{ $t('ناقش مشروعك مع الـ AI', 'Discuss your project with AI') }}</a>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="{{ $secondaryButton }}">{{ $t('كلمني على واتساب', 'Message me on WhatsApp') }}</a>
            </div>
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-6 text-[13px] text-[#86868b]">
                <span class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-[#0071e3] text-white text-[11px] font-bold shrink-0">1</span>
                    {{ $t('اتكلم مع الـ AI وجهّز تفاصيل مشروعك', 'Chat with AI and prepare your project details') }}
                </span>
                <span class="hidden sm:block text-[#d2d2d7]">→</span>
                <span class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-[#1d1d1f] text-white text-[11px] font-bold shrink-0">2</span>
                    {{ $t('إحنا نراجعها معاك ونبدأ', 'We review it with you and start') }}
                </span>
            </div>
        </div>
    </section>

    {{-- Work --}}
    @if (! empty($clientWork))
        <section id="work" class="px-4 sm:px-8 pb-20 bg-white">
            <div class="max-w-[1180px] mx-auto">
                <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($clientWork as $project)
                        <li>
                            <a href="/portfolio/{{ $project['slug'] }}" class="group block rounded-xl overflow-hidden border border-black/8 hover:shadow-lg transition-shadow">
                                <img src="{{ $project['img'] }}" alt="{{ $isAr ? $project['title_ar'] : $project['title_en'] }}" loading="lazy" class="w-full aspect-[16/10] object-cover object-top bg-[#f5f5f7]">
                                <p class="px-4 py-3 text-[15px] font-semibold group-hover:text-[#0071e3] transition-colors">{{ $isAr ? $project['title_ar'] : $project['title_en'] }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-8 text-center">
                    <a href="{{ route('portfolio') }}" class="text-[14px] font-semibold text-[#0071e3] hover:underline">{{ $t('شوف كل أعمالي', 'See all my work') }}</a>
                </p>
            </div>
        </section>
    @endif

</div>
@endsection

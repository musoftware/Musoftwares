@extends('layouts.public')

@php
    $isAr = app()->getLocale() === 'ar';
    $t = fn (string $ar, string $en) => $isAr ? $ar : $en;
    $whatsapp = \App\Support\SiteNav::whatsAppChatUrl();

    $card = 'rounded-xl border border-black/[0.07] bg-white p-6';
    $pill = 'inline-flex items-center rounded-full bg-[#eef5fe] px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-[#0071e3]';
    $primaryButton = 'calm-press inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg text-[15px] font-semibold hover:bg-[#0077ed]';
    $secondaryButton = 'calm-press inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-black/[0.12] bg-white text-[15px] font-semibold text-[#1d1d1f] hover:bg-[#f5f5f7]';
    $sectionTitle = 'text-[30px] sm:text-[38px] font-bold tracking-tight text-center';
    $sectionLead = 'mt-4 mx-auto max-w-[620px] text-center text-[16px] leading-[1.8] text-[#6e6e73]';


    $services = [
        ['database', 'أنظمة إدارة الأعمال', 'Business systems', 'حسابات ومخازن وفواتير ومرتبات. كل حركة بتتسجل، والتقارير بتطلع صح.', 'Accounting, stock, invoicing and payroll. Every move is recorded and the reports add up.'],
        ['globe', 'مواقع وتطبيقات ويب', 'Websites and web apps', 'مواقع شركات ومنصات شغالة، سريعة وظاهرة في جوجل وشغالة على الموبايل.', 'Company sites and working platforms: fast, visible in Google, and built for phones.'],
        ['smartphone', 'تطبيقات موبايل', 'Mobile apps', 'تطبيقات أندرويد وآيفون متوصلة بنظامك، بتشتغل حتى لو النت قطع.', 'Android and iPhone apps wired to your system, working even when the network drops.'],
        ['monitor', 'برامج كمبيوتر وكاشير', 'Desktop and POS software', 'برنامج كاشير وشاشة مخزن شغالين أوفلاين، ومتوصلين بالطابعة وقارئ الباركود.', 'POS and stock screens that run offline and talk to your printer and barcode scanner.'],
        ['shopping-cart', 'متاجر إلكترونية', 'Online stores', 'متجر بيستقبل أوردرات ودفع إلكتروني، ومربوط بالمخزن والشحن.', 'A store that takes orders and online payments, linked to stock and shipping.'],
        ['workflow', 'ربط وأتمتة', 'Integrations and automation', 'واتساب ورسائل SMS وبوابات دفع وفواتير إلكترونية، متربطة بنظامك.', 'WhatsApp, SMS, payment gateways and e-invoicing, wired into your system.'],
    ];

    $steps = [
        ['مجاني · ٣٠ دقيقة', 'Free · 30 min', 'ناقش فكرتك مع الـ AI', 'Discuss your idea with AI', 'تدخل على المساعد وتحكيله شغلك بيعمل إيه. هو بيسألك كل الأسئلة اللي محتاجها، وتبعتلي لينك المناقشة.', 'You tell the assistant what your business does. It asks every question we need, then you send me the link.'],
        ['يومين لـ ٣', '2-3 days', 'العرض والخطة', 'Proposal and plan', 'براجع المناقشة وأبعتلك عرض سعر فيه الخطوات والمدة والتكلفة، من غير مفاجآت.', 'I read the discussion and send you a proposal with the steps, the timeline and the cost. No surprises.'],
        ['مرحلة البناء', 'Build phase', 'بنبنيه وإنت شايف', 'We build it while you watch', 'بشتغل على دفعات، وكل أسبوع تشوف اللي خلص وتقول رأيك. مفيش صندوق مقفول.', 'I work in cycles. Every week you see what is done and give feedback. No black box.'],
        ['التسليم + ٣٠ يوم', 'Launch + 30 days', 'التسليم والدعم', 'Delivery and support', 'بركّبه وبسلّمه أونلاين، وبعدها ٣٠ يوم إصلاح أي مشكلة من غير فلوس زيادة.', 'I set it up and hand it over online, then 30 days of bug fixes at no extra cost.'],
    ];

    $facts = [
        ['layers-2', '+10 سنين', '10+ years', 'في البرمجة', 'Building software'],
        ['circle-check-big', '+25 مشروع', '25+ projects', 'سلّمتها لعملاء', 'Delivered to clients'],
        ['users', 'مفيش وسطاء', 'No middlemen', 'بتكلم المبرمج نفسه', 'You talk to the developer'],
        ['map-pin', 'السويس، مصر', 'Suez, Egypt', 'وشغل عن بُعد', 'And remote work'],
    ];
@endphp

@section('content')
<div class="w-full overflow-x-clip bg-[#fafafa] text-[#1d1d1f] antialiased">

    {{-- Who I am --}}
    <section class="relative px-4 sm:px-8 pt-20 sm:pt-24 pb-20 bg-white">
        <div class="relative max-w-[680px] mx-auto text-center">
            <img src="{{ asset('images/mahmoud-photo.jpg') }}"
                 alt="{{ $t('محمود أمين', 'Mahmoud Amin') }}"
                 width="140" height="140"
                 fetchpriority="high"
                 class="calm-rise mx-auto w-[140px] h-[140px] rounded-full object-cover object-center bg-[#f5f5f7] border-4 border-white ring-1 ring-black/[0.08] shadow-[0_6px_24px_rgba(0,0,0,0.13)]">

            <h1 class="calm-rise mt-7 text-[36px] sm:text-[44px] font-bold tracking-tight" style="--i: 1">
                {{ $t('محمود', 'Mahmoud') }} <span class="text-[#0071e3]">{{ $t('أمين', 'Amin') }}</span>
            </h1>
            <p class="calm-rise mt-2 text-[18px] text-[#6e6e73]" style="--i: 2">{{ $t('مبرمج أنظمة ومواقع', 'Software and web developer') }}</p>

            <p class="calm-rise mt-6 text-[19px] sm:text-[21px] leading-[1.6] font-medium" style="--i: 3">
                {{ $t('بعملك البرنامج اللي شغلك محتاجه، من غير ما تشغّل فريق كامل.', 'I build the software your business needs, without hiring a full team.') }}
            </p>
            <p class="calm-rise mt-4 text-[16px] leading-[1.8] text-[#6e6e73]" style="--i: 4">
                {{ $t('بشتغل مع أصحاب المحلات والشركات الصغيرة في مصر من أكتر من ١٠ سنين. تحكيلي شغلك بيعمل إيه، وأبنيلك النظام اللي يشيله.', 'I have worked with shop owners and small companies in Egypt for over 10 years. You tell me what your business does, I build the system that runs it.') }}
            </p>

            <div class="calm-rise mt-9 flex flex-col sm:flex-row gap-3 justify-center" style="--i: 5">
                <a href="/ai" style="background-color: #0071e3; color: #ffffff;" class="{{ $primaryButton }}">
                    <x-icon name="sparkles" class="w-5 h-5" />
                    {{ $t('ناقش مشروعك مع الـ AI', 'Discuss your project with AI') }}
                </a>
                <a href="#work" class="{{ $secondaryButton }}">{{ $t('شوف شغلي', 'See my work') }}</a>
            </div>
            <p class="calm-rise mt-5 text-[13px] text-[#86868b]" style="--i: 6">{{ $t('بـرد خلال ٢٤ ساعة', 'I usually reply within 24 hours') }}</p>
        </div>
    </section>

    {{-- What I build --}}
    <section id="services" class="px-4 sm:px-8 py-20 sm:py-24 border-t border-black/[0.06]">
        <div class="site-shell">
            <h2 class="{{ $sectionTitle }}">{{ $t('اللي أقدر', 'What I can') }} <span class="text-[#0071e3]">{{ $t('أعمله', 'build') }}</span></h2>
            <p class="{{ $sectionLead }}">
                {{ $t('كل حاجة بتشتغل على السيرفر والموبايل والكمبيوتر. بختار التقنية اللي تناسب شغلك، مش اللي تناسبني.', 'Everything that runs on a server, a phone or a desktop. I pick the technology that fits your business, not the one that suits me.') }}
            </p>

            <ul class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($services as [$iconName, $titleAr, $titleEn, $descAr, $descEn])
                    <li class="apple-reveal {{ $card }}" style="--i: {{ $loop->index }}">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-[#eef5fe]"><x-icon :name="$iconName" class="w-5 h-5 text-[#0071e3]" /></span>
                        <h3 class="mt-4 text-[17px] font-bold">{{ $t($titleAr, $titleEn) }}</h3>
                        <p class="mt-2 text-[14px] leading-[1.8] text-[#6e6e73]">{{ $t($descAr, $descEn) }}</p>
                    </li>
                @endforeach
            </ul>

            <p class="mt-10 text-center text-[15px] text-[#6e6e73]">
                <span class="font-bold text-[#1d1d1f]">{{ $t('مفيش وسطاء.', 'No middlemen.') }}</span>
                {{ $t('اللي بتكلمه هو اللي بيبرمج وبيسلّم وبيتابع بعد التسليم.', 'The person you talk to is the one who writes the code, delivers it and supports it.') }}
            </p>

        </div>
    </section>

    {{-- Ready-made programs --}}
    <section id="ready" class="px-4 sm:px-8 py-20 sm:py-24 bg-white border-t border-black/[0.06]">
        <div class="site-shell">
            <h2 class="{{ $sectionTitle }}">{{ $t('اللي جاهز', 'What is') }} <span class="text-[#0071e3]">{{ $t('بالفعل', 'ready built') }}</span></h2>
            <p class="{{ $sectionLead }}">
                {{ $t('أنظمة خلصانة وشغالة، تقدر تبدأ بيها النهارده. ولو محتاج تعديل يناسب شغلك، بعدّلهولك.', 'Finished systems that already work, so you can start today. If you need a change to fit your business, I make it.') }}
            </p>

            @if ($featuredProducts->isNotEmpty())
                <ul class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($featuredProducts as $product)
                        @php($screenshot = $product->galleryUrlsFor()[0] ?? null)
                        <li class="apple-reveal calm-lift overflow-hidden rounded-xl border border-black/[0.07] bg-[#fafafa]" style="--i: {{ $loop->index }}">
                            <a href="{{ route('website-services.show', $product->slug) }}" class="group block h-full rounded-xl">
                                @if ($screenshot)
                                    <img src="{{ $screenshot }}" alt="{{ $product->localized('name') }}" loading="lazy" class="w-full aspect-[16/10] object-cover object-top bg-[#f5f5f7]">
                                @elseif ($product->imageUrl())
                                    <span class="flex w-full aspect-[16/10] items-center justify-center bg-[#f5f5f7]">
                                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->localized('name') }}" loading="lazy" class="w-20 h-20 rounded-2xl object-contain">
                                    </span>
                                @endif
                                <div class="p-5">
                                    <h3 class="text-[16px] font-bold leading-snug group-hover:text-[#0071e3] transition-colors">{{ $product->localized('name') }}</h3>
                                    <p class="mt-2 text-[14px] leading-[1.75] text-[#6e6e73] line-clamp-2">{{ $product->localized('tagline') }}</p>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif

            <p class="mt-10 text-center">
                <a href="{{ route('services.index') }}" class="{{ $secondaryButton }}">{{ $t('شوف كل البرامج الجاهزة بالأسعار', 'See all ready-made programs and prices') }}</a>
            </p>
        </div>
    </section>

    {{-- Work I shipped --}}
    @if (! empty($clientWork))
        <section id="work" class="px-4 sm:px-8 py-20 sm:py-24 border-t border-black/[0.06]">
            <div class="site-shell">
                <h2 class="{{ $sectionTitle }}">{{ $t('شغل', 'Work') }} <span class="text-[#0071e3]">{{ $t('سلّمته', 'I shipped') }}</span></h2>
                <p class="{{ $sectionLead }}">{{ $t('مشاريع حقيقية شغالة دلوقتي. اضغط على أي واحد تشوف تفاصيله.', 'Real projects running today. Click any one to see the details.') }}</p>

                <ul class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($clientWork as $project)
                        @php($projectMetrics = $isAr ? ($project['metrics_ar'] ?? []) : ($project['metrics'] ?? []))
                        <li class="apple-reveal calm-lift flex flex-col overflow-hidden rounded-xl border border-black/[0.07] bg-white" style="--i: {{ $loop->index }}">
                            <a href="/portfolio/{{ $project['slug'] }}" class="group block rounded-xl">
                                <img src="{{ $project['img'] }}" alt="{{ $isAr ? $project['title_ar'] : $project['title_en'] }}" loading="lazy" class="w-full aspect-[16/10] object-cover object-top bg-[#f5f5f7]">
                                <div class="p-5">
                                    <h3 class="text-[16px] font-bold leading-snug group-hover:text-[#0071e3] transition-colors">{{ $isAr ? $project['title_ar'] : $project['title_en'] }}</h3>
                                    @if (! empty($projectMetrics))
                                        <p class="mt-2 text-[13px] font-semibold text-[#0071e3]">{{ collect($projectMetrics)->take(2)->implode(' · ') }}</p>
                                    @endif
                                    <p class="mt-2 text-[14px] leading-[1.75] text-[#6e6e73] line-clamp-3">{{ $isAr ? $project['desc_ar'] : $project['desc_en'] }}</p>
                                </div>
                            </a>
                            @if (! empty($project['live_url']))
                                <p class="mt-auto px-5 pb-5">
                                    <a href="{{ $project['live_url'] }}" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center gap-1 text-[13px] font-semibold text-[#6e6e73] hover:text-[#0071e3] transition-colors">{{ $t('شوفه شغال', 'See it live') }}<x-icon name="arrow-up-right" class="calm-nudge w-3.5 h-3.5" /></a>
                                </p>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <p class="mt-10 text-center">
                    <a href="{{ route('portfolio') }}" class="{{ $secondaryButton }}">{{ $t('شوف باقي الشغل', 'See more work') }}</a>
                </p>
            </div>
        </section>
    @endif

    {{-- How I work --}}
    <section id="how" class="px-4 sm:px-8 py-20 sm:py-24 border-t border-black/[0.06]">
        <div class="max-w-[760px] mx-auto">
            <h2 class="{{ $sectionTitle }}">{{ $t('إزاي', 'How') }} <span class="text-[#0071e3]">{{ $t('بشتغل', 'I work') }}</span></h2>
            <p class="{{ $sectionLead }}">{{ $t('من أول رسالة لحد ما البرنامج يشتغل عندك. كل خطوة تعرف هتاخد قد إيه.', 'From the first message until the software runs at your place. You know how long every step takes.') }}</p>

            <ol class="mt-12 space-y-0">
                @foreach ($steps as $i => [$tagAr, $tagEn, $titleAr, $titleEn, $descAr, $descEn])
                    <li class="apple-reveal relative flex gap-5 pb-10 last:pb-0" style="--i: {{ $i }}">
                        @if (! $loop->last)
                            <span class="absolute top-9 bottom-0 start-[17px] w-px bg-black/10" aria-hidden="true"></span>
                        @endif
                        <span class="relative z-10 shrink-0 inline-flex items-center justify-center w-9 h-9 rounded-full border border-[#0071e3]/25 bg-[#eef5fe] text-[15px] font-bold text-[#0071e3]">{{ $i + 1 }}</span>
                        <div class="pt-1">
                            <span class="{{ $pill }}">{{ $t($tagAr, $tagEn) }}</span>
                            <h3 class="mt-2.5 text-[18px] font-bold">{{ $t($titleAr, $titleEn) }}</h3>
                            <p class="mt-1.5 text-[15px] leading-[1.8] text-[#6e6e73]">{{ $t($descAr, $descEn) }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <p class="mt-4 text-center">
                <a href="/how-we-work" class="text-[14px] font-semibold text-[#0071e3] hover:underline">{{ $t('الأسعار والدعم بالتفصيل', 'Prices and support in detail') }}</a>
            </p>
        </div>
    </section>

    {{-- Facts --}}
    <section class="px-4 sm:px-8 pb-20 sm:pb-24">
        <ul class="site-shell grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($facts as [$iconName, $titleAr, $titleEn, $lineAr, $lineEn])
                <li class="apple-reveal {{ $card }} text-center" style="--i: {{ $loop->index }}">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#eef5fe]"><x-icon :name="$iconName" class="w-5 h-5 text-[#0071e3]" /></span>
                    <p class="mt-3 text-[17px] font-bold">{{ $t($titleAr, $titleEn) }}</p>
                    <p class="mt-0.5 text-[13px] text-[#86868b]">{{ $t($lineAr, $lineEn) }}</p>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Talk to me --}}
    <section id="contact" class="px-4 sm:px-8 py-20 sm:py-24 bg-white border-t border-black/[0.06]">
        <div class="max-w-[520px] mx-auto text-center">
            <h2 class="{{ $sectionTitle }}">{{ $t('تعالى', 'Let us') }} <span class="text-[#0071e3]">{{ $t('نتكلم', 'talk') }}</span></h2>
            <p class="{{ $sectionLead }}">{{ $t('عندك فكرة عايز تبنيها، أو نظام شغال وفيه مشكلة؟ ابدأ بالـ AI عشان تجهّز التفاصيل، أو كلمني على طول.', 'Got an idea to build, or a running system with a problem? Start with the AI to prepare the details, or message me directly.') }}</p>

            <div class="mt-10 space-y-3">
                <a href="/ai" style="background-color: #0071e3; color: #ffffff;" class="{{ $primaryButton }} w-full">
                    <x-icon name="sparkles" class="w-5 h-5" />
                    {{ $t('ابدأ بمناقشة الـ AI', 'Start with the AI chat') }}
                </a>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" style="background-color: #25D366; color: #ffffff;" class="calm-press inline-flex w-full items-center justify-center gap-2 px-6 py-3 rounded-lg text-[15px] font-semibold hover:opacity-90">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                    {{ $t('كلمني على واتساب', 'Message me on WhatsApp') }}
                </a>
                <a href="mailto:admin@musoftwares.com" class="{{ $secondaryButton }} w-full">admin@musoftwares.com</a>
            </div>

            <p class="mt-8 text-[14px] text-[#6e6e73]">
                {{ $t('عايز تعرف عني أكتر؟', 'Want to know more about me?') }}
                <a href="/about/mahmoud-amin" class="font-semibold text-[#0071e3] hover:underline">{{ $t('اقرا صفحتي', 'Read my page') }}</a>
            </p>
        </div>
    </section>

</div>
@endsection

{{-- 3D stacked coverflow gallery for a PRO system: category pill bar, center floating card with left/right peek cards,
     a circular "i" info popover linking directly to the matching documentation chapter, caption, pill dots, and lightbox. --}}
@php
    $gallerySlides = [];
    $modules = __($lang.'.modules');

    if (is_array($modules)) {
        foreach ($modules as $mod) {
            $slug = $mod['slug'] ?? null;
            $imagePath = $slug ? "images/pro/{$system}/{$slug}.webp" : null;
            // Only real screenshots are shown: a module without its picture gets no slide.
            if (! $imagePath || ! is_file(public_path($imagePath))) {
                continue;
            }
            $imageUrl = asset($imagePath);
            $docSlug = $mod['doc'] ?? null;
            $docUrl = ($hasDocs ?? false) && $docSlug
                ? route('services.pro.docs.show', [$system, $docSlug])
                : (($hasDocs ?? false) ? route('services.pro.docs', $system) : null);

            $gallerySlides[] = [
                'slug' => $slug,
                'title' => $mod['title'],
                'text' => $mod['text'],
                'image' => $imageUrl,
                'docUrl' => $docUrl,
            ];
        }
    }
    $galleryId = 'pro-gallery-'.$system;
@endphp

@if ($gallerySlides !== [])
@push('head')
<style>
    .pro-cf-stage { position: relative; height: 420px; perspective: 1200px; }
    .pro-cf-slide {
        position: absolute; top: 50%; left: 50%;
        width: min(750px, 78%); height: 400px;
        border-radius: 24px; overflow: visible;
        transform: translate(-50%, -50%) scale(0.76);
        opacity: 0; pointer-events: none; z-index: 1;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.45s ease;
    }
    .pro-cf-slide[data-pos="active"] {
        transform: translate(-50%, -50%) scale(1);
        opacity: 1; pointer-events: auto; z-index: 20;
    }
    .pro-cf-slide[data-pos="prev"] {
        transform: translate(calc(-50% - 38%), -50%) scale(0.84);
        opacity: 0.46; pointer-events: auto; z-index: 10; cursor: pointer;
    }
    .pro-cf-slide[data-pos="next"] {
        transform: translate(calc(-50% + 38%), -50%) scale(0.84);
        opacity: 0.46; pointer-events: auto; z-index: 10; cursor: pointer;
    }
    [dir="rtl"] .pro-cf-slide[data-pos="prev"] {
        transform: translate(calc(-50% + 38%), -50%) scale(0.84);
    }
    [dir="rtl"] .pro-cf-slide[data-pos="next"] {
        transform: translate(calc(-50% - 38%), -50%) scale(0.84);
    }
    .pro-cf-frame {
        width: 100%; height: 100%; border-radius: 24px; overflow: hidden;
        background: #f5f5f7; border: 1px solid rgba(0, 0, 0, 0.08);
        box-shadow: 0 24px 60px -20px rgba(0, 0, 0, 0.22);
    }
    .pro-cf-slide[data-pos="active"] .pro-cf-img { cursor: zoom-in; transition: transform 0.3s ease, filter 0.3s ease; }
    .pro-cf-slide[data-pos="active"] .pro-cf-frame:hover .pro-cf-img { transform: scale(1.015); filter: brightness(0.96); }
    /* Position and colours are written here with logical properties so the button sits at the top end corner
       and the note opens inward in both Arabic and English, whatever the built utility classes contain. */
    .pro-cf-info-wrap {
        position: absolute; top: 14px; inset-inline-end: 14px; z-index: 30;
        opacity: 0; pointer-events: none; transition: opacity 0.25s ease;
    }
    .pro-cf-info-btn {
        display: flex; width: 44px; height: 44px; align-items: center; justify-content: center; border-radius: 9999px;
        background: rgba(255, 255, 255, 0.95); color: #1d1d1f; border: 1px solid rgba(0, 0, 0, 0.1);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.12); transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }
    .pro-cf-info-btn:hover, .pro-cf-info-btn:focus-visible { background: #0071e3; color: #fff; transform: scale(1.05); }
    .pro-cf-info-btn:focus-visible { outline: 2px solid #0071e3; outline-offset: 2px; }
    .pro-cf-popover {
        position: absolute; top: 52px; inset-inline-end: 0; width: 18rem; max-width: calc(100vw - 48px);
        border-radius: 16px; padding: 16px; text-align: start;
        background: rgba(29, 29, 31, 0.96); color: #fff; border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    }
    .pro-cf-popover-text { color: rgba(255, 255, 255, 0.8); }
    .pro-cf-popover-link { color: #60a5fa; }
    @media (max-width: 639px) { .pro-cf-popover { display: none; } }
    .pro-cf-slide[data-pos="active"] .pro-cf-info-wrap { opacity: 1; pointer-events: auto; }
    .pro-cf-popover {
        opacity: 0; visibility: hidden; transform: translateY(6px);
        transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
    }
    .pro-cf-info-wrap:hover .pro-cf-popover,
    .pro-cf-info-wrap:focus-within .pro-cf-popover {
        opacity: 1; visibility: visible; transform: translateY(0);
    }
    .pro-cf-tabs { scrollbar-width: none; -ms-overflow-style: none; }
    .pro-cf-tabs::-webkit-scrollbar { display: none; }
    @media (max-width: 768px) {
        .pro-cf-stage { height: 270px; }
        .pro-cf-slide { width: 82%; height: 248px; border-radius: 20px; }
        .pro-cf-frame { border-radius: 20px; }
        .pro-cf-slide[data-pos="prev"] { transform: translate(calc(-50% - 26%), -50%) scale(0.84); }
        .pro-cf-slide[data-pos="next"] { transform: translate(calc(-50% + 26%), -50%) scale(0.84); }
        [dir="rtl"] .pro-cf-slide[data-pos="prev"] { transform: translate(calc(-50% + 26%), -50%) scale(0.84); }
        [dir="rtl"] .pro-cf-slide[data-pos="next"] { transform: translate(calc(-50% - 26%), -50%) scale(0.84); }
    }
</style>
@endpush

<section id="gallery" class="mt-16 scroll-mt-24" data-pro-gallery="{{ $galleryId }}">
    <div class="text-center max-w-2xl mx-auto">
        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ __('software.pro_gallery.title') }}</h2>
        <p class="mt-2 text-sm sm:text-base text-[#1d1d1f]/60 leading-relaxed">{{ __('software.pro_gallery.subtitle') }}</p>
    </div>

    {{-- Horizontally scrollable category pill bar --}}
    <div class="relative mt-6 max-w-full mx-auto flex items-center">
        <button type="button" data-tabs-prev aria-label="{{ __('software.pro_gallery.scroll_left') }}"
                class="hidden sm:flex shrink-0 w-9 h-9 items-center justify-center rounded-full bg-white border border-black/10 shadow-sm text-[#1d1d1f] hover:bg-[#f5f5f7] me-2 transition">
            <i class="ri-arrow-left-s-line text-lg rtl:rotate-180" aria-hidden="true"></i>
        </button>

        <div class="flex-1 min-w-0 rounded-full bg-[#f5f5f7] border border-black/[0.06] p-1.5">
            <div data-tabs-track role="tablist" aria-label="{{ __('software.pro_gallery.categories_label') }}"
                 class="pro-cf-tabs flex items-center gap-1 overflow-x-auto scroll-smooth">
                @foreach ($gallerySlides as $idx => $slide)
                    <button type="button" role="tab"
                            data-tab="{{ $idx }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            class="shrink-0 whitespace-nowrap rounded-full px-4 sm:px-5 py-2 text-sm transition-all {{ $idx === 0 ? 'bg-white text-[#1d1d1f] font-semibold shadow-sm' : 'text-[#1d1d1f]/65 font-medium hover:text-[#1d1d1f]' }}">
                        {{ $slide['title'] }}
                    </button>
                @endforeach
            </div>
        </div>

        <button type="button" data-tabs-next aria-label="{{ __('software.pro_gallery.scroll_right') }}"
                class="hidden sm:flex shrink-0 w-9 h-9 items-center justify-center rounded-full bg-white border border-black/10 shadow-sm text-[#1d1d1f] hover:bg-[#f5f5f7] ms-2 transition">
            <i class="ri-arrow-right-s-line text-lg rtl:rotate-180" aria-hidden="true"></i>
        </button>
    </div>

    {{-- 3D stacked coverflow carousel --}}
    <div class="relative mt-8 overflow-x-clip">
        <div class="pro-cf-stage" data-stage>
            @foreach ($gallerySlides as $idx => $slide)
                <div class="pro-cf-slide" data-slide="{{ $idx }}" data-pos="{{ $idx === 0 ? 'active' : ($idx === 1 ? 'next' : ($idx === count($gallerySlides) - 1 ? 'prev' : 'hidden')) }}">
                    <div class="pro-cf-frame relative">
                        <img src="{{ $slide['image'] }}"
                             alt="{{ $slide['title'] }}"
                             loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                             data-zoom-trigger="{{ $idx }}"
                             class="pro-cf-img w-full h-full object-cover object-top select-none">

                        {{-- Circular "i" info icon with short summary popover; clicking opens the related docs chapter --}}
                        @if ($slide['docUrl'])
                            <div class="pro-cf-info-wrap">
                                <a href="{{ $slide['docUrl'] }}"
                                   aria-label="{{ __('software.pro_gallery.info_label', ['title' => $slide['title']]) }}"
                                   class="pro-cf-info-btn">
                                    <i class="ri-information-line text-xl" aria-hidden="true"></i>
                                </a>
                                <div role="tooltip" class="pro-cf-popover">
                                    <p class="text-sm font-bold">{{ $slide['title'] }}</p>
                                    <p class="pro-cf-popover-text mt-1.5 text-xs leading-relaxed">{{ $slide['text'] }}</p>
                                    <span class="pro-cf-popover-link mt-2.5 inline-flex items-center gap-1 text-xs font-semibold">
                                        <i class="ri-book-open-line" aria-hidden="true"></i>
                                        {{ __('software.pro_gallery.open_docs') }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Floating prev / next circular buttons --}}
        <button type="button" data-prev aria-label="{{ __('software.pro_gallery.previous') }}"
                class="absolute top-1/2 start-1.5 sm:start-4 -translate-y-1/2 z-30 flex w-10 h-10 sm:w-12 sm:h-12 items-center justify-center rounded-full bg-white/90 text-[#1d1d1f] border border-black/10 shadow-md backdrop-blur-md hover:bg-white hover:scale-110 transition-all">
            <i class="ri-arrow-left-s-line text-2xl rtl:rotate-180" aria-hidden="true"></i>
        </button>
        <button type="button" data-next aria-label="{{ __('software.pro_gallery.next') }}"
                class="absolute top-1/2 end-1.5 sm:end-4 -translate-y-1/2 z-30 flex w-10 h-10 sm:w-12 sm:h-12 items-center justify-center rounded-full bg-white/90 text-[#1d1d1f] border border-black/10 shadow-md backdrop-blur-md hover:bg-white hover:scale-110 transition-all">
            <i class="ri-arrow-right-s-line text-2xl rtl:rotate-180" aria-hidden="true"></i>
        </button>
    </div>

    {{-- Caption & direct documentation link below the active slide --}}
    <div class="mt-5 max-w-2xl mx-auto text-center px-2">
        <p data-caption-title class="text-lg font-bold text-[#1d1d1f]">{{ $gallerySlides[0]['title'] }}</p>
        <p data-caption-text class="mt-1 text-sm sm:text-base text-[#1d1d1f]/70 leading-relaxed">{{ $gallerySlides[0]['text'] }}</p>
        @if ($gallerySlides[0]['docUrl'])
            <a data-caption-doc href="{{ $gallerySlides[0]['docUrl'] }}"
               class="mt-2.5 inline-flex items-center gap-1.5 text-sm font-semibold text-[#0071e3] hover:underline">
                <i class="ri-information-line text-base" aria-hidden="true"></i>
                <span>{{ __('software.pro_gallery.open_docs') }}</span>
            </a>
        @endif
    </div>

    {{-- Pill pagination dots --}}
    <div class="mt-5 flex items-center justify-center gap-2" data-dots>
        @foreach ($gallerySlides as $idx => $slide)
            <button type="button" data-dot="{{ $idx }}"
                    aria-label="{{ $slide['title'] }}"
                    aria-current="{{ $idx === 0 ? 'true' : 'false' }}"
                    class="h-2.5 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-7 bg-[#1d1d1f]' : 'w-2.5 bg-black/20 hover:bg-black/35' }}">
            </button>
        @endforeach
    </div>

    {{-- Blurred full-screen lightbox modal --}}
    <div data-lightbox hidden
         class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-black/85 backdrop-blur-md p-4 sm:p-8"
         role="dialog" aria-modal="true" aria-label="{{ __('software.pro_gallery.title') }}">
        <button type="button" data-lightbox-close aria-label="{{ __('software.pro_gallery.close_lightbox') }}"
                class="absolute top-4 end-4 flex w-11 h-11 items-center justify-center rounded-full bg-white/15 text-white hover:bg-white/25 transition">
            <i class="ri-close-line text-2xl" aria-hidden="true"></i>
        </button>
        <img data-lightbox-img src="" alt="" class="max-h-[75vh] max-w-[92vw] rounded-2xl shadow-2xl object-contain">
        <div class="mt-4 max-w-2xl text-center text-white">
            <p data-lightbox-title class="text-lg font-bold"></p>
            <p data-lightbox-text class="mt-1 text-sm text-white/80 leading-relaxed"></p>
            <a data-lightbox-doc href="#" class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-white px-5 py-2 text-sm font-semibold text-[#1d1d1f] hover:bg-white/90">
                <i class="ri-book-open-line" aria-hidden="true"></i>
                <span>{{ __('software.pro_gallery.open_docs') }}</span>
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
(function () {
    const root = document.querySelector('[data-pro-gallery="{{ $galleryId }}"]');
    if (!root) return;

    const slidesData = @json($gallerySlides);
    const total = slidesData.length;
    let active = 0;

    const slideEls = Array.from(root.querySelectorAll('[data-slide]'));
    const tabEls = Array.from(root.querySelectorAll('[data-tab]'));
    const dotEls = Array.from(root.querySelectorAll('[data-dot]'));
    const tabsTrack = root.querySelector('[data-tabs-track]');
    const captionTitle = root.querySelector('[data-caption-title]');
    const captionText = root.querySelector('[data-caption-text]');
    const captionDoc = root.querySelector('[data-caption-doc]');
    const lightbox = root.querySelector('[data-lightbox]');
    const lbImg = root.querySelector('[data-lightbox-img]');
    const lbTitle = root.querySelector('[data-lightbox-title]');
    const lbText = root.querySelector('[data-lightbox-text]');
    const lbDoc = root.querySelector('[data-lightbox-doc]');

    function render(index) {
        active = (index + total) % total;
        const prevIdx = (active - 1 + total) % total;
        const nextIdx = (active + 1) % total;

        slideEls.forEach((el, i) => {
            let pos = 'hidden';
            if (i === active) pos = 'active';
            else if (i === prevIdx) pos = 'prev';
            else if (i === nextIdx) pos = 'next';
            el.dataset.pos = pos;
        });

        tabEls.forEach((tab, i) => {
            const isActive = i === active;
            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
            tab.classList.toggle('bg-white', isActive);
            tab.classList.toggle('text-[#1d1d1f]', isActive);
            tab.classList.toggle('font-semibold', isActive);
            tab.classList.toggle('shadow-sm', isActive);
            tab.classList.toggle('text-[#1d1d1f]/65', !isActive);
            tab.classList.toggle('font-medium', !isActive);
            if (isActive && tabsTrack) {
                tab.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }
        });

        dotEls.forEach((dot, i) => {
            const isActive = i === active;
            dot.setAttribute('aria-current', isActive ? 'true' : 'false');
            dot.classList.toggle('w-7', isActive);
            dot.classList.toggle('bg-[#1d1d1f]', isActive);
            dot.classList.toggle('w-2.5', !isActive);
            dot.classList.toggle('bg-black/20', !isActive);
        });

        const item = slidesData[active];
        if (captionTitle) captionTitle.textContent = item.title;
        if (captionText) captionText.textContent = item.text;
        if (captionDoc) {
            if (item.docUrl) {
                captionDoc.href = item.docUrl;
                captionDoc.hidden = false;
            } else {
                captionDoc.hidden = true;
            }
        }
    }

    root.querySelector('[data-prev]')?.addEventListener('click', () => render(active - 1));
    root.querySelector('[data-next]')?.addEventListener('click', () => render(active + 1));

    tabEls.forEach((tab, i) => tab.addEventListener('click', () => render(i)));
    dotEls.forEach((dot, i) => dot.addEventListener('click', () => render(i)));

    slideEls.forEach((el, i) => {
        el.addEventListener('click', (e) => {
            if (e.target.closest('a')) return;
            if (el.dataset.pos === 'prev') { render(active - 1); return; }
            if (el.dataset.pos === 'next') { render(active + 1); return; }
            if (el.dataset.pos === 'active' && lightbox) {
                const item = slidesData[i];
                lbImg.src = item.image;
                lbImg.alt = item.title;
                lbTitle.textContent = item.title;
                lbText.textContent = item.text;
                if (item.docUrl) { lbDoc.href = item.docUrl; lbDoc.hidden = false; }
                else { lbDoc.hidden = true; }
                lightbox.hidden = false;
                document.body.style.overflow = 'hidden';
            }
        });
    });

    function closeLightbox() {
        if (!lightbox || lightbox.hidden) return;
        lightbox.hidden = true;
        document.body.style.overflow = '';
    }

    root.querySelector('[data-lightbox-close]')?.addEventListener('click', closeLightbox);
    lightbox?.addEventListener('click', (e) => { if (e.target === lightbox) closeLightbox(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeLightbox(); });

    const scrollStep = 220;
    const isRtl = () => getComputedStyle(root).direction === 'rtl';
    root.querySelector('[data-tabs-prev]')?.addEventListener('click', () => {
        tabsTrack?.scrollBy({ left: isRtl() ? scrollStep : -scrollStep, behavior: 'smooth' });
    });
    root.querySelector('[data-tabs-next]')?.addEventListener('click', () => {
        tabsTrack?.scrollBy({ left: isRtl() ? -scrollStep : scrollStep, behavior: 'smooth' });
    });
})();
</script>
@endpush
@endif

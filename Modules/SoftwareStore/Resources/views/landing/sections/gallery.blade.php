@if (count($gallery) > 1)
<section class="py-16 sm:py-20">
    <div class="max-w-[1100px] mx-auto px-4 sm:px-6">
        @include('softwarestore::landing.heading', ['kicker' => $copy['gallery']['kicker'] ?? null, 'title' => $copy['gallery']['title'] ?? __('software.gallery')])
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            @foreach ($gallery as $i => $url)
                <button type="button" data-lightbox="{{ $url }}" class="block text-start rounded-2xl overflow-hidden border border-black/10 bg-white">
                    <img src="{{ $url }}" alt="{{ $product->localized('name') }} {{ $i + 1 }}" loading="lazy" class="w-full h-auto">
                </button>
            @endforeach
        </div>
    </div>
</section>

{{-- m-auto: the CSS reset sets margin 0 on everything, which takes away the browser's centering of a dialog --}}
<dialog id="sw-lightbox" aria-label="{{ $product->localized('name') }}"
        class="m-auto w-fit max-w-[95vw] max-h-[95dvh] p-0 overflow-hidden bg-transparent backdrop:bg-black/80 open:flex flex-col items-center gap-3">
    <img id="sw-lightbox-img" alt="" class="block max-w-full max-h-[calc(95dvh-4rem)] w-auto h-auto object-contain rounded-xl">
    <form method="dialog" class="shrink-0">
        <button class="h-11 px-6 rounded-xl bg-white font-semibold">{{ __('software.close') }}</button>
    </form>
</dialog>
@push('scripts')
<script>
    (function () {
        var box = document.getElementById('sw-lightbox');
        var picture = document.getElementById('sw-lightbox-img');
        document.querySelectorAll('[data-lightbox]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                picture.src = btn.dataset.lightbox;
                picture.alt = btn.querySelector('img') ? btn.querySelector('img').alt : '';
                box.showModal();
            });
        });
        // a click on the dark area around the picture closes it too
        box.addEventListener('click', function (event) { if (event.target === box) box.close(); });
    })();
</script>
@endpush
@endif

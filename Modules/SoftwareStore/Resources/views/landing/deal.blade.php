{{--
    A price with today's discount: the full price struck through, the price to pay, the occasion and a
    countdown to the end of the offer (Cairo time). $full is the full price, $format turns a number into
    text, $applies says whether this price is discounted at all. $noteColor colors the line under it.
    Sizes and colors are inline styles: these views are not in the CSS build, so new classes would not exist.
--}}
@php
    $storeDiscount = app(\Modules\SoftwareStore\Services\StoreDiscount::class);
    $deal = $storeDiscount->today();
    // a sale is only an occasion's (or a random sale day's) own discount off the usual price; the base discount is the price itself
    $onSale = ($applies ?? true) && $deal['extra'] > 0 && $full > 0;
@endphp
@if ($onSale)
    @if ($deal['occasion'])
        @include('softwarestore::landing.occasion', ['occasion' => $deal['occasion']])
    @endif
    <span class="font-semibold opacity-60 line-through" style="font-size: 0.6em; display: inline-block; margin-inline-end: 0.35em; white-space: nowrap;" dir="auto">{{ $format($storeDiscount->regular($full)) }}</span>
    <span style="white-space: nowrap;" dir="auto">{{ $format($storeDiscount->discounted($full)) }}</span>
    <span class="block text-sm font-semibold" style="color: {{ $noteColor ?? '#b3261e' }};" dir="auto">
        {{ $storeDiscount->label($deal) }}
        @if ($deal['ends_at'])
            &middot; <span data-deal-ends="{{ $deal['ends_at']->getTimestamp() }}" data-deal-label="{{ __('software.deal.ends_in') }}" data-deal-days="{{ __('software.deal.days') }}">{{ __('software.deal.ends_today') }}</span>
        @endif
    </span>
    @once
        @push('scripts')
        <script>
            // counts down every offer on the page to its end; the server decides the price, this is only a clock
            (function () {
                var clocks = document.querySelectorAll('[data-deal-ends]');
                if (!clocks.length) return;
                var pad = function (n) { return String(n).padStart(2, '0'); };
                var tick = function () {
                    clocks.forEach(function (clock) {
                        var left = Math.max(0, Number(clock.dataset.dealEnds) - Math.floor(Date.now() / 1000));
                        var days = Math.floor(left / 86400);
                        var time = pad(Math.floor(left % 86400 / 3600)) + ':' + pad(Math.floor(left % 3600 / 60)) + ':' + pad(left % 60);
                        clock.textContent = clock.dataset.dealLabel + ' ' + (days > 0 ? days + ' ' + clock.dataset.dealDays + ' ' : '') + time;
                    });
                };
                tick();
                setInterval(tick, 1000);
            })();
        </script>
        @endpush
    @endonce
@else
    {{-- no sale today: the price as it is, with no struck-through number and no percent --}}
    <span dir="ltr">{{ $format(($applies ?? true) ? $storeDiscount->regular($full) : $full) }}</span>
@endif

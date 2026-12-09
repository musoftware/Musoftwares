@extends('marketplace::layouts.marketplace-master')

{{-- A simple order: Paid -> In progress -> Delivered -> Completed, with chat. The seller delivers; the buyer confirms. --}}
@section('content')
@php
    $user = auth()->user();
    $isBuyer = $user->id === $order->buyer_id;
    $isSeller = $user->id === $order->seller_id;
    $statusVal = is_object($order->status) ? $order->status->value : (string) $order->status;
    $otherParty = $isBuyer ? $order->seller : $order->buyer;

    // every stored status shows as one of the four simple steps, or as cancelled
    $stepOf = [
        'draft' => 'paid', 'pending_payment' => 'paid', 'pending_requirements' => 'paid', 'pending' => 'paid',
        'processing' => 'working', 'in_progress' => 'working', 'active' => 'working', 'need_more_information' => 'working',
        'extension_requested' => 'working', 'revision' => 'working', 'disputed' => 'working', 'cancellation_requested' => 'working',
        'delivered' => 'delivered', 'completed' => 'completed', 'auto_completed' => 'completed',
        'cancelled' => 'cancelled', 'refunded' => 'cancelled',
    ];
    $step = $stepOf[$statusVal] ?? 'working';
    $steps = array_keys(__('marketplace_order.steps'));
    $stepIndex = array_search($step, $steps, true);
    $nextKey = match ($step) {
        'paid', 'working' => $isSeller ? 'seller_working' : 'buyer_working',
        'delivered' => $isSeller ? 'seller_delivered' : 'buyer_delivered',
        default => $step,
    };
    $canDeliver = $isSeller && in_array($step, ['paid', 'working'], true) && $statusVal !== 'cancellation_requested';
    $money = fn ($amount) => ($order->currency->symbol ?? $order->currency->currency ?? '').' '.number_format((float) $amount, 2);
    $card = 'rounded-[24px] bg-white border border-black/5 p-6 shadow-sm';
    $field = 'w-full p-3 rounded-xl bg-white border border-black/15 text-[#1d1d1f] text-[16px] focus:border-[#0071e3] focus:ring-0';
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-10 text-[#1d1d1f]">
    <nav class="flex flex-wrap items-center gap-2 text-sm text-[#1d1d1f]/60 mb-6">
        <a href="{{ route('marketplace.orders.index') }}" class="hover:text-[#0071e3]">{{ __('marketplace_order.orders') }}</a>
        <span aria-hidden="true">/</span>
        <span>{{ __('marketplace_order.order_no', ['id' => $order->id]) }}</span>
    </nav>

    {{-- Status: where the order is and what happens next --}}
    <section class="{{ $card }} mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold leading-snug">{{ $order->snapshot['service_title'] ?? $order->package?->service?->title ?? __('marketplace_order.order_no', ['id' => $order->id]) }}</h1>
        <p class="mt-1 text-sm text-[#1d1d1f]/60">{{ __('marketplace_order.order_no', ['id' => $order->id]) }} · {{ $order->created_at?->setTimezone('Africa/Cairo')->format('Y-m-d H:i') }}</p>

        @if ($step === 'cancelled')
            <p class="mt-5 rounded-2xl bg-rose-50 text-rose-800 px-4 py-3 font-semibold">{{ __('marketplace_order.cancelled') }}</p>
        @else
            <ol class="mt-6 grid grid-cols-4 gap-2 text-center text-xs sm:text-sm" data-order-steps>
                @foreach ($steps as $index => $key)
                    <li class="flex flex-col items-center gap-2 {{ $index <= $stepIndex ? 'font-bold text-[#1d1d1f]' : 'text-[#1d1d1f]/50' }}" @if ($index === $stepIndex) aria-current="step" @endif>
                        <span class="block h-1.5 w-full rounded-full {{ $index <= $stepIndex ? 'bg-[#0071e3]' : 'bg-black/10' }}"></span>
                        {{ __('marketplace_order.steps.'.$key) }}
                    </li>
                @endforeach
            </ol>
        @endif

        <p class="mt-5 text-base leading-relaxed" data-next-step>{{ __('marketplace_order.next.'.$nextKey) }}</p>

        @if ($isBuyer && $step === 'delivered')
            <form action="{{ route('marketplace.orders.complete', $order->id) }}" method="POST" class="mt-4">
                @csrf
                <button type="submit" onclick="return confirm(@js(__('marketplace_order.accept_confirm')))" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-emerald-600 hover:bg-emerald-700 px-6 text-sm font-semibold text-white">
                    <i class="ri-checkbox-circle-line" aria-hidden="true"></i>{{ __('marketplace_order.accept_action') }}
                </button>
            </form>
        @endif
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6 min-w-0">
            @if ($order->delivery_payload)
                <section class="{{ $card }}">
                    <h2 class="text-lg font-bold mb-3">{{ __('marketplace_order.delivery') }}</h2>
                    @if (isset($order->delivery_payload['serial_code']))
                        <p class="text-sm text-[#1d1d1f]/60 mb-1">{{ __('marketplace_order.serial') }}</p>
                        <div class="flex items-center justify-between gap-3 rounded-xl bg-[#f5f5f7] p-3 font-mono text-sm font-bold mb-4">
                            <span class="break-all" dir="ltr">{{ $order->delivery_payload['serial_code'] }}</span>
                            <button type="button" data-copied="{{ __('marketplace_order.copied') }}" onclick="navigator.clipboard.writeText(this.previousElementSibling.textContent); this.textContent = this.dataset.copied;" class="shrink-0 min-h-11 px-4 rounded-xl bg-[#1d1d1f] text-white text-sm font-semibold">{{ __('marketplace_order.copy') }}</button>
                        </div>
                    @endif
                    @if (! empty($order->delivery_payload['message']))
                        <p class="text-sm leading-relaxed whitespace-pre-line break-words mb-4">{{ $order->delivery_payload['message'] }}</p>
                    @endif
                    @if (! empty($order->delivery_payload['links']))
                        <p class="text-sm font-semibold mb-1">{{ __('marketplace_order.links') }}</p>
                        <p class="text-sm text-[#0071e3] break-all" dir="ltr">{!! nl2br(e($order->delivery_payload['links'])) !!}</p>
                    @endif
                </section>
            @endif

            @if ($canDeliver)
                <section class="{{ $card }}">
                    <h2 class="text-lg font-bold mb-3">{{ __('marketplace_order.deliver_title') }}</h2>
                    <form action="{{ route('marketplace.orders.deliver', $order->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <label for="deliver-message" class="block text-sm font-semibold">{{ __('marketplace_order.deliver_message') }}</label>
                        <textarea id="deliver-message" name="message" rows="4" required class="{{ $field }}"></textarea>
                        <label for="deliver-links" class="block text-sm font-semibold">{{ __('marketplace_order.deliver_links') }}</label>
                        <textarea id="deliver-links" name="links" rows="2" dir="ltr" class="{{ $field }}"></textarea>
                        <button type="submit" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-[#0071e3] hover:bg-[#0077ed] px-6 text-sm font-semibold text-white">
                            <i class="ri-send-plane-line" aria-hidden="true"></i>{{ __('marketplace_order.deliver_action') }}
                        </button>
                    </form>
                </section>
            @endif

            <section class="{{ $card }}" id="order-chat">
                <h2 class="text-lg font-bold mb-3">{{ __('marketplace_order.chat') }}</h2>
                <div class="space-y-3 max-h-96 overflow-y-auto">
                    @forelse ($conversation->messages->sortBy('id') as $chatMessage)
                        <div class="rounded-2xl p-3 text-sm min-w-0 {{ (int) $chatMessage->sender_id === (int) auth()->id() ? 'bg-[#0071e3]/10 ms-6' : 'bg-[#f5f5f7] me-6' }}">
                            <span class="block text-xs font-bold text-[#1d1d1f]/60 mb-1">{{ $chatMessage->sender?->name }}</span>
                            <p class="whitespace-pre-line break-words">{{ $chatMessage->body }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-[#1d1d1f]/60">{{ __('marketplace_order.no_messages') }}</p>
                    @endforelse
                </div>
                <form action="{{ route('marketplace.orders.messages.store', $order->id) }}" method="POST" class="mt-4 space-y-2">
                    @csrf
                    <label for="chat-body" class="block text-sm font-semibold">{{ __('marketplace_order.write') }}</label>
                    <textarea id="chat-body" name="body" rows="2" required maxlength="2000" class="{{ $field }}"></textarea>
                    <button type="submit" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-[#1d1d1f] hover:bg-black px-6 text-sm font-semibold text-white">
                        <i class="ri-send-plane-line" aria-hidden="true"></i>{{ __('marketplace_order.send') }}
                    </button>
                </form>
            </section>
        </div>

        <aside class="space-y-6 min-w-0">
            {{-- An order already waiting on a cancellation request (from before the simple flow) can still be answered --}}
            @if ($cancelRequest)
                <section class="{{ $card }} border-rose-200">
                    <h2 class="text-base font-bold">{{ __('marketplace_order.cancel_title') }}</h2>
                    <p class="mt-2 text-sm whitespace-pre-line break-words">{{ $cancelRequest->note }}</p>
                    @if ((int) $cancelRequest->changed_by === (int) auth()->id())
                        <p class="mt-2 text-sm text-[#1d1d1f]/60">{{ __('marketplace_order.cancel_wait') }}</p>
                    @else
                        <p class="mt-2 text-sm text-[#1d1d1f]/60">{{ __('marketplace_order.cancel_answer') }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <form action="{{ route('marketplace.orders.cancel-accept', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm(@js(__('marketplace_order.cancel_accept_confirm')))" class="min-h-11 px-5 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold">{{ __('marketplace_order.cancel_accept') }}</button>
                            </form>
                            <form action="{{ route('marketplace.orders.cancel-decline', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="min-h-11 px-5 rounded-full bg-[#f5f5f7] hover:bg-black/10 text-sm font-semibold">{{ __('marketplace_order.cancel_decline') }}</button>
                            </form>
                        </div>
                    @endif
                </section>
            @endif

            <section class="{{ $card }}">
                <h2 class="text-base font-bold mb-3">{{ __('marketplace_order.summary') }}</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-[#1d1d1f]/60">{{ __('marketplace_order.package') }}</dt><dd class="font-semibold text-end">{{ $order->snapshot['package_name'] ?? $order->package?->name ?? '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-[#1d1d1f]/60">{{ __('marketplace_order.delivery_days') }}</dt><dd class="font-semibold">{{ __('marketplace_order.days', ['count' => $order->snapshot['delivery_days'] ?? $order->package?->delivery_days ?? 3]) }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-[#1d1d1f]/60">{{ __('marketplace_order.total') }}</dt><dd class="font-bold" dir="ltr">{{ $money($order->amount) }}</dd></div>
                    @if ($isSeller)
                        <div class="flex justify-between gap-3"><dt class="text-[#1d1d1f]/60">{{ __('marketplace_order.fee') }}</dt><dd dir="ltr">-{{ $money($order->commission_amount) }}</dd></div>
                        <div class="flex justify-between gap-3 border-t border-black/5 pt-2 text-emerald-700"><dt>{{ __('marketplace_order.net') }}</dt><dd class="font-bold" dir="ltr">{{ $money($order->amount - $order->commission_amount) }}</dd></div>
                    @endif
                </dl>
                <p class="mt-4 text-xs text-[#1d1d1f]/60"><i class="ri-lock-line" aria-hidden="true"></i> {{ __('marketplace_order.held') }}</p>
            </section>

            <section class="{{ $card }}">
                <h2 class="text-sm font-semibold text-[#1d1d1f]/60 mb-2">{{ $isBuyer ? __('marketplace_order.seller') : __('marketplace_order.buyer') }}</h2>
                <p class="font-bold">{{ $otherParty->name ?? '—' }}</p>
                <a href="#order-chat" class="mt-1 inline-flex min-h-11 items-center text-sm font-semibold text-[#0071e3]">{{ __('marketplace_order.chat') }}</a>
            </section>
        </aside>
    </div>
</div>
@endsection

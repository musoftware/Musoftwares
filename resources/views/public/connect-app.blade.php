@extends('layouts.public')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
<div class="w-full overflow-x-clip bg-[#fbfbfd] text-[#1d1d1f] px-5 py-16 sm:py-24">
    <div class="max-w-md mx-auto bg-white border border-black/5 rounded-[20px] shadow-sm p-6 sm:p-8 text-center">
        <img src="{{ asset('images/mobile-app-icon.png') }}" alt="" width="72" height="72" class="mx-auto rounded-2xl">
        <h1 class="mt-5 text-2xl font-bold">{{ __('mobile_app.connect.title') }}</h1>
        <p class="mt-3 text-sm leading-relaxed text-[#1d1d1f]/70">{{ __('mobile_app.connect.body') }}</p>
        <p class="mt-4 rounded-xl bg-[#f5f5f7] px-4 py-3 text-sm font-semibold break-all">{{ auth()->user()->email }}</p>
        <form method="POST" action="{{ route('mobile-app.approve') }}" class="mt-6">
            @csrf
            <input type="hidden" name="challenge" value="{{ $challenge }}">
            @if ($web)
                <input type="hidden" name="web" value="1">
            @endif
            @if ($app)
                <input type="hidden" name="app" value="{{ $app }}">
            @endif
            <button type="submit" class="w-full min-h-12 rounded-xl bg-[#0071e3] hover:bg-[#0077ed] px-6 text-sm font-semibold text-white">{{ __('mobile_app.connect.button') }}</button>
        </form>
        <p class="mt-4 text-xs leading-relaxed text-[#1d1d1f]/60">{{ __('mobile_app.connect.warning') }}</p>
    </div>
</div>
@endsection

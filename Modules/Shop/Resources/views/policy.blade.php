@extends('shop::layout')

@section('content')
    <nav aria-label="مسار الصفحة">
        <ol class="crumbs">
            <li><a href="{{ \Modules\Shop\Support\ShopUrls::to('home') }}">{{ config('shop.name') }}</a></li>
            <li aria-current="page">{{ $heading }}</li>
        </ol>
    </nav>

    <article class="policy">
        <h1 class="title">{{ $heading }}</h1>
        <p class="lead">{{ $lead }}</p>

        @foreach ($sections as $section)
            <section class="desc">
                <h2 class="section-title" style="margin-top:0">{{ $section['title'] }}</h2>
                <ul>
                    @foreach ($section['items'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </article>
@endsection

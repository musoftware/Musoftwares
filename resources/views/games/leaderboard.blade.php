@php
    $locale = app()->getLocale();
    $canonicalUrl = \App\Support\LocaleUrl::canonical($pageUrl);
    $alternates = \App\Support\LocaleUrl::alternates($pageUrl);
    $lead = __($words.'lead');
    $ogImage = asset('images/default-meta.png');
    $leaderboardSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebPage',
                'name' => $title,
                'description' => $lead,
                'url' => $canonicalUrl,
                'inLanguage' => $locale,
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => __('software.home'), 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => __('software.title'), 'item' => route('services.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $title, 'item' => $canonicalUrl],
                ],
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $lead }}">
    <meta name="robots" content="index,follow,max-image-preview:large">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    @foreach ($alternates as $hreflang => $href)
        <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $href }}">
    @endforeach
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Musoftwares">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $lead }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:locale" content="{{ $locale === 'ar' ? 'ar_AR' : 'en_US' }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $lead }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <script type="application/ld+json">{!! json_encode($leaderboardSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --ink: #1d1d1f; --muted: #6e6e73; --page: #f5f5f7; --blue: #0071e3; --line: rgba(0,0,0,.08); --mine: #fff6e0; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: var(--page); color: var(--ink); overflow-x: clip;
               font-family: "IBM Plex Sans Arabic", system-ui, -apple-system, "Segoe UI", sans-serif; }
        main { max-width: 560px; margin: 0 auto; padding: 32px 16px 48px; }
        h1 { margin: 0; font-size: 28px; line-height: 1.3; }
        .lead { margin: 8px 0 24px; font-size: 15px; color: var(--muted); line-height: 1.7; }
        .table { background: #fff; border-radius: 24px; padding: 8px 0; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .list { list-style: none; margin: 0; padding: 0; }
        .row { display: grid; grid-template-columns: 48px 1fr auto; gap: 12px; align-items: center; padding: 12px 20px; min-height: 48px; }
        .row + .row { border-top: 1px solid var(--line); }
        .head { font-size: 13px; color: var(--muted); }
        .rank { font-weight: 700; font-variant-numeric: tabular-nums; }
        .top3 .rank { color: var(--blue); }
        .name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .score { font-weight: 700; font-variant-numeric: tabular-nums; }
        .empty { margin: 0; padding: 24px 20px; color: var(--muted); text-align: center; }
        .cta { display: flex; min-height: 52px; margin-top: 24px; border-radius: 999px; background: var(--ink); color: #fff;
               align-items: center; justify-content: center; gap: 8px; font-size: 16px; font-weight: 700; text-decoration: none; }
        .cta:focus-visible { outline: 3px solid var(--blue); outline-offset: 2px; }
        .cta svg { width: 20px; height: 20px; }
        .note { margin: 12px 0 0; text-align: center; font-size: 14px; color: var(--muted); line-height: 1.7; }
    </style>
</head>
<body>
<main>
    <h1>{{ $title }}</h1>
    <p class="lead">{{ __($words.'lead') }}</p>

    <section class="table" aria-label="{{ $title }}">
        @if ($board['top'] === [])
            <p class="empty">{{ __($words.'empty') }}</p>
        @else
            <div class="row head" aria-hidden="true">
                <span>{{ __('game_scores.rank') }}</span>
                <span>{{ __($words.'player') }}</span>
                <span>{{ __($words.'score') }}</span>
            </div>
            <ol class="list">
                @foreach ($board['top'] as $line)
                    <li class="row {{ $line['rank'] <= 3 ? 'top3' : '' }}">
                        <span class="rank">{{ $line['rank'] }}</span>
                        <span class="name" dir="auto">{{ $line['name'] }}</span>
                        <span class="score">{{ number_format($line['score']) }}</span>
                    </li>
                @endforeach
            </ol>
        @endif
    </section>

    <a class="cta" href="{{ url('/apk/'.$game) }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        {{ __($words.'cta', ['game' => $gameName]) }}
    </a>
    <p class="note">{{ __($words.'note') }}</p>
</main>
</body>
</html>

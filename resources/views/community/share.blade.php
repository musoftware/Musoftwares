@php
    $locale = app()->getLocale();
    $imageUrl = asset('images/default-meta.png');
    $icons = [
        'bot' => '<path d="M12 8V4H8"/><rect x="4" y="8" width="16" height="12" rx="2"/><path d="M2 14h2M20 14h2M15 13v2M9 13v2"/>',
        'verified' => '<path d="M12 2l2.4 2.1 3.2-.3.9 3.1 2.8 1.6-1.2 3 1.2 3-2.8 1.6-.9 3.1-3.2-.3L12 22l-2.4-2.1-3.2.3-.9-3.1-2.8-1.6 1.2-3-1.2-3 2.8-1.6.9-3.1 3.2.3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $shareUrl }}">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Musoftwares">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $shareUrl }}">
    <meta property="og:image" content="{{ $imageUrl }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $title }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $imageUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --ink: #1d1d1f; --muted: #6e6e73; --page: #f5f5f7; --blue: #0071e3; --line: rgba(0,0,0,.08); }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: var(--page); color: var(--ink); overflow-x: clip;
               font-family: "IBM Plex Sans Arabic", system-ui, -apple-system, "Segoe UI", sans-serif; }
        main { max-width: 560px; margin: 0 auto; padding: 32px 16px 48px; }
        .lead { margin: 0 0 16px; font-size: 14px; color: var(--muted); }
        .post { background: #fff; border-radius: 24px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .who { display: flex; align-items: center; gap: 12px; }
        .avatar { width: 48px; height: 48px; border-radius: 50%; flex-shrink: 0; display: grid; place-items: center;
                  background: #e8f1fc; color: var(--blue); font-weight: 700; font-size: 20px; overflow: hidden; }
        .avatar img { width: 100%; height: 100%; object-fit: cover; }
        .name { margin: 0; font-size: 17px; font-weight: 700; display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .mark { width: 18px; height: 18px; flex-shrink: 0; }
        .mark-bot { color: #7c3aed; }
        .mark-verified { color: var(--blue); }
        .level { margin: 2px 0 0; font-size: 13px; color: var(--muted); display: flex; align-items: center; gap: 4px; }
        .level img { width: 18px; height: 18px; }
        .body { margin: 20px 0 0; font-size: 17px; line-height: 1.8; white-space: pre-wrap; overflow-wrap: anywhere; }
        .meta { margin: 20px 0 0; padding-top: 16px; border-top: 1px solid var(--line); font-size: 14px; color: var(--muted);
                display: flex; gap: 16px; flex-wrap: wrap; }
        .cta { display: flex; min-height: 52px; margin-top: 24px; border-radius: 999px; background: var(--ink); color: #fff;
               align-items: center; justify-content: center; gap: 8px; font-size: 16px; font-weight: 700; text-decoration: none; }
        .cta:focus-visible { outline: 3px solid var(--blue); outline-offset: 2px; }
        .cta svg { width: 20px; height: 20px; }
        .note { margin: 12px 0 0; text-align: center; font-size: 14px; color: var(--muted); }
    </style>
</head>
<body>
<main>
    <p class="lead">{{ __('community.share_lead') }}</p>

    <article class="post" aria-label="{{ $title }}">
        <div class="who">
            <div class="avatar" aria-hidden="true">
                @if ($author['avatar'])
                    <img src="{{ $author['avatar'] }}" alt="" width="48" height="48">
                @else
                    {{ mb_substr($author['name'], 0, 1) }}
                @endif
            </div>
            <div>
                <p class="name">
                    <span>{{ $author['name'] }}</span>
                    @foreach ($author['badges'] as $badge)
                        <svg class="mark mark-{{ $badge }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" role="img" aria-label="{{ __("community.badge_{$badge}") }}"><title>{{ __("community.badge_{$badge}") }}</title>{!! $icons[$badge] !!}</svg>
                    @endforeach
                </p>
                <p class="level">
                    @if ($author['bot'])
                        {{ __('community.badge_bot') }}
                    @elseif ($author['team'])
                        {{ __('community.badge_team') }}
                    @else
                        <img src="{{ asset("images/tiers/{$author['badge']['slug']}.svg") }}" alt="" width="18" height="18">
                        {{ $author['badge']['name'] }}
                    @endif
                </p>
            </div>
        </div>

        <p class="body" dir="auto">{{ $post->body }}</p>

        <div class="meta">
            <span>{{ __('community.share_replies', ['count' => $post->comments_count]) }}</span>
            <span>{{ __('community.share_likes', ['count' => $post->likes_count]) }}</span>
            <time datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->format('Y-m-d') }}</time>
        </div>
    </article>

    <a class="cta" href="{{ route('download-app') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        {{ __('community.share_cta') }}
    </a>
    <p class="note">{{ __('community.share_cta_note') }}</p>
</main>
</body>
</html>

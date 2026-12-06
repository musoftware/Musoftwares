<?php

declare(strict_types=1);

namespace App\Support;

use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfDocument;

/**
 * DomPDF's own fonts have no Arabic letters, and it cannot join Arabic letters or write right to left,
 * so Arabic came out as "????" or as loose, reversed letters. Every PDF is made here instead:
 * the page is set in DejaVu Sans, which has the joined Arabic letter forms, and each Arabic text is shaped by ArabicShaper.
 */
final class ArabicPdf
{
    /** A shaped text is drawn as one left-to-right line, so a long Arabic text is cut into lines of about this many letters. */
    private const LINE_LETTERS = 80;

    private const FONT_CSS = '<style>body, body * { font-family: "DejaVu Sans", sans-serif !important; }'
        .' code, pre, code *, pre * { font-family: "DejaVu Sans Mono", monospace !important; }</style>';

    /** Tags, and whole title, style and script blocks, are kept as they are; only the text between them is shaped. */
    private const MARKUP = '/(<title\b.*?<\/title>|<style\b.*?<\/style>|<script\b.*?<\/script>|<!--.*?-->|<[^>]*>)/is';

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $options  DomPDF options, added to the app's defaults
     */
    public static function fromView(string $view, array $data = [], array $options = []): PdfDocument
    {
        // Only the letters used are put in the file; the whole DejaVu font would add about 800 KB.
        $allOptions = [...(array) app('dompdf.options'), 'isFontSubsettingEnabled' => true, ...$options];

        return Pdf::setOptions($allOptions)->loadHTML(self::prepare(view($view, $data)->render()));
    }

    public static function prepare(string $html): string
    {
        $withFont = stripos($html, '</head>') === false
            ? self::FONT_CSS.$html
            : (string) preg_replace('~</head>~i', self::FONT_CSS.'</head>', $html, 1);

        $parts = preg_split(self::MARKUP, $withFont, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$withFont];

        return implode('', array_map(
            fn (string $part): string => str_starts_with($part, '<') ? $part : self::shapeText($part),
            $parts,
        ));
    }

    private static function shapeText(string $text): string
    {
        if (preg_match('/\p{Arabic}/u', $text) !== 1) {
            return $text;
        }

        preg_match('/^(\s*)(.*?)(\s*)$/us', $text, $edges);
        $plain = html_entity_decode($edges[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $lines = array_map(fn (string $line): string => e(ArabicShaper::forImage($line)), self::lines($plain));

        // Letter spacing would open gaps between the joined letters.
        return $edges[1].'<span style="letter-spacing: 0;">'.implode('<br>', $lines).'</span>'.$edges[3];
    }

    /** @return list<string> */
    private static function lines(string $text): array
    {
        $lines = [''];
        foreach (preg_split('/\s+/u', $text) ?: [] as $word) {
            $last = array_key_last($lines);
            $joined = ltrim($lines[$last].' '.$word);
            if ($lines[$last] === '' || mb_strlen($joined) <= self::LINE_LETTERS) {
                $lines[$last] = $joined;

                continue;
            }
            $lines[] = $word;
        }

        return $lines;
    }
}

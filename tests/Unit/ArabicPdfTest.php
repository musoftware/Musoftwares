<?php

declare(strict_types=1);

use App\Support\ArabicPdf;
use App\Support\ArabicShaper;

it('joins Arabic letters in the page text and keeps the tags', function (): void {
    $html = ArabicPdf::prepare('<html><head><title>فاتورة</title></head><body><td class="x">المتبقي</td></body></html>');

    expect($html)
        ->toContain('<title>فاتورة</title>')
        ->toContain('<td class="x"><span style="letter-spacing: 0;">'.ArabicShaper::forImage('المتبقي').'</span></td>')
        ->not->toContain('>المتبقي<');
});

it('puts the Arabic font on the page before the head ends', function (): void {
    $html = ArabicPdf::prepare('<html><head><style>body { font-family: sans-serif; }</style></head><body>Total</body></html>');

    expect($html)->toContain('"DejaVu Sans", sans-serif !important; }')
        ->and(strpos($html, 'DejaVu Sans"'))->toBeGreaterThan(strpos($html, 'font-family: sans-serif'))
        ->and($html)->toContain('<body>Total</body>');
});

it('leaves English text, styles and escaped characters alone', function (): void {
    $html = '<style>.a:after { content: "ب"; }</style><p>Tom &amp; Jerry</p>';

    expect(ArabicPdf::prepare($html))->toEndWith($html);
});

it('keeps escaped characters escaped inside Arabic text', function (): void {
    $html = ArabicPdf::prepare('<p>شركة &lt;أ&gt; &amp; شركاه</p>');

    expect($html)->toContain('&amp;')->toContain('&lt;')->not->toContain('<أ');
});

it('keeps times, dates and money in reading order inside Arabic', function (): void {
    expect(ArabicShaper::forImage('تاريخ 2026-12-06 10:00'))->toStartWith('2026-12-06 10:00 ')
        ->and(ArabicShaper::forImage('المتبقي e£3,024'))->toStartWith('e£3,024 ');
});

it('cuts a long Arabic text into lines so the lines read top to bottom', function (): void {
    $sentence = implode(' ', array_fill(0, 40, 'كلمة'));

    expect(substr_count(ArabicPdf::prepare('<p>'.$sentence.'</p>'), '<br>'))->toBeGreaterThanOrEqual(2);
});

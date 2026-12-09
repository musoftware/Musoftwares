<?php

namespace Modules\SoftwareStore\Services;

use App\Support\LocaleUrl;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Modules\SoftwareStore\Models\SoftwareProduct;

/**
 * Everything a search engine or an AI assistant reads from a store page, built from the same
 * data as the visible page: structured data (JSON-LD), language alternates and a Markdown copy.
 */
class StoreSeo
{
    private const SCHEMA = 'https://schema.org';

    /**
     * Programs carry a brand name nobody searches for, so their search title adds the words people type.
     * Systems and services are already named that way ("نظام إدارة الصيدلية").
     */
    private const SEARCH_WORDS = [
        'maps-leads-pro' => ['برنامج استخراج بيانات العملاء من خرائط جوجل', 'Google Maps business data extractor'],
        'email-finder-pro' => ['برنامج استخراج إيميلات الشركات', 'Company email finder'],
        'email-sender-pro' => ['برنامج إرسال إيميلات جماعية', 'Bulk email sender'],
        'inbox-sender-pro' => ['برنامج رسائل لعملاء صفحة فيسبوك', 'Facebook page inbox messages'],
        'telegram-sender-pro' => ['برنامج إرسال رسائل تليجرام جماعية', 'Bulk Telegram sender'],
        'whatsapp-bulk-sender' => ['برنامج إرسال رسائل واتساب جماعية', 'Bulk WhatsApp sender'],
        'shop-manager-pro' => ['برنامج فواتير ومخزن للمحلات', 'Invoice and stock program for shops'],
        'gridreader' => ['برنامج فتح ملفات إكسل وCSV الكبيرة', 'Large Excel and CSV file viewer'],
        'marketing-suite' => ['أدوات تسويق إلكتروني', 'Online marketing tools'],
        'whatsapp-official' => ['واتساب الأعمال الرسمي API', 'Official WhatsApp Business API'],
        'fanar-app' => ['لعبة ألغاز عربية بدون إنترنت', 'Offline Arabic puzzle game'],
        'dawwar-app' => ['لعبة ألغاز التروس والماكينات بدون إنترنت', 'Offline gear and machine puzzle game'],
        'rassa-app' => ['لعبة ترتيب المكعبات بدون إنترنت', 'Offline block board puzzle game'],
        'alli-app' => ['لعبة تكديس البرج بدون إنترنت', 'Offline tower stacking game'],
        'sikka-app' => ['لعبة جري ثلاثية الأبعاد بدون إنترنت', 'Offline 3D runner game'],
        'makhzan-app' => ['لعبة ألغاز أمين المخزن بدون إنترنت', 'Offline Sokoban warehouse puzzle game'],
    ];

    private const GAME_SLUGS = ['fanar-app', 'dawwar-app', 'rassa-app', 'alli-app', 'sikka-app', 'makhzan-app'];

    /** The page title: the name, what it is in search words when the name does not say it, and the site name. */
    public function title(SoftwareProduct $product): string
    {
        $words = self::SEARCH_WORDS[$product->slug][app()->getLocale() === 'ar' ? 0 : 1] ?? null;

        return $product->localized('name').($words ? ': '.$words : '').__('seo.suffix');
    }

    /** A phone app's description also says the app is free and what its code costs, the two facts a shared link must carry. */
    public function description(SoftwareProduct $product): string
    {
        $copy = $product->landingCopy();
        $text = strip_tags($copy['subheadline'] ?? $product->localized('tagline') ?? '');
        if ($product->group() === 'apps') {
            $text = rtrim($text, '. ').'. '.__('software.app_share_note', ['price' => $product->money($product->startingPrice())]);
        }

        return Str::limit($text, 220, '');
    }

    /**
     * Best picture for social cards: the product's share card (images/share/products/{slug}-{lang}.png, 1200x630,
     * with its name and price), then the first screenshot, then the icon.
     */
    public function ogImage(SoftwareProduct $product): string
    {
        $card = 'images/share/products/'.$product->slug.'-'.(app()->getLocale() === 'ar' ? 'ar' : 'en').'.png';
        if (is_file(public_path($card))) {
            return asset($card);
        }
        $url = $product->galleryUrlsFor()[0] ?? $product->imageUrl();

        return $url ?: asset('images/apple/web-mobile-suite.jpg');
    }

    /** @return array<string, string> language => address */
    public function alternates(string $url): array
    {
        return LocaleUrl::alternates($url);
    }

    /** @return array<int, array<string, mixed>> */
    public function productGraph(SoftwareProduct $product): array
    {
        $url = $product->purchaseUrl();
        $graph = [$this->product($product, $url), $this->breadcrumb([[__('software.home'), url('/')], [__('software.title'), route('services.index')], [$product->localized('name'), $url]])];

        $faq = $this->faq($product);
        if ($faq) {
            $graph[] = $faq;
        }

        return $graph;
    }

    /**
     * The store's description for search results and shared links, with the real number of systems and apps,
     * so a link shared on Facebook says what the store has today, not what the whole site says.
     *
     * @param  Collection<int, SoftwareProduct>  $products
     */
    public function indexDescription(Collection $products): string
    {
        $count = fn (string $group) => $products->filter(fn (SoftwareProduct $p) => $p->group() === $group)->count();

        return __('software.meta_description', ['systems' => $count('systems'), 'apps' => $count('apps')]);
    }

    /** The picture shown when /services is shared (1200x630, one per language). */
    public function indexImage(): string
    {
        return asset('images/share/services-'.(app()->getLocale() === 'ar' ? 'ar' : 'en').'.png');
    }

    /** @param Collection<int, SoftwareProduct> $products */
    public function indexGraph(Collection $products): array
    {
        $url = route('services.index');

        return [
            [
                '@type' => 'CollectionPage',
                'name' => __('software.share_title'),
                'description' => $this->indexDescription($products),
                'url' => $url,
                'inLanguage' => app()->getLocale(),
                'mainEntity' => [
                    '@type' => 'ItemList',
                    'itemListElement' => $products->values()->map(fn (SoftwareProduct $p, int $i) => [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'url' => $p->purchaseUrl(),
                        'name' => $p->localized('name'),
                    ])->all(),
                ],
            ],
            $this->breadcrumb([[__('software.home'), url('/')], [__('software.title'), $url]]),
        ];
    }

    /** @param Collection<int, SoftwareProduct> $products */
    public function proIndexGraph(Collection $products): array
    {
        $url = route('services.pro');
        $items = [];

        foreach (config('pro_systems', []) as $system => $config) {
            $items[] = ['url' => route('services.pro.show', $system), 'name' => __($config['lang'].'.name')];
        }
        foreach ($products as $product) {
            $items[] = ['url' => $product->purchaseUrl(), 'name' => $product->localized('name')];
        }

        return [
            [
                '@type' => 'CollectionPage',
                'name' => __('software.choose.pro_page_title'),
                'description' => __('software.choose.pro_meta_description'),
                'url' => $url,
                'inLanguage' => app()->getLocale(),
                'mainEntity' => [
                    '@type' => 'ItemList',
                    'itemListElement' => array_map(fn (array $item, int $i) => [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'url' => $item['url'],
                        'name' => $item['name'],
                    ], $items, array_keys($items)),
                ],
            ],
            $this->breadcrumb([
                [__('software.home'), url('/')],
                [__('software.title'), route('services.index')],
                [__('software.groups.pro'), $url],
            ]),
        ];
    }

    /** @param array{lang: string, price?: int|float, currency?: string} $config */
    public function proSystemGraph(string $system, array $config): array
    {
        $lang = $config['lang'];
        $url = route('services.pro.show', $system);
        $name = __($lang.'.name');
        $modules = __($lang.'.modules');
        $faqItems = __($lang.'.faq');

        $app = [
            '@type' => 'SoftwareApplication',
            '@id' => $url.'#product',
            'name' => $name,
            'description' => __($lang.'.meta_description'),
            'url' => $url,
            'inLanguage' => app()->getLocale(),
            'image' => $this->indexImage(),
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web, Windows, Linux, Android, iOS',
            'brand' => ['@type' => 'Brand', 'name' => 'Musoftware'],
            'publisher' => ['@type' => 'Organization', 'name' => 'Musoftware', 'url' => url('/')],
        ];

        if (is_array($modules) && $modules !== []) {
            $app['featureList'] = array_values(array_filter(array_column($modules, 'title')));
        }
        if (isset($config['price'])) {
            $app['offers'] = [
                '@type' => 'Offer',
                'name' => $name,
                'url' => $url,
                'price' => $this->number((float) $config['price']),
                'priceCurrency' => $config['currency'] ?? 'EGP',
                'availability' => 'https://schema.org/InStock',
            ];
        }

        $graph = [
            $app,
            $this->breadcrumb([
                [__('software.home'), url('/')],
                [__('software.title'), route('services.index')],
                [__('software.groups.pro'), route('services.pro')],
                [$name, $url],
            ]),
        ];

        if (is_array($faqItems) && $faqItems !== []) {
            $graph[] = [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn (array $item) => [
                    '@type' => 'Question',
                    'name' => $item['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
                ], $faqItems),
            ];
        }

        return $graph;
    }

    /** @param array<int, array{slug: string, title: string, summary: string}> $chapters */
    public function proDocsIndexGraph(string $system, string $lang, array $chapters): array
    {
        $url = route('services.pro.docs', $system);
        $name = __($lang.'.name');

        return [
            [
                '@type' => 'CollectionPage',
                'name' => __('software.docs.page_title', ['name' => $name]),
                'description' => __('software.docs.meta_description', ['name' => $name]),
                'url' => $url,
                'inLanguage' => app()->getLocale(),
                'mainEntity' => [
                    '@type' => 'ItemList',
                    'itemListElement' => array_map(fn (array $chapter, int $i) => [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'name' => $chapter['title'],
                        'url' => route('services.pro.docs.show', [$system, $chapter['slug']]),
                    ], $chapters, array_keys($chapters)),
                ],
            ],
            $this->breadcrumb([
                [__('software.home'), url('/')],
                [__('software.title'), route('services.index')],
                [__('software.groups.pro'), route('services.pro')],
                [$name, route('services.pro.show', $system)],
                [__('software.docs.title'), $url],
            ]),
        ];
    }

    /** @param array{title: string, summary: string} $page */
    public function proDocsChapterGraph(string $system, string $lang, string $slug, array $page): array
    {
        $docsUrl = route('services.pro.docs', $system);
        $url = route('services.pro.docs.show', [$system, $slug]);
        $name = __($lang.'.name');

        return [
            [
                '@type' => 'TechArticle',
                'headline' => $page['title'],
                'description' => $page['summary'] ?: __('software.docs.meta_description', ['name' => $name]),
                'url' => $url,
                'inLanguage' => app()->getLocale(),
                'isPartOf' => ['@type' => 'WebPage', 'name' => __('software.docs.page_title', ['name' => $name]), 'url' => $docsUrl],
                'author' => ['@type' => 'Organization', 'name' => 'Musoftware', 'url' => url('/')],
                'publisher' => ['@type' => 'Organization', 'name' => 'Musoftware', 'url' => url('/')],
            ],
            $this->breadcrumb([
                [__('software.home'), url('/')],
                [__('software.title'), route('services.index')],
                [__('software.groups.pro'), route('services.pro')],
                [$name, route('services.pro.show', $system)],
                [__('software.docs.title'), $docsUrl],
                [$page['title'], $url],
            ]),
        ];
    }

    /** A free tool page: the tool as a free web app, its FAQ and the breadcrumb. */
    public function toolGraph(string $slug): array
    {
        $url = FreeTools::url($slug);
        $copy = __("free_tools.tools.{$slug}");

        return [
            [
                '@type' => 'WebApplication',
                'name' => $copy['name'],
                'description' => $copy['description'],
                'url' => $url,
                'inLanguage' => app()->getLocale(),
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Any',
                'isAccessibleForFree' => true,
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EGP'],
                'publisher' => ['@type' => 'Organization', 'name' => 'Musoftware', 'url' => url('/')],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn (array $item) => [
                    '@type' => 'Question',
                    'name' => $item['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
                ], $copy['faq']),
            ],
            $this->breadcrumb([[__('software.home'), url('/')], [__('free_tools.section.title'), route('services.tools.index')], [$copy['name'], $url]]),
        ];
    }

    /** @return array<int, array<string, mixed>> the page that lists every free tool */
    public function toolsHubGraph(): array
    {
        $url = route('services.tools.index');

        return [
            [
                '@type' => 'CollectionPage',
                'name' => __('free_tools.hub.heading'),
                'description' => __('free_tools.hub.description'),
                'url' => $url,
                'inLanguage' => app()->getLocale(),
                'mainEntity' => [
                    '@type' => 'ItemList',
                    'itemListElement' => array_map(fn (string $slug, int $index) => [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'name' => __("free_tools.tools.{$slug}.name"),
                        'url' => FreeTools::url($slug),
                    ], FreeTools::slugs(), array_keys(FreeTools::slugs())),
                ],
            ],
            $this->breadcrumb([[__('software.home'), url('/')], [__('free_tools.section.title'), $url]]),
        ];
    }

    /** One JSON-LD block that is safe to print inside a script tag. */
    public function toJson(array $graph): string
    {
        return json_encode(
            ['@context' => self::SCHEMA, '@graph' => $graph],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
        );
    }

    /** A plain Markdown copy of the page for AI assistants. */
    public function markdown(SoftwareProduct $product): string
    {
        $copy = $product->landingCopy();
        $lines = ['# '.$product->localized('name'), '', '> '.$product->localized('tagline'), '', $this->description($product), ''];
        $lines[] = '- '.__('software.md_page').': '.$product->purchaseUrl();
        $lines[] = '- '.__('software.md_price').': '.$this->priceText($product);

        foreach ($copy['overview']['items'] ?? [] as $item) {
            $lines[] = '- '.$item['title'].': '.$item['body'];
        }

        $lines = array_merge($lines, $this->markdownPlans($product), $this->markdownDetails($copy), $this->markdownFaq($copy));

        return implode("\n", $lines)."\n";
    }

    public function priceText(SoftwareProduct $product): string
    {
        $currency = $product->saleCurrency();
        $period = $product->periodLabel();
        $price = $product->hasPlans() ? __('software.from').' '.$product->money($product->startingPrice()) : $product->money($product->salePrice());

        $usd = $product->approxUsdLabel($product->hasPlans() ? $product->startingPrice() : $product->salePrice());

        return trim("{$price} {$currency} ".($usd ? "{$usd} " : '').$period);
    }

    /** "P1Y" for yearly products, null for one-time payments. */
    public function billingDuration(SoftwareProduct $product): ?string
    {
        $period = $product->landingCopy('en')['plans']['period'] ?? null;

        return $period ? null : 'P1Y';
    }

    private function product(SoftwareProduct $product, string $url): array
    {
        $isApp = $product->group() === 'apps';
        $isProgram = $product->serial_software_id || $product->releases()->exists() || $isApp;
        $images = array_values(array_filter([...$product->galleryUrlsFor(), $product->imageUrl()]));
        $data = [
            '@type' => $isProgram ? 'SoftwareApplication' : 'Service',
            '@id' => $url.'#product',
            'name' => $product->localized('name'),
            'description' => $this->description($product),
            'url' => $url,
            'inLanguage' => app()->getLocale(),
            'image' => $images,
            'brand' => ['@type' => 'Brand', 'name' => 'Musoftware'],
            'offers' => $this->offers($product, $url),
        ];

        if ($isProgram) {
            $data += $this->applicationFields($product, $isApp);
        } else {
            $data['provider'] = ['@type' => 'Organization', 'name' => 'Musoftware', 'url' => url('/')];
            $data['serviceType'] = $product->localized('tagline');
        }

        $video = $this->video($product, $url);
        if ($video) {
            $data['subjectOf'] = $video;
        }

        return $data;
    }

    private function applicationFields(SoftwareProduct $product, bool $isApp = false): array
    {
        $features = $product->landingCopy()['details']['list'] ?? [];
        $category = $isApp
            ? (in_array($product->slug, self::GAME_SLUGS, true) ? 'GameApplication' : 'MobileApplication')
            : 'BusinessApplication';
        $fields = [
            'applicationCategory' => $category,
            'operatingSystem' => $isApp ? 'Android' : 'Windows 10, Windows 11, macOS',
            'screenshot' => $product->galleryUrlsFor(),
        ];

        if ($version = $product->latestRelease()?->version) {
            $fields['softwareVersion'] = $version;
        }
        if ($features) {
            $fields['featureList'] = $features;
        }

        return $fields;
    }

    private function offers(SoftwareProduct $product, string $url): array
    {
        $plans = $product->hasPlans() ? $product->planList() : [['name' => $product->localized('name'), 'price' => $product->salePrice()]];

        $offers = array_map(fn (array $plan) => $this->offer($product, $url, $plan), $plans);

        return count($offers) === 1 ? $offers[0] : [
            '@type' => 'AggregateOffer',
            'priceCurrency' => $product->saleCurrency(),
            'lowPrice' => $this->number($product->startingPrice()),
            'highPrice' => $this->number((float) max(array_column($plans, 'price'))),
            'offerCount' => count($offers),
            'offers' => $offers,
        ];
    }

    private function offer(SoftwareProduct $product, string $url, array $plan): array
    {
        $price = $this->number((float) $plan['price']);
        $offer = [
            '@type' => 'Offer',
            'name' => $plan['name'],
            'url' => $url,
            'price' => $price,
            'priceCurrency' => $product->saleCurrency(),
            'availability' => 'https://schema.org/InStock',
        ];

        if ($duration = $this->billingDuration($product)) {
            $offer['priceSpecification'] = [
                '@type' => 'UnitPriceSpecification',
                'price' => $price,
                'priceCurrency' => $product->saleCurrency(),
                'billingDuration' => $duration,
            ];
        }

        return $offer;
    }

    private function video(SoftwareProduct $product, string $url): ?array
    {
        $content = $product->videoFileUrl() ?: $product->embedUrl();
        if (! $content) {
            return null;
        }

        return array_filter([
            '@type' => 'VideoObject',
            'name' => $product->localized('name'),
            'description' => $this->description($product),
            'thumbnailUrl' => $product->posterUrl() ?: $this->ogImage($product),
            'uploadDate' => ($product->updated_at ?? now())->toIso8601String(),
            $product->videoFileUrl() ? 'contentUrl' : 'embedUrl' => $content,
        ]);
    }

    private function faq(SoftwareProduct $product): ?array
    {
        $items = $product->landingCopy()['faq']['items'] ?? [];
        if (! $items) {
            return null;
        }

        return [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn (array $item) => [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
            ], $items),
        ];
    }

    /** @param array<int, array{0: string, 1: string}> $crumbs */
    private function breadcrumb(array $crumbs): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn (array $crumb, int $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $crumb[0],
                'item' => $crumb[1],
            ], $crumbs, array_keys($crumbs)),
        ];
    }

    private function number(float $value): string
    {
        return number_format($value, 2, '.', '');
    }

    private function markdownPlans(SoftwareProduct $product): array
    {
        if (! $product->hasPlans()) {
            return [];
        }

        $lines = ['', '## '.__('software.choose_plan')];
        foreach ($product->planList() as $plan) {
            $lines[] = "- **{$plan['name']}**: {$product->money((float) $plan['price'])} {$product->saleCurrency()} ".($product->approxUsdLabel((float) $plan['price']) ? $product->approxUsdLabel((float) $plan['price']).' ' : '').$product->periodLabel().(empty($plan['description']) ? '' : ' - '.$plan['description']);
            foreach ($plan['features'] as $feature) {
                $lines[] = "  - {$feature}";
            }
        }

        return $lines;
    }

    private function markdownDetails(array $copy): array
    {
        $details = $copy['details'] ?? [];
        if (! $details) {
            return [];
        }

        $lines = ['', '## '.($details['title'] ?? ''), ''];
        foreach ($details['paragraphs'] ?? [] as $paragraph) {
            $lines[] = $paragraph;
            $lines[] = '';
        }
        foreach ($details['list'] ?? [] as $item) {
            $lines[] = '- '.$item;
        }

        return $lines;
    }

    private function markdownFaq(array $copy): array
    {
        $faq = $copy['faq'] ?? [];
        if (empty($faq['items'])) {
            return [];
        }

        $lines = ['', '## '.($faq['title'] ?? '')];
        foreach ($faq['items'] as $item) {
            array_push($lines, '', '**'.$item['q'].'**', $item['a']);
        }

        return $lines;
    }
}

<?php

namespace App\Support;

/**
 * Site-wide structured data for Musoftware:
 * Organization + ProfessionalService (LocalBusiness) serving Suez, Cairo, Egypt and the Arab region.
 */
class SiteSchema
{
    public static function json(): string
    {
        $home = url('/');
        $logo = asset('images/default-meta.png');

        $areasServed = [
            ['@type' => 'City', 'name' => 'Suez'],
            ['@type' => 'City', 'name' => 'Cairo'],
            ['@type' => 'City', 'name' => 'Giza'],
            ['@type' => 'City', 'name' => 'Alexandria'],
            ['@type' => 'Country', 'name' => 'Egypt'],
            ['@type' => 'Country', 'name' => 'Saudi Arabia'],
            ['@type' => 'Country', 'name' => 'United Arab Emirates'],
            ['@type' => 'Country', 'name' => 'Kuwait'],
            ['@type' => 'Country', 'name' => 'Qatar'],
            ['@type' => 'Country', 'name' => 'Oman'],
        ];

        $offerCatalog = [
            '@type' => 'OfferCatalog',
            'name' => 'Software Development & Systems Engineering',
            'itemListElement' => [
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Custom ERP, Accounting & Inventory Systems']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Web Applications & Multi-Tenant SaaS Platforms']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Android & iOS Mobile App Development (Flutter)']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Windows Desktop Software & Business Automation']],
            ],
        ];

        return json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => ['Organization', 'OnlineBusiness'],
                    '@id' => $home.'#organization',
                    'name' => 'Musoftware',
                    'alternateName' => ['Musoftwares', 'موسوفت', 'موسوفت ويرز'],
                    'description' => 'Online software engineering studio in Egypt building custom websites, online stores, ERP & accounting systems, mobile apps, and Windows desktop software for clients across Suez, Cairo, Egypt, Saudi Arabia, UAE, and the Arab world.',
                    'url' => $home,
                    'logo' => $logo,
                    'image' => $logo,
                    'telephone' => '+201015218548',
                    'priceRange' => '$$',
                    'founder' => ['@type' => 'Person', 'name' => 'Mahmoud Amin', 'url' => url('/about/mahmoud-amin')],
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Suez',
                        'addressRegion' => 'Suez Governorate',
                        'addressCountry' => 'EG',
                    ],
                    'areaServed' => $areasServed,
                    'knowsAbout' => [
                        'تصميم مواقع إلكترونية',
                        'تصميم متاجر إلكترونية',
                        'تطوير تطبيقات موبايل',
                        'أنظمة ERP وحسابات ومخازن',
                        'برامج سطح مكتب ويندوز',
                        'Custom Web Application Development',
                        'Laravel',
                        'React',
                        'Flutter',
                    ],
                    'hasOfferCatalog' => $offerCatalog,
                    'contactPoint' => [[
                        '@type' => 'ContactPoint',
                        'contactType' => 'sales',
                        'telephone' => '+201015218548',
                        'availableLanguage' => ['ar', 'en'],
                        'areaServed' => ['EG', 'SA', 'AE', 'KW', 'QA', 'OM'],
                    ]],
                    'sameAs' => [
                        'https://github.com/musoftware',
                        'https://www.facebook.com/mahmoudmu1992/',
                        'https://www.instagram.com/mahmoudmu1992/',
                        'https://x.com/MusoftwareUno',
                        'https://www.linkedin.com/in/musoftwareuno/',
                        'https://www.softpedia.com/publisher/MUSoftware-91458.html',
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $home.'#website',
                    'name' => 'Musoftware',
                    'alternateName' => 'موسوفت',
                    'url' => $home,
                    'inLanguage' => ['ar', 'en'],
                    'publisher' => ['@id' => $home.'#organization'],
                ],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?: '{}';
    }
}

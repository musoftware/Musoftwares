<?php

namespace Modules\SoftwareStore\Database\Seeders;

/**
 * The offline Android apps (Android_Projects/SYSTEMs). The owner's model (2026-12-02): the apps are free to use,
 * from the APK gallery in the Musoftwares app with a website account, and /services sells each app's source code
 * (the product's release file is the source zip). A 24-hour browser trial is in public/apps/{slug}.
 * Every page is built from a short per-app text plus shared blocks. The facts come from the apps' code and tests;
 * nothing here promises what the apps do not do (no sync between phones, no tax e-invoice, tested on Android only).
 */
class PhoneAppsCatalog
{
    /** Program names in the serial system; each app sends its own (AppConfig.programName). */
    public const SERIAL_NAMES = [
        'debt-book-app' => 'Kashkol',
        'mobile-cashier-app' => 'Dorg',
        'tutor-book-app' => 'Sabbora',
        'gameya-app' => 'Gameyati',
        'workers-wages-app' => 'Yawmeya',
        'rent-book-app' => 'Igari',
        'invoices-quotes-app' => 'Bayan',
        'farm-records-app' => 'Ezba',
        'bride-trousseau-app' => 'Gehazy',
        'child-vaccines-app' => 'Tateemati',
        'home-medicines-app' => 'Dawaya',
        'study-planner-app' => 'Mozakrty',
        'quran-memorizer-app' => 'Hafez',
        'diet-water-app' => 'Reshaqa',
        'farm-irrigation-app' => 'Gheet',
        'law-office-app' => 'Maktaby',
        'therapy-center-app' => 'Mawaeed',
        'car-workshop-app' => 'Warshty',
        'gym-members-app' => 'Gymy',
        'real-estate-broker-app' => 'Semsar',
        'maintenance-visits-app' => 'Sianty',
        'kids-nursery-app' => 'Hadanty',
        'building-expenses-app' => 'Emaratna',
        'home-budget-app' => 'Masrofy',
        'localdrop-app' => 'LocalDrop',
        'iptv-player-app' => 'Forga',
        'fanar-app' => 'Fanar',
        'dawwar-app' => 'Dawwar',
        'rassa-app' => 'Rassa',
        'alli-app' => 'Alli',
        'sikka-app' => 'Sikka',
        'makhzan-app' => 'Makhzan',
    ];

    /**
     * Paid parts of a free app, each a license record of its own that the app checks before the paid action
     * (owner, 2026-12-05: in the IPTV app watching is free, downloading and recording cost 25 EGP a month).
     */
    public const PAID_PARTS = [
        'ForgaDownloads' => ['price' => 25, 'currency' => 'EGP', 'billing_cycle' => 'monthly'],
    ];

    /** Every program name the phone license check accepts. */
    public static function licensePrograms(): array
    {
        return [...array_values(self::SERIAL_NAMES), ...array_keys(self::PAID_PARTS)];
    }

    /** Where the website hands a sign-in code back to an app; each app registers this scheme on Android. */
    public static function callbackUrl(string $program): string
    {
        return 'musoftwares-'.strtolower($program).'://auth';
    }

    /** The Android package of a phone app product (its APK gallery entry), or null for any other product. */
    public static function packageName(string $slug): ?string
    {
        $program = self::SERIAL_NAMES[$slug] ?? null;

        return $program ? 'com.musoftwares.'.strtolower($program) : null;
    }

    /** The product slug of a phone app's Android package (the reverse of packageName), or null for any other package. */
    public static function slugForPackage(?string $package): ?string
    {
        foreach (self::SERIAL_NAMES as $slug => $program) {
            if ($package === self::packageName($slug)) {
                return $slug;
            }
        }

        return null;
    }

    /** Price of each app's source code in EGP (10 times the yearly price the apps first had). */
    public const PRICES = [
        'debt-book-app' => 3000,
        'mobile-cashier-app' => 6000,
        'tutor-book-app' => 3500,
        'gameya-app' => 2500,
        'workers-wages-app' => 3500,
        'rent-book-app' => 4000,
        'invoices-quotes-app' => 4000,
        'farm-records-app' => 4500,
        'bride-trousseau-app' => 2500,
        'child-vaccines-app' => 3000,
        'home-medicines-app' => 3000,
        'study-planner-app' => 3000,
        'quran-memorizer-app' => 3000,
        'diet-water-app' => 3000,
        'farm-irrigation-app' => 4000,
        'law-office-app' => 5000,
        'therapy-center-app' => 6000,
        'car-workshop-app' => 4500,
        'gym-members-app' => 4000,
        'real-estate-broker-app' => 4000,
        'maintenance-visits-app' => 3500,
        'kids-nursery-app' => 3500,
        'building-expenses-app' => 3000,
        'home-budget-app' => 2500,
        'localdrop-app' => 3000,
        'iptv-player-app' => 6000,
        'fanar-app' => 4000,
        'dawwar-app' => 4000,
        'rassa-app' => 4000,
        'alli-app' => 4000,
        'sikka-app' => 6000,
        'makhzan-app' => 4000,
    ];

    /** The code is bought once, so the price label must not fall back to "per year". */
    private const PERIOD = ['en' => 'one payment', 'ar' => 'دفعة واحدة'];

    private const FIRST_SORT_ORDER = 40;

    public static function programs(): array
    {
        $programs = [];
        foreach (array_values(self::apps()) as $i => $app) {
            $programs[] = self::build($app, self::FIRST_SORT_ORDER + $i);
        }

        return $programs;
    }

    private static function build(array $app, int $order): array
    {
        $slug = $app['slug'];

        return [
            'slug' => $slug,
            'sort_order' => $order,
            'image_path' => "images/software/{$slug}/icon.png",
            'name_en' => $app['name_en'],
            'name_ar' => $app['name_ar'],
            'tagline_en' => $app['en']['tagline'],
            'tagline_ar' => $app['ar']['tagline'],
            'description_en' => $app['en']['tagline'],
            'description_ar' => $app['ar']['tagline'],
            'price' => self::PRICES[$slug],
            'currency' => 'EGP',
            'gallery' => array_map(fn (int $n) => "images/software/{$slug}/{$n}.webp", range(1, 3)),
            'theme' => [
                'colors' => $app['colors'],
                'sections' => ['overview', 'problems', 'showcase', 'pillars', 'steps', 'metrics', 'gallery', 'details', 'faq'],
            ],
            'landing' => ['ar' => self::page($app, 'ar'), 'en' => self::page($app, 'en')],
        ];
    }

    private static function page(array $app, string $lang): array
    {
        $copy = $app[$lang];
        // an app that is not like the others (not Flutter, or not fully offline) replaces the shared blocks that would be untrue for it
        $shared = array_replace(self::shared($lang), $copy['shared'] ?? []);

        return [
            'kicker' => $copy['kicker'],
            'headline' => $copy['headline'],
            'subheadline' => $copy['subheadline'],
            'overview' => ['title' => $shared['overview_title'], 'items' => [
                ['title' => $shared['who'], 'body' => $copy['who']],
                ...$shared['overview'],
            ]],
            'problems' => ['kicker' => $copy['problems_kicker'], 'title' => $copy['problems_title'], 'items' => $copy['problems']],
            'showcase' => ['kicker' => $shared['showcase_kicker'], 'title' => $copy['showcase_title'], 'items' => $copy['showcase']],
            'pillars' => ['kicker' => $shared['pillars_kicker'], 'title' => $copy['pillars_title'], 'items' => [...$copy['pillars'], ...$shared['pillars']]],
            'steps' => $shared['steps'],
            'metrics' => ['kicker' => $shared['metrics_kicker'], 'title' => $shared['metrics_title'], 'items' => [...$copy['metrics'], ...$shared['metrics']]],
            'gallery' => ['title' => $shared['gallery']],
            'plans' => ['period' => self::PERIOD[$lang]],
            'details' => ['title' => $shared['details_title'], 'paragraphs' => [...$copy['details'], $shared['details']], 'list_title' => $shared['list_title'], 'list' => $copy['list']],
            'faq' => ['title' => $shared['faq_title'], 'items' => [...$copy['faq'], ...$shared['faq']]],
            'cta' => ['kicker' => $shared['cta_kicker'], 'title' => $copy['cta_title'], 'body' => $shared['cta_body']],
        ];
    }

    /** What is true of every app: the free app, the code you buy, the data, building it under your name. */
    private static function shared(string $lang): array
    {
        return [
            'ar' => [
                'overview_title' => 'اعرف كل حاجة في دقيقة',
                'who' => 'التطبيق مناسب لمين؟',
                'overview' => [
                    ['title' => 'إيه اللي بتشتريه هنا؟', 'body' => 'الكود المصدري الكامل للتطبيق (Flutter) مع الأجزاء المشتركة ودليل البناء، تبني منه نسخة باسمك ولوجو نشاطك. التطبيق نفسه مجاني للاستخدام من معرض التطبيقات في تطبيق Musoftwares.'],
                    ['title' => 'بعد الدفع إيه اللي بيحصل؟', 'body' => 'بيظهرلك رابط تنزيل ملف الكود على طول. ولو محتاج مساعدة في تغيير الاسم أو النشر على جوجل بلاي، بنسعّرها حسب الطلب.'],
                ],
                'showcase_kicker' => 'شاشات التطبيق',
                'pillars_kicker' => 'اللي بيفرق الكود ده',
                'pillars' => [
                    ['icon' => 'check', 'title' => 'كود نضيف ومختبر', 'body' => 'Flutter بقواعد مكتوبة، واختبارات آلية على كل الحسابات، ومن غير سيرفر: كل البيانات على الموبايل.'],
                ],
                'steps' => ['kicker' => 'خطوات البداية', 'title' => 'من التجربة لتطبيق باسمك', 'items' => [
                    ['title' => 'جرّبه ببلاش', 'body' => 'نزّله مجاناً من معرض التطبيقات، أو جرّبه في المتصفح 24 ساعة ببيانات تجريبية.'],
                    ['title' => 'اشتري الكود', 'body' => 'دفعة واحدة، وملف الكود بينزل بعد الدفع على طول.'],
                    ['title' => 'غيّر الاسم واللوجو', 'body' => 'الاسم والألوان والأيقونة واسم الباكدج، ودليل البناء بيشرح كل خطوة.'],
                    ['title' => 'ابنيه وانشره', 'body' => 'اعمل APK بمفتاحك أو انشره على جوجل بلاي باسمك.'],
                ]],
                'metrics_kicker' => 'ملخص',
                'metrics_title' => 'الكود في أرقام',
                'metrics' => [['value' => '0', 'label' => 'سيرفر محتاجه: التطبيق شغال كله على الموبايل']],
                'gallery' => 'صور من التطبيق',
                'details_title' => 'تفاصيل الكود',
                'details' => 'الملف فيه التطبيق والأجزاء المشتركة: الحفظ على الموبايل، والنسخة الاحتياطية، وواتساب، وورق PDF، والشكل العربي، واختبارات الحسابات. مفيش مزامنة بين أكتر من موبايل، والتطبيق متجرب على أندرويد بس.',
                'list_title' => 'اللي التطبيق بيعمله',
                'faq_title' => 'أسئلة شائعة',
                'faq' => [
                    ['q' => 'التطبيق نفسه بفلوس؟', 'a' => 'لا، استخدامه مجاني من معرض التطبيقات في تطبيق Musoftwares بحسابك على الموقع. الصفحة دي لبيع الكود المصدري.'],
                    ['q' => 'أقدر أنشره باسمي؟', 'a' => 'أيوه، بعد ما تشتري الكود تغيّر الاسم واللوجو والألوان وتنشره باسمك. نسخة الكود بتشتغل من غير دخول ولا اشتراك عندنا.'],
                    ['q' => 'محتاج إيه عشان أبنيه؟', 'a' => 'Flutter وبرنامج أندرويد ستوديو على جهازك. دليل البناء جوه الملف خطوة بخطوة.'],
                    ['q' => 'بيشتغل على آيفون؟', 'a' => 'الكود Flutter فممكن يتبني لآيفون، بس احنا جربناه واختبرناه على أندرويد بس.'],
                    ['q' => 'البيانات بتتخزن فين؟', 'a' => 'على موبايل المستخدم بس، ومفيش سيرفر. النسخة الاحتياطية ملف بيبعته لنفسه وبيرجّعه على أي موبايل.'],
                    ['q' => 'عايز تعديل أو إضافة؟', 'a' => 'أي تعديل أو إضافة بنسعّرها حسب الطلب. كلمنا واتساب.'],
                ],
                'cta_kicker' => 'ابدأ النهارده',
                'cta_body' => 'جرّب التطبيق ببلاش، ولما يعجبك اشتري الكود وابنيه باسمك.',
            ],
            'en' => [
                'overview_title' => 'Understand everything in one minute',
                'who' => 'Who is the app for?',
                'overview' => [
                    ['title' => 'What do you buy here?', 'body' => 'The full source code of the app (Flutter) with the shared parts and a build guide, to build your own copy with your name and logo. The app itself is free to use from the apps gallery in the Musoftwares app.'],
                    ['title' => 'What happens after payment?', 'body' => 'The download link of the code file appears right away. If you need help changing the name or publishing on Google Play, we price it on request.'],
                ],
                'showcase_kicker' => 'App screens',
                'pillars_kicker' => 'What makes this code different',
                'pillars' => [
                    ['icon' => 'check', 'title' => 'Clean, tested code', 'body' => 'Flutter with written rules, automated tests on every calculation, and no server: all data stays on the phone.'],
                ],
                'steps' => ['kicker' => 'Getting started', 'title' => 'From the trial to an app under your name', 'items' => [
                    ['title' => 'Try it for free', 'body' => 'Download it free from the apps gallery, or try it in the browser for 24 hours with sample data.'],
                    ['title' => 'Buy the code', 'body' => 'One payment, and the code file downloads right after.'],
                    ['title' => 'Change the name and logo', 'body' => 'Name, colours, icon and package name; the build guide explains each step.'],
                    ['title' => 'Build and publish', 'body' => 'Make an APK with your own key or publish it on Google Play under your name.'],
                ]],
                'metrics_kicker' => 'Summary',
                'metrics_title' => 'The code in numbers',
                'metrics' => [['value' => '0', 'label' => 'Servers needed: the whole app runs on the phone']],
                'gallery' => 'Pictures of the app',
                'details_title' => 'Code details',
                'details' => 'The file has the app and the shared parts: storage on the phone, backup, WhatsApp, PDF papers, the Arabic look and the tests of the calculations. There is no sync between phones, and the app is tested on Android only.',
                'list_title' => 'What the app does',
                'faq_title' => 'Common questions',
                'faq' => [
                    ['q' => 'Is the app itself paid?', 'a' => 'No, it is free to use from the apps gallery in the Musoftwares app with your website account. This page sells the source code.'],
                    ['q' => 'Can I publish it under my name?', 'a' => 'Yes, after buying the code you change the name, logo and colours and publish it under your name. The code copy runs with no sign-in and no license from us.'],
                    ['q' => 'What do I need to build it?', 'a' => 'Flutter and Android Studio on your computer. The build guide in the file goes step by step.'],
                    ['q' => 'Does it work on iPhone?', 'a' => 'The code is Flutter, so it can be built for iPhone, but we have tried and tested it on Android only.'],
                    ['q' => 'Where is the data stored?', 'a' => 'On the user\'s phone only, with no server. A backup is a file the user sends to themselves and restores on any phone.'],
                    ['q' => 'Do you want a change or an addition?', 'a' => 'Any change or addition is priced on request. Message us on WhatsApp.'],
                ],
                'cta_kicker' => 'Start today',
                'cta_body' => 'Try the app for free, and when you like it buy the code and build it under your name.',
            ],
        ][$lang];
    }

    /** @return array<string, array<string, mixed>> */
    private static function apps(): array
    {
        return [
            'debt-book-app' => PhoneAppsCopyShops::debtBook(),
            'mobile-cashier-app' => PhoneAppsCopyShops::pocketCashier(),
            'tutor-book-app' => PhoneAppsCopyPeople::tutorBook(),
            'gameya-app' => PhoneAppsCopyPeople::gameya(),
            'workers-wages-app' => PhoneAppsCopyPeople::workersDaily(),
            'rent-book-app' => PhoneAppsCopyProperty::rentBook(),
            'invoices-quotes-app' => PhoneAppsCopyShops::invoicesQuotes(),
            'farm-records-app' => PhoneAppsCopyProperty::farmRecords(),
            'bride-trousseau-app' => PhoneAppsCopyFamily::brideTrousseau(),
            'child-vaccines-app' => PhoneAppsCopyFamily::childVaccines(),
            'home-medicines-app' => PhoneAppsCopyFamily::homeMedicines(),
            'study-planner-app' => PhoneAppsCopyLife::studyPlanner(),
            'quran-memorizer-app' => PhoneAppsCopyLife::quranMemorizer(),
            'diet-water-app' => PhoneAppsCopyLife::dietWater(),
            'farm-irrigation-app' => PhoneAppsCopyLife::farmIrrigation(),
            'law-office-app' => PhoneAppsCopyWork::lawOffice(),
            'therapy-center-app' => PhoneAppsCopyWork::therapyCenter(),
            'car-workshop-app' => PhoneAppsCopyWork::carWorkshop(),
            'gym-members-app' => PhoneAppsCopyWork::gymMembers(),
            'real-estate-broker-app' => PhoneAppsCopyWork::realEstateBroker(),
            'maintenance-visits-app' => PhoneAppsCopyWork::maintenanceVisits(),
            'kids-nursery-app' => PhoneAppsCopyWork::kidsNursery(),
            'building-expenses-app' => PhoneAppsCopyHome::buildingFund(),
            'home-budget-app' => PhoneAppsCopyHome::homeBudget(),
            'localdrop-app' => PhoneAppsCopyTools::localDrop(),
            'iptv-player-app' => PhoneAppsCopyIptv::forga(),
            'fanar-app' => PhoneAppsCopyGames::fanar(),
            'dawwar-app' => PhoneAppsCopyGames::dawwar(),
            'rassa-app' => PhoneAppsCopyScoreGames::rassa(),
            'alli-app' => PhoneAppsCopyScoreGames::alli(),
            'sikka-app' => PhoneAppsCopySikka::sikka(),
            'makhzan-app' => PhoneAppsCopyGames::makhzan(),
        ];
    }
}

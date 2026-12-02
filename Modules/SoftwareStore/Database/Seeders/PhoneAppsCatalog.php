<?php

namespace Modules\SoftwareStore\Database\Seeders;

/**
 * The offline Android apps (Android_Projects/SYSTEMs): one yearly license per phone, checked by the serial system,
 * a 24-hour browser trial in public/apps/{slug}, and the APK as the product's release file.
 * Every page is built from a short per-app text plus shared blocks, so the facts about the license, data,
 * backup and phones are written once. The facts come from the apps' code and tests; nothing here is a promise
 * the apps do not keep (no sync between phones, no iPhone app, no tax e-invoice).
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
    ];

    /** Where the website hands a sign-in code back to an app; each app registers this scheme on Android. */
    public static function callbackUrl(string $program): string
    {
        return 'musoftwares-'.strtolower($program).'://auth';
    }

    /** Yearly price per phone in EGP. Kept on the license record too, so the app's buy button shows it. */
    public const PRICES = [
        'debt-book-app' => 300,
        'mobile-cashier-app' => 600,
        'tutor-book-app' => 350,
        'gameya-app' => 250,
        'workers-wages-app' => 350,
        'rent-book-app' => 400,
        'invoices-quotes-app' => 400,
        'farm-records-app' => 450,
    ];

    /** Days of the free trial a phone can start from inside the app (the browser trial is separate). */
    public const IN_APP_TRIAL_DAYS = 3;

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
        $shared = self::shared($lang, self::PRICES[$app['slug']]);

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
            'details' => ['title' => $shared['details_title'], 'paragraphs' => [...$copy['details'], $shared['details']], 'list_title' => $shared['list_title'], 'list' => $copy['list']],
            'faq' => ['title' => $shared['faq_title'], 'items' => [...$copy['faq'], ...$shared['faq']]],
            'cta' => ['kicker' => $shared['cta_kicker'], 'title' => $copy['cta_title'], 'body' => $shared['cta_body']],
        ];
    }

    /** What is true of every app: the phone, the license, the data, the backup. */
    private static function shared(string $lang, int $price): array
    {
        $source = number_format($price * 10);

        return [
            'ar' => [
                'overview_title' => 'اعرف كل حاجة في دقيقة',
                'who' => 'مناسب لمين؟',
                'overview' => [
                    ['title' => 'محتاج إيه؟', 'body' => 'موبايل أندرويد 7 أو أحدث. الإنترنت مطلوب أول مرة عشان التفعيل، وبعد كده الشغل كله من غير إنترنت.'],
                    ['title' => 'بعد الدفع إيه اللي بيحصل؟', 'body' => 'الاشتراك بيتسجل على حسابك في الموقع. نزّل التطبيق من رابط التنزيل اللي بيظهرلك بعد الدفع، وادخل فيه بنفس الحساب (جوجل أو الإيميل)، والاشتراك بيشتغل لوحده.'],
                ],
                'showcase_kicker' => 'شاشات التطبيق',
                'pillars_kicker' => 'اللي بيفرق التطبيق ده',
                'pillars' => [
                    ['icon' => 'shield', 'title' => 'بياناتك عندك انت بس', 'body' => 'كل حاجة متخزنة على موبايلك، ومفيش سيرفر بيشوفها. النسخة الاحتياطية ملف بتبعته لنفسك على جوجل درايف أو واتساب، وبترجّعه على أي موبايل.'],
                ],
                'steps' => ['kicker' => 'خطوات البداية', 'title' => 'من التجربة لأول يوم شغل', 'items' => [
                    ['title' => 'جرّبه في المتصفح', 'body' => 'زرار التجربة بيفتح التطبيق ببيانات تجريبية لمدة 24 ساعة، من غير تنزيل ولا تسجيل.'],
                    ['title' => 'اشتري الاشتراك', 'body' => 'اشتراك سنوي لموبايل واحد، والدفع أونلاين.'],
                    ['title' => 'نزّل وادخل', 'body' => 'نزّل التطبيق على موبايلك وادخل بنفس حسابك على الموقع، والاشتراك بيشتغل لوحده.'],
                    ['title' => 'ابدأ شغلك', 'body' => 'اكتب اسم نشاطك وبياناتك، واعمل نسخة احتياطية كل فترة.'],
                ]],
                'metrics_kicker' => 'ملخص',
                'metrics_title' => 'التطبيق في أرقام',
                'metrics' => [['value' => '30', 'label' => 'يوم يشتغل من غير إنترنت خالص بعد آخر تأكيد للاشتراك']],
                'gallery' => 'صور من التطبيق',
                'details_title' => 'تفاصيل التطبيق',
                'details' => 'التطبيق أندرويد بيشتغل على موبايل واحد، وبياناته على الموبايل ده. مفيش مزامنة بين أكتر من موبايل، ومفيش نسخة آيفون. النسخة الاحتياطية بتنقل البيانات لموبايل تاني.',
                'list_title' => 'اللي هتحصل عليه',
                'faq_title' => 'أسئلة شائعة',
                'faq' => [
                    ['q' => 'بيشتغل من غير إنترنت؟', 'a' => 'أيوه، الشغل اليومي كله من غير إنترنت. الإنترنت مطلوب أول مرة للتفعيل، والتطبيق بيتأكد من الاشتراك من وقت للتاني. لو فضل 30 يوم من غير إنترنت خالص هيطلب يتصل مرة واحدة.'],
                    ['q' => 'بياناتي بتروح فين؟', 'a' => 'بتفضل على موبايلك انت بس. احنا مش بنشوفها ومفيش سيرفر بيخزنها. ولو حبيت تحفظها برّه الموبايل، اعمل نسخة احتياطية وابعتها لنفسك.'],
                    ['q' => 'لو غيرت الموبايل أو ضاع؟', 'a' => 'خليك عامل نسخة احتياطية دايماً. على الموبايل الجديد نزّل التطبيق وادخل بنفس الحساب ورجّع النسخة. ولو الاشتراك لسه على الموبايل القديم، التطبيق هيسألك تنقله للموبايل الجديد بضغطة.'],
                    ['q' => 'ينفع على آيفون أو على أكتر من موبايل؟', 'a' => 'التطبيق أندرويد بس، والتجربة في المتصفح بتفتح على أي موبايل. وكل موبايل له ترخيص وبياناته لوحده، مفيش مزامنة بينهم.'],
                    ['q' => 'لما الاشتراك يخلص؟', 'a' => 'التطبيق بيقف لحد ما تجدد، وبياناتك بتفضل محفوظة زي ما هي. التجديد من زرار "جدّد الاشتراك" في الإعدادات.'],
                    ['q' => 'عايز الكود أو تعديل خاص؟', 'a' => "الكود المصدري مش جوه الاشتراك، وسعره {$source} جنيه. وأي تعديل أو تطبيق باسمك ولوجو نشاطك بنسعّره حسب الطلب. كلمنا واتساب."],
                ],
                'cta_kicker' => 'ابدأ النهارده',
                'cta_body' => 'جرّبه الأول في المتصفح، ولما يعجبك اشتري الاشتراك السنوي وفعّله على موبايلك.',
            ],
            'en' => [
                'overview_title' => 'Understand everything in one minute',
                'who' => 'Who is it for?',
                'overview' => [
                    ['title' => 'What do you need?', 'body' => 'An Android 7 or newer phone. The internet is needed once to activate; after that all the work runs without internet.'],
                    ['title' => 'What happens after payment?', 'body' => 'The license is saved on your website account. Download the app from the link shown after payment, sign in with the same account (Google or email), and the license works by itself.'],
                ],
                'showcase_kicker' => 'App screens',
                'pillars_kicker' => 'What makes this app different',
                'pillars' => [
                    ['icon' => 'shield', 'title' => 'Your data stays with you', 'body' => 'Everything is stored on your phone and no server sees it. A backup is a file you send yourself on Drive or WhatsApp, and you restore it on any phone.'],
                ],
                'steps' => ['kicker' => 'Getting started', 'title' => 'From the trial to your first working day', 'items' => [
                    ['title' => 'Try it in the browser', 'body' => 'The trial button opens the app with sample data for 24 hours, with no download and no sign-up.'],
                    ['title' => 'Buy the license', 'body' => 'A yearly license for one phone, paid online.'],
                    ['title' => 'Download and sign in', 'body' => 'Download the app on your phone and sign in with the same website account; the license works by itself.'],
                    ['title' => 'Start working', 'body' => 'Type your business name and details, and make a backup now and then.'],
                ]],
                'metrics_kicker' => 'Summary',
                'metrics_title' => 'The app in numbers',
                'metrics' => [['value' => '30', 'label' => 'Days it works with no internet at all after the last license check']],
                'gallery' => 'Pictures of the app',
                'details_title' => 'App details',
                'details' => 'The app is an Android app on one phone, and its data stays on that phone. There is no sync between phones and no iPhone version. A backup moves the data to another phone.',
                'list_title' => 'What you get',
                'faq_title' => 'Common questions',
                'faq' => [
                    ['q' => 'Does it work without internet?', 'a' => 'Yes, all the daily work runs without internet. The internet is needed once to activate, and the app checks the license now and then. After 30 days with no internet at all it asks to connect once.'],
                    ['q' => 'Where does my data go?', 'a' => 'It stays on your phone only. We do not see it and no server stores it. To keep it outside the phone, make a backup and send it to yourself.'],
                    ['q' => 'What if I change or lose my phone?', 'a' => 'Always keep a backup. On the new phone download the app, sign in with the same account and restore the backup. If the license is still on the old phone, the app offers to move it to the new phone in one tap.'],
                    ['q' => 'Does it work on iPhone or on several phones?', 'a' => 'The app is Android only; the browser trial opens on any phone. Each phone has its own license and its own data, with no sync between them.'],
                    ['q' => 'What happens when the license ends?', 'a' => 'The app stops until you renew, and your data stays as it is. Renew from the "Renew" button in the settings.'],
                    ['q' => 'Can I get the code or a custom change?', 'a' => "The source code is not part of the license and costs {$source} EGP. Any change, or an app with your own name and logo, is priced on request. Message us on WhatsApp."],
                ],
                'cta_kicker' => 'Start today',
                'cta_body' => 'Try it in the browser first, and when you like it buy the yearly license and activate it on your phone.',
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
        ];
    }
}

<?php

namespace Modules\SoftwareStore\Database\Seeders;

/**
 * Page text of the phone tools that are not like the offline record-keeping apps: LocalDrop is native Kotlin
 * (not Flutter) and keeps no records, so it replaces the shared blocks that would be untrue for it ('shared').
 * The facts come from the app's code (Android_Projects/Musoftwares/LocalDrop).
 */
class PhoneAppsCopyTools
{
    public static function localDrop(): array
    {
        return [
            'slug' => 'localdrop-app',
            'name_ar' => 'LocalDrop: نقل الملفات من غير نت',
            'name_en' => 'LocalDrop: Send Files Without Internet',
            'colors' => ['accent' => '#0b6bd3', 'ink' => '#062b55'],
            'ar' => self::localDropAr(),
            'en' => self::localDropEn(),
        ];
    }

    private static function localDropAr(): array
    {
        return [
            'tagline' => 'انقل الصور والفيديو والتطبيقات والملفات بين الموبايلات من غير نت ومن غير كابل، لأندرويد وآيفون.',
            'kicker' => 'لأي حد عايز يبعت حاجة كبيرة لموبايل جنبه',
            'headline' => 'ابعت الصور والفيديو والتطبيقات لموبايل جنبك، من غير نت.',
            'subheadline' => 'الموبايل اللي بيبعت بيعمل شبكة واي فاي صغيرة، والتاني يمسح كود QR ويستقبل. ولو التاني آيفون، بيستقبل من المتصفح من غير ما ينزّل حاجة.',
            'who' => 'أي حد عايز ينقل صور فرح أو فيديوهات أو تطبيقات لموبايل تاني، ومحلات الموبايلات اللي بتنقل للزباين.',
            'problems_kicker' => 'مشاكل النقل بين الموبايلات',
            'problems_title' => 'ليه نقل حاجة كبيرة لموبايل جنبك صعب؟',
            'problems' => [
                ['icon' => 'zap', 'title' => 'الباقة بتخلص', 'body' => 'فيديو كبير على واتساب أو تيليجرام بيستهلك الباقة مرتين: مرة وانت بترفعه ومرة وهو بينزل.'],
                ['icon' => 'file', 'title' => 'الجودة بتقل', 'body' => 'برامج الشات بتضغط الصور والفيديو، فبيوصلوا أقل جودة من الأصل.'],
                ['icon' => 'phone', 'title' => 'أندرويد وآيفون مش بيتكلموا', 'body' => 'البلوتوث بطيء، والآيفون مش بيقبل النقل المباشر من أندرويد.'],
            ],
            'showcase_title' => 'إرسال واستقبال في خطوتين',
            'showcase' => [
                ['title' => 'اختار اللي هتبعته', 'body' => 'صور، فيديو، تطبيقات متسطبة على موبايلك، صوتيات، ملفات، أو نص ورابط. تختار كذا حاجة مرة واحدة.'],
                ['title' => 'امسح الكود', 'body' => 'الموبايل التاني يمسح كود QR من LocalDrop ويتوصل لوحده. الآيفون يمسح كود الشبكة بالكاميرا ويفتح صفحة الملفات في سفاري.'],
                ['title' => 'تابع الوصول', 'body' => 'نسبة كل ملف والسرعة، والملفات بتتحفظ في مكانها: الصور في المعرض، والفيديو في الأفلام، والباقي في التنزيلات.'],
            ],
            'pillars_title' => 'نقل سريع بالجودة الأصلية',
            'pillars' => [
                ['icon' => 'zap', 'title' => 'من غير نت خالص', 'body' => 'النقل على شبكة الواي فاي اللي الموبايل بيعملها، فمش بيستهلك من الباقة حاجة.'],
                ['icon' => 'check', 'title' => 'الملف زي ما هو', 'body' => 'مفيش ضغط: الصورة والفيديو بيوصلوا بنفس الجودة والحجم.'],
                ['icon' => 'phone', 'title' => 'لأندرويد وآيفون', 'body' => 'أندرويد يستقبل من LocalDrop، والآيفون يستقبل من المتصفح من غير ما ينزّل أي تطبيق.'],
            ],
            'metrics' => [['value' => '6', 'label' => 'أنواع تتبعت: صور، فيديو، تطبيقات، صوتيات، ملفات، ونص']],
            'details' => ['الموبايل اللي بيبعت بيشغّل شبكة واي فاي محلية وصفحة صغيرة عليها الملفات، واللي بيستقبل بيتوصل بالشبكة دي بس. التطبيق محتاج أندرويد 8 أو أحدث على الموبايل اللي بيبعت.'],
            'list' => [
                'إرسال صور وفيديو وصوتيات وملفات (PDF وZIP ومستندات)',
                'إرسال التطبيقات المتسطبة على الموبايل كملفات APK، مع بحث باسم التطبيق',
                'إرسال نص أو رابط، ونسخه على الموبايل التاني',
                'كود QR يوصّل الموبايل التاني بالشبكة لوحده',
                'الآيفون يستقبل من سفاري من غير تطبيق',
                'نسبة كل ملف وسرعة النقل، وإيقاف الإرسال',
                'الملفات بتتحفظ في المعرض والأفلام والصوتيات والتنزيلات في فولدر LocalDrop',
            ],
            'faq' => [
                ['q' => 'محتاج نت أو راوتر؟', 'a' => 'لا. الموبايل اللي بيبعت بيعمل شبكة واي فاي بنفسه، واللي بيستقبل بيتوصل بيها.'],
                ['q' => 'الآيفون يقدر يبعت؟', 'a' => 'الآيفون بيستقبل من المتصفح. الإرسال بيكون من موبايل أندرويد عليه LocalDrop.'],
            ],
            'cta_title' => 'جاهز تنقل من غير ما تخلص الباقة؟',
            'shared' => [
                'overview' => [
                    ['title' => 'إيه اللي بتشتريه هنا؟', 'body' => 'الكود المصدري الكامل للتطبيق (Kotlin وJetpack Compose، أندرويد أصلي)، تبني منه نسخة باسمك ولوجو نشاطك. التطبيق نفسه مجاني من معرض التطبيقات في تطبيق Musoftwares.'],
                    ['title' => 'بعد الدفع إيه اللي بيحصل؟', 'body' => 'بيظهرلك رابط تنزيل ملف الكود على طول. ولو محتاج مساعدة في تغيير الاسم أو النشر على جوجل بلاي، بنسعّرها حسب الطلب.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'أندرويد أصلي', 'body' => 'Kotlin وJetpack Compose، من غير سيرفر ولا حساب: النقل كله بين الموبايلين.'],
                ],
                'steps' => ['kicker' => 'خطوات البداية', 'title' => 'من التجربة لتطبيق باسمك', 'items' => [
                    ['title' => 'جرّبه ببلاش', 'body' => 'نزّل التطبيق مجاناً وجرّب النقل بين موبايلين.'],
                    ['title' => 'اشتري الكود', 'body' => 'دفعة واحدة، وملف الكود بينزل بعد الدفع على طول.'],
                    ['title' => 'غيّر الاسم واللوجو', 'body' => 'الاسم والألوان والأيقونة واسم الباكدج من أندرويد ستوديو.'],
                    ['title' => 'ابنيه وانشره', 'body' => 'اعمل APK بمفتاحك أو انشره على جوجل بلاي باسمك.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'ميجا من الباقة: النقل كله من غير نت']],
                'details' => 'الملف فيه مشروع أندرويد ستوديو كامل: الشاشات، وشبكة الواي فاي المحلية، وصفحة الاستقبال للآيفون، وحفظ الملفات في أماكنها. التطبيق متجرب على أندرويد بس.',
                'faq' => [
                    ['q' => 'التطبيق نفسه بفلوس؟', 'a' => 'لا، مجاني من معرض التطبيقات في تطبيق Musoftwares. الصفحة دي لبيع الكود المصدري.'],
                    ['q' => 'أقدر أنشره باسمي؟', 'a' => 'أيوه، بعد ما تشتري الكود تغيّر الاسم واللوجو والألوان وتنشره باسمك.'],
                    ['q' => 'محتاج إيه عشان أبنيه؟', 'a' => 'أندرويد ستوديو على جهازك. افتح المشروع واعمل Build.'],
                    ['q' => 'عايز تعديل أو إضافة؟', 'a' => 'أي تعديل أو إضافة بنسعّرها حسب الطلب. كلمنا واتساب.'],
                ],
                'cta_body' => 'جرّب التطبيق ببلاش، ولما يعجبك اشتري الكود وابنيه باسمك.',
            ],
        ];
    }

    private static function localDropEn(): array
    {
        return [
            'tagline' => 'Send photos, videos, apps and files between phones with no internet and no cable, to Android and iPhone.',
            'kicker' => 'For anyone sending something big to a phone nearby',
            'headline' => 'Send photos, videos and apps to a phone next to you, with no internet.',
            'subheadline' => 'The sending phone makes a small Wi-Fi network, and the other one scans a QR code and receives. An iPhone receives in its browser without installing anything.',
            'who' => 'Anyone moving wedding photos, videos or apps to another phone, and phone shops that move files for customers.',
            'problems_kicker' => 'Moving files between phones',
            'problems_title' => 'Why is sending something big to a phone nearby hard?',
            'problems' => [
                ['icon' => 'zap', 'title' => 'Mobile data runs out', 'body' => 'A big video on WhatsApp or Telegram uses data twice: once to upload it and once to download it.'],
                ['icon' => 'file', 'title' => 'The quality drops', 'body' => 'Chat apps compress photos and videos, so they arrive worse than the original.'],
                ['icon' => 'phone', 'title' => 'Android and iPhone do not talk', 'body' => 'Bluetooth is slow, and an iPhone does not accept a direct transfer from Android.'],
            ],
            'showcase_title' => 'Send and receive in two steps',
            'showcase' => [
                ['title' => 'Pick what to send', 'body' => 'Photos, videos, apps installed on your phone, audio, files, or text and links. Pick several at once.'],
                ['title' => 'Scan the code', 'body' => 'The other phone scans a QR code in LocalDrop and connects by itself. An iPhone scans the network code with its camera and opens the files page in Safari.'],
                ['title' => 'Watch them arrive', 'body' => 'Each file\'s progress and speed, and files are saved where people look: photos in the gallery, videos in Movies, the rest in Downloads.'],
            ],
            'pillars_title' => 'Fast transfer at full quality',
            'pillars' => [
                ['icon' => 'zap', 'title' => 'No internet at all', 'body' => 'The transfer runs on the Wi-Fi network the phone makes, so it uses no mobile data.'],
                ['icon' => 'check', 'title' => 'The file as it is', 'body' => 'No compression: photos and videos arrive at the same quality and size.'],
                ['icon' => 'phone', 'title' => 'For Android and iPhone', 'body' => 'Android receives in LocalDrop, and an iPhone receives in the browser without installing an app.'],
            ],
            'metrics' => [['value' => '6', 'label' => 'Kinds you can send: photos, videos, apps, audio, files and text']],
            'details' => ['The sending phone runs a local Wi-Fi network and a small page with the files, and the receiver connects to that network only. The sending phone needs Android 8 or newer.'],
            'list' => [
                'Send photos, videos, audio and files (PDF, ZIP, documents)',
                'Send apps installed on the phone as APK files, with search by app name',
                'Send text or a link, and copy it on the other phone',
                'A QR code connects the other phone to the network by itself',
                'An iPhone receives in Safari with no app',
                'Progress and speed of each file, and stopping the transfer',
                'Files are saved in the gallery, Movies, Music and Downloads, in a LocalDrop folder',
            ],
            'faq' => [
                ['q' => 'Do I need internet or a router?', 'a' => 'No. The sending phone makes its own Wi-Fi network, and the receiver joins it.'],
                ['q' => 'Can an iPhone send?', 'a' => 'An iPhone receives in the browser. Sending is done from an Android phone with LocalDrop.'],
            ],
            'cta_title' => 'Ready to send without using your data?',
            'shared' => [
                'overview' => [
                    ['title' => 'What do you buy here?', 'body' => 'The full source code of the app (Kotlin and Jetpack Compose, native Android), to build your own copy with your name and logo. The app itself is free from the apps gallery in the Musoftwares app.'],
                    ['title' => 'What happens after payment?', 'body' => 'The download link of the code file appears right away. If you need help changing the name or publishing on Google Play, we price it on request.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'Native Android', 'body' => 'Kotlin and Jetpack Compose, with no server and no account: the whole transfer is between the two phones.'],
                ],
                'steps' => ['kicker' => 'Getting started', 'title' => 'From the trial to an app under your name', 'items' => [
                    ['title' => 'Try it for free', 'body' => 'Download the app for free and try a transfer between two phones.'],
                    ['title' => 'Buy the code', 'body' => 'One payment, and the code file downloads right after.'],
                    ['title' => 'Change the name and logo', 'body' => 'Name, colours, icon and package name, in Android Studio.'],
                    ['title' => 'Build and publish', 'body' => 'Make an APK with your own key or publish it on Google Play under your name.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'MB of mobile data: the whole transfer is offline']],
                'details' => 'The file is a full Android Studio project: the screens, the local Wi-Fi network, the receiving page for iPhone, and saving files in their places. The app is tested on Android only.',
                'faq' => [
                    ['q' => 'Is the app itself paid?', 'a' => 'No, it is free from the apps gallery in the Musoftwares app. This page sells the source code.'],
                    ['q' => 'Can I publish it under my name?', 'a' => 'Yes, after buying the code you change the name, logo and colours and publish it under your name.'],
                    ['q' => 'What do I need to build it?', 'a' => 'Android Studio on your computer. Open the project and build it.'],
                    ['q' => 'Do you want a change or an addition?', 'a' => 'Any change or addition is priced on request. Message us on WhatsApp.'],
                ],
                'cta_body' => 'Try the app for free, and when you like it buy the code and build it under your name.',
            ],
        ];
    }
}

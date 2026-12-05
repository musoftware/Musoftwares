<?php

namespace Modules\SoftwareStore\Database\Seeders;

/**
 * Page text of Forga (فُرجة), the IPTV player (Android_Projects/SYSTEMs/Forga). Owner's model (2026-12-05): watching is free,
 * downloading and recording cost 25 EGP a month (PhoneAppsCatalog::PAID_PARTS), and the app ships with no channels:
 * the user adds their own M3U or Xtream subscription. It needs the internet to watch, so it replaces the shared
 * "no server, all offline" blocks ('shared').
 */
class PhoneAppsCopyIptv
{
    public static function forga(): array
    {
        return [
            'slug' => 'iptv-player-app',
            'name_ar' => 'فُرجة: مشغّل IPTV بالتحميل',
            'name_en' => 'Forga: IPTV Player with Downloads',
            'colors' => ['accent' => '#701a75', 'ink' => '#2e0631'],
            'ar' => self::arabic(),
            'en' => self::english(),
        ];
    }

    private static function arabic(): array
    {
        return [
            'tagline' => 'مشغّل IPTV لاشتراكك بشكل السينما: قنوات وأفلام ومسلسلات ودليل برامج، وتبعت للتلفزيون، وتحميل وتسجيل تتفرج عليهم من غير نت.',
            'kicker' => 'لأي حد عنده اشتراك IPTV',
            'headline' => 'اتفرج على اشتراكك، ونزّل اللي عايزه تتفرج عليه بعدين من غير نت.',
            'subheadline' => 'ضيف لينك M3U أو بيانات Xtream بتاعتك، والقنوات والأفلام والمسلسلات تتنظم قدامك. المشاهدة مجانية دايماً، والتحميل والتسجيل بـ 25 جنيه في الشهر.',
            'who' => 'أي حد عنده اشتراك IPTV من مزوّده، وعايز يتفرج عليه بشكل مرتب وينزّل الأفلام والحلقات للسفر أو لما النت يقطع.',
            'problems_kicker' => 'مشاكل مشغلات IPTV',
            'problems_title' => 'ليه الفرجة على الاشتراك متعبة؟',
            'problems' => [
                ['icon' => 'zap', 'title' => 'النت بيقطع', 'body' => 'الفيلم يقف في نصه، ولو مسافر أو في مكان الشبكة فيه ضعيفة مفيش فرجة خالص.'],
                ['icon' => 'search', 'title' => 'آلاف القنوات ملخبطة', 'body' => 'لستة طويلة من غير تقسيم، ومتعرفش توصل للقناة اللي عايزها بسرعة.'],
                ['icon' => 'clock', 'title' => 'الماتش في وقت مش مناسب', 'body' => 'برنامج أو ماتش على الهوا وانت مش فاضي، ومفيش طريقة تسجله.'],
            ],
            'showcase_title' => 'بث مباشر وأفلام ومسلسلات وتحميلات',
            'showcase' => [
                ['title' => 'الرئيسية', 'body' => 'بانر كبير وصفوف بوسترات: كمّل اللي بتتفرج عليه، واللي اتضاف جديد، والمفضلة، والأعلى تقييم.'],
                ['title' => 'صفحة الفيلم والمسلسل', 'body' => 'القصة والتقييم والممثلين، والمواسم والحلقات، والحلقة اللي بعدها بتشتغل لوحدها.'],
                ['title' => 'دليل البرامج', 'body' => 'إيه اللي شغال دلوقتي وإيه اللي بعده على كل قناة، وارجع لبرنامج فاتك لو اشتراكك بيدعم كده.'],
            ],
            'pillars_title' => 'فرجة مرتبة وتحميل في الخلفية',
            'pillars' => [
                ['icon' => 'refresh', 'title' => 'تحميل في الخلفية', 'body' => 'التحميل بيكمل حتى لو قفلت التطبيق، مع إشعار، وتقدر توقفه وتكمله بعدين.'],
                ['icon' => 'clock', 'title' => 'تسجيل البث', 'body' => 'سجّل قناة على الهوا نص ساعة أو ساعة أو ساعتين أو تلاتة، أو لحد ما توقفه.'],
                ['icon' => 'monitor', 'title' => 'ابعته للتلفزيون', 'body' => 'شغّل على Chromecast أو أي شاشة سمارت بتدعم DLNA، والموبايل بيبقى ريموت. وفيه نسخة لأندرويد TV بالريموت.'],
            ],
            'metrics' => [['value' => '25', 'label' => 'جنيه في الشهر للتحميل والتسجيل، والمشاهدة مجانية']],
            'details' => ['التطبيق مش بييجي فيه أي قنوات أو محتوى: انت بتضيف اشتراكك من مزوّد IPTV بتاعك. المشاهدة محتاجة نت، والتحميل والتسجيل بيشتغلوا باشتراك شهري في حسابك على الموقع.'],
            'list' => [
                'إضافة اشتراك بلينك M3U أو ملف M3U أو بيانات Xtream (السيرفر واليوزر والباسورد)',
                'أكتر من اشتراك في نفس التطبيق، وتحديث القوايم بدوسة',
                'بث مباشر بالمجموعات واللوجوهات، وأفلام بالبوسترات، ومسلسلات بالمواسم والحلقات (من Xtream)',
                'بحث في كل قسم، ومفضلة، واللي اتفرجت عليه قريب',
                'الفيلم والحلقة بيكملوا من مكان ما وقفت',
                'اختيار الصوت والترجمة، وملء الشاشة أو المقاس الأصلي',
                'تحميل الأفلام والحلقات في الخلفية مع إيقاف وتكملة (اشتراك شهري)',
                'تسجيل قناة على الهوا لمدة تختارها (اشتراك شهري)',
                'حفظ الملف في فولدر الأفلام أو التنزيلات على الموبايل',
                'دليل البرامج (EPG) والرجوع لبرنامج فات (لو اشتراكك بيدعمه)',
                'إرسال للتلفزيون بـ Chromecast أو DLNA',
                'صورة داخل صورة: الفيديو يفضل شغال وانت بتستخدم تطبيق تاني',
                'بروفايلات لكل فرد في البيت، وبروفايل أطفال بكود من الأهل يخفي القنوات المش مناسبة',
                'بيشتغل على أندرويد TV بريموت التلفزيون',
                'مؤقت نوم، وحجم الترجمة، والتشغيل في VLC أو MX Player لو حابب',
            ],
            'faq' => [
                ['q' => 'التطبيق فيه قنوات؟', 'a' => 'لا. التطبيق مشغّل بس، وانت بتضيف اشتراكك من المزوّد بتاعك.'],
                ['q' => 'بيشتغل على التلفزيون؟', 'a' => 'أيوه: تقدر تبعت الفيديو من الموبايل لـ Chromecast أو شاشة سمارت بتدعم DLNA، أو تنزّل التطبيق على أي جهاز أندرويد TV وتستخدمه بالريموت.'],
                ['q' => 'التسجيل بيكمل لو قفلت التطبيق؟', 'a' => 'التسجيل بيشتغل طول ما التطبيق مفتوح أو في الخلفية. التحميل العادي بيكمل حتى لو قفلته.'],
            ],
            'cta_title' => 'جاهز تتفرج على اشتراكك بشكل أحسن؟',
            'shared' => [
                'overview' => [
                    ['title' => 'إيه اللي بتشتريه هنا؟', 'body' => 'الكود المصدري الكامل للتطبيق (Flutter) مع الأجزاء المشتركة، تبني منه مشغّل IPTV باسمك ولوجو نشاطك. التطبيق نفسه مجاني للمشاهدة من معرض التطبيقات في تطبيق Musoftwares.'],
                    ['title' => 'بعد الدفع إيه اللي بيحصل؟', 'body' => 'بيظهرلك رابط تنزيل ملف الكود على طول. ولو محتاج مساعدة في تغيير الاسم أو النشر، بنسعّرها حسب الطلب.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'كود نضيف ومختبر', 'body' => 'Flutter بقواعد مكتوبة، واختبارات آلية لقراءة M3U وXtream ودليل البرامج والبروفايلات والتنقل بالريموت، ومن غير سيرفر خاص بيك.'],
                ],
                'steps' => ['kicker' => 'خطوات البداية', 'title' => 'من التجربة لتطبيق باسمك', 'items' => [
                    ['title' => 'جرّبه ببلاش', 'body' => 'نزّله مجاناً من معرض التطبيقات وضيف اشتراكك.'],
                    ['title' => 'اشتري الكود', 'body' => 'دفعة واحدة، وملف الكود بينزل بعد الدفع على طول.'],
                    ['title' => 'غيّر الاسم واللوجو', 'body' => 'الاسم والألوان والأيقونة واسم الباكدج، ودليل البناء بيشرح كل خطوة.'],
                    ['title' => 'ابنيه وانشره', 'body' => 'اعمل APK بمفتاحك وانشره باسمك.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'قنوات جاية مع التطبيق: انت بتضيف اشتراكك']],
                'details' => 'الملف فيه التطبيق والأجزاء المشتركة: قراءة M3U وXtream، ودليل البرامج، والمشغّل، والإرسال للتلفزيون، والبروفايلات، والتحميل في الخلفية، والتسجيل، والشكل العربي، والاختبارات. في نسخة الكود التحميل والتسجيل مفتوحين من غير اشتراك عندنا. التطبيق متجرب على أندرويد بس.',
                'faq' => [
                    ['q' => 'التطبيق نفسه بفلوس؟', 'a' => 'المشاهدة مجانية من معرض التطبيقات في تطبيق Musoftwares بحسابك على الموقع، والتحميل والتسجيل بـ 25 جنيه في الشهر. الصفحة دي لبيع الكود المصدري.'],
                    ['q' => 'أقدر أنشره باسمي؟', 'a' => 'أيوه، بعد ما تشتري الكود تغيّر الاسم واللوجو والألوان وتنشره باسمك، من غير دخول ولا اشتراك عندنا.'],
                    ['q' => 'محتاج إيه عشان أبنيه؟', 'a' => 'Flutter وبرنامج أندرويد ستوديو على جهازك. دليل البناء جوه الملف خطوة بخطوة.'],
                    ['q' => 'بيشتغل على آيفون؟', 'a' => 'الكود Flutter فممكن يتبني لآيفون، بس احنا جربناه واختبرناه على أندرويد بس.'],
                    ['q' => 'عايز تعديل أو إضافة؟', 'a' => 'أي تعديل أو إضافة بنسعّرها حسب الطلب. كلمنا واتساب.'],
                ],
                'cta_body' => 'جرّب التطبيق ببلاش، ولما يعجبك اشتري الكود وابنيه باسمك.',
            ],
        ];
    }

    private static function english(): array
    {
        return [
            'tagline' => 'A cinema-style IPTV player for your own subscription: channels, movies, series and a TV guide, casting to the TV, and downloads and recordings to watch offline.',
            'kicker' => 'For anyone with an IPTV subscription',
            'headline' => 'Watch your subscription, and download what you want to watch later with no internet.',
            'subheadline' => 'Add your M3U link or Xtream login, and channels, movies and series are sorted in front of you. Watching is always free; downloading and recording cost 25 EGP a month.',
            'who' => 'Anyone with an IPTV subscription from their provider who wants a tidy player and to download movies and episodes for travel or when the internet drops.',
            'problems_kicker' => 'IPTV player problems',
            'problems_title' => 'Why is watching your subscription tiring?',
            'problems' => [
                ['icon' => 'zap', 'title' => 'The internet drops', 'body' => 'The movie stops halfway, and when you travel or the signal is weak there is nothing to watch.'],
                ['icon' => 'search', 'title' => 'Thousands of channels in a mess', 'body' => 'One long list with no groups, and no quick way to reach the channel you want.'],
                ['icon' => 'clock', 'title' => 'The match is at a bad time', 'body' => 'A live show or match while you are busy, and no way to record it.'],
            ],
            'showcase_title' => 'Live, movies, series and downloads',
            'showcase' => [
                ['title' => 'Home', 'body' => 'A big banner and rows of posters: continue watching, recently added, favourites and top rated.'],
                ['title' => 'Title page', 'body' => 'Plot, rating and cast, seasons and episodes, and the next episode starts by itself.'],
                ['title' => 'TV guide', 'body' => 'What is on now and next on every channel, and go back to a show you missed when your subscription allows it.'],
            ],
            'pillars_title' => 'Tidy watching and background downloads',
            'pillars' => [
                ['icon' => 'refresh', 'title' => 'Downloads in the background', 'body' => 'A download goes on even when the app is closed, with a notification, and you can pause and resume it.'],
                ['icon' => 'clock', 'title' => 'Record live', 'body' => 'Record a live channel for half an hour, one, two or three hours, or until you stop it.'],
                ['icon' => 'monitor', 'title' => 'Send it to the TV', 'body' => 'Play on a Chromecast or any smart TV with DLNA, and the phone becomes the remote. It also runs on Android TV with the remote.'],
            ],
            'metrics' => [['value' => '25', 'label' => 'EGP a month for downloads and recording; watching is free']],
            'details' => ['The app comes with no channels or content: you add your own subscription from your IPTV provider. Watching needs the internet, and downloads and recording work with a monthly subscription on your website account.'],
            'list' => [
                'Add a subscription by M3U link, M3U file or Xtream login (server, user name, password)',
                'Several subscriptions in one app, and refreshing the lists with one tap',
                'Live channels by group with logos, movies as posters, series by season and episode (from Xtream)',
                'Search in every tab, favourites and recently watched',
                'Movies and episodes resume where you stopped',
                'Choose the audio and subtitles, and fill the screen or keep the original size',
                'Download movies and episodes in the background with pause and resume (monthly subscription)',
                'Record a live channel for a length you choose (monthly subscription)',
                'Save the file to the Movies or Downloads folder on the phone',
                'TV guide (EPG) and catch-up of past shows (when your subscription supports it)',
                'Cast to the TV with Chromecast or DLNA',
                'Picture-in-picture: the video keeps playing while you use another app',
                'A profile for each person at home, and a kids profile with a parent code that hides unsuitable channels',
                'Works on Android TV with the TV remote',
                'Sleep timer, subtitle size, and playing in VLC or MX Player if you prefer',
            ],
            'faq' => [
                ['q' => 'Does the app have channels?', 'a' => 'No. The app is only a player, and you add your own subscription from your provider.'],
                ['q' => 'Does it work on the TV?', 'a' => 'Yes: send the video from the phone to a Chromecast or a smart TV with DLNA, or install the app on any Android TV device and use it with the remote.'],
                ['q' => 'Does recording go on if I close the app?', 'a' => 'Recording runs while the app is open or in the background. A normal download goes on even when the app is closed.'],
            ],
            'cta_title' => 'Ready to watch your subscription the better way?',
            'shared' => [
                'overview' => [
                    ['title' => 'What do you buy here?', 'body' => 'The full source code of the app (Flutter) with the shared parts, to build an IPTV player with your name and logo. The app itself is free to watch from the apps gallery in the Musoftwares app.'],
                    ['title' => 'What happens after payment?', 'body' => 'The download link of the code file appears right away. If you need help changing the name or publishing it, we price it on request.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'Clean, tested code', 'body' => 'Flutter with written rules, automated tests for reading M3U and Xtream, the TV guide, profiles and remote navigation, and no server of your own.'],
                ],
                'steps' => ['kicker' => 'Getting started', 'title' => 'From the trial to an app under your name', 'items' => [
                    ['title' => 'Try it for free', 'body' => 'Download it free from the apps gallery and add your subscription.'],
                    ['title' => 'Buy the code', 'body' => 'One payment, and the code file downloads right after.'],
                    ['title' => 'Change the name and logo', 'body' => 'Name, colours, icon and package name; the build guide explains each step.'],
                    ['title' => 'Build and publish', 'body' => 'Make an APK with your own key and publish it under your name.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'Channels come with the app: you add your own subscription']],
                'details' => 'The file has the app and the shared parts: reading M3U and Xtream, the TV guide, the player, casting, profiles, background downloads, recording, the Arabic look and the tests. In the code copy, downloads and recording are open with no subscription from us. The app is tested on Android only.',
                'faq' => [
                    ['q' => 'Is the app itself paid?', 'a' => 'Watching is free from the apps gallery in the Musoftwares app with your website account, and downloads and recording cost 25 EGP a month. This page sells the source code.'],
                    ['q' => 'Can I publish it under my name?', 'a' => 'Yes, after buying the code you change the name, logo and colours and publish it under your name, with no sign-in and no subscription from us.'],
                    ['q' => 'What do I need to build it?', 'a' => 'Flutter and Android Studio on your computer. The build guide in the file goes step by step.'],
                    ['q' => 'Does it work on iPhone?', 'a' => 'The code is Flutter, so it can be built for iPhone, but we have tried and tested it on Android only.'],
                    ['q' => 'Do you want a change or an addition?', 'a' => 'Any change or addition is priced on request. Message us on WhatsApp.'],
                ],
                'cta_body' => 'Try the app for free, and when you like it buy the code and build it under your name.',
            ],
        ];
    }
}

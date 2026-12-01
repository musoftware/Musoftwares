<?php

namespace Modules\SoftwareStore\Database\Seeders;

/**
 * Video course platform for teachers (Node.js and MySQL), same shape as the systems in SystemsCatalog.
 * The facts come from the system's SETUP.md, schema and test suite (47 tests, including real ffmpeg conversion and decryption).
 * It comes with a Flutter student app (mobile/): Android blocks recording (FLAG_SECURE), iPhone covers the video while recording.
 * Owner's rule (2026-12-01): the 5,000 plan is the website code only; the app's code is in the 20,000 plan.
 * Limits are stated on purpose: Arabic only, no online payment gateway (transfers confirmed by hand, prepaid codes, coupons),
 * needs a VPS with ffmpeg (not cPanel), no demo data in the delivery, and a website cannot fully block screen recording.
 */
class SystemsCatalogTeachers
{
    public const SCREENS = 4;

    /** @return array<string, mixed> */
    public static function system(): array
    {
        return [
            'slug' => 'teachers-video-platform', 'stack' => 'Node.js', 'demo_data' => false, 'screens' => self::SCREENS,
            'colors' => ['accent' => '#f5b301', 'ink' => '#10243e'],
            'custom_plan' => [
                'en' => 'The website code plus the Flutter phone app code for students (Android and iPhone, screen recording blocked on Android), plus any programming change your business needs. We agree the list with you on WhatsApp.',
                'ar' => 'كود الموقع ومعاه كود تطبيق الموبايل للطلاب بـ Flutter (أندرويد وآيفون، وتسجيل الشاشة ممنوع على أندرويد)، مع أي تعديل برمجي يحتاجه شغلك. بنتفق معاك على القائمة على الواتساب.',
            ],
            'name_en' => 'Video Course Platform for Teachers', 'name_ar' => 'منصة المدرسين وكورسات الفيديو',
            'tagline_en' => 'Teachers upload courses, students subscribe and watch protected videos, and you take a share of every payment.',
            'tagline_ar' => 'المدرسين بيرفعوا كورساتهم، والطلاب بيشتركوا ويتفرجوا على فيديوهات محمية، وانت بتاخد نسبة من كل دفعة.',
            'ar' => self::arabic(),
            'en' => self::english(),
        ];
    }

    private static function arabic(): array
    {
        return [
            'kicker' => 'منصة تعليمية للمدرسين والسناتر', 'headline' => 'منصة فيديوهات للمدرسين، والفيديو محمي من النسخ والتشيير.',
            'subheadline' => 'المدرس بيرفع الكورس بأقسامه وفيديوهاته وملازمه، والطالب بيشترك ويتفرج من الموقع أو من تطبيق الموبايل ويتابع تقدمه. الفيديو بيتحوّل لوحده لـ 360 و720 و1080 ويتشفّر، والرابط مربوط بحساب الطالب وبيخلص.',
            'who' => 'مدرس أو سنتر عايز منصته الخاصة لبيع الكورسات أونلاين، أو حد عايز يبدأ منصة تعليمية بأكتر من مدرس وياخد نسبة من كل اشتراك.',
            'problems_title' => 'ليه بيع الكورسات على جروبات وروابط عادية بيضيّع فلوس المدرس؟',
            'problems' => [
                ['icon' => 'lock', 'title' => 'الفيديو بيتسرّب', 'body' => 'لينك يوتيوب أو درايف بيتبعت لأي حد، وطالب واحد بيشتري ويشيّر الحساب لعشرة.'],
                ['icon' => 'calculator', 'title' => 'الفلوس مش متسجلة', 'body' => 'مين دفع ومين اشتراكه خلص بيتحفظ في الدماغ أو في ورقة، وكتير بيتفرجوا من غير ما يجددوا.'],
                ['icon' => 'chart', 'title' => 'مفيش متابعة', 'body' => 'المدرس مش عارف مين اتفرج على إيه، والطالب مش عارف وصل لفين في الكورس.'],
            ],
            'showcase_title' => 'الطالب والمدرس ومدير المنصة', 'showcase' => [
                ['title' => 'الطالب على الموقع والتطبيق', 'body' => 'تطبيق موبايل للطالب وصفحات على الموقع: بحث بالمادة والمرحلة، صفحة كورس بمعاينة مجانية وأقسام مقفولة، مشاهدة بسرعة وجودة يختارها، زرار تم المشاهدة، ملاحظات، ونسبة تقدم وشهادة لما يخلّص.'],
                ['title' => 'لوحة المدرس', 'body' => 'عدد الكورسات والطلاب والمشاهدات وآخر فلوس دخلت، إنشاء كورس بأقسام وفيديوهات وملازم PDF، كوبونات خصم، وأكواد شحن يطبعها ويبيعها في السنتر.'],
                ['title' => 'لوحة مدير المنصة', 'body' => 'قبول المدرسين، مراجعة الكورسات قبل النشر، تأكيد التحويلات، الفلوس حسب كل مدرس ونسبة المنصة، والطلاب والأجهزة.'],
            ],
            'pillars_title' => 'أربع طبقات حماية للفيديو',
            'pillars' => [
                ['icon' => 'lock', 'title' => 'تشفير HLS', 'body' => 'الفيديو بيتقطّع ويتشفّر AES-128 بمفتاح لكل فيديو. المفتاح بيروح بس لطالب مشترك ومسجّل دخول، والملف الأصلي بيتمسح.'],
                ['icon' => 'shield', 'title' => 'رابط مؤقت وحد للأجهزة', 'body' => 'الرابط موقّع وبيخلص بعد ساعتين ومربوط بجهاز الطالب، وانت بتحدد عدد الأجهزة، والحساب بيشغّل فيديو واحد في نفس الوقت.'],
                ['icon' => 'phone', 'title' => 'تطبيق بيمنع تسجيل الشاشة', 'body' => 'على أندرويد تسجيل الشاشة وتصويرها بيطلعوا أسود. على الآيفون الفيديو بيتغطّى طول ما الشاشة بتتسجّل.'],
                ['icon' => 'search', 'title' => 'علامة مائية باسم الطالب', 'body' => 'اسم الطالب ورقمه بيتحركوا على الفيديو، فلو حد صوّر الشاشة ونزّلها يبان مين المسرّب.'],
            ],
            'before_after' => ['kicker' => 'الفرق العملي', 'title' => 'قبل وبعد المنصة', 'before_title' => 'روابط وجروبات', 'after_title' => 'مع المنصة',
                'before' => [['b' => 'الفيديو', 't' => 'لينك بيتشيّر لأي حد.'], ['b' => 'الاشتراك', 't' => 'متابعة بالواتساب والورقة.'], ['b' => 'التقدم', 't' => 'محدش عارف مين اتفرج.']],
                'after' => [['b' => 'الفيديو', 't' => 'متشفّر ومربوط بحساب الطالب.'], ['b' => 'الاشتراك', 't' => 'بتاريخ بداية ونهاية وبيقفل لوحده.'], ['b' => 'التقدم', 't' => 'نسبة إتمام لكل طالب في كل كورس.']]],
            'metrics' => [['value' => '3', 'label' => 'جودات للفيديو: 360 و720 و1080'], ['value' => '3', 'label' => 'طرق اشتراك: كورس، شهري، أو كود شحن'], ['value' => '47', 'label' => 'اختبار آلي في الكود، منهم تحويل وتشفير حقيقي']],
            'paragraphs' => [
                'المنصة بتشغّل مدرسين كتير على سيرفر واحد. المدرس بيسجّل ويستنى موافقتك، وبعدها بيعمل الكورس بعنوان ووصف وصورة غلاف وسعر ومادة ومرحلة (ابتدائي أو إعدادي أو ثانوي أو جامعة)، وجوه الكورس أقسام وجوه كل قسم فيديوهات بالترتيب اللي يختاره، ومع كل فيديو ملف PDF ولو حب يخليه معاينة مجانية.',
                'الطالب بيشترك في كورس واحد، أو اشتراك شهري في كل كورسات المدرس، أو بكود شحن من السنتر، ويقدر يستخدم كوبون خصم. الاشتراك بيتسجل بتاريخ بداية ونهاية، وكل فيديو بيتسجل اتشاف منه كام ثانية. لما المدرس ينزل فيديو جديد الطلاب المشتركين بيوصلهم إشعار.',
            ],
            'list' => ['تسجيل المدرسين بموافقة الإدارة، ومراجعة الكورسات قبل النشر', 'كورس بأقسام وفيديوهات وملازم PDF ومعاينة مجانية', 'رفع فيديوهات كبيرة لحد 2 جيجا بشريط تقدم', 'تحويل تلقائي لـ 360 و720 و1080 وتقطيع HLS مشفّر', 'رابط فيديو مؤقت مربوط بالحساب والجهاز', 'حد للأجهزة وفيديو واحد في نفس الوقت لكل حساب', 'علامة مائية متحركة باسم الطالب ورقمه', 'تطبيق موبايل للطلاب بـ Flutter (أندرويد وآيفون ونسخة للمتصفح) في باقة الكود مع التعديلات', 'مشغّل بسرعة وجودة وملء شاشة وملاحظات وزرار تم المشاهدة', 'نسبة تقدم لكل كورس وشهادة إتمام برقم للتحقق', 'اشتراك كورس أو شهري، أكواد شحن تتطبع، وكوبونات خصم', 'نسبة المنصة من كل دفعة، والفلوس حسب كل مدرس', 'إشعارات الفيديو الجديد وتفعيل الاشتراك', 'ملفات تشغيل nginx و systemd ونسخ احتياطي يومي'],
            'faq' => [
                ['q' => 'ينفع يمنع تسجيل الشاشة؟', 'a' => 'على المتصفح لا، ومفيش موقع في العالم يقدر يمنعه 100%. علشان كده معاه تطبيق موبايل: على أندرويد تسجيل الشاشة وتصويرها بيطلعوا أسود، وعلى الآيفون الفيديو بيتغطّى طول ما الشاشة بتتسجّل. ومحدش يقدر يمنع حد يصوّر الشاشة بموبايل تاني، فالعلامة المائية باسم الطالب ورقمه بتكشف المسرّب.'],
                ['q' => 'تطبيق الموبايل في أنهي باقة؟', 'a' => 'باقة 5000 فيها كود الموقع بس. باقة 20000 فيها كود الموقع وكود التطبيق بـ Flutter مع التعديلات. نشر التطبيق على جوجل بلاي محتاج حساب مطوّر (25 دولار مرة واحدة)، وعلى آب ستور محتاج حساب أبل (99 دولار في السنة).'],
                ['q' => 'الطالب بيدفع إزاي؟', 'a' => 'بتحويل فودافون كاش أو إنستا باي ويكتب رقم العملية، وانت بتأكد من لوحة الإدارة فيتفعّل فوراً. أو بكود شحن المدرس بيبيعه في السنتر، أو بكوبون خصم.'],
                ['q' => 'الفيديوهات بتتخزن فين؟', 'a' => 'على السيرفر بتاعك في مجلد خاص مش متاح للعامة. ساعة الفيديو بتاخد حوالي 1.5 لـ 3 جيجا بعد التحويل للجودات التلاتة، فاختار سيرفر بمساحة كفاية. التخزين على S3 ممكن في باقة التعديلات.'],
            ],
            'cta_title' => 'جاهز تبدأ منصتك التعليمية؟',
            'included' => ['واجهة عربية بالكامل من اليمين لليسار، على الموبايل والكمبيوتر', 'الدفع بتحويل يتأكد يدوي وأكواد شحن وكوبونات (من غير بوابة دفع)'],
            'payments_faq' => ['q' => 'بيدعم دفع أونلاين جوه النظام؟', 'a' => 'لا. التحويلات بتتأكد يدوي من لوحة الإدارة، والأكواد والكوبونات بتشتغل لوحدها. ربط Paymob أو Kashier ممكن في باقة التعديلات، وكل التفعيل بيمر من نقطة واحدة في الكود.'],
            'need_body' => 'سيرفر لينكس VPS برام 2 جيجا على الأقل ومساحة كفاية للفيديوهات، عليه Node.js 20 أو أحدث وقاعدة بيانات MySQL 8 وبرنامج ffmpeg، ودومين بشهادة HTTPS. مش بيشتغل على استضافة cPanel العادية.',
            'install_faq' => ['q' => 'التركيب صعب؟', 'a' => 'الخطوات مكتوبة في دليل مرفق: قاعدة البيانات، ملف الإعدادات، تركيب ffmpeg، تنزيل المكتبات، وتشغيله بملفات systemd و nginx الجاهزة. الجداول بتتعمل لوحدها أول تشغيل.'],
            'language_faq' => ['q' => 'النظام بيدعم اللغتين؟', 'a' => 'لا، الواجهة عربي بس من اليمين لليسار. إضافة الإنجليزي وتغيير الاسم والألوان واللوجو ممكنين في باقة التعديلات.'],
        ];
    }

    private static function english(): array
    {
        return [
            'kicker' => 'An online learning platform for teachers and tutoring centers', 'headline' => 'A video platform for teachers, with videos protected from copying and sharing.',
            'subheadline' => 'A teacher uploads a course with sections, videos and PDF notes; students subscribe, watch on the website or the phone app, and follow their progress. Each video is converted to 360, 720 and 1080 by itself and encrypted, and its link is tied to the student\'s account and expires.',
            'who' => 'A teacher or tutoring center that wants its own platform to sell courses online, or anyone starting a learning platform with many teachers and a share of every subscription.',
            'problems_title' => 'Why does selling courses through groups and plain links cost a teacher money?',
            'problems' => [
                ['icon' => 'lock', 'title' => 'Videos leak', 'body' => 'A YouTube or Drive link goes to anyone, and one student buys and shares the account with ten.'],
                ['icon' => 'calculator', 'title' => 'Payments are not recorded', 'body' => 'Who paid and whose subscription ended is kept in memory or on paper, and many keep watching without renewing.'],
                ['icon' => 'chart', 'title' => 'No follow-up', 'body' => 'The teacher does not know who watched what, and the student does not know how far they got.'],
            ],
            'showcase_title' => 'The student, the teacher and the platform owner', 'showcase' => [
                ['title' => 'The student on the website and the app', 'body' => 'A phone app for students and pages on the website: search by subject and level, a course page with a free preview and locked sections, watching with chosen speed and quality, a watched button, notes, a progress percentage and a certificate at the end.'],
                ['title' => 'The teacher dashboard', 'body' => 'Courses, students, views and the latest payments, building a course with sections, videos and PDF notes, discount coupons, and prepaid codes to print and sell at the center.'],
                ['title' => 'The owner panel', 'body' => 'Accepting teachers, reviewing courses before they go live, confirming transfers, money per teacher and the platform share, students and their devices.'],
            ],
            'pillars_title' => 'Four layers of video protection',
            'pillars' => [
                ['icon' => 'lock', 'title' => 'Encrypted HLS', 'body' => 'Each video is cut into segments encrypted with AES-128 and its own key. The key goes only to a signed-in student with access, and the original file is deleted.'],
                ['icon' => 'shield', 'title' => 'Short links and a device limit', 'body' => 'The link is signed, expires after two hours and is tied to the student\'s device; you set the device limit, and an account plays one video at a time.'],
                ['icon' => 'phone', 'title' => 'An app that blocks screen recording', 'body' => 'On Android, screen recordings and screenshots come out black. On iPhone, the video is covered while the screen is being recorded.'],
                ['icon' => 'search', 'title' => 'A watermark with the student\'s name', 'body' => 'The student\'s name and phone move across the video, so whoever records and leaks the screen can be traced.'],
            ],
            'before_after' => ['kicker' => 'The practical difference', 'title' => 'Before and after the platform', 'before_title' => 'Links and groups', 'after_title' => 'With the platform',
                'before' => [['b' => 'Videos', 't' => 'A link anyone can share.'], ['b' => 'Subscriptions', 't' => 'Followed on WhatsApp and paper.'], ['b' => 'Progress', 't' => 'Nobody knows who watched.']],
                'after' => [['b' => 'Videos', 't' => 'Encrypted and tied to the student\'s account.'], ['b' => 'Subscriptions', 't' => 'Start and end dates, closing by themselves.'], ['b' => 'Progress', 't' => 'A completion percentage per student and course.']]],
            'metrics' => [['value' => '3', 'label' => 'Video qualities: 360, 720 and 1080'], ['value' => '3', 'label' => 'Ways to subscribe: course, monthly or prepaid code'], ['value' => '47', 'label' => 'Automated tests, including real conversion and encryption']],
            'paragraphs' => [
                'The platform runs many teachers on one server. A teacher signs up and waits for your approval, then builds a course with a title, description, cover, price, subject and level (primary, prep, secondary or university). Each course has sections, each section has videos in the teacher\'s order, and each video can carry a PDF and be a free preview.',
                'A student buys one course, a monthly subscription to all of a teacher\'s courses, or uses a prepaid code from the center, and can apply a discount coupon. Access is recorded with a start and an end date, and each video records how many seconds were watched. When a teacher adds a video, subscribed students get a notification.',
            ],
            'list' => ['Teacher sign-up approved by the owner, and course review before publishing', 'Courses with sections, videos, PDF notes and free previews', 'Uploads of big videos up to 2 GB with a progress bar', 'Automatic conversion to 360, 720 and 1080 and encrypted HLS', 'Short video links tied to the account and device', 'A device limit and one stream at a time per account', 'A moving watermark with the student\'s name and phone', 'A Flutter phone app for students (Android, iPhone and a browser version) in the plan with changes', 'A player with speed, quality, full screen, notes and a watched button', 'Progress per course and a completion certificate with a check code', 'Course or monthly subscriptions, printable prepaid codes and discount coupons', 'A platform share of every payment, and money per teacher', 'Notifications for new videos and activated subscriptions', 'Ready nginx and systemd files and a daily backup'],
            'faq' => [
                ['q' => 'Can it block screen recording?', 'a' => 'Not in a browser: no website anywhere can block it fully. That is why it comes with a phone app: on Android, screen recordings and screenshots come out black, and on iPhone the video is covered while the screen is recorded. Nobody can stop someone filming the screen with another phone, so the watermark with the student\'s name and phone shows who leaked it.'],
                ['q' => 'Which plan has the phone app?', 'a' => 'The 5,000 plan is the website code only. The 20,000 plan has the website code and the Flutter app code, with changes. Publishing on Google Play needs a developer account (25 USD once), and on the App Store an Apple account (99 USD a year).'],
                ['q' => 'How do students pay?', 'a' => 'By a Vodafone Cash or InstaPay transfer with the transaction number, which you confirm in the owner panel so access opens at once. Or with a prepaid code the teacher sells at the center, or with a discount coupon.'],
                ['q' => 'Where are the videos stored?', 'a' => 'On your own server, in a private folder that is not public. One hour of video takes about 1.5 to 3 GB after conversion to the three qualities, so choose a server with enough space. Storing on S3 is possible in the plan with changes.'],
            ],
            'cta_title' => 'Ready to start your learning platform?',
            'included' => ['A fully Arabic right-to-left interface for phone and computer', 'Payments by hand-confirmed transfer, prepaid codes and coupons (no payment gateway)'],
            'payments_faq' => ['q' => 'Does it take online payments inside the system?', 'a' => 'No. Transfers are confirmed by hand in the owner panel, and codes and coupons work by themselves. Connecting Paymob or Kashier is possible in the plan with changes, and all access goes through one point in the code.'],
            'need_body' => 'A Linux VPS with at least 2 GB of RAM and enough disk for the videos, with Node.js 20 or newer, a MySQL 8 database and ffmpeg, plus a domain with HTTPS. It does not run on normal cPanel shared hosting.',
            'install_faq' => ['q' => 'Is it hard to install?', 'a' => 'The steps are in an included guide: the database, the settings file, installing ffmpeg and the packages, and running it with the ready systemd and nginx files. The tables are created by themselves on first start.'],
            'language_faq' => ['q' => 'Does it support both languages?', 'a' => 'No. The interface is Arabic only, right to left. Adding English and changing the name, colors and logo are possible in the plan with changes.'],
        ];
    }
}

<?php

namespace Modules\Marketplace\Database\Seeders;

use App\Models\Currency;
use Illuminate\Support\Facades\DB;
use Modules\Marketplace\Models\Service;
use Modules\Marketplace\Models\ServiceCategory;
use Modules\Marketplace\Models\ServicePackage;

/**
 * The owner's marketplace catalog (2026-12-09): small, cheap jobs that get many orders, each one work
 * that AI cannot do for the client because it needs real accounts, server access, store approvals or
 * the client's own data. Prices are in US dollars; the first package is the cheap way in.
 */
final class HandsOnServices
{
    /** Category slug => English name (its Arabic name is in lang/ar/marketplace_ui.php). */
    public const CATEGORIES = [
        'payments-e-invoicing' => 'Payments & E-Invoicing',
        'servers-site-rescue' => 'Servers & Site Rescue',
        'app-publishing-data' => 'App Publishing & Data',
        'apis-whatsapp-pos-hardware' => 'APIs, WhatsApp & POS Hardware',
        'ai-code-rescue-security' => 'AI Code Rescue & Security',
    ];

    public const SERVICES = [
        [
            'slug' => 'connect-egyptian-payment-gateway',
            'category' => 'payments-e-invoicing',
            'title' => ['ar' => 'ربط بوابة دفع مصرية بموقعك (Paymob - Kashier - Fawry)', 'en' => 'Connect an Egyptian payment gateway to your site (Paymob, Kashier, Fawry)'],
            'tagline' => ['ar' => 'عميلك يدفع بالفيزا أو المحفظة أو فوري، والطلب يتأكد لوحده.', 'en' => 'Your customer pays by card, wallet or Fawry, and the order confirms itself.'],
            'description' => [
                'ar' => "أربط بوابة الدفع بحسابك التجاري الحقيقي، وأجرّب دفع فعلي، وأتأكد إن الطلب بيتأكد لوحده لما الفلوس توصل.\n\nده شغل محتاج حسابك عند البوابة ومفاتيحه وتجربة بفلوس حقيقية، وده اللي الذكاء الاصطناعي ما يقدرش يعمله بداله.\n\nبشتغل على ووردبريس وWooCommerce وLaravel وأي موقع PHP أو Node.",
                'en' => "I connect the gateway to your real merchant account, run a real payment, and make sure the order confirms itself when the money arrives.\n\nThis needs your gateway account, its keys and a test with real money, which AI cannot do for you.\n\nI work with WordPress, WooCommerce, Laravel and any PHP or Node site.",
            ],
            'requirements' => ['اسم البوابة وبيانات الدخول أو مفاتيح الـ API', 'دخول على لوحة تحكم الموقع أو الكود'],
            'tags' => ['paymob', 'kashier', 'fawry', 'payment gateway', 'woocommerce'],
            'packages' => [
                ['name' => 'إصلاح مشكلة دفع واحدة', 'price' => 10, 'days' => 1, 'description' => 'دفع مش بيتأكد، أو صفحة الدفع بتطلع خطأ: أعرف السبب وأصلحه.'],
                ['name' => 'ربط بوابة بمتجر جاهز', 'price' => 35, 'days' => 2, 'description' => 'ربط بوابة واحدة بووردبريس/WooCommerce مع تأكيد الطلب تلقائي.'],
                ['name' => 'ربط كامل بموقع خاص', 'price' => 90, 'days' => 4, 'description' => 'ربط بموقع مبرمج خصيصاً: الدفع والتأكيد والاسترجاع وإشعار للعميل.'],
            ],
        ],
        [
            'slug' => 'egypt-eta-e-invoice-integration',
            'category' => 'payments-e-invoicing',
            'title' => ['ar' => 'ربط سيستمك بالفاتورة الإلكترونية (مصلحة الضرائب ETA)', 'en' => 'Connect your system to the Egyptian e-invoice (ETA)'],
            'tagline' => ['ar' => 'فواتيرك تتبعت للضرائب من السيستم بتاعك من غير ما تكتبها مرتين.', 'en' => 'Your invoices go to the Tax Authority from your own system, typed once.'],
            'description' => [
                'ar' => "أربط برنامج المبيعات أو الحسابات بتاعك بمنظومة الفاتورة الإلكترونية، بالتوقيع الإلكتروني (التوكن) والأكواد الصح لكل صنف.\n\nالشغل ده محتاج حسابك على بوابة الضرائب والتوكن متركب على جهازك وتجربة على بيئة الاختبار، فلازم حد يعمله بإيده.\n\nلو فواتيرك بترجع مرفوضة، أقدر أعرف السبب وأصلحه.",
                'en' => "I connect your sales or accounting software to the e-invoice system, with the signing token and the right code for each item.\n\nIt needs your Tax Authority account, the token installed on your machine and a run on the test environment, so a person has to do it.\n\nIf your invoices come back rejected, I can find out why and fix it.",
            ],
            'requirements' => ['بيانات الدخول على بوابة الفاتورة الإلكترونية', 'التوكن متركب على جهاز ويندوز وAnyDesk للوصول', 'نوع السيستم اللي بتطلع منه الفواتير'],
            'tags' => ['eta', 'e-invoice', 'الفاتورة الإلكترونية', 'tax', 'egypt'],
            'packages' => [
                ['name' => 'حل سبب رفض فاتورة', 'price' => 10, 'days' => 1, 'description' => 'فاتورة راجعة مرفوضة: أقرأ الخطأ وأصلح الكود أو البيانات.'],
                ['name' => 'ربط إرسال الفواتير', 'price' => 70, 'days' => 4, 'description' => 'السيستم بتاعك يبعت الفواتير للضرائب بالتوقيع، ويعرض حالتها.'],
                ['name' => 'فاتورة + إيصال إلكتروني', 'price' => 150, 'days' => 7, 'description' => 'الفاتورة والإيصال الإلكتروني للبيع للأفراد، مع تقرير الحالة.'],
            ],
        ],
        [
            'slug' => 'fix-website-down-or-error',
            'category' => 'servers-site-rescue',
            'title' => ['ar' => 'إصلاح موقع واقع أو بيطلع Error 500', 'en' => 'Fix a website that is down or shows Error 500'],
            'tagline' => ['ar' => 'موقعك يرجع يشتغل النهارده، وأقولك إيه اللي حصل.', 'en' => 'Your site works again today, and I tell you what happened.'],
            'description' => [
                'ar' => "موقعك بيطلع صفحة بيضا أو Error 500 أو قاعدة البيانات مش بتتصل؟ أدخل على السيرفر، أقرأ اللوج، وأصلح السبب الحقيقي مش العرَض بس.\n\nالذكاء الاصطناعي ممكن يخمّن، لكن الحل محتاج دخول على سيرفرك وقراءة اللوج الحقيقي، وده شغلي.\n\nلو الإصلاح محتاج أكتر من الباقة، بقولك قبل ما أعمل أي حاجة.",
                'en' => "Your site shows a white page, Error 500 or cannot reach its database? I log in to the server, read the logs and fix the real cause, not only the symptom.\n\nAI can guess, but the fix needs access to your server and its real logs, and that is my job.\n\nIf the fix needs more than the package, I tell you before I do anything.",
            ],
            'requirements' => ['دخول على الاستضافة (cPanel أو SSH)', 'رابط الموقع ووصف بسيط للمشكلة'],
            'tags' => ['error 500', 'website down', 'laravel', 'wordpress', 'php'],
            'packages' => [
                ['name' => 'تشخيص وإصلاح خطأ واحد', 'price' => 10, 'days' => 1, 'description' => 'أعرف سبب الوقوع وأصلحه لو كان خطأ واحد.'],
                ['name' => 'إصلاح كامل', 'price' => 30, 'days' => 1, 'description' => 'كل الأخطاء اللي موقّفة الموقع، مع نسخة احتياطية قبل أي تعديل.'],
                ['name' => 'إصلاح + منع التكرار', 'price' => 60, 'days' => 3, 'description' => 'إصلاح كامل، وتحديث الإضافات/المكتبات، ومراقبة تبعتلك لو وقع تاني.'],
            ],
        ],
        [
            'slug' => 'clean-hacked-wordpress',
            'category' => 'servers-site-rescue',
            'title' => ['ar' => 'تنظيف موقع ووردبريس مخترق وحمايته', 'en' => 'Clean a hacked WordPress site and protect it'],
            'tagline' => ['ar' => 'أشيل الكود الخبيث والتحويلات الغريبة، وأقفل الثغرة اللي دخلوا منها.', 'en' => 'I remove the malicious code and strange redirects, and close the hole they came in through.'],
            'description' => [
                'ar' => "موقعك بيحوّل لمواقع غريبة، أو جوجل كاتب إنه خطر، أو الاستضافة قفلته؟ أنضف الملفات وقاعدة البيانات، أغيّر كلمات السر، وأقفل الثغرة.\n\nالتنظيف محتاج دخول على ملفات سيرفرك وقاعدة بياناتك، ومراجعة بعين بشرية، مش نصيحة عامة.",
                'en' => "Your site redirects to strange sites, Google marks it as unsafe, or the host suspended it? I clean the files and the database, change the passwords and close the hole.\n\nCleaning needs access to your server files and database and a human review, not general advice.",
            ],
            'requirements' => ['دخول على الاستضافة (cPanel أو SSH) وقاعدة البيانات', 'دخول أدمن على ووردبريس'],
            'tags' => ['wordpress', 'malware', 'hacked', 'security'],
            'packages' => [
                ['name' => 'فحص وتقرير', 'price' => 10, 'days' => 1, 'description' => 'أفحص الموقع وأقولك فيه إيه وإزاي دخلوا.'],
                ['name' => 'تنظيف كامل', 'price' => 40, 'days' => 2, 'description' => 'تنظيف الملفات وقاعدة البيانات وتغيير كل كلمات السر.'],
                ['name' => 'تنظيف + حماية + نسخ احتياطي', 'price' => 80, 'days' => 3, 'description' => 'تنظيف كامل، وجدار حماية، ونسخ احتياطي تلقائي، وطلب إزالة تحذير جوجل.'],
            ],
        ],
        [
            'slug' => 'deploy-site-to-server',
            'category' => 'servers-site-rescue',
            'title' => ['ar' => 'رفع موقعك أو سيستمك على سيرفر وتشغيله', 'en' => 'Put your website or system on a server and run it'],
            'tagline' => ['ar' => 'من جهازك للإنترنت: استضافة أو VPS، بقاعدة البيانات والـ SSL.', 'en' => 'From your computer to the internet: shared hosting or a VPS, with the database and SSL.'],
            'description' => [
                'ar' => "عندك موقع Laravel أو PHP أو Node شغّال على جهازك ومش عارف ترفعه؟ أرفعه على استضافتك أو على VPS، وأظبط قاعدة البيانات والـ SSL والمهام المجدولة.\n\nالرفع محتاج دخول على سيرفرك وتجربة حقيقية على الدومين بتاعك، وده اللي بعمله بإيدي.",
                'en' => "Your Laravel, PHP or Node site runs on your computer but you cannot put it online? I deploy it to your hosting or a VPS and set up the database, SSL and scheduled jobs.\n\nDeploying needs access to your server and a real run on your domain, and I do it by hand.",
            ],
            'requirements' => ['الكود (رابط GitHub أو ملف مضغوط)', 'دخول على الاستضافة أو الـ VPS والدومين'],
            'tags' => ['deploy', 'vps', 'laravel', 'cpanel', 'nginx'],
            'packages' => [
                ['name' => 'رفع على استضافة مشتركة', 'price' => 10, 'days' => 1, 'description' => 'رفع الموقع على cPanel مع قاعدة البيانات.'],
                ['name' => 'رفع على VPS', 'price' => 35, 'days' => 2, 'description' => 'تجهيز السيرفر ورفع الموقع وSSL ومهام مجدولة وطوابير.'],
                ['name' => 'VPS + رفع تلقائي', 'price' => 80, 'days' => 3, 'description' => 'كل اللي فات، ورفع تلقائي من GitHub، ونسخ احتياطي يومي.'],
            ],
        ],
        [
            'slug' => 'domain-business-email-ssl',
            'category' => 'servers-site-rescue',
            'title' => ['ar' => 'دومين وإيميل شركة وSSL، وإيميلاتك ما تروحش سبام', 'en' => 'Domain, business email and SSL, with emails that do not land in spam'],
            'tagline' => ['ar' => 'إيميل باسم شركتك، والرسايل توصل للـ Inbox مش للسبام.', 'en' => 'Email with your company name, and messages that reach the inbox, not spam.'],
            'description' => [
                'ar' => "أربط الدومين بالموقع، وأعمل إيميل شركة (Google Workspace أو Zoho أو إيميل الاستضافة)، وأظبط SPF وDKIM وDMARC عشان إيميلاتك وإيميلات الموقع ما تروحش سبام.\n\nده محتاج دخول على حساب الدومين وإعدادات الـ DNS واختبار إرسال حقيقي.",
                'en' => "I point the domain to the site, set up business email (Google Workspace, Zoho or your hosting mail) and configure SPF, DKIM and DMARC so your emails and your site's emails do not land in spam.\n\nThis needs access to your domain account, the DNS settings and a real sending test.",
            ],
            'requirements' => ['دخول على حساب الدومين (GoDaddy أو Namecheap أو غيرهم)', 'دخول على الاستضافة أو حساب الإيميل'],
            'tags' => ['domain', 'dns', 'business email', 'ssl', 'spf', 'dkim'],
            'packages' => [
                ['name' => 'SSL أو ربط دومين', 'price' => 5, 'days' => 1, 'description' => 'تركيب SSL أو ربط الدومين بالموقع.'],
                ['name' => 'دومين + SSL + إيميل', 'price' => 15, 'days' => 1, 'description' => 'ربط الدومين وSSL وإيميل شركة واحد.'],
                ['name' => 'إيميلات ما تروحش سبام', 'price' => 30, 'days' => 2, 'description' => 'لحد 10 إيميلات، وSPF وDKIM وDMARC، واختبار وصول للـ Inbox.'],
            ],
        ],
        [
            'slug' => 'speed-up-slow-website',
            'category' => 'servers-site-rescue',
            'title' => ['ar' => 'تسريع موقع بطيء', 'en' => 'Speed up a slow website'],
            'tagline' => ['ar' => 'الصفحات تفتح أسرع، والعميل ما يقفلش قبل ما يشتري.', 'en' => 'Pages open faster, so customers do not leave before they buy.'],
            'description' => [
                'ar' => "أقيس سرعة موقعك الحقيقية، وأدوّر على اللي مبطّأه: صور تقيلة، استعلامات قاعدة بيانات بطيئة، إضافات زيادة، أو سيرفر محتاج ضبط.\n\nالتسريع الحقيقي محتاج دخول على السيرفر وبياناتك الحقيقية، مش أداة بتديك درجة وبس.",
                'en' => "I measure your site's real speed and find what slows it: heavy images, slow database queries, extra plugins or a server that needs tuning.\n\nReal speed work needs access to the server and your real data, not a tool that only gives a score.",
            ],
            'requirements' => ['رابط الموقع', 'دخول على لوحة التحكم أو السيرفر'],
            'tags' => ['speed', 'performance', 'core web vitals', 'wordpress', 'laravel'],
            'packages' => [
                ['name' => 'تقرير السرعة', 'price' => 10, 'days' => 1, 'description' => 'أقيس وأقولك أهم 5 حاجات مبطّية الموقع وإزاي تتحل.'],
                ['name' => 'تسريع الصفحات', 'price' => 40, 'days' => 2, 'description' => 'ضغط الصور والكاش وتقليل الملفات.'],
                ['name' => 'تسريع كامل', 'price' => 90, 'days' => 4, 'description' => 'الصفحات وقاعدة البيانات وإعدادات السيرفر، مع قياس قبل وبعد.'],
            ],
        ],
        [
            'slug' => 'publish-app-google-play',
            'category' => 'app-publishing-data',
            'title' => ['ar' => 'رفع تطبيقك على جوجل بلاي، وحل الرفض', 'en' => 'Publish your app on Google Play, and fix rejections'],
            'tagline' => ['ar' => 'التطبيق ينزل على المتجر، وأي رفض أو تحذير من جوجل يتحل.', 'en' => 'Your app goes live on the store, and any Google rejection or warning gets fixed.'],
            'description' => [
                'ar' => "أرفع تطبيقك على حساب المطور بتاعك، وأملا صفحة المتجر ونماذج السياسات (الخصوصية وأمان البيانات والإعلانات)، وأتابع لحد ما يتنشر.\n\nلو جوجل رفض التطبيق أو بعتلك تحذير، أقرأ السبب وأعدّل التطبيق أو النماذج وأبعت تاني.\n\nده محتاج حسابك على Play Console وملف التطبيق، والتعامل مع مراجعة جوجل، وده مش حاجة الذكاء الاصطناعي يعملها بدالك.",
                'en' => "I upload your app to your developer account, fill in the store page and the policy forms (privacy, data safety, ads) and follow it until it is published.\n\nIf Google rejects the app or sends a warning, I read the reason, change the app or the forms and send it again.\n\nIt needs your Play Console account and the app file, and dealing with Google's review, which AI cannot do for you.",
            ],
            'requirements' => ['دخول على حساب Google Play Console', 'ملف التطبيق (AAB) أو الكود'],
            'tags' => ['google play', 'android', 'play console', 'app rejection'],
            'packages' => [
                ['name' => 'رفع نسخة جديدة', 'price' => 10, 'days' => 1, 'description' => 'رفع تحديث لتطبيق موجود على المتجر.'],
                ['name' => 'نشر تطبيق جديد', 'price' => 30, 'days' => 3, 'description' => 'صفحة المتجر والصور ونماذج السياسات ونشر التطبيق.'],
                ['name' => 'حل رفض أو تحذير', 'price' => 50, 'days' => 4, 'description' => 'أعرف سبب الرفض، أعدّل التطبيق أو النماذج، وأتابع لحد القبول.'],
            ],
        ],
        [
            'slug' => 'publish-app-apple-app-store',
            'category' => 'app-publishing-data',
            'title' => ['ar' => 'رفع تطبيقك على App Store وحل رفض أبل', 'en' => 'Publish your app on the App Store and fix Apple rejections'],
            'tagline' => ['ar' => 'من TestFlight للمتجر، وأرد على مراجعة أبل لحد ما يتقبل.', 'en' => 'From TestFlight to the store, answering Apple review until it is approved.'],
            'description' => [
                'ar' => "أبني نسخة iOS وأرفعها على App Store Connect، وأملا صفحة المتجر وبيانات الخصوصية، وأتابع المراجعة.\n\nأبل بترفض كتير لأسباب زي تسجيل الدخول أو المدفوعات أو نقص البيانات، فأقرأ الرفض وأعدّل وأرد عليهم.\n\nمحتاج حسابك على Apple Developer وجهاز ماك وردود حقيقية على المراجعين، وده شغل إيد.",
                'en' => "I build the iOS version, upload it to App Store Connect, fill in the store page and the privacy details, and follow the review.\n\nApple often rejects apps for sign in, payments or missing details, so I read the rejection, change what is needed and answer them.\n\nIt needs your Apple Developer account, a Mac and real answers to the reviewers, which is hands-on work.",
            ],
            'requirements' => ['دخول على حساب Apple Developer', 'كود التطبيق (Flutter أو React Native أو Swift)'],
            'tags' => ['app store', 'ios', 'testflight', 'apple review'],
            'packages' => [
                ['name' => 'رفع على TestFlight', 'price' => 15, 'days' => 2, 'description' => 'بناء نسخة iOS ورفعها للتجربة.'],
                ['name' => 'نشر على App Store', 'price' => 50, 'days' => 4, 'description' => 'صفحة المتجر وبيانات الخصوصية والإرسال للمراجعة.'],
                ['name' => 'حل رفض أبل', 'price' => 100, 'days' => 6, 'description' => 'تعديل التطبيق والرد على المراجعة لحد القبول.'],
            ],
        ],
        [
            'slug' => 'move-data-from-excel-or-old-system',
            'category' => 'app-publishing-data',
            'title' => ['ar' => 'نقل بياناتك من Excel أو سيستم قديم للسيستم الجديد', 'en' => 'Move your data from Excel or an old system to the new one'],
            'tagline' => ['ar' => 'العملاء والأصناف والأرصدة تنتقل مظبوطة، من غير ما تكتبها تاني.', 'en' => 'Customers, items and balances move over correctly, without typing them again.'],
            'description' => [
                'ar' => "أنقل العملاء والموردين والأصناف والأرصدة والفواتير القديمة من شيتات Excel أو من برنامج قديم للسيستم الجديد، وأنضّف المكرر والغلط قبل النقل.\n\nبعد النقل بقارن الأرقام (عدد الأصناف وإجمالي الأرصدة) عشان تتأكد إن مفيش حاجة ضاعت.\n\nالشغل ده على بياناتك الحقيقية وقواعد البيانات بتاعتك، ومحتاج مراجعة رقم برقم.",
                'en' => "I move customers, suppliers, items, balances and old invoices from Excel sheets or an old program to the new system, and clean duplicates and mistakes first.\n\nAfter the move I compare the numbers (item count and total balances) so you know nothing was lost.\n\nThis work is on your real data and databases and needs a number-by-number check.",
            ],
            'requirements' => ['ملفات Excel أو نسخة من قاعدة البيانات القديمة', 'اسم السيستم الجديد ودخول عليه'],
            'tags' => ['data migration', 'excel', 'import', 'database'],
            'packages' => [
                ['name' => 'لحد 1,000 سطر', 'price' => 10, 'days' => 1, 'description' => 'شيت واحد (عملاء أو أصناف) لحد 1,000 سطر.'],
                ['name' => 'لحد 20,000 سطر', 'price' => 40, 'days' => 3, 'description' => 'لحد 3 شيتات مع تنظيف المكرر ومقارنة الأرقام.'],
                ['name' => 'سيستم قديم كامل', 'price' => 100, 'days' => 6, 'description' => 'نقل من قاعدة بيانات برنامج قديم: الأرصدة والفواتير والحركات.'],
            ],
        ],
        [
            'slug' => 'connect-gulf-international-payment-gateway',
            'category' => 'payments-e-invoicing',
            'title' => ['ar' => 'ربط بوابات الدفع الخليجية والعالمية (Stripe - Tap - Moyasar - PayTabs)', 'en' => 'Connect Gulf & international payment gateways (Stripe, Tap, Moyasar, PayTabs)'],
            'tagline' => ['ar' => 'اقبل مدى وApple Pay والفيزا من أي دولة، مع تأكيد فوري للطلب.', 'en' => 'Accept Mada, Apple Pay and cards worldwide, with instant order confirmation.'],
            'description' => [
                'ar' => "أربط متجرك أو موقعك بـ Stripe أو Tap أو Moyasar أو PayTabs، وأفعّل مدى وApple Pay، وأظبط الـ Webhooks عشان كل عملية دفع تتسجل وتتأكد لوحدها.\n\nالربط محتاج حسابك التجاري الحقيقي، والتحقق من الدومين لـ Apple Pay، وتجربة دفع حقيقية ومرتجعات، وده اللي الذكاء الاصطناعي ما يقدرش يعمله بدالك.",
                'en' => "I connect your store or site to Stripe, Tap, Moyasar or PayTabs, enable Mada and Apple Pay, and configure webhooks so every payment confirms itself.\n\nThis needs your real merchant account, domain verification for Apple Pay, and live payment and refund tests, which AI cannot do for you.",
            ],
            'requirements' => ['اسم البوابة ومفاتيح الـ API (اختبار وحقيقي)', 'دخول على السيرفر أو لوحة تحكم الموقع'],
            'tags' => ['stripe', 'tap', 'moyasar', 'paytabs', 'apple pay', 'mada'],
            'packages' => [
                ['name' => 'إصلاح Webhook أو خطأ دفع', 'price' => 15, 'days' => 1, 'description' => 'الدفع بيتم بس الطلب مش بيتأكد أو Apple Pay مش شغال: أصلح المشكلة.'],
                ['name' => 'ربط بوابة واحدة بموقعك', 'price' => 45, 'days' => 2, 'description' => 'ربط كامل مع تأكيد الطلب تلقائي وتجربة حقيقية.'],
                ['name' => 'ربط متعدد + اشتراكات ومرتجعات', 'price' => 110, 'days' => 4, 'description' => 'دفع متكرر (اشتراكات) ومرتجعات وApple Pay مع سجل كامل للمدفوعات.'],
            ],
        ],
        [
            'slug' => 'database-recovery-repair-backups',
            'category' => 'servers-site-rescue',
            'title' => ['ar' => 'إنقاذ وإصلاح قاعدة بيانات معطوبة + نسخ احتياطي تلقائي', 'en' => 'Repair a crashed database and set up automatic off-site backups'],
            'tagline' => ['ar' => 'أرجّع بياناتك من قاعدة بيانات وقعت أو اتقفلت، وأضمنلك نسخة يومية بره السيرفر.', 'en' => 'Recover data from a crashed database and set up daily off-site backups.'],
            'description' => [
                'ar' => "قاعدة البيانات MySQL أو PostgreSQL وقعت أو بتطلع أخطاء جداول معطوبة أو السيرفر اتملّى ووقف؟ أدخل على السيرفر، أصلح الجداول، وأسترجع أكبر قدر ممكن من البيانات.\n\nكمان أظبطلك نسخ احتياطي تلقائي يومي على مكان خارجي (Google Drive أو S3) وأجرّب الاسترجاع قدامك عشان تتأكد إنه شغال وقت اللزوم.\n\nده شغل حساس على ملفات السيرفر الحقيقية ومحتاج إيد خبرة مش أوامر عشوائية.",
                'en' => "Your MySQL or PostgreSQL database crashed, shows corrupted tables or filled the disk? I log in to the server, repair the tables and recover as much data as possible.\n\nI also set up daily automatic off-site backups (Google Drive or S3) and run a real restore test so you know it works when needed.\n\nThis is delicate work on live server files that needs a careful engineer, not random guesses.",
            ],
            'requirements' => ['دخول SSH أو cPanel على السيرفر', 'نوع قاعدة البيانات ووصف المشكلة أو آخر نسخة احتياطية'],
            'tags' => ['mysql', 'postgresql', 'database recovery', 'backup', 'innodb'],
            'packages' => [
                ['name' => 'نسخ احتياطي تلقائي يومي', 'price' => 15, 'days' => 1, 'description' => 'جدولة نسخة يومية بره السيرفر مع اختبار استرجاع فعلي.'],
                ['name' => 'إصلاح جداول معطوبة', 'price' => 45, 'days' => 1, 'description' => 'تشخيص وإصلاح أخطاء MySQL/PostgreSQL وتشغيل الموقع تاني.'],
                ['name' => 'إنقاذ طارئ + حماية كاملة', 'price' => 95, 'days' => 2, 'description' => 'استرجاع بيانات من سيرفر واقع، وتنظيف المساحة، ونسخ احتياطي يومي وتنبيهات.'],
            ],
        ],
        [
            'slug' => 'whatsapp-business-api-meta-setup',
            'category' => 'apis-whatsapp-pos-hardware',
            'title' => ['ar' => 'ربط WhatsApp Business API الرسمي وتوثيق حساب Meta', 'en' => 'Set up the official WhatsApp Business API and Meta verification'],
            'tagline' => ['ar' => 'إرسال رسايل الطلبات والأكواد من رقم شركتك الرسمي من غير حظر.', 'en' => 'Send order updates and OTP codes from your official company number without bans.'],
            'description' => [
                'ar' => "أظبطلك حساب WhatsApp Cloud API الرسمي على Meta، وأربط رقم شركتك، وأقدّم قوالب الرسايل للمراجعة، وأربط الـ Webhook بموقعك أو سيستمك.\n\nالشغل ده محتاج حسابك على Meta Business Manager، والتحقق من الرقم والدومين، ومراجعة القوالب مع ميتا، وده مش حاجة الذكاء الاصطناعي يقدر يدخل يعملها بدالك.",
                'en' => "I set up the official WhatsApp Cloud API on Meta, register your company phone number, submit message templates for approval and connect the webhook to your site or system.\n\nThis needs your Meta Business Manager account, phone and domain verification, and real template approvals, which AI cannot log in and do for you.",
            ],
            'requirements' => ['حساب Meta Business Manager', 'رقم تليفون مش متسجل على واتساب عادي', 'دخول على الموقع أو السيستم لو عايز الربط البرمجي'],
            'tags' => ['whatsapp api', 'meta', 'cloud api', 'otp', 'webhook'],
            'packages' => [
                ['name' => 'تجهيز الحساب وربط الرقم', 'price' => 15, 'days' => 1, 'description' => 'إنشاء التطبيق على Meta وربط رقمك وتجهيز التوكن الدائم.'],
                ['name' => 'ربط الإرسال التلقائي + القوالب', 'price' => 45, 'days' => 2, 'description' => 'تقديم 3 قوالب للمراجعة وربط إرسال الإشعارات أو الـ OTP بموقعك.'],
                ['name' => 'ربط كامل إرسال واستقبال', 'price' => 95, 'days' => 4, 'description' => 'إرسال واستقبال رسايل العملاء بالـ Webhook وحفظها داخل سيستمك.'],
            ],
        ],
        [
            'slug' => 'shipping-courier-api-integration',
            'category' => 'apis-whatsapp-pos-hardware',
            'title' => ['ar' => 'ربط متجرك بشركات الشحن (Bosta - Aramex - SMSA - Mylerz)', 'en' => 'Connect your store to shipping couriers (Bosta, Aramex, SMSA, Mylerz)'],
            'tagline' => ['ar' => 'بوليصة الشحن تطلع بضغطة زر، وحالة الشحنة تتحدث لوحدها في متجرك.', 'en' => 'Shipping labels print in one click, and tracking status updates itself in your store.'],
            'description' => [
                'ar' => "أربط متجرك (WooCommerce أو Shopify أو Laravel أو سيستم خاص) بشركة الشحن بتاعتك، عشان كل طلب يطلعله بوليصة شحن تلقائي وحالة التوصيل تتحدث لوحدها.\n\nالربط محتاج حسابك التجاري مع شركة الشحن، ومطابقة أسماء المدن والمناطق، وتجربة بوليصة حقيقية وWebhooks، وده شغل عملي على حسابك الحقيقي.",
                'en' => "I connect your store (WooCommerce, Shopify, Laravel or custom system) to your shipping company so every order generates a shipping label and updates its tracking status automatically.\n\nThis needs your real merchant courier account, city/zone mapping, real label generation and live webhooks.",
            ],
            'requirements' => ['بيانات API من شركة الشحن', 'دخول على لوحة تحكم المتجر أو الكود'],
            'tags' => ['bosta', 'aramex', 'smsa', 'mylerz', 'shipping api', 'woocommerce'],
            'packages' => [
                ['name' => 'إصلاح مشكلة ربط شحن', 'price' => 15, 'days' => 1, 'description' => 'البوليصة مش بتطلع أو حالة الشحنة مش بتتحدث: أعرف السبب وأصلحه.'],
                ['name' => 'ربط شركة شحن بمتجر جاهز', 'price' => 40, 'days' => 2, 'description' => 'ربط شركة واحدة مع إصدار البوليصة وتتبع الحالة تلقائي.'],
                ['name' => 'ربط بموقع خاص + تحصيل COD', 'price' => 95, 'days' => 4, 'description' => 'ربط كامل بسيستمك مع مطابقة المدن وطباعة البوليصة وتقارير التحصيل.'],
            ],
        ],
        [
            'slug' => 'pos-hardware-zkteco-integration',
            'category' => 'apis-whatsapp-pos-hardware',
            'title' => ['ar' => 'ربط طابعات الفواتير والباركود وأجهزة البصمة (ZKTeco) بسيستمك', 'en' => 'Connect receipt printers, barcode scales & ZKTeco fingerprint devices to your system'],
            'tagline' => ['ar' => 'الريسيت يطبع عربي مظبوط من المتصفح، وحضور الموظفين يتسحب تلقائي.', 'en' => 'Arabic receipts print cleanly from the browser, and staff attendance syncs automatically.'],
            'description' => [
                'ar' => "أربط طابعة الريسيت الحرارية (Thermal Printer) أو ميزان الباركود أو جهاز البصمة ZKTeco ببرنامج المبيعات أو موقعك، سواء USB أو شبكة LAN.\n\nالذكاء الاصطناعي ما يقدرش يفتح AnyDesk ويشوف الطابعة الحقيقية، ولا يعالج مشكلة الحروف العربي المقطعة في ESC/POS، ولا يجرب سحب البصمات من الجهاز على شبكتك.",
                'en' => "I connect your thermal receipt printer, barcode scale or ZKTeco attendance device to your POS software or web system over USB or LAN.\n\nAI cannot open AnyDesk to test your real printer, fix broken Arabic ESC/POS encoding, or pull live attendance logs from the device on your network.",
            ],
            'requirements' => ['AnyDesk على الجهاز المتوصل بالطابعة أو الشبكة', 'موديل الطابعة أو جهاز البصمة', 'اسم السيستم اللي شغال عليه'],
            'tags' => ['thermal printer', 'pos', 'zkteco', 'barcode', 'escpos', 'hardware'],
            'packages' => [
                ['name' => 'ظبط طابعة فواتير أو باركود', 'price' => 15, 'days' => 1, 'description' => 'تعريف الطابعة وظبط مقاس الورق والطباعة العربي بدون تقطيع.'],
                ['name' => 'طباعة صامتة من المتصفح (POS)', 'price' => 40, 'days' => 2, 'description' => 'تجهيز طباعة مباشرة من موقعك أو الـ ERP من غير شاشة الطباعة في كل مرة.'],
                ['name' => 'ربط جهاز بصمة ZKTeco بالسيستم', 'price' => 85, 'days' => 3, 'description' => 'سحب سجلات الحضور والانصراف تلقائياً من جهاز البصمة لقاعدة بياناتك.'],
            ],
        ],
        [
            'slug' => 'rescue-ai-built-project',
            'category' => 'ai-code-rescue-security',
            'title' => ['ar' => 'إنقاذ وتكملة مشروع متعمل بالذكاء الاصطناعي (Cursor - Lovable - Bolt)', 'en' => 'Fix and finish an AI-built project (Cursor, Lovable, Bolt, v0)'],
            'tagline' => ['ar' => 'المشروع وقف في نص الطريق أو الأخطاء بتتكرر؟ أرتّبه وأقفّل ثغراته وأطلعه لايف.', 'en' => 'Your AI app got stuck in a bug loop? I clean it up, close security holes and ship it live.'],
            'description' => [
                'ar' => "بنيت مشروعك بـ Cursor أو Lovable أو Bolt أو v0، ووصلت لنقطة كل ما تصلح حاجة تبوظ حاجة تانية؟ أو مش عارف تربطه بدفع حقيقي وقاعدة بيانات وتطلعه لايف بأمان؟\n\nأراجع الكود كمهندس حقيقي، أفك التشابك، أقفل الثغرات اللي الـ AI بيسيبها (زي مفاتيح مكشوفة أو صلاحيات ناقصة)، وأوصله لنسخة شغالة جاهزة للعملاء.",
                'en' => "Built your app with Cursor, Lovable, Bolt or v0 and hit the wall where every AI fix breaks something else, or you cannot ship it safely with real auth and payments?\n\nI review the codebase as a real engineer, untangle the bugs, close the security holes AI leaves behind (exposed keys, broken permissions) and get it live for real users.",
            ],
            'requirements' => ['رابط المشروع على GitHub أو ملف الكود', 'وصف المشاكل الحالية والهدف المطلوب عشان يطلع لايف'],
            'tags' => ['cursor', 'lovable', 'bolt', 'vibe coding', 'bug fix', 'code rescue'],
            'packages' => [
                ['name' => 'فحص المشروع وتحديد المشاكل', 'price' => 15, 'days' => 1, 'description' => 'أراجع الكود وأديك تقرير واضح بالثغرات والأخطاء وخطوات الحل.'],
                ['name' => 'إصلاح الأخطاء وتقفيل الأمان', 'price' => 55, 'days' => 3, 'description' => 'حل المشاكل اللي وقّفت الـ AI وتأمين تسجيل الدخول وقاعدة البيانات.'],
                ['name' => 'تجهيز كامل وإطلاق لايف', 'price' => 120, 'days' => 5, 'description' => 'تنظيف الكود، ربط قاعدة البيانات والدفع، ورفع المشروع على سيرفر حقيقي.'],
            ],
        ],
        [
            'slug' => 'live-security-audit-pentest',
            'category' => 'ai-code-rescue-security',
            'title' => ['ar' => 'فحص أمان واختبار اختراق فعلي لموقعك أو الـ API قبل الإطلاق', 'en' => 'Live security audit & penetration test for your site or API before launch'],
            'tagline' => ['ar' => 'أختبر موقعك فعلياً زي المخترقين، وأسلّمك تقرير بالثغرات وإزاي تتقفل.', 'en' => 'I test your real site like an attacker and deliver a clear report of every hole and how to close it.'],
            'description' => [
                'ar' => "قبل ما تفتح موقعك أو تطبيقك للناس، أختبره فعلياً بحثاً عن الثغرات الحقيقية: الوصول لبيانات مستخدمين تانيين (IDOR)، التلاعب بأسعار الدفع، تسريب ملفات حساسة، وحقن SQL وXSS.\n\nالذكاء الاصطناعي بيقرأ ملفات بس، لكن الاختبار الحقيقي بيحصل على الموقع شغال بحسابات وطلبات حقيقية عشان نكتشف اللي بيتسرّب فعلاً.",
                'en' => "Before opening your site or app to users, I test it live for real flaws: accessing other users' data (IDOR), price or payment tampering, exposed secrets, and SQL/XSS injection.\n\nAI only reads static files, while real security testing runs against your live or staging app with real accounts and requests.",
            ],
            'requirements' => ['رابط الموقع أو بيئة الاختبار (Staging) مع إقرار ملكيتك ليه', 'حسابين تجريبيين بصلاحيات مختلفة للاختبار'],
            'tags' => ['security', 'pentest', 'owasp', 'api security', 'audit'],
            'packages' => [
                ['name' => 'فحص سريع لأهم الثغرات', 'price' => 15, 'days' => 1, 'description' => 'فحص التسريبات وإعدادات السيرفر والملفات المكشوفة وتقرير مختصر.'],
                ['name' => 'اختبار اختراق كامل + تقرير', 'price' => 60, 'days' => 3, 'description' => 'اختبار الصلاحيات والـ API والدفع والنماذج مع دليل لكل ثغرة وطريقة قفلها.'],
                ['name' => 'اختبار + تقفيل الثغرات وإعادة فحص', 'price' => 130, 'days' => 5, 'description' => 'اكتشاف الثغرات وإصلاحها في الكود بنفسك أو بإيدي وإعادة الاختبار للتأكيد.'],
            ],
        ],
        [
            'slug' => 'oauth-push-notifications-setup',
            'category' => 'ai-code-rescue-security',
            'title' => ['ar' => 'ربط تسجيل الدخول بجوجل وأبل + إشعارات الموبايل (Firebase / APNs)', 'en' => 'Set up Google & Apple Sign-In and mobile push notifications (FCM / APNs)'],
            'tagline' => ['ar' => 'دخول بضغطة واحدة وإشعارات توصل فعلياً على Android وiOS من غير أخطاء شهادات.', 'en' => 'One-tap login and push notifications that actually arrive on real Android and iOS phones.'],
            'description' => [
                'ar' => "أظبطلك تسجيل الدخول بحساب Google وApple في موقعك أو تطبيقك، وأفعّل إشعارات الموبايل على Firebase وApple APNs (شهادات p8 والـ Provisioning).\n\nالشغل ده محتاج دخول على Google Cloud Console وApple Developer وFirebase، وتجربة حقيقية على موبايلات Android وiPhone عشان تتأكد إن الإشعارات بتوصل.",
                'en' => "I configure Google and Apple Sign-In for your site or app, and set up mobile push notifications with Firebase and Apple APNs (.p8 keys and certificates).\n\nThis requires working inside Google Cloud Console, Apple Developer and Firebase, plus real tests on Android and iPhone devices.",
            ],
            'requirements' => ['دخول على Firebase وGoogle Cloud (وApple Developer لو iOS)', 'كود التطبيق أو لوحة تحكم الموقع'],
            'tags' => ['firebase', 'fcm', 'apns', 'google login', 'apple sign in', 'push notifications'],
            'packages' => [
                ['name' => 'تسجيل دخول Google أو Apple', 'price' => 15, 'days' => 1, 'description' => 'إعداد شاشة الموافقة والمفاتيح والربط بموقعك أو تطبيقك.'],
                ['name' => 'إشعارات Android وiOS (FCM + APNs)', 'price' => 40, 'days' => 2, 'description' => 'تجهيز الشهادات والمفاتيح وتجربة وصول الإشعارات في الخلفية والواجهة.'],
                ['name' => 'دخول Google وApple + إشعارات كاملة', 'price' => 80, 'days' => 3, 'description' => 'الربط الكامل مع إرسال الإشعارات تلقائياً من السيرفر عند الأحداث المهمة.'],
            ],
        ],
    ];

    private const AUTO_REPLY = [
        'ar' => 'شكراً لطلبك. ابعتلي في المحادثة هنا البيانات المطلوبة في صفحة الخدمة، وأنا هبدأ أول ما توصل. لو فيه حاجة مش واضحة اسألني.',
        'en' => 'Thank you for your order. Send me the details listed on the service page here in the chat, and I will start as soon as they arrive. Ask me if anything is unclear.',
    ];

    /** Hides every other active service, then adds the catalog for this seller. Returns how many were added. */
    public static function install(int $sellerId): int
    {
        return DB::transaction(function () use ($sellerId) {
            $slugs = array_column(self::SERVICES, 'slug');
            // a service saved without a slug must be hidden too ("NULL NOT IN" matches nothing)
            Service::where('status', 'active')
                ->where(fn ($query) => $query->whereNull('slug')->orWhereNotIn('slug', $slugs))
                ->update(['status' => 'suspended', 'suspended_at' => now()]);
            $currencyId = (int) Currency::where('currency', 'USD')->value('id');
            $added = 0;
            foreach (self::SERVICES as $service) {
                $added += self::add($service, $sellerId, $currencyId) ? 1 : 0;
            }

            return $added;
        });
    }

    /** Takes the catalog away again (its services are soft deleted). */
    public static function uninstall(): void
    {
        Service::whereIn('slug', array_column(self::SERVICES, 'slug'))->get()->each->delete();
    }

    private static function add(array $data, int $sellerId, int $currencyId): bool
    {
        if (Service::withTrashed()->where('slug', $data['slug'])->exists()) {
            return false;
        }

        $service = Service::create([
            'seller_id' => $sellerId,
            'category_id' => self::category($data['category'])->id,
            'slug' => $data['slug'],
            'title' => $data['title']['en'],
            'title_translations' => $data['title'],
            'tagline' => $data['tagline']['en'],
            'tagline_translations' => $data['tagline'],
            'description' => $data['description']['en'],
            'description_translations' => $data['description'],
            'auto_reply' => self::AUTO_REPLY['en'],
            'auto_reply_translations' => self::AUTO_REPLY,
            'requirements' => $data['requirements'],
            'tags' => $data['tags'],
            'status' => 'active',
            'approved_at' => now(),
        ]);
        foreach ($data['packages'] as $package) {
            ServicePackage::create([
                'service_id' => $service->id, 'name' => $package['name'], 'description' => $package['description'],
                'price' => $package['price'], 'currency_id' => $currencyId, 'delivery_days' => $package['days'], 'revisions' => 1, 'features' => [],
            ]);
        }

        return true;
    }

    private static function category(string $slug): ServiceCategory
    {
        return ServiceCategory::firstOrCreate(['slug' => $slug], ['name' => self::CATEGORIES[$slug]]);
    }
}

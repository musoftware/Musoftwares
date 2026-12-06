<?php

namespace Modules\SoftwareStore\Database\Seeders;

/**
 * Page text of Sikka (سِكّة), a 3D lane runner made with Godot 4 (Android_Projects/Games3D/Sikka), not Flutter: 30 levels
 * with goals and an endless score mode, with light thinking (number gates, colour doors, keys and switches, shapes in order).
 * Free from the APK gallery with no sign-in, no ads and no internet. Its 3D models, textures and sky are CC0 (CREDITS.md
 * in the project). Every shared block that speaks of Flutter or of records is replaced here ('shared').
 */
class PhoneAppsCopySikka
{
    public static function sikka(): array
    {
        return [
            'slug' => 'sikka-app',
            'name_ar' => 'سِكّة: لعبة جري 3D في سوق مصري',
            'name_en' => 'Sikka: 3D Runner in an Egyptian Market',
            'colors' => ['accent' => '#b4531c', 'ink' => '#3a1d0d'],
            'ar' => self::ar(),
            'en' => self::en(),
        ];
    }

    private static function ar(): array
    {
        return [
            'tagline' => 'لعبة جري 3D في شارع سوق مصري، فيها 30 مرحلة وجري مفتوح للسكور، وتفكير خفيف وانت بتجري: بوابات أرقام، وأبواب ألوان، ومفاتيح، وأشكال بالترتيب. مجانية، من غير حساب ومن غير إعلانات.',
            'kicker' => 'لعبة جري مجانية فيها حتة تفكير',
            'headline' => 'اجري في السوق، وفكّر بسرعة.',
            'subheadline' => 'تلات حارات في شارع سوق مصري: اسحب يمين وشمال، ولفوق تنط، ولتحت تتزحلق. اختار البوابة الصح، وعدّي من الباب اللي بلونك، وخد المفتاح قبل القفل. العب ببلاش من معرض التطبيقات، من غير حساب ومن غير إعلانات ومن غير نت.',
            'who' => 'أي حد بيحب ألعاب الجري بس زهق إنها جري وبس، صغير أو كبير. وكمان للمبرمج أو الشركة اللي عايزة لعبة 3D جاهزة على Godot تبني عليها.',
            'problems_kicker' => 'مشاكل ألعاب الجري',
            'problems_title' => 'ليه ألعاب الجري بتزهّق بسرعة؟',
            'problems' => [
                ['icon' => 'zap', 'title' => 'إعلان كل شوية', 'body' => 'تخبط فيطلعلك إعلان، وعشان تكمّل لازم تتفرج على إعلان تاني.'],
                ['icon' => 'refresh', 'title' => 'نفس الحركة كل مرة', 'body' => 'يمين وشمال ونط وبس، فبعد دقايق اللعبة بتبقى زي بعضها.'],
                ['icon' => 'search', 'title' => 'خبطة مش عادلة', 'body' => 'حاجة بتطلعلك فجأة مكانش ممكن تشوفها، فتخسر من غير ما تغلط.'],
            ],
            'showcase_title' => 'جري وتفكير في نفس الوقت',
            'showcase' => [
                ['title' => 'الشاشة الرئيسية', 'body' => 'البطل واقف في الشارع بطربوشه، وتختار المراحل أو السكور، ونجومك وأحسن سكور قدامك.'],
                ['title' => 'بوابات الأرقام', 'body' => 'تلات بوابات قدامك، زي +5 و×2 و-3، والأخضر مكسب والأحمر خسارة. تختار وانت بتجري.'],
                ['title' => 'جري السكور', 'body' => 'جري مفتوح بيسرع شوية بشوية، والسكور بالمسافة والعملات والأشكال اللي جمعتها بالترتيب.'],
            ],
            'pillars_title' => 'جري مش ممل',
            'pillars' => [
                ['icon' => 'star', 'title' => '30 مرحلة بأهداف', 'body' => 'كل مرحلة ليها هدف: توصل للآخر، أو توصل ومعاك عدد عملات، أو تجمع الأشكال بالترتيب. ومن نجمة لـ 3 نجوم، والمراحل بتتفتح ورا بعض.'],
                ['icon' => 'check', 'title' => 'كل خبطة كان ممكن تشوفها', 'body' => 'أي خطر بيبان قبلها بمسافة كفاية، وكل مرحلة وكل حتة في جري السكور متجربة إن ليها طريق للآخر.'],
                ['icon' => 'phone', 'title' => 'شغالة من غير نت', 'body' => 'مفيش حساب ولا تسجيل دخول ولا إعلانات، والتقدم بيتحفظ على الموبايل.'],
            ],
            'metrics' => [
                ['value' => '30', 'label' => 'مرحلة، كلها مجانية'],
                ['value' => '90', 'label' => 'نجمة تجمعها في المراحل'],
            ],
            'details' => ['البطل بيجري في شارع سوق مصري: بيوت محارة، وتندات قماش، وفرشات فاكهة، وحبال غسيل، وفوانيس، ونخل. الشارع تلات حارات، وكل حاجة فيه ليها معنى: البوابة بتغيّر عدد عملاتك، والدواسة بتغيّر لونك والباب مش بيعدّيك غير لو لونك زي لونه، والمفتاح بيفتح القفل، ومفتاح الأرض بينزّل الكوبري على المية، ولوحة الأشكال بتقولك تجمعهم بأنهي ترتيب.'],
            'list' => [
                'تلات حارات: اسحب يمين وشمال، ولفوق نطة، ولتحت زحلقة',
                '30 مرحلة بأهداف، ومن نجمة لـ 3 نجوم',
                'جري سكور مفتوح بيسرع شوية بشوية، وأحسن سكور بيتحفظ',
                'بوابات أرقام: زائد وناقص وضرب وقسمة على عملاتك',
                'دواسات ألوان وأبواب ملوّنة',
                'مفاتيح وأقفال بتفتح',
                'مفاتيح في الأرض بتنزّل كوبري على المية',
                'أشكال تجمعها بالترتيب اللي على الشاشة',
                'عد تنازلي قبل الجري، وبطء خفيف وهزة لما تخبط',
                '"حركة هادية" بتقفل الهزة وخطوط السرعة',
                'اهتزاز خفيف في الموبايل',
                'شغالة من غير نت، ومن غير حساب ولا إعلانات',
            ],
            'faq' => [
                ['q' => 'محتاج حساب عشان ألعب؟', 'a' => 'لا، اللعبة بتفتح على طول من غير تسجيل دخول، وبتشتغل كلها من غير نت.'],
                ['q' => 'اللعبة تقيلة على الموبايل؟', 'a' => 'ملف التثبيت حوالي 80 ميجا، والرسومات معمولة عشان تشتغل على موبايلات أندرويد العادية. لو موبايلك قديم جداً جرّبها الأول ببلاش.'],
                ['q' => 'أقدر أضيف مراحل في الكود؟', 'a' => 'أيوه. المراحل في ملف JSON، وكل مرحلة ترتيب من حتت شارع مكتوبة كنص بسيط. والاختبارات بتقولك المرحلة ليها طريق للآخر ولا لأ، والنجوم ممكن تتجاب ولا لأ.'],
            ],
            'cta_title' => 'جاهز تجري في السوق؟',
            'shared' => [
                'overview' => [
                    ['title' => 'إيه اللي بتشتريه هنا؟', 'body' => 'مشروع اللعبة الكامل على Godot 4: الشارع والبطل والحركة، والمراحل والجري المفتوح، وقواعد البوابات والأبواب والمفاتيح، والشاشات، والاختبارات، وسكريبت بناء الـ APK. تغيّر الاسم والشكل وتنشرها باسمك. اللعبة نفسها مجانية من معرض التطبيقات في تطبيق Musoftwares.'],
                    ['title' => 'بعد الدفع إيه اللي بيحصل؟', 'body' => 'بيظهرلك رابط تنزيل ملف المشروع على طول. ولو محتاج مساعدة في تغيير الاسم أو النشر على جوجل بلاي، بنسعّرها حسب الطلب.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'مشروع مختبر', 'body' => 'القواعد مكتوبة لوحدها بعيد عن الرسم، واختبارات بتشتغل من غير شاشة على كل مرحلة وعلى آلاف الحتت العشوائية في جري السكور: إن ليها طريق، وإن مفيش خطر مستخبي.'],
                ],
                'steps' => ['kicker' => 'خطوات البداية', 'title' => 'من اللعب للعبة باسمك', 'items' => [
                    ['title' => 'جرّبها ببلاش', 'body' => 'نزّلها مجاناً من معرض التطبيقات والعب كل المراحل.'],
                    ['title' => 'اشتري المشروع', 'body' => 'دفعة واحدة، والملف بينزل بعد الدفع على طول.'],
                    ['title' => 'غيّر الاسم وضيف مراحل', 'body' => 'الاسم والأيقونة واسم الباكدج من Godot، والمراحل في ملف JSON.'],
                    ['title' => 'ابنيها وانشرها', 'body' => 'اعمل APK بمفتاحك من سكريبت البناء أو انشرها على جوجل بلاي باسمك.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'إعلانات، ومن غير حساب ولا نت عشان تلعب']],
                'details' => 'الملف فيه مشروع Godot كامل: المشاهد والسكريبتات، والمراحل وحتت الشارع، والاختبارات، وسكريبت بناء الـ APK، وملف CREDITS بمصدر كل حاجة. الموديلات والخامات والسما من مصادر CC0 (Quaternius وPoly Haven) ومسموح تستخدمها في لعبتك، والخط IBM Plex Sans Arabic برخصة OFL. اللعبة متجربة على أندرويد بس.',
                'list_title' => 'اللي في اللعبة',
                'faq' => [
                    ['q' => 'اللعبة نفسها بفلوس؟', 'a' => 'لا، كل المراحل والجري المفتوح مجانية من معرض التطبيقات في تطبيق Musoftwares، ومن غير إعلانات ولا حاجة بتتشترى جوه اللعبة. الصفحة دي لبيع المشروع.'],
                    ['q' => 'أقدر أنشرها باسمي؟', 'a' => 'أيوه، بعد ما تشتري المشروع تغيّر الاسم والأيقونة وتنشرها باسمك. الموديلات والخامات CC0 فمسموح تنشرها معاها.'],
                    ['q' => 'محتاج إيه عشان أبنيها؟', 'a' => 'Godot 4.7 وقوالب التصدير بتاعته، وAndroid SDK وJava على جهازك. الخطوات مكتوبة في README جوه المشروع.'],
                    ['q' => 'بتشتغل على آيفون أو الكمبيوتر؟', 'a' => 'Godot بيقدر يطلّع نسخ لآيفون والكمبيوتر، والتحكم بالكيبورد موجود، بس احنا جربناها واختبرناها على أندرويد بس.'],
                    ['q' => 'عايز تعديل أو إضافة؟', 'a' => 'أي تعديل أو إضافة بنسعّرها حسب الطلب. كلمنا واتساب.'],
                ],
                'cta_body' => 'العب ببلاش، ولما تعجبك اشتري المشروع وابني عليه لعبتك.',
            ],
        ];
    }

    private static function en(): array
    {
        return [
            'tagline' => 'A 3D runner in an Egyptian market street, with 30 levels, an endless score run, and light thinking on the move: number gates, colour doors, keys and shapes in order. Free, with no account and no ads.',
            'kicker' => 'A free runner game with some thinking in it',
            'headline' => 'Run through the market, and think fast.',
            'subheadline' => 'Three lanes in an Egyptian market street: swipe left and right, up to jump, down to slide. Pick the right gate, pass the door of your colour, and grab the key before the lock. Play free from the apps gallery, with no account, no ads and no internet.',
            'who' => 'Anyone, young or old, who likes runner games but got bored of only running. Also for a developer or a company that wants a ready 3D game in Godot to build on.',
            'problems_kicker' => 'Runner game problems',
            'problems_title' => 'Why do runner games get boring fast?',
            'problems' => [
                ['icon' => 'zap', 'title' => 'An ad every few minutes', 'body' => 'You crash and an ad shows up, and to go on you must watch another ad.'],
                ['icon' => 'refresh', 'title' => 'The same moves every time', 'body' => 'Left, right, jump and that is all, so after a few minutes every run feels the same.'],
                ['icon' => 'search', 'title' => 'Unfair crashes', 'body' => 'Something appears out of nowhere that you could not have seen, so you lose without a mistake.'],
            ],
            'showcase_title' => 'Running and thinking at the same time',
            'showcase' => [
                ['title' => 'Home', 'body' => 'The hero stands in the street in his fez; choose Levels or Score, with your stars and best score in front of you.'],
                ['title' => 'Number gates', 'body' => 'Three gates ahead, like +5, x2 and -3; green is a gain and red is a loss. You choose while running.'],
                ['title' => 'The score run', 'body' => 'An endless run that slowly gets faster; the score comes from distance, coins and shapes collected in order.'],
            ],
            'pillars_title' => 'A runner that is not boring',
            'pillars' => [
                ['icon' => 'star', 'title' => '30 levels with goals', 'body' => 'Each level has a goal: reach the end, reach it with enough coins, or collect the shapes in order. One to 3 stars, and levels open one after another.'],
                ['icon' => 'check', 'title' => 'Every crash could be seen', 'body' => 'Every danger shows early enough, and every level and every piece of the score run is tested to have a way through.'],
                ['icon' => 'phone', 'title' => 'Works with no internet', 'body' => 'No account, no sign-in and no ads, and your progress is saved on the phone.'],
            ],
            'metrics' => [
                ['value' => '30', 'label' => 'Levels, all of them free'],
                ['value' => '90', 'label' => 'Stars to collect in the levels'],
            ],
            'details' => ['The hero runs through an Egyptian market street: plaster houses, cloth awnings, fruit stalls, washing lines, lanterns and palms. The street has three lanes, and everything in it means something: a gate changes your coins, a pad changes your colour and a door lets you through only in its colour, a key opens a lock, a floor switch lowers a bridge over the water, and the shapes panel tells you the order to collect them in.'],
            'list' => [
                'Three lanes: swipe left and right, up to jump, down to slide',
                '30 levels with goals, and one to 3 stars',
                'An endless score run that slowly gets faster, with the best score saved',
                'Number gates: add, take away, multiply and divide your coins',
                'Colour pads and coloured doors',
                'Keys and locks that open',
                'Floor switches that lower a bridge over the water',
                'Shapes to collect in the order shown on screen',
                'A countdown before each run, and a short slow motion and shake on a crash',
                '"Calm motion" turns off the shake and speed lines',
                'A light vibration on the phone',
                'Plays with no internet, no account and no ads',
            ],
            'faq' => [
                ['q' => 'Do I need an account to play?', 'a' => 'No, the game opens straight away with no sign-in and works fully with no internet.'],
                ['q' => 'Is the game heavy for my phone?', 'a' => 'The install file is about 80 MB, and the graphics are made to run on everyday Android phones. If your phone is very old, try it free first.'],
                ['q' => 'Can I add levels in the code?', 'a' => 'Yes. The levels are in a JSON file, each one an order of street pieces written as plain text. The tests tell you whether a level has a way through and whether its stars can be reached.'],
            ],
            'cta_title' => 'Ready to run through the market?',
            'shared' => [
                'overview' => [
                    ['title' => 'What do you buy here?', 'body' => 'The full game project in Godot 4: the street, the hero and the motion, the levels and the endless run, the rules of gates, doors and keys, the screens, the tests and the APK build script. Change the name and look and publish it under your name. The game itself is free from the apps gallery in the Musoftwares app.'],
                    ['title' => 'What happens after payment?', 'body' => 'The download link of the project file appears right away. If you need help changing the name or publishing on Google Play, we price it on request.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'A tested project', 'body' => 'The rules are written on their own away from the drawing, and headless tests run on every level and on thousands of random score-run pieces: each has a way through, and no danger is hidden.'],
                ],
                'steps' => ['kicker' => 'Getting started', 'title' => 'From playing to a game under your name', 'items' => [
                    ['title' => 'Try it for free', 'body' => 'Download it free from the apps gallery and play every level.'],
                    ['title' => 'Buy the project', 'body' => 'One payment, and the file downloads right after.'],
                    ['title' => 'Change the name and add levels', 'body' => 'Name, icon and package name in Godot, and the levels in a JSON file.'],
                    ['title' => 'Build and publish', 'body' => 'Make an APK with your own key from the build script, or publish it on Google Play under your name.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'Ads, and no account or internet needed to play']],
                'details' => 'The file has the full Godot project: scenes and scripts, the levels and street pieces, the tests, the APK build script, and a CREDITS file with the source of every asset. The models, textures and sky come from CC0 sources (Quaternius and Poly Haven) and you may use them in your game; the font is IBM Plex Sans Arabic under the OFL. The game is tested on Android only.',
                'list_title' => 'What is in the game',
                'faq' => [
                    ['q' => 'Is the game itself paid?', 'a' => 'No, every level and the endless run are free from the apps gallery in the Musoftwares app, with no ads and nothing to buy inside the game. This page sells the project.'],
                    ['q' => 'Can I publish it under my name?', 'a' => 'Yes, after buying the project you change the name and icon and publish it under your name. The models and textures are CC0, so you may publish them with it.'],
                    ['q' => 'What do I need to build it?', 'a' => 'Godot 4.7 with its export templates, and the Android SDK and Java on your computer. The steps are in the README inside the project.'],
                    ['q' => 'Does it work on iPhone or a computer?', 'a' => 'Godot can export for iPhone and computers, and keyboard controls are there, but we have tried and tested it on Android only.'],
                    ['q' => 'Do you want a change or an addition?', 'a' => 'Any change or addition is priced on request. Message us on WhatsApp.'],
                ],
                'cta_body' => 'Play for free, and when you like it buy the project and build your own game on it.',
            ],
        ];
    }
}

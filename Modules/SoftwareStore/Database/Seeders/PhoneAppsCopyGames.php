<?php

namespace Modules\SoftwareStore\Database\Seeders;

/**
 * Page text of the phone games (Android_Projects/SYSTEMs). Fanar (فنار) is a side-view puzzle game with gravity and 40 levels.
 * Owner's model (2026-12-05): the game is free (every level, from the APK gallery in the Musoftwares app), it opens straight
 * to the levels with no sign-in, and /services sells its source code. The APK asks for no internet permission and shows
 * no ads. A game has no records, backup, WhatsApp or PDF and no browser trial, so it replaces those shared blocks ('shared').
 */
class PhoneAppsCopyGames
{
    public static function fanar(): array
    {
        return [
            'slug' => 'fanar-app',
            'name_ar' => 'فنار: لعبة ألغاز في كهف المنارة',
            'name_en' => 'Fanar: Lighthouse Cave Puzzle Game',
            'colors' => ['accent' => '#0e5e6f', 'ink' => '#072b33'],
            'ar' => self::fanarAr(),
            'en' => self::fanarEn(),
        ];
    }

    private static function fanarAr(): array
    {
        return [
            'tagline' => 'لعبة ألغاز بالجاذبية فيها 40 مرحلة: نور بفانوسها بتفتح صناديق الكهف عشان الحارس يسيب البوابة. مجانية، من غير حساب ومن غير إعلانات.',
            'kicker' => 'لعبة ألغاز مجانية لأي حد بيحب يفكّر',
            'headline' => 'افتح كل الصناديق، والحارس يسيب البوابة.',
            'subheadline' => '40 مرحلة في كهف تحت منارة قديمة: تمشي وتنط وتشيل الصخر وتبني بيه سلالم. العب كل المراحل ببلاش من معرض التطبيقات، من غير حساب ومن غير إعلانات ومن غير نت.',
            'who' => 'أي حد بيحب ألغاز التفكير اللي بتتحل بالهدوء مش بالسرعة، صغير أو كبير. وكمان للمبرمج أو الشركة اللي عايزة لعبة ألغاز جاهزة تبني عليها مراحلها.',
            'problems_kicker' => 'مشاكل ألعاب الموبايل',
            'problems_title' => 'ليه ألعاب الألغاز على الموبايل بتزهّق؟',
            'problems' => [
                ['icon' => 'zap', 'title' => 'إعلان كل شوية', 'body' => 'تحل مرحلة فيطلعلك إعلان، وساعات لازم تتفرج على إعلان عشان تكمّل.'],
                ['icon' => 'lock', 'title' => 'حساب ونت عشان تلعب', 'body' => 'لعبة بسيطة وعايزة تسجيل دخول ونت شغال، ولو النت قطع اللعب يقف.'],
                ['icon' => 'search', 'title' => 'مراحل بالحظ', 'body' => 'مراحل محدش متأكد إنها بتتحل، أو بتتحل بالصدفة من غير تفكير.'],
            ],
            'showcase_title' => 'مراحل بتعلّمك وانت بتلعب',
            'showcase' => [
                ['title' => 'أول مراحل بتعلّم', 'body' => 'أول 4 مراحل بتوريك الحركة على الشاشة: المس عشان تمشي، واسحب لفوق عشان تنط وتكسر الصخرة، واسحب لتحت عشان تشيلها.'],
                ['title' => 'صخر وأنفاق', 'body' => 'نور وهي شايلة صخرة بتوطّي وتدخل الأنفاق الواطية، وتحط الصخرة قدامها سلمة تطلع عليها.'],
                ['title' => 'صناديق بقفل ومفاتيح', 'body' => 'صناديق بقفل أحمر وأزرق ودهبي، ومفتاح كل لون جوه صندوق تاني. لازم ترتّب مين يتفتح الأول.'],
            ],
            'pillars_title' => 'لعبة هادية تتلعب في أي وقت',
            'pillars' => [
                ['icon' => 'star', 'title' => 'نجوم على قلة الحركات', 'body' => 'كل مرحلة ليها أقل عدد حركات مكتوب قدامك، ولو حليتها قريب منه تاخد 3 نجوم. المراحل بتتفتح ورا بعض.'],
                ['icon' => 'refresh', 'title' => 'ارجع خطوة في أي وقت', 'body' => 'ضغطة طويلة في أي مكان بترجّع آخر حركة، فمفيش خسارة ومفيش إعادة من الأول.'],
                ['icon' => 'phone', 'title' => 'شغالة من غير نت', 'body' => 'مفيش حساب ولا تسجيل دخول ولا إعلانات، والتقدم بيتحفظ على الموبايل. النت وحساب الموقع بيلزموا بس لو اخترت تشتري حلول زيادة.'],
            ],
            'metrics' => [
                ['value' => '40', 'label' => 'مرحلة، كلها مجانية'],
                ['value' => '120', 'label' => 'نجمة تجمعها في اللعبة كلها'],
            ],
            'details' => ['نور معاها فانوس وبتدخل كهف تحت منارة قديمة. على بوابة سلالم المنارة قاعد أخطبوط كبير، حارس الكهف، ومش بيمشي غير لما كل الصناديق تتفتح. كل حركة دور، وبعدها نور والصخر بيقعوا لتحت لحد ما يستقروا.'],
            'list' => [
                '40 مرحلة، وكل مرحلة متثبت إنها بتتحل',
                'المس أي خانة ونور تمشي لها، والطريق بيبان وانت ضاغط',
                'اسحب يمين أو شمال خطوة، ولفوق نطة، ولتحت تشيل الصخرة أو تحطها',
                'النطة فوق صخرة بتكسرها، فتنزل في كوم الصخر',
                'تشيل الصخرة وتوطّي تحتها، وتدخل الأنفاق الواطية',
                'تحط الصخرة قدامها سلمة تطلع عليها',
                'صناديق خشب، وصناديق بقفل أحمر وأزرق ودهبي ومفاتيحها',
                'ضغطة طويلة ترجّع آخر حركة',
                'من نجمة لـ 3 نجوم في كل مرحلة حسب عدد الحركات',
                'أول 4 مراحل بتعلّم الحركات على الشاشة',
                'اهتزاز خفيف مع الحركة، وتقدر تقفله',
                'المرحلة بتكبر على قد الشاشة، في الموبايل الصغير والكبير والتابلت',
                'زرار "قولي الحل" بيوريك الخطوة الجاية أو الحل كله خطوة بخطوة، والحلول بتكسبها ببلاش وانت بتلعب',
                'شغالة كلها من غير نت، ومن غير حساب ولا إعلانات',
            ],
            'faq' => [
                ['q' => 'المراحل صعبة؟', 'a' => 'بتبدأ سهلة جداً وبتصعب شوية بشوية: أول مرحلة بتتحل في 10 حركات، وآخر مرحلة في 63 حركة.'],
                ['q' => 'محتاج حساب عشان ألعب؟', 'a' => 'لا، اللعبة بتفتح على المراحل على طول من غير تسجيل دخول، وبتشتغل كلها من غير نت. النت وحساب الموقع بيلزموا بس لو اخترت تشتري حلول زيادة من رصيد محفظتك.'],
                ['q' => 'لو اتزنقت في مرحلة؟', 'a' => 'دوس "قولي الحل" يوريك الخطوة الجاية أو الحل كله خطوة بخطوة. الحلول دي بتكسبها ببلاش وانت بتلعب، ولو خلصت وعايز تاني تقدر تشتري باقة حلول من رصيدك على الموقع.'],
                ['q' => 'أقدر أضيف مراحل في الكود؟', 'a' => 'أيوه. المراحل في ملف نصي بسيط، كل حرف فيه خانة في الكهف. والحلّال بيقولك المرحلة بتتحل ولا لأ، وفي كام حركة بالظبط.'],
            ],
            'cta_title' => 'جاهز تفتح أول صندوق؟',
            'shared' => [
                'overview' => [
                    ['title' => 'إيه اللي بتشتريه هنا؟', 'body' => 'الكود المصدري الكامل للعبة (Flutter): محرك اللعبة بقواعدها، والحلّال اللي بيلاقي أقل حل لكل مرحلة، وملف المراحل نفسه، مع الأجزاء المشتركة ودليل البناء. تضيف مراحلك وتنشرها باسمك. اللعبة نفسها مجانية من معرض التطبيقات في تطبيق Musoftwares.'],
                    ['title' => 'بعد الدفع إيه اللي بيحصل؟', 'body' => 'بيظهرلك رابط تنزيل ملف الكود على طول. ولو محتاج مساعدة في تغيير الاسم أو النشر على جوجل بلاي، بنسعّرها حسب الطلب.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'كود نضيف ومختبر', 'body' => 'Flutter، وقواعد اللعبة مكتوبة لوحدها بعيد عن الشاشة، واختبارات آلية بتثبت إن كل مرحلة من الـ 40 بتتحل في عدد الحركات المكتوب بالظبط.'],
                ],
                'steps' => ['kicker' => 'خطوات البداية', 'title' => 'من اللعب للعبة باسمك', 'items' => [
                    ['title' => 'جرّبها ببلاش', 'body' => 'نزّلها مجاناً من معرض التطبيقات والعب كل المراحل.'],
                    ['title' => 'اشتري الكود', 'body' => 'دفعة واحدة، وملف الكود بينزل بعد الدفع على طول.'],
                    ['title' => 'غيّر الاسم وضيف مراحل', 'body' => 'الاسم والألوان والأيقونة واسم الباكدج، والمراحل في ملف نصي بسيط، ودليل البناء بيشرح كل خطوة.'],
                    ['title' => 'ابنيها وانشرها', 'body' => 'اعمل APK بمفتاحك أو انشرها على جوجل بلاي باسمك.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'إعلانات، ومن غير حساب ولا نت عشان تلعب']],
                'details' => 'الملف فيه اللعبة والأجزاء المشتركة: قواعد اللعبة والجاذبية، والرسم والحركة، والحلّال، وأداة بتطلّع مراحل أصعب من مرحلة مرسومة بإيدك، وملف المراحل، والاختبارات، ودليل البناء. كل الرسومات من شغلنا ومرسومة بالكود. اللعبة متجربة على أندرويد بس.',
                'list_title' => 'اللي في اللعبة',
                'faq' => [
                    ['q' => 'اللعبة نفسها بفلوس؟', 'a' => 'لا، كل المراحل مجانية من معرض التطبيقات في تطبيق Musoftwares، ومن غير إعلانات. الحاجة الوحيدة اللي بفلوس هي باقات الحلول الزيادة لو حبيت تشتريها من رصيدك. الصفحة دي لبيع الكود المصدري.'],
                    ['q' => 'أقدر أنشرها باسمي؟', 'a' => 'أيوه، بعد ما تشتري الكود تغيّر الاسم واللوجو والألوان وتنشرها باسمك.'],
                    ['q' => 'محتاج إيه عشان أبنيها؟', 'a' => 'Flutter وبرنامج أندرويد ستوديو على جهازك. دليل البناء جوه الملف خطوة بخطوة.'],
                    ['q' => 'بتشتغل على آيفون؟', 'a' => 'الكود Flutter فممكن يتبني لآيفون، بس احنا جربناها واختبرناها على أندرويد بس.'],
                    ['q' => 'عايز تعديل أو إضافة؟', 'a' => 'أي تعديل أو إضافة بنسعّرها حسب الطلب. كلمنا واتساب.'],
                ],
                'cta_body' => 'العب ببلاش، ولما تعجبك اشتري الكود وابني عليه لعبتك.',
            ],
        ];
    }

    private static function fanarEn(): array
    {
        return [
            'tagline' => 'A puzzle game with gravity and 40 levels: Nour and her lantern open the chests of the cave so the guardian leaves the gate. Free, with no account and no ads.',
            'kicker' => 'A free puzzle game for anyone who likes to think',
            'headline' => 'Open every chest, and the guardian leaves the gate.',
            'subheadline' => '40 levels in a cave under an old lighthouse: walk, jump, carry rocks and build steps with them. Play every level free from the apps gallery, with no account, no ads and no internet.',
            'who' => 'Anyone, young or old, who likes thinking puzzles that are solved calmly, not fast. Also for a developer or a company that wants a ready puzzle game to build its own levels on.',
            'problems_kicker' => 'Phone game problems',
            'problems_title' => 'Why do puzzle games on the phone get tiring?',
            'problems' => [
                ['icon' => 'zap', 'title' => 'An ad every few minutes', 'body' => 'You solve a level and an ad shows up, and sometimes you must watch an ad to go on.'],
                ['icon' => 'lock', 'title' => 'An account and internet to play', 'body' => 'A simple game that wants a sign-in and a working internet, and when the internet drops the game stops.'],
                ['icon' => 'search', 'title' => 'Levels by luck', 'body' => 'Levels nobody is sure can be solved, or that are solved by chance with no thinking.'],
            ],
            'showcase_title' => 'Levels that teach you as you play',
            'showcase' => [
                ['title' => 'First levels teach', 'body' => 'The first 4 levels show each move on the screen: tap to walk, swipe up to jump and break a rock, swipe down to lift it.'],
                ['title' => 'Rocks and tunnels', 'body' => 'Carrying a rock, Nour ducks into low tunnels, and puts the rock down in front of her as a step to climb.'],
                ['title' => 'Locked chests and keys', 'body' => 'Chests with red, blue and gold locks, and the key of each colour inside another chest. You must plan which one opens first.'],
            ],
            'pillars_title' => 'A calm game to play any time',
            'pillars' => [
                ['icon' => 'star', 'title' => 'Stars for few moves', 'body' => 'Each level shows its fewest moves, and solving it close to that gives 3 stars. Levels open one after another.'],
                ['icon' => 'refresh', 'title' => 'Take back a move any time', 'body' => 'A long press anywhere takes back the last move, so there is no losing and no starting over.'],
                ['icon' => 'phone', 'title' => 'Works with no internet', 'body' => 'No account, no sign-in and no ads, and your progress is saved on the phone. The internet and your website account are needed only if you choose to buy more hints.'],
            ],
            'metrics' => [
                ['value' => '40', 'label' => 'Levels, all of them free'],
                ['value' => '120', 'label' => 'Stars to collect in the whole game'],
            ],
            'details' => ['Nour carries a lantern into a cave under an old lighthouse. A great octopus, the guardian of the cave, sits in the gate to the lighthouse stairs and leaves only when every chest is open. Every move is one turn, and after it Nour and the rocks fall down until they rest.'],
            'list' => [
                '40 levels, each one proven to be solvable',
                'Tap any cell and Nour walks there; the path shows while your finger is down',
                'Swipe left or right for one step, up to jump, down to lift or put down a rock',
                'A jump on a rock breaks it, so she goes down through rock piles',
                'Lift a rock and duck under it to get into low tunnels',
                'Put the rock down in front of her as a step to climb',
                'Wooden chests, and chests with red, blue and gold locks and their keys',
                'A long press takes back the last move',
                'One to 3 stars on each level by the number of moves',
                'The first 4 levels teach the moves on the screen',
                'A light vibration with each move, which you can turn off',
                'The level grows to fit the screen, on small and big phones and tablets',
                'The "Show me the answer" button shows the next step or the whole answer step by step, and you earn hints free as you play',
                'Plays fully with no internet, no account and no ads',
            ],
            'faq' => [
                ['q' => 'Are the levels hard?', 'a' => 'They start very easy and get harder bit by bit: the first level is solved in 10 moves, and the last one in 63.'],
                ['q' => 'Do I need an account to play?', 'a' => 'No, the game opens straight to the levels with no sign-in, and works fully with no internet. The internet and your website account are needed only if you choose to buy more hints from your wallet balance.'],
                ['q' => 'What if I get stuck on a level?', 'a' => 'Tap "Show me the answer" to see the next step or the whole answer step by step. You earn these hints free as you play, and if you run out and want more you can buy a pack of hints from your balance on the website.'],
                ['q' => 'Can I add levels in the code?', 'a' => 'Yes. The levels are in a simple text file where each letter is one cell of the cave. The solver tells you whether a level can be solved, and in exactly how many moves.'],
            ],
            'cta_title' => 'Ready to open the first chest?',
            'shared' => [
                'overview' => [
                    ['title' => 'What do you buy here?', 'body' => 'The full source code of the game (Flutter): the game engine with its rules, the solver that finds the shortest win of each level, and the level file itself, with the shared parts and a build guide. Add your own levels and publish it under your name. The game itself is free from the apps gallery in the Musoftwares app.'],
                    ['title' => 'What happens after payment?', 'body' => 'The download link of the code file appears right away. If you need help changing the name or publishing on Google Play, we price it on request.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'Clean, tested code', 'body' => 'Flutter, with the game rules written on their own away from the screen, and automated tests that prove each of the 40 levels is solved in exactly its written number of moves.'],
                ],
                'steps' => ['kicker' => 'Getting started', 'title' => 'From playing to a game under your name', 'items' => [
                    ['title' => 'Try it for free', 'body' => 'Download it free from the apps gallery and play every level.'],
                    ['title' => 'Buy the code', 'body' => 'One payment, and the code file downloads right after.'],
                    ['title' => 'Change the name and add levels', 'body' => 'Name, colours, icon and package name, and the levels are in a simple text file; the build guide explains each step.'],
                    ['title' => 'Build and publish', 'body' => 'Make an APK with your own key or publish it on Google Play under your name.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'Ads, and no account or internet needed to play']],
                'details' => 'The file has the game and the shared parts: the game rules and gravity, the drawing and animation, the solver, a tool that grows harder levels out of one you drew by hand, the level file, the tests and the build guide. All the art is our own, drawn in code. The game is tested on Android only.',
                'list_title' => 'What is in the game',
                'faq' => [
                    ['q' => 'Is the game itself paid?', 'a' => 'No, every level is free from the apps gallery in the Musoftwares app, with no ads. The only paid thing is extra packs of hints, if you choose to buy them from your balance. This page sells the source code.'],
                    ['q' => 'Can I publish it under my name?', 'a' => 'Yes, after buying the code you change the name, logo and colours and publish it under your name.'],
                    ['q' => 'What do I need to build it?', 'a' => 'Flutter and Android Studio on your computer. The build guide in the file goes step by step.'],
                    ['q' => 'Does it work on iPhone?', 'a' => 'The code is Flutter, so it can be built for iPhone, but we have tried and tested it on Android only.'],
                    ['q' => 'Do you want a change or an addition?', 'a' => 'Any change or addition is priced on request. Message us on WhatsApp.'],
                ],
                'cta_body' => 'Play for free, and when you like it buy the code and build your own game on it.',
            ],
        ];
    }
}

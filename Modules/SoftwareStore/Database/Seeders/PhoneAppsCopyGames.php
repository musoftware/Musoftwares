<?php

namespace Modules\SoftwareStore\Database\Seeders;

/**
 * Page text of the phone games (Android_Projects/SYSTEMs). Fanar (فنار) is a side-view puzzle game with gravity and 4 tracks of levels (Easy 30, Medium 40, Hard 40, Genius 12).
 * Dawwar (دوّار) is a chain-reaction machine puzzle on a wooden pegboard with 60 levels and the same hint credits as Fanar.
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
            'tagline' => 'لعبة ألغاز بالجاذبية فيها 4 مستويات، من سهل للأطفال من 3 سنين لحد عبقري: نور بفانوسها بتفتح صناديق الكهف عشان الحارس يسيب البوابة. مجانية، من غير حساب ومن غير إعلانات.',
            'kicker' => 'لعبة ألغاز مجانية لأي حد بيحب يفكّر',
            'headline' => 'افتح كل الصناديق، والحارس يسيب البوابة.',
            'subheadline' => '122 مرحلة في 4 مستويات، سهل ومتوسط وصعب وعبقري، في كهف تحت منارة قديمة: تمشي وتنط وتشيل الصخر وتبني بيه سلالم. العب كل المراحل ببلاش من معرض التطبيقات، من غير حساب ومن غير إعلانات ومن غير نت.',
            'who' => 'أي حد بيحب ألغاز التفكير اللي بتتحل بالهدوء مش بالسرعة: الأطفال من 3 سنين في السهل، ولحد الكبار اللي عايزين تحدي في العبقري. وكمان للمبرمج أو الشركة اللي عايزة لعبة ألغاز جاهزة تبني عليها مراحلها.',
            'problems_kicker' => 'مشاكل ألعاب الموبايل',
            'problems_title' => 'ليه ألعاب الألغاز على الموبايل بتزهّق؟',
            'problems' => [
                ['icon' => 'zap', 'title' => 'إعلان كل شوية', 'body' => 'تحل مرحلة فيطلعلك إعلان، وساعات لازم تتفرج على إعلان عشان تكمّل.'],
                ['icon' => 'lock', 'title' => 'حساب ونت عشان تلعب', 'body' => 'لعبة بسيطة وعايزة تسجيل دخول ونت شغال، ولو النت قطع اللعب يقف.'],
                ['icon' => 'search', 'title' => 'مراحل بالحظ', 'body' => 'مراحل محدش متأكد إنها بتتحل، أو بتتحل بالصدفة من غير تفكير.'],
            ],
            'showcase_title' => 'مراحل بتعلّمك وانت بتلعب',
            'showcase' => [
                ['title' => 'مستوى لكل سن', 'body' => 'أول شاشة فيها 4 مستويات، كل واحد بيبدأ من المرحلة 1: سهل من 3 لـ 7 سنين، ومتوسط من 8 لـ 11، وصعب من 12 سنة وأكبر، وعبقري للي عايز يتحدى نفسه. ومراحل السهل بتعلّم كل حاجة لوحدها بجملة قصيرة الأهل يقروها للطفل.'],
                ['title' => 'صخر وأنفاق', 'body' => 'نور وهي شايلة صخرة بتوطّي وتدخل الأنفاق الواطية، وتحط الصخرة قدامها سلمة تطلع عليها.'],
                ['title' => 'صناديق بقفل ومفاتيح', 'body' => 'صناديق بقفل أحمر وأزرق ودهبي، ومفتاح كل لون جوه صندوق تاني. لازم ترتّب مين يتفتح الأول.'],
            ],
            'pillars_title' => 'لعبة هادية تتلعب في أي وقت',
            'pillars' => [
                ['icon' => 'star', 'title' => 'نجوم على قلة الحركات', 'body' => 'كل مرحلة ليها أقل عدد حركات مكتوب قدامك، ولو حليتها قريب منه تاخد 3 نجوم. المستويات الأربعة مفتوحة من الأول، ومراحل كل مستوى بتتفتح ورا بعض.'],
                ['icon' => 'refresh', 'title' => 'ارجع خطوة في أي وقت', 'body' => 'ضغطة طويلة في أي مكان بترجّع آخر حركة، فمفيش خسارة ومفيش إعادة من الأول.'],
                ['icon' => 'phone', 'title' => 'شغالة من غير نت', 'body' => 'مفيش حساب ولا تسجيل دخول ولا إعلانات، والتقدم بيتحفظ على الموبايل. النت وحساب الموقع بيلزموا بس لو اخترت تشتري حلول زيادة.'],
            ],
            'metrics' => [
                ['value' => '122', 'label' => 'مرحلة في 4 مستويات، كلها مجانية'],
                ['value' => '366', 'label' => 'نجمة تجمعها في اللعبة كلها'],
            ],
            'details' => ['نور معاها فانوس وبتدخل كهف تحت منارة قديمة. على بوابة سلالم المنارة قاعد أخطبوط كبير، حارس الكهف، ومش بيمشي غير لما كل الصناديق تتفتح. كل حركة دور، وبعدها نور والصخر بيقعوا لتحت لحد ما يستقروا.'],
            'list' => [
                '4 مستويات: سهل (30 مرحلة، من 3 لـ 7 سنين)، ومتوسط (40، من 8 لـ 11)، وصعب (40، من 12 سنة وأكبر)، وعبقري (12)',
                'كل مرحلة في كل مستوى متثبت إنها بتتحل',
                'المس أي خانة ونور تمشي لها، والطريق بيبان وانت ضاغط',
                'اسحب يمين أو شمال خطوة، ولفوق نطة، ولتحت تشيل الصخرة أو تحطها',
                'النطة فوق صخرة بتكسرها، فتنزل في كوم الصخر',
                'تشيل الصخرة وتوطّي تحتها، وتدخل الأنفاق الواطية',
                'تحط الصخرة قدامها سلمة تطلع عليها',
                'صناديق خشب، وصناديق بقفل أحمر وأزرق ودهبي ومفاتيحها',
                'ضغطة طويلة ترجّع آخر حركة',
                'من نجمة لـ 3 نجوم في كل مرحلة حسب عدد الحركات',
                'مراحل السهل بتعلّم كل حاجة لوحدها بجملة قصيرة، وإيد بتتحرك على الشاشة بتوري الحركة',
                'زرار "شارك" بيبعت لصحابك انت في أنهي مستوى ومرحلة، بصورة',
                'اهتزاز خفيف مع الحركة، وتقدر تقفله',
                'المرحلة بتكبر على قد الشاشة، في الموبايل الصغير والكبير والتابلت',
                'زرار "قولي الحل" بيوريك الخطوة الجاية أو الحل كله خطوة بخطوة، والحلول بتكسبها ببلاش وانت بتلعب',
                'شغالة كلها من غير نت، ومن غير حساب ولا إعلانات',
            ],
            'faq' => [
                ['q' => 'المراحل صعبة؟', 'a' => 'على حسب المستوى اللي تختاره: مراحل السهل بتتحل من 3 لـ 16 حركة ومعمولة للأطفال، والصعب والعبقري محتاجين تفكير طويل، وأطول مرحلة في العبقري بتتحل في 162 حركة.'],
                ['q' => 'محتاج حساب عشان ألعب؟', 'a' => 'لا، اللعبة بتفتح على المراحل على طول من غير تسجيل دخول، وبتشتغل كلها من غير نت. النت وحساب الموقع بيلزموا بس لو اخترت تشتري حلول زيادة من رصيد محفظتك.'],
                ['q' => 'لو اتزنقت في مرحلة؟', 'a' => 'دوس "قولي الحل" يوريك الخطوة الجاية أو الحل كله خطوة بخطوة. الحلول دي بتكسبها ببلاش وانت بتلعب، ولو خلصت وعايز تاني تقدر تشتري باقة حلول من رصيدك على الموقع.'],
                ['q' => 'أقدر أضيف مراحل في الكود؟', 'a' => 'أيوه. كل مستوى في ملف نصي بسيط، كل حرف فيه خانة في الكهف. والحلّال بيقولك المرحلة بتتحل ولا لأ، وفي كام حركة بالظبط.'],
            ],
            'cta_title' => 'جاهز تفتح أول صندوق؟',
            'shared' => [
                'overview' => [
                    ['title' => 'إيه اللي بتشتريه هنا؟', 'body' => 'الكود المصدري الكامل للعبة (Flutter): محرك اللعبة بقواعدها، والحلّال اللي بيلاقي أقل حل لكل مرحلة، وملف المراحل نفسه، مع الأجزاء المشتركة ودليل البناء. تضيف مراحلك وتنشرها باسمك. اللعبة نفسها مجانية من معرض التطبيقات في تطبيق Musoftwares.'],
                    ['title' => 'بعد الدفع إيه اللي بيحصل؟', 'body' => 'بيظهرلك رابط تنزيل ملف الكود على طول. ولو محتاج مساعدة في تغيير الاسم أو النشر على جوجل بلاي، بنسعّرها حسب الطلب.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'كود نضيف ومختبر', 'body' => 'Flutter، وقواعد اللعبة مكتوبة لوحدها بعيد عن الشاشة، واختبارات آلية بتثبت إن كل مرحلة في المستويات الأربعة بتتحل في عدد الحركات المكتوب بالظبط.'],
                ],
                'steps' => ['kicker' => 'خطوات البداية', 'title' => 'من اللعب للعبة باسمك', 'items' => [
                    ['title' => 'جرّبها ببلاش', 'body' => 'نزّلها مجاناً من معرض التطبيقات والعب كل المراحل.'],
                    ['title' => 'اشتري الكود', 'body' => 'دفعة واحدة، وملف الكود بينزل بعد الدفع على طول.'],
                    ['title' => 'غيّر الاسم وضيف مراحل', 'body' => 'الاسم والألوان والأيقونة واسم الباكدج، والمراحل في ملف نصي بسيط، ودليل البناء بيشرح كل خطوة.'],
                    ['title' => 'ابنيها وانشرها', 'body' => 'اعمل APK بمفتاحك أو انشرها على جوجل بلاي باسمك.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'إعلانات، ومن غير حساب ولا نت عشان تلعب']],
                'details' => 'الملف فيه اللعبة والأجزاء المشتركة: قواعد اللعبة والجاذبية، والرسم والحركة، والحلّال، وأداة بتطلّع مراحل أصعب من مرحلة مرسومة بإيدك، وملف مراحل لكل مستوى، والاختبارات، ودليل البناء. كل الرسومات من شغلنا ومرسومة بالكود. اللعبة متجربة على أندرويد بس.',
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
            'tagline' => 'A puzzle game with gravity and 4 tracks, from Easy for children aged 3 up to Genius: Nour and her lantern open the chests of the cave so the guardian leaves the gate. Free, with no account and no ads.',
            'kicker' => 'A free puzzle game for anyone who likes to think',
            'headline' => 'Open every chest, and the guardian leaves the gate.',
            'subheadline' => '122 levels in 4 tracks, Easy, Medium, Hard and Genius, in a cave under an old lighthouse: walk, jump, carry rocks and build steps with them. Play every level free from the apps gallery, with no account, no ads and no internet.',
            'who' => 'Anyone who likes thinking puzzles that are solved calmly, not fast: children from 3 years old on the Easy track, up to adults who want a challenge on Genius. Also for a developer or a company that wants a ready puzzle game to build its own levels on.',
            'problems_kicker' => 'Phone game problems',
            'problems_title' => 'Why do puzzle games on the phone get tiring?',
            'problems' => [
                ['icon' => 'zap', 'title' => 'An ad every few minutes', 'body' => 'You solve a level and an ad shows up, and sometimes you must watch an ad to go on.'],
                ['icon' => 'lock', 'title' => 'An account and internet to play', 'body' => 'A simple game that wants a sign-in and a working internet, and when the internet drops the game stops.'],
                ['icon' => 'search', 'title' => 'Levels by luck', 'body' => 'Levels nobody is sure can be solved, or that are solved by chance with no thinking.'],
            ],
            'showcase_title' => 'Levels that teach you as you play',
            'showcase' => [
                ['title' => 'A track for every age', 'body' => 'The first screen has 4 tracks, each starting at level 1: Easy for ages 3 to 7, Medium for 8 to 11, Hard for 12 and up, and Genius for anyone who wants a challenge. The Easy levels teach one thing at a time with a short line a parent can read to the child.'],
                ['title' => 'Rocks and tunnels', 'body' => 'Carrying a rock, Nour ducks into low tunnels, and puts the rock down in front of her as a step to climb.'],
                ['title' => 'Locked chests and keys', 'body' => 'Chests with red, blue and gold locks, and the key of each colour inside another chest. You must plan which one opens first.'],
            ],
            'pillars_title' => 'A calm game to play any time',
            'pillars' => [
                ['icon' => 'star', 'title' => 'Stars for few moves', 'body' => 'Each level shows its fewest moves, and solving it close to that gives 3 stars. All four tracks are open from the start, and the levels of each track open one after another.'],
                ['icon' => 'refresh', 'title' => 'Take back a move any time', 'body' => 'A long press anywhere takes back the last move, so there is no losing and no starting over.'],
                ['icon' => 'phone', 'title' => 'Works with no internet', 'body' => 'No account, no sign-in and no ads, and your progress is saved on the phone. The internet and your website account are needed only if you choose to buy more hints.'],
            ],
            'metrics' => [
                ['value' => '122', 'label' => 'Levels in 4 tracks, all of them free'],
                ['value' => '366', 'label' => 'Stars to collect in the whole game'],
            ],
            'details' => ['Nour carries a lantern into a cave under an old lighthouse. A great octopus, the guardian of the cave, sits in the gate to the lighthouse stairs and leaves only when every chest is open. Every move is one turn, and after it Nour and the rocks fall down until they rest.'],
            'list' => [
                '4 tracks: Easy (30 levels, ages 3 to 7), Medium (40, ages 8 to 11), Hard (40, ages 12 and up) and Genius (12)',
                'Every level of every track is proven to be solvable',
                'Tap any cell and Nour walks there; the path shows while your finger is down',
                'Swipe left or right for one step, up to jump, down to lift or put down a rock',
                'A jump on a rock breaks it, so she goes down through rock piles',
                'Lift a rock and duck under it to get into low tunnels',
                'Put the rock down in front of her as a step to climb',
                'Wooden chests, and chests with red, blue and gold locks and their keys',
                'A long press takes back the last move',
                'One to 3 stars on each level by the number of moves',
                'The Easy levels teach one thing at a time with a short line, and a moving hand shows the gesture',
                'A "Share" button tells your friends which track and level you are on, with a picture',
                'A light vibration with each move, which you can turn off',
                'The level grows to fit the screen, on small and big phones and tablets',
                'The "Show me the answer" button shows the next step or the whole answer step by step, and you earn hints free as you play',
                'Plays fully with no internet, no account and no ads',
            ],
            'faq' => [
                ['q' => 'Are the levels hard?', 'a' => 'It depends on the track you choose: Easy levels are solved in 3 to 16 moves and are made for children, while Hard and Genius need long thinking; the longest Genius level takes 162 moves.'],
                ['q' => 'Do I need an account to play?', 'a' => 'No, the game opens straight to the levels with no sign-in, and works fully with no internet. The internet and your website account are needed only if you choose to buy more hints from your wallet balance.'],
                ['q' => 'What if I get stuck on a level?', 'a' => 'Tap "Show me the answer" to see the next step or the whole answer step by step. You earn these hints free as you play, and if you run out and want more you can buy a pack of hints from your balance on the website.'],
                ['q' => 'Can I add levels in the code?', 'a' => 'Yes. Each track is a simple text file where each letter is one cell of the cave. The solver tells you whether a level can be solved, and in exactly how many moves.'],
            ],
            'cta_title' => 'Ready to open the first chest?',
            'shared' => [
                'overview' => [
                    ['title' => 'What do you buy here?', 'body' => 'The full source code of the game (Flutter): the game engine with its rules, the solver that finds the shortest win of each level, and the level file itself, with the shared parts and a build guide. Add your own levels and publish it under your name. The game itself is free from the apps gallery in the Musoftwares app.'],
                    ['title' => 'What happens after payment?', 'body' => 'The download link of the code file appears right away. If you need help changing the name or publishing on Google Play, we price it on request.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'Clean, tested code', 'body' => 'Flutter, with the game rules written on their own away from the screen, and automated tests that prove every level of the four tracks is solved in exactly its written number of moves.'],
                ],
                'steps' => ['kicker' => 'Getting started', 'title' => 'From playing to a game under your name', 'items' => [
                    ['title' => 'Try it for free', 'body' => 'Download it free from the apps gallery and play every level.'],
                    ['title' => 'Buy the code', 'body' => 'One payment, and the code file downloads right after.'],
                    ['title' => 'Change the name and add levels', 'body' => 'Name, colours, icon and package name, and the levels are in a simple text file; the build guide explains each step.'],
                    ['title' => 'Build and publish', 'body' => 'Make an APK with your own key or publish it on Google Play under your name.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'Ads, and no account or internet needed to play']],
                'details' => 'The file has the game and the shared parts: the game rules and gravity, the drawing and animation, the solver, a tool that grows harder levels out of one you drew by hand, a level file for each track, the tests and the build guide. All the art is our own, drawn in code. The game is tested on Android only.',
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

    public static function dawwar(): array
    {
        return [
            'slug' => 'dawwar-app',
            'name_ar' => 'دوّار: لعبة ألغاز المكنة اللي بتشتغل ورا بعض',
            'name_en' => 'Dawwar: Chain-Reaction Machine Puzzle Game',
            'colors' => ['accent' => '#8a4b1f', 'ink' => '#2a1c13'],
            'ar' => self::dawwarAr(),
            'en' => self::dawwarEn(),
        ];
    }

    private static function dawwarAr(): array
    {
        return [
            'tagline' => 'لعبة ألغاز فيها 60 مرحلة: تركّب مكنة على لوح خشب، تروس وسيور وكور ومية وكهربا، وتدوس شغّل وتتفرج عليها بتشتغل ورا بعض. مجانية، من غير حساب ومن غير إعلانات.',
            'kicker' => 'لعبة ألغاز مجانية لأي حد بيحب يفكّر ويركّب',
            'headline' => 'ركّب المكنة، ودوس شغّل.',
            'subheadline' => '60 مرحلة بتبدأ بترس واحد وبتوصل لمكن طويلة بتشتغل ورا بعض من 5 لـ 8 قطع. العب كل المراحل ببلاش من معرض التطبيقات، من غير حساب ومن غير إعلانات ومن غير نت.',
            'who' => 'أي حد بيحب ألغاز التفكير والتركيب، صغير أو كبير، وبيحب يشوف الحاجة بتتحرك قدامه. وكمان للمبرمج أو الشركة اللي عايزة لعبة ألغاز جاهزة تبني عليها مراحلها.',
            'problems_kicker' => 'مشاكل ألعاب الموبايل',
            'problems_title' => 'ليه ألعاب الألغاز على الموبايل بتزهّق؟',
            'problems' => [
                ['icon' => 'zap', 'title' => 'إعلان كل شوية', 'body' => 'تحل مرحلة فيطلعلك إعلان، وساعات لازم تتفرج على إعلان عشان تكمّل.'],
                ['icon' => 'lock', 'title' => 'حساب ونت عشان تلعب', 'body' => 'لعبة بسيطة وعايزة تسجيل دخول ونت شغال، ولو النت قطع اللعب يقف.'],
                ['icon' => 'search', 'title' => 'حركة مش مفهومة', 'body' => 'الكورة بتعمل حاجة مختلفة كل مرة، فمتعرفش غلطت فين ولا الحل كان ممكن ولا لأ.'],
            ],
            'showcase_title' => 'من ترس واحد لمكنة طويلة',
            'showcase' => [
                ['title' => 'تروس بتلف', 'body' => 'أول المراحل بتعلّمك تحط ترس بين الموتور والفانوس، وبعدها سيور بتربط البكر في خط مستقيم، وسير متعاكس بيعكس اللف، وترس دوبل بيسرّع أو يبطّأ.'],
                ['title' => 'كورة ودومينو ونطاطة', 'body' => 'الكورة بتنزل على الزحليقة وتجري على اللوح والمشّاية، وتنط من النطاطة، وتقلب المرجيحة، وتوقّع الدومينو، وتشد الحبل فتفتح البوابة.'],
                ['title' => 'مية وكهربا', 'body' => 'حنفية ومواسير بتملا الجردل وتلف الساقية، وبطارية وسلك وزرار ولمبة وموتور كهربا. وفي آخر 10 مراحل كل ده بيشتغل ورا بعض في مكنة واحدة.'],
            ],
            'pillars_title' => 'لعبة هادية تتلعب في أي وقت',
            'pillars' => [
                ['icon' => 'star', 'title' => 'نجوم على قلة القطع', 'body' => 'كل مرحلة ليها أقل عدد قطع مكتوب قدامك. لو حليتها بيه تاخد 3 نجوم، وبقطعة زيادة نجمتين. المراحل بتتفتح ورا بعض.'],
                ['icon' => 'refresh', 'title' => 'رجوع خطوة وابدأ من الأول', 'body' => 'زرار "رجوع خطوة" بيرجّع آخر حاجة عملتها، و"ابدأ من الأول" بيفضّي اللوح وتقدر ترجّعه هو كمان. ولو اتزنقت، "قولي الحل" بيوريك القطعة الجاية أو بيحط الحل كله خطوة خطوة.'],
                ['icon' => 'phone', 'title' => 'شغالة من غير نت', 'body' => 'مفيش حساب ولا تسجيل دخول ولا إعلانات، والتقدم بيتحفظ على الموبايل. النت بيلزم بس لو حبيت تشتري حلول زيادة من رصيد محفظتك على الموقع.'],
            ],
            'metrics' => [
                ['value' => '60', 'label' => 'مرحلة، كلها مجانية'],
                ['value' => '180', 'label' => 'نجمة تجمعها في اللعبة كلها'],
            ],
            'details' => ['كل مرحلة فيها مكنة على لوح خشب، فيها قطع متثبتة زي الموتور والكورة والحنفية والبطارية، وهدف أو أكتر: فانوس يلف، أو جرس يرن، أو سبت يتملي، أو قفص يتفتح، أو بلونة تفرقع، أو لمبة تنور، أو جردل يتملي. تاخد قطع من الدرج تحت وتحطها على اللوح، وتدوس شغّل. المكنة بتتحرك خطوة خطوة وبتعمل نفس الحاجة كل مرة، فلو محلتش تعرف بالظبط فين اللي وقف.'],
            'list' => [
                '60 مرحلة في 13 مجموعة، وكل مرحلة متثبت إنها بتتحل بأقل عدد قطع مكتوب',
                'تروس صغيرة وكبيرة، وترس دوبل بيغيّر السرعة',
                'سيور بتربط البكر، وسير متعاكس بيعكس اتجاه اللف',
                'كور، وزحاليق، وألواح، ومشّاية',
                'نطاطة، ومرجيحة، ودومينو',
                'حبل وكفة بيرفعوا بوابة أو قفص',
                'مروحة بتزق البلونة، ودبوس بيفرقعها',
                'بطارية وسلك وزرار ولمبة وموتور كهربا',
                'حنفية ومواسير وساقية وجردل',
                'اسحب القطعة من الدرج للوح، أو المسها والمس الخانة، والخانة اللي تنفع بتنور أخضر',
                '"رجوع خطوة" و"ابدأ من الأول"',
                'زرار "قولي الحل" بيوريك الخطوة الجاية أو الحل كله خطوة خطوة، والحلول بتكسبها ببلاش وانت بتلعب',
                'من نجمة لـ 3 نجوم في كل مرحلة حسب عدد القطع',
                'اهتزاز خفيف وحركة هادية تقدر تقفلها من الإعدادات',
                'اللوح بيكبر على قد الشاشة، في الموبايل الصغير والكبير والتابلت',
                'زرار "شارك" بيبعت لصحابك انت في أنهي مرحلة، بصورة',
                'شغالة كلها من غير نت، ومن غير حساب ولا إعلانات',
            ],
            'faq' => [
                ['q' => 'المراحل صعبة؟', 'a' => 'بتبدأ سهلة جداً: أول مرحلة ترس واحد بين الموتور والفانوس. وآخر 10 مراحل مكن طويلة محتاجة من 5 لـ 8 قطع من أنواع كتير.'],
                ['q' => 'محتاج حساب عشان ألعب؟', 'a' => 'لا، اللعبة بتفتح على المراحل على طول من غير تسجيل دخول، وبتشتغل كلها من غير نت. النت وحساب الموقع بيلزموا بس لو اخترت تشتري حلول زيادة من رصيد محفظتك.'],
                ['q' => 'لو اتزنقت في مرحلة؟', 'a' => 'دوس "قولي الحل": الخطوة الجاية بحل واحد، أو الحل كله بيتحط على اللوح قطعة قطعة بـ 3 حلول. بتبدأ بـ 5 حلول ببلاش، وبتاخد حل كل يوم وحل مع أول 3 نجوم في كل مرحلة، ولو خلصوا تقدر تشتري باقة من رصيدك على الموقع.'],
                ['q' => 'أقدر أضيف مراحل في الكود؟', 'a' => 'أيوه. المراحل في ملف نصي بسيط، كل حرف فيه خانة على اللوح، ومعاها القطع اللي في الدرج وحل واحد. والحلّال بيقولك المرحلة بتتحل ولا لأ، وأقل عدد قطع ليها.'],
            ],
            'cta_title' => 'جاهز تركّب أول مكنة؟',
            'shared' => [
                'overview' => [
                    ['title' => 'إيه اللي بتشتريه هنا؟', 'body' => 'الكود المصدري الكامل للعبة (Flutter): محرك اللعبة اللي بيمشّي المكنة خطوة خطوة وبيطلع نفس النتيجة كل مرة، والحلّال اللي بيثبت إن كل مرحلة بتتحل وأقل عدد قطع ليها، وملف المراحل نفسه، مع الأجزاء المشتركة ودليل البناء. تضيف مراحلك وتنشرها باسمك. اللعبة نفسها مجانية من معرض التطبيقات في تطبيق Musoftwares.'],
                    ['title' => 'بعد الدفع إيه اللي بيحصل؟', 'body' => 'بيظهرلك رابط تنزيل ملف الكود على طول. ولو محتاج مساعدة في تغيير الاسم أو النشر على جوجل بلاي، بنسعّرها حسب الطلب.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'كود نضيف ومختبر', 'body' => 'Flutter، وقواعد كل قطعة مكتوبة لوحدها بعيد عن الشاشة، واختبارات آلية بتثبت إن كل مرحلة من الـ 60 بتتحل بالحل المكتوب، ومفيش ترتيب بقطع أقل بيحلها.'],
                ],
                'steps' => ['kicker' => 'خطوات البداية', 'title' => 'من اللعب للعبة باسمك', 'items' => [
                    ['title' => 'جرّبها ببلاش', 'body' => 'نزّلها مجاناً من معرض التطبيقات والعب كل المراحل.'],
                    ['title' => 'اشتري الكود', 'body' => 'دفعة واحدة، وملف الكود بينزل بعد الدفع على طول.'],
                    ['title' => 'غيّر الاسم وضيف مراحل', 'body' => 'الاسم والألوان والأيقونة واسم الباكدج، والمراحل في ملف نصي بسيط، ودليل البناء بيشرح كل خطوة.'],
                    ['title' => 'ابنيها وانشرها', 'body' => 'اعمل APK بمفتاحك أو انشرها على جوجل بلاي باسمك.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'إعلانات، ومن غير حساب ولا نت عشان تلعب']],
                'details' => 'الملف فيه اللعبة والأجزاء المشتركة: قواعد القطع (تروس وسيور، وكور، وكهربا، ومية)، والمحرك اللي بيمشّي المكنة خطوة خطوة، ورسم كل قطعة وحركتها، والحلّال، وأداة بتطبع أقل عدد قطع لكل مرحلة، وأداة بتكتب تشغيل المكنة خطوة خطوة كنص، وملف المراحل، والاختبارات، ودليل البناء. كل الرسومات من شغلنا ومرسومة بالكود. اللعبة متجربة على أندرويد بس.',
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

    private static function dawwarEn(): array
    {
        return [
            'tagline' => 'A puzzle game with 60 levels: build a machine on a wooden pegboard, with gears, belts, balls, water and electricity, press Run and watch it work one part after another. Free, with no account and no ads.',
            'kicker' => 'A free puzzle game for anyone who likes to think and build',
            'headline' => 'Build the machine, then press Run.',
            'subheadline' => '60 levels that start with one gear and end with long chain reactions of 5 to 8 parts. Play every level free from the apps gallery, with no account, no ads and no internet.',
            'who' => 'Anyone, young or old, who likes thinking and building puzzles and likes to see things move. Also for a developer or a company that wants a ready puzzle game to build its own levels on.',
            'problems_kicker' => 'Phone game problems',
            'problems_title' => 'Why do puzzle games on the phone get tiring?',
            'problems' => [
                ['icon' => 'zap', 'title' => 'An ad every few minutes', 'body' => 'You solve a level and an ad shows up, and sometimes you must watch an ad to go on.'],
                ['icon' => 'lock', 'title' => 'An account and internet to play', 'body' => 'A simple game that wants a sign-in and a working internet, and when the internet drops the game stops.'],
                ['icon' => 'search', 'title' => 'Motion you cannot follow', 'body' => 'The ball does something different each time, so you never know where you went wrong or whether the level could be solved at all.'],
            ],
            'showcase_title' => 'From one gear to a long machine',
            'showcase' => [
                ['title' => 'Turning gears', 'body' => 'The first levels teach you to put a gear between the motor and the lamp, then belts, a crossed belt that turns the other way, and a double gear that makes things faster or slower.'],
                ['title' => 'Balls, dominoes and springs', 'body' => 'The ball rolls down ramps, along planks and on a moving conveyor, bounces off a spring, flips a seesaw, knocks over dominoes, and pulls a rope that lifts a gate.'],
                ['title' => 'Water and electricity', 'body' => 'A tap and pipes fill a bucket and turn a water wheel, and a battery, wires, a button, a bulb and an electric motor. In the last 10 levels all of it works one after another in one machine.'],
            ],
            'pillars_title' => 'A calm game to play any time',
            'pillars' => [
                ['icon' => 'star', 'title' => 'Stars for few parts', 'body' => 'Each level shows its fewest parts. Solve it with that many for 3 stars, or one part more for 2 stars. Levels open one after another.'],
                ['icon' => 'refresh', 'title' => 'Undo and start over', 'body' => 'The undo button takes back your last step, and "start over" clears the board, which you can also take back. If you get stuck, "Show me the answer" shows the next part or puts the whole answer down step by step.'],
                ['icon' => 'phone', 'title' => 'Works with no internet', 'body' => 'No account, no sign-in and no ads, and your progress is saved on the phone. The internet is needed only if you choose to buy more hints from your wallet balance on the website.'],
            ],
            'metrics' => [
                ['value' => '60', 'label' => 'Levels, all of them free'],
                ['value' => '180', 'label' => 'Stars to collect in the whole game'],
            ],
            'details' => ['Each level is a machine on a wooden pegboard, with some parts fixed in place, like a motor, a ball, a tap or a battery, and one or more goals: a lamp to turn, a bell to ring, a basket to fill, a cage to open, a balloon to pop, a bulb to light or a bucket to fill. You take parts from the tray below, put them on the board and press Run. The machine moves one step at a time and does the same thing every time, so when it fails you can see exactly where it stopped.'],
            'list' => [
                '60 levels in 13 groups, each one proven to be solved with its written fewest parts',
                'Small and large gears, and a double gear that changes the speed',
                'Belts, and a crossed belt that turns the other way',
                'Balls, ramps, planks and a moving conveyor',
                'A spring, a seesaw and dominoes',
                'A rope and a pan that lift a gate or a cage',
                'A fan that blows a balloon, and a pin that pops it',
                'A battery, wires, a button, a bulb and an electric motor',
                'A tap, pipes, a water wheel and a bucket',
                'Drag a part from the tray to the board, or tap it and tap a cell; a green outline shows where it fits',
                'Undo and start over',
                'The "Show me the answer" button shows the next step or the whole answer step by step, and you earn hints free as you play',
                'One to 3 stars on each level by the number of parts',
                'A light vibration and calm motion that you can turn off in settings',
                'The board grows to fit the screen, on small and big phones and tablets',
                'A "Share" button tells your friends which level you are on, with a picture',
                'Plays fully with no internet, no account and no ads',
            ],
            'faq' => [
                ['q' => 'Are the levels hard?', 'a' => 'They start very easy: the first level is one gear between the motor and the lamp. The last 10 levels are long machines that need 5 to 8 parts of many kinds.'],
                ['q' => 'Do I need an account to play?', 'a' => 'No, the game opens straight to the levels with no sign-in, works fully with no internet. The internet and your website account are needed only if you choose to buy more hints from your wallet balance.'],
                ['q' => 'What if I get stuck on a level?', 'a' => 'Tap "Show me the answer": the next step costs one hint, or the whole answer is put on the board part by part for 3 hints. You start with 5 free hints, get one each day and one for your first 3 stars on each level, and if you run out you can buy a pack from your balance on the website.'],
                ['q' => 'Can I add levels in the code?', 'a' => 'Yes. The levels are in a simple text file where each letter is one cell of the board, with the parts in the tray and one answer. The solver tells you whether a level can be solved, and its fewest parts.'],
            ],
            'cta_title' => 'Ready to build the first machine?',
            'shared' => [
                'overview' => [
                    ['title' => 'What do you buy here?', 'body' => 'The full source code of the game (Flutter): the game engine that runs the machine one step at a time and gives the same result every time, the solver that proves each level can be solved and finds its fewest parts, and the level file itself, with the shared parts and a build guide. Add your own levels and publish it under your name. The game itself is free from the apps gallery in the Musoftwares app.'],
                    ['title' => 'What happens after payment?', 'body' => 'The download link of the code file appears right away. If you need help changing the name or publishing on Google Play, we price it on request.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'Clean, tested code', 'body' => 'Flutter, with the rules of each part written on their own away from the screen, and automated tests that prove each of the 60 levels is won by its written answer and that no layout with fewer parts wins.'],
                ],
                'steps' => ['kicker' => 'Getting started', 'title' => 'From playing to a game under your name', 'items' => [
                    ['title' => 'Try it for free', 'body' => 'Download it free from the apps gallery and play every level.'],
                    ['title' => 'Buy the code', 'body' => 'One payment, and the code file downloads right after.'],
                    ['title' => 'Change the name and add levels', 'body' => 'Name, colours, icon and package name, and the levels are in a simple text file; the build guide explains each step.'],
                    ['title' => 'Build and publish', 'body' => 'Make an APK with your own key or publish it on Google Play under your name.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'Ads, and no account or internet needed to play']],
                'details' => 'The file has the game and the shared parts: the rules of the parts (gears and belts, balls, electricity and water), the engine that runs the machine one step at a time, the drawing and motion of every part, the solver, a tool that prints the fewest parts of each level, a tool that prints a run step by step as text, the level file, the tests and the build guide. All the art is our own, drawn in code. The game is tested on Android only.',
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

    public static function makhzan(): array
    {
        return [
            'slug' => 'makhzan-app',
            'name_ar' => 'مخزن: لعبة ألغاز أمين المخزن',
            'name_en' => 'Makhzan: Warehouse Keeper Puzzle Game',
            'colors' => ['accent' => '#d97724', 'ink' => '#261400'],
            'ar' => self::makhzanAr(),
            'en' => self::makhzanEn(),
        ];
    }

    private static function makhzanAr(): array
    {
        return [
            'tagline' => 'لعبة ألغاز أمين المخزن (Sokoban+) فيها 62 مرحلة في 4 مستويات: رتّب الصناديق الخشب والملوّنة في أماكنها مع عم حسن، بأرضيات زيت وبوابات وزراير. مجانية، من غير حساب ومن غير إعلانات.',
            'kicker' => 'لعبة ألغاز أمين المخزن مجانية ومن غير نت',
            'headline' => 'رتّب كل الصناديق في أماكنها، من غير ما تقفل على نفسك.',
            'subheadline' => '62 مرحلة متثبت حلها في 4 مستويات: سهل ومتوسط وصعب وعبقري. ازقّ الصناديق الخشب والملوّنة، وافتح بوابات المخزن بالزراير الأرضية، واحسب زحلقة أرضيات الزيت. العب كل المراحل ببلاش من معرض التطبيقات، من غير حساب ومن غير إعلانات.',
            'who' => 'أي حد بيحب ألغاز التفكير والترتيب اللي بتتعمل بالهدوء من غير ضغط وقت: الأطفال من 5 سنين في السهل، ولحد الكبار ومحبي ألغاز المخازن في الصعب والعبقري. وكمان للمبرمج أو الشركة اللي عايزة لعبة Sokoban جاهزة تبني عليها مراحلها.',
            'problems_kicker' => 'مشاكل ألعاب الموبايل',
            'problems_title' => 'ليه ألعاب الألغاز على الموبايل بتزهّق؟',
            'problems' => [
                ['icon' => 'zap', 'title' => 'إعلان بعد كل مرحلة', 'body' => 'تحل لغز فيطلعلك إعلان يقطع تركيزك، أو يطلب منك تتفرج على فيديو عشان ترجع خطوة.'],
                ['icon' => 'lock', 'title' => 'نت وحساب عشان تلعب', 'body' => 'لعبة ألغاز بسيطة وعايزة تسجيل دخول وإنترنت شغال طول الوقت.'],
                ['icon' => 'search', 'title' => 'مراحل مملة أو مقفولة', 'body' => 'مراحل متكررة من غير أفكار جديدة، أو مراحل تقفل منك ومحدش يقولك امتى غلطت.'],
            ],
            'showcase_title' => 'آليات جديدة في كل مستوى',
            'showcase' => [
                ['title' => '4 مستويات مفتوحة من الأول', 'body' => 'سهل (20 مرحلة كلاسيك)، متوسط (15 مرحلة بالصناديق الملوّنة والبوابات)، صعب (15 مرحلة بأرضيات الزيت)، وعبقري (12 لغز بيجمعوا كل الآليات).'],
                ['title' => 'صناديق ملوّنة وبوابات وزراير', 'body' => 'الصندوق الأحمر على العلامة الحمرا والأزرق على الزرقا، والزرار الأرضي بيفتح بوابة المخزن طول ما عليه صندوق.'],
                ['title' => 'أرضية زيت وكشف الزوايا المقفولة', 'body' => 'الصندوق بيتزحلق على أرضية الزيت لآخرها، ولو صندوق اتقفل في زاوية اللعبة بتنبّهك وترجّعك ببلاش.'],
            ],
            'pillars_title' => 'لعبة هادية تتلعب في أي وقت',
            'pillars' => [
                ['icon' => 'star', 'title' => 'نجوم على قلة الحركات', 'body' => 'كل مرحلة مكتوب قدامها أقل عدد حركات متثبت بالحلّال، وكل ما تقرب منه تاخد 3 نجوم وتكسب رصيد حلول ببلاش.'],
                ['icon' => 'refresh', 'title' => 'تراجع سريع وإعادة آمنة', 'body' => 'ضغطة طويلة في أي مكان بترجّع خطوة، وحتى زرار الإعادة تقدر تتراجع عنه بضغطة واحدة.'],
                ['icon' => 'phone', 'title' => 'شغالة من غير نت', 'body' => 'مفيش حساب ولا تسجيل دخول ولا إعلانات، والتقدم بيتحفظ على الموبايل. النت وحساب الموقع بيلزموا بس لو اخترت تشتري حلول زيادة.'],
            ],
            'metrics' => [
                ['value' => '62', 'label' => 'مرحلة متثبت حلها في 4 مستويات، كلها مجانية'],
                ['value' => '186', 'label' => 'نجمة تجمعها في اللعبة كلها'],
            ],
            'details' => ['أنت عم حسن أمين المخزن: بتحرّك الصناديق الخشب والملوّنة وتوصل كل صندوق للرصيف بتاعه. تقدر تسحب في 4 اتجاهات، أو تلمس أي خانة عشان يمشي لها تلقائياً، أو تلمس صندوق جنبه عشان تزقّه.'],
            'list' => [
                '4 مستويات: سهل (20 مرحلة)، متوسط (15)، صعب (15)، وعبقري (12)',
                'كل مرحلة متثبت بالحلّال الآلي إنها بتتحل في عدد الحركات المكتوب بالظبط',
                'المس أي خانة وعم حسن يمشي لها بأقصر طريق حوالين الصناديق، أو اسحب في 4 اتجاهات',
                'صناديق خشب، وصناديق ملوّنة (أحمر وأزرق) لكل واحد علامته',
                'زراير أرضية بتفتح بوابات المخزن الحديدية طول ما عليها صندوق أو أمين المخزن',
                'أرضيات زيت بتزحلق الصناديق لحد ما تقف عند حيط أو صندوق تاني',
                'كشف فوري للزوايا المقفولة مع زر رجوع مجاني لآخر نقطة صح',
                'زرار "قولي الحل" يوريك الخطوة الجاية بسهم أو يشغّل الحل كله خطوة بخطوة',
                'تراجع بضغطة طويلة، وإعادة آمنة قابلة للتراجع',
                'شغالة كلها من غير نت، ومن غير حساب ولا إعلانات',
            ],
            'faq' => [
                ['q' => 'اللعبة شبه أمين المخزن الكلاسيك؟', 'a' => 'أيوه، المستوى السهل بيبدأ بنفس قواعد أمين المخزن الكلاسيك، وبعدين بتزيد آليات جديدة: الصناديق الملوّنة، البوابات والزراير، وأرضيات الزيت.'],
                ['q' => 'محتاج حساب عشان ألعب؟', 'a' => 'لا، اللعبة بتفتح على المستويات على طول من غير تسجيل دخول وبتشتغل من غير نت. النت وحساب الموقع بيلزموا بس لو حبيت تشتري باقة حلول زيادة.'],
                ['q' => 'لو صندوق اتقفل مني في زاوية؟', 'a' => 'اللعبة بتكتشف ده فوراً وتطلعلك زر رجوع ببلاش، أو تدوس تراجع بضغطة طويلة في أي وقت.'],
                ['q' => 'أقدر أضيف مراحل في الكود؟', 'a' => 'أيوه، كل مستوى في ملف نصي بسيط، وأداة الحلّال بتتأكد إن المرحلة بتتحل وتحسب أقل عدد حركات وتكتب الحل تلقائياً.'],
            ],
            'cta_title' => 'جاهز ترتّب أول شحنة؟',
            'shared' => [
                'overview' => [
                    ['title' => 'إيه اللي بتشتريه هنا؟', 'body' => 'الكود المصدري الكامل للعبة (Flutter): محرك اللعبة بقواعدها (صناديق ملوّنة، بوابات، زيت)، والحلّال الآلي اللي بيثبت حل كل مرحلة، وملفات المراحل الـ 62، مع الأجزاء المشتركة ودليل البناء. اللعبة نفسها مجانية من معرض التطبيقات في تطبيق Musoftwares.'],
                    ['title' => 'بعد الدفع إيه اللي بيحصل؟', 'body' => 'بيظهرلك رابط تنزيل ملف الكود على طول. ولو محتاج مساعدة في تغيير الاسم أو النشر على جوجل بلاي، بنسعّرها حسب الطلب.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'كود نضيف ومختبر', 'body' => 'Flutter، وقواعد اللعبة مكتوبة لوحدها بعيد عن الشاشة، واختبارات آلية بتثبت إن كل الـ 62 مرحلة بتتحل في عدد الحركات المكتوب بالظبط.'],
                ],
                'steps' => ['kicker' => 'خطوات البداية', 'title' => 'من اللعب للعبة باسمك', 'items' => [
                    ['title' => 'جرّبها ببلاش', 'body' => 'نزّلها مجاناً من معرض التطبيقات والعب كل المراحل.'],
                    ['title' => 'اشتري الكود', 'body' => 'دفعة واحدة، وملف الكود بينزل بعد الدفع على طول.'],
                    ['title' => 'غيّر الاسم وضيف مراحل', 'body' => 'الاسم والألوان والأيقونة واسم الباكدج، والمراحل في ملف نصي بسيط مع أداة حل تلقائي.'],
                    ['title' => 'ابنيها وانشرها', 'body' => 'اعمل APK بمفتاحك أو انشرها على جوجل بلاي باسمك.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'إعلانات، ومن غير حساب ولا نت عشان تلعب']],
                'details' => 'الملف فيه اللعبة والأجزاء المشتركة: محرك Sokoban+ (صناديق ملوّنة، زراير وبوابات، أرضية زيت، كشف زوايا مقفولة)، والرسم بالـ Canvas والحركة، والحلّال BFS، وأداة توليد الحلول، و62 مرحلة في 4 مستويات، والاختبارات. كل الرسومات مرسومة بالكود. اللعبة متجربة على أندرويد بس.',
                'list_title' => 'اللي في اللعبة',
                'faq' => [
                    ['q' => 'اللعبة نفسها بفلوس؟', 'a' => 'لا، كل المراحل مجانية من معرض التطبيقات في تطبيق Musoftwares، ومن غير إعلانات. الحاجة الوحيدة اللي بفلوس هي باقات الحلول الزيادة لو حبيت تشتريها. الصفحة دي لبيع الكود المصدري.'],
                    ['q' => 'أقدر أنشرها باسمي؟', 'a' => 'أيوه، بعد ما تشتري الكود تغيّر الاسم واللوجو والألوان وتنشرها باسمك.'],
                    ['q' => 'محتاج إيه عشان أبنيها؟', 'a' => 'Flutter وبرنامج أندرويد ستوديو على جهازك. دليل البناء جوه الملف خطوة بخطوة.'],
                    ['q' => 'بتشتغل على آيفون؟', 'a' => 'الكود Flutter فممكن يتبني لآيفون، بس احنا جربناها واختبرناها على أندرويد بس.'],
                    ['q' => 'عايز تعديل أو إضافة؟', 'a' => 'أي تعديل أو إضافة بنسعّرها حسب الطلب. كلمنا واتساب.'],
                ],
                'cta_body' => 'العب ببلاش، ولما تعجبك اشتري الكود وابني عليه لعبتك.',
            ],
        ];
    }

    private static function makhzanEn(): array
    {
        return [
            'tagline' => 'A Sokoban+ warehouse keeper puzzle game with 62 solver-verified levels across 4 tracks: push wooden and colored crates onto their docks, open shutter gates with floor switches, and slide across oiled floors. Free, offline, no ads.',
            'kicker' => 'A free offline warehouse puzzle game',
            'headline' => 'Push every crate into place without trapping yourself.',
            'subheadline' => '62 mathematically verified levels in 4 tracks: Easy, Medium, Hard and Genius. Push wooden and colored crates, open warehouse gates with pressure switches, and calculate oiled-floor slides. Play free from the apps gallery with no account, no ads and no internet.',
            'who' => 'Anyone who enjoys calm thinking puzzles with no timer pressure: kids from age 5 on Easy, up to puzzle fans on Hard and Genius. Also for developers or studios looking for a clean Flutter Sokoban+ codebase to build on.',
            'problems_kicker' => 'Phone game problems',
            'problems_title' => 'Why mobile puzzle games get tiring',
            'problems' => [
                ['icon' => 'zap', 'title' => 'An ad after every level', 'body' => 'You finish a puzzle and an ad breaks your focus, or forces you to watch a video just to undo.'],
                ['icon' => 'lock', 'title' => 'Online accounts for offline play', 'body' => 'A simple puzzle game that demands sign-in and stops working when the connection drops.'],
                ['icon' => 'search', 'title' => 'Silent dead ends', 'body' => 'You trap a crate in a corner and waste minutes before realizing the level cannot be won.'],
            ],
            'showcase_title' => 'New warehouse mechanics as you progress',
            'showcase' => [
                ['title' => '4 tracks open from the start', 'body' => 'Easy (20 classic Sokoban levels), Medium (15 levels with colored crates & gates), Hard (15 levels with oiled sliding floors), and Genius (12 levels combining every mechanic).'],
                ['title' => 'Colored crates & shutter gates', 'body' => 'Red crates lock on red docks and blue crates on blue docks; floor switches hold heavy shutter gates open while occupied.'],
                ['title' => 'Oiled floors & instant deadlock rescue', 'body' => 'Crates slide across oiled tiles until stopped, and if a crate gets cornered the game offers a free rewind.'],
            ],
            'pillars_title' => 'A calm game you can play anywhere',
            'pillars' => [
                ['icon' => 'star', 'title' => 'Stars for fewer moves', 'body' => 'Every level shows its proven optimal move count; get close to earn 3 stars and a free hint credit.'],
                ['icon' => 'refresh', 'title' => 'Fast undo & safe restart', 'body' => 'Long-press anywhere to step back, hold undo to rewind quickly, and even a restart can be undone in one tap.'],
                ['icon' => 'phone', 'title' => 'Works with no internet', 'body' => 'No account, no sign-in and no ads; progress stays on your phone. Internet is only needed if you buy extra hint packs.'],
            ],
            'metrics' => [
                ['value' => '62', 'label' => 'Verified levels across 4 tracks, all free'],
                ['value' => '186', 'label' => 'Stars to collect across the warehouse'],
            ],
            'details' => ['You play as Amm Hassan, the warehouse keeper, pushing wooden and colored crates onto their marked dock spots. Swipe in 4 directions, tap any floor tile to walk around crates automatically, or tap an adjacent crate to push it.'],
            'list' => [
                '4 tracks: Easy (20 levels), Medium (15), Hard (15) and Genius (12)',
                'Every single level is proven solvable by the built-in BFS solver in its exact written move count',
                'Tap any floor tile to auto-walk around crates, tap an adjacent crate to push, or swipe in 4 directions',
                'Wooden crates plus red and blue color-matched crates and docks',
                'Floor switches that hold warehouse shutter gates open while occupied',
                'Oiled floor tiles where pushed crates slide until hitting a wall or another crate',
                'Automatic dead-corner detection with free rewind to the last winnable state',
                '"Show me the answer" gives the next move arrow or plays the full solution step by step',
                'Long-press undo and undoable restart',
                'Works completely offline with no account and no ads',
            ],
            'faq' => [
                ['q' => 'Is it like classic Sokoban?', 'a' => 'Yes. The Easy track starts with classic warehouse pushing, then Medium, Hard and Genius add colored crates, switches & gates, and oiled sliding floors.'],
                ['q' => 'Do I need an account to play?', 'a' => 'No, the game opens straight to the tracks with no sign-in and works fully offline. Internet and an account are only needed if you buy extra hint packs.'],
                ['q' => 'What if a crate gets stuck in a corner?', 'a' => 'The game detects dead corners immediately and offers a free rewind, or you can long-press anywhere to undo.'],
                ['q' => 'Can I add levels in the code?', 'a' => 'Yes. Levels live in plain text files, and the included solver script proves solvability and writes optimal move counts and solutions automatically.'],
            ],
            'cta_title' => 'Ready to clear the first shipment?',
            'shared' => [
                'overview' => [
                    ['title' => 'What do you buy here?', 'body' => 'The full source code of the game (Flutter): the Sokoban+ rules engine, BFS solver, deadlock detector, 62 verified levels, shared core package and build guide. Add your own levels and publish under your name. The game itself is free from the apps gallery in the Musoftwares app.'],
                    ['title' => 'What happens after payment?', 'body' => 'The download link for the source zip appears right away. Custom branding or Google Play publishing is priced on request.'],
                ],
                'pillars' => [
                    ['icon' => 'check', 'title' => 'Clean, tested code', 'body' => 'Flutter with pure Dart game rules separated from the UI, plus automated tests proving all 62 levels win in their exact written move counts.'],
                ],
                'steps' => ['kicker' => 'Getting started', 'title' => 'From playing to a game under your name', 'items' => [
                    ['title' => 'Try it for free', 'body' => 'Download it free from the apps gallery and play every level.'],
                    ['title' => 'Buy the code', 'body' => 'One payment, and the source zip downloads right after.'],
                    ['title' => 'Customize and add levels', 'body' => 'Change the name, colors, icon and package, and add text-map levels verified by the solver tool.'],
                    ['title' => 'Build and publish', 'body' => 'Sign your own APK or publish on Google Play under your name.'],
                ]],
                'metrics' => [['value' => '0', 'label' => 'Ads, and no account or internet needed to play']],
                'details' => 'Includes the game and shared core: Sokoban+ rules (colored crates, switches & gates, oiled floors, corner deadlock detection), custom Canvas rendering and particle juice, BFS solver, solution generator tool, 62 levels across 4 tracks, and automated tests. All art is drawn in code. Tested on Android only.',
                'list_title' => 'What is in the game',
                'faq' => [
                    ['q' => 'Is the game itself paid?', 'a' => 'No, every level is free from the apps gallery in the Musoftwares app, with no ads. Only optional extra hint packs cost credits. This page sells the full source code.'],
                    ['q' => 'Can I publish it under my name?', 'a' => 'Yes, after buying the code you change the name, logo and colors and publish it under your name. The code copy runs with no sign-in and no license from us.'],
                    ['q' => 'What do I need to build it?', 'a' => 'Flutter and Android Studio on your computer. The build guide inside walks through every step.'],
                    ['q' => 'Does it work on iPhone?', 'a' => 'The code is Flutter, so it can be built for iPhone, but we tested it on Android only.'],
                    ['q' => 'Do you want a change or an addition?', 'a' => 'Any custom work is priced on request. Message us on WhatsApp.'],
                ],
                'cta_body' => 'Play for free, and when you like it buy the code and build your own game on it.',
            ],
        ];
    }
}

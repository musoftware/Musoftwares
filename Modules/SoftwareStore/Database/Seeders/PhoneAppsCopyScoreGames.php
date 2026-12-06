<?php

namespace Modules\SoftwareStore\Database\Seeders;

/**
 * Page text of the phone score games (Android_Projects/SYSTEMs): Rassa (رُصّة), shapes on an 8 x 8 board, and
 * Alli (علّي), a stacking tower in isometric 3D. Both are free from the APK gallery with no sign-in and no ads, and play
 * offline. "كمّل" once a game costs 2 credits (فرص): 3 at first launch, 1 a day, and packs bought from the website wallet
 * (config/game_credits.php). Each has a weekly table on the site (/games/{game}/leaderboard, config/game_scores.php).
 * /services sells the source code. Like the other games, they replace the shared blocks that are untrue for a game.
 */
class PhoneAppsCopyScoreGames
{
    public static function rassa(): array
    {
        return [
            'slug' => 'rassa-app',
            'name_ar' => 'رُصّة: لعبة رص القطع على اللوح',
            'name_en' => 'Rassa: Block Board Score Game',
            'colors' => ['accent' => '#1f4e8c', 'ink' => '#0d1a33'],
            'ar' => self::rassaAr(),
            'en' => self::rassaEn(),
        ];
    }

    public static function alli(): array
    {
        return [
            'slug' => 'alli-app',
            'name_ar' => 'علّي: لعبة البرج اللي بيعلى',
            'name_en' => 'Alli: Stacking Tower Score Game',
            'colors' => ['accent' => '#6b3f6e', 'ink' => '#2a1b2e'],
            'ar' => self::alliAr(),
            'en' => self::alliEn(),
        ];
    }

    private static function rassaAr(): array
    {
        return [
            'tagline' => 'لعبة سكور على لوح 8 في 8: ترص القطع، وكل صف أو عمود يكمل يتمسح. مجانية، من غير حساب ومن غير إعلانات، وفيها ترتيب أسبوعي على الموقع.',
            'kicker' => 'لعبة سكور مجانية تتلعب بصباع واحد',
            'headline' => 'رص القطع، وكمّل الصف، واجمع سكور.',
            'subheadline' => 'اسحب القطع التلاتة على اللوح، وكل صف أو عمود يكمل يتمسح. مسح كذا خط مرة واحدة أو ورا بعض بيضاعف السكور. العب ببلاش من معرض التطبيقات، من غير حساب ومن غير إعلانات ومن غير نت.',
            'who' => 'أي حد عايز لعبة خفيفة يلعبها في دقيقتين أو ساعة، صغير أو كبير. وكمان للمبرمج أو الشركة اللي عايزة لعبة سكور جاهزة تبني عليها.',
            'problems_kicker' => 'مشاكل ألعاب الموبايل',
            'problems_title' => 'ليه ألعاب السكور على الموبايل بتزهّق؟',
            'problems' => [
                ['icon' => 'zap', 'title' => 'إعلان بعد كل دور', 'body' => 'تخسر فيطلعلك إعلان، وعشان تكمّل لازم تتفرج على إعلان تاني.'],
                ['icon' => 'lock', 'title' => 'حساب ونت عشان تلعب', 'body' => 'لعبة بسيطة وعايزة تسجيل دخول ونت شغال، ولو النت قطع اللعب يقف.'],
                ['icon' => 'search', 'title' => 'قطع ظالمة', 'body' => 'اللعبة تديك قطع مش داخلة في أي حتة واللوح لسه فاضي، فتخسر من غير ما تغلط.'],
            ],
            'showcase_title' => 'لعبة سريعة بشكل يفتح النفس',
            'showcase' => [
                ['title' => 'الشاشة الرئيسية', 'body' => 'أحسن سكور ليك، والفرص اللي معاك، وترتيب الأسبوع، وزرار تكمّل بيه آخر لعبة سيبتها.'],
                ['title' => 'السحب والرص', 'body' => 'القطعة بتطلع فوق صباعك عشان تشوف تحتها، ومكانها على اللوح بيبان بخط منوّر، والصفوف اللي هتتمسح بتنوّر قبل ما تسيبها.'],
                ['title' => 'المسح والسلسلة', 'body' => 'الخط اللي يتمسح بيلمع وبيطير شرار، وخطين مرة واحدة أو مسح ورا مسح بيطلّع "×2!" ويكبّر النقط.'],
            ],
            'pillars_title' => 'لعبة خفيفة تتلعب في أي وقت',
            'pillars' => [
                ['icon' => 'star', 'title' => 'سكور بيكبر بالتفكير', 'body' => 'نقطة على كل مربع، وخطوط أكتر مرة واحدة نقط أكتر بكتير، والمسح ورا بعض بيضرب النقط لحد 4 أضعاف.'],
                ['icon' => 'refresh', 'title' => 'كمّل بعد ما تخسر', 'body' => 'مرة واحدة في كل لعبة تقدر تكمّل بفرصتين: نص اللوح يفضى وتاخد 3 قطع صغيرة داخلة. معاك 3 فرص من الأول، وفرصة كل يوم.'],
                ['icon' => 'phone', 'title' => 'شغالة من غير نت', 'body' => 'مفيش حساب ولا تسجيل دخول ولا إعلانات، واللعبة بتتحفظ بعد كل حركة. النت بيلزم بس لترتيب الأسبوع أو لو حبيت تشتري فرص من رصيد محفظتك.'],
            ],
            'metrics' => [
                ['value' => '64', 'label' => 'خانة على اللوح، 8 في 8'],
                ['value' => '31', 'label' => 'شكل للقطع، من رسمنا'],
            ],
            'details' => ['كل دور بيجيلك 3 قطع، تحطهم على اللوح بالترتيب اللي يعجبك، ولما يخلصوا ييجي 3 غيرهم. القطع مش بتلف. أي صف أو عمود يكمل يتمسح، والمربع اللي في الاتنين بيتحسب مرة. اللعبة بتخلص لما مفيش ولا قطعة من اللي في إيدك تدخل في أي حتة. وطول ما فيه مكان لقطعة صغيرة، كل دور فيه قطعة واحدة على الأقل تدخل.'],
            'list' => [
                'لوح 8 في 8، و31 شكل في 7 ألوان',
                'اسحب القطعة بصباع واحد، وهي بتطلع فوق صباعك',
                'مكان القطعة بيبان قبل ما تسيبها، والخطوط اللي هتتمسح بتنوّر',
                'صف أو عمود كامل يتمسح، وكذا خط مرة واحدة نقطهم أكتر',
                'المسح ورا بعض بيعمل سلسلة بتضرب النقط لحد 4 أضعاف',
                'طول ما فيه مكان لقطعة صغيرة، كل دور فيه قطعة تدخل',
                '"كمّل" مرة في كل لعبة بفرصتين: نص اللوح يفضى وتاخد 3 قطع صغيرة',
                '3 فرص من الأول، وفرصة كل يوم، وباقات فرص من رصيدك على الموقع',
                'اللعبة بتتحفظ بعد كل حركة، وتكمّلها بعدين من الشاشة الرئيسية',
                'ترتيب الأسبوع على الموقع، والاسم بيظهر كامل أو أول اسم أو من غير اسم زي ما تختار',
                'زرار "شارك" يبعت السكور بتاعك لصحابك بصورة',
                'حركة هادية واهتزاز خفيف تقدر تقفلهم من الإعدادات',
                'الشاشة مش بتقفل وانت بتلعب',
                'شغالة من غير نت، ومن غير حساب ولا إعلانات',
            ],
            'faq' => [
                ['q' => 'محتاج حساب عشان ألعب؟', 'a' => 'لا، اللعبة بتفتح على طول من غير تسجيل دخول، وبتشتغل كلها من غير نت. حساب الموقع بيلزم بس لو عايز اسمك يظهر في ترتيب الأسبوع، أو تشتري فرص من رصيد محفظتك.'],
                ['q' => 'ترتيب الأسبوع بيشتغل إزاي؟', 'a' => 'كل لاعب بيتحسبله أحسن سكور من السبت للجمعة، والترتيب بيبدأ من جديد كل أسبوع. تقدر تشوفه في اللعبة أو على صفحة /games/rassa/leaderboard، وتختار اسمك يظهر كامل أو أول اسم أو من غير اسم.'],
                ['q' => 'الفرص بكام؟', 'a' => 'معاك 3 فرص من الأول وفرصة كل يوم ببلاش. ولو عايز أكتر: 20 فرصة بـ 10 جنيه، أو 60 فرصة بـ 25 جنيه من رصيدك على الموقع.'],
                ['q' => 'أقدر أغيّر القطع أو النقط في الكود؟', 'a' => 'أيوه. الأشكال والنقط وطريقة توزيع القطع كل واحدة في ملف لوحدها بعيد عن الشاشة، ومعاها اختبارات.'],
            ],
            'cta_title' => 'جاهز تكسر أحسن سكور ليك؟',
            'shared' => self::sharedAr('رُصّة', 'قواعد اللوح والمسح، والنقط والسلسلة، وتوزيع القطع العادل، والرسم والحركة والشرار، والفرص وشراها من الموقع، وترتيب الأسبوع، والمشاركة'),
        ];
    }

    private static function rassaEn(): array
    {
        return [
            'tagline' => 'A score game on an 8 x 8 board: place the shapes, and every full row or column clears. Free, with no account and no ads, and with a weekly table on the website.',
            'kicker' => 'A free score game you play with one thumb',
            'headline' => 'Place the shapes, fill the line, build your score.',
            'subheadline' => 'Drag the three shapes onto the board, and every full row or column clears. Clearing several lines at once, or one after another, multiplies the score. Play free from the apps gallery, with no account, no ads and no internet.',
            'who' => 'Anyone, young or old, who wants a light game for two minutes or an hour. Also for a developer or a company that wants a ready score game to build on.',
            'problems_kicker' => 'Phone game problems',
            'problems_title' => 'Why do score games on the phone get tiring?',
            'problems' => [
                ['icon' => 'zap', 'title' => 'An ad after every round', 'body' => 'You lose and an ad shows up, and to go on you must watch another ad.'],
                ['icon' => 'lock', 'title' => 'An account and internet to play', 'body' => 'A simple game that wants a sign-in and a working internet, and when the internet drops the game stops.'],
                ['icon' => 'search', 'title' => 'Unfair shapes', 'body' => 'The game hands you shapes that fit nowhere while the board is still empty, so you lose without a mistake.'],
            ],
            'showcase_title' => 'A quick game that is nice to look at',
            'showcase' => [
                ['title' => 'Home', 'body' => 'Your best score, your credits, the weekly table, and a button to go back to the game you left.'],
                ['title' => 'Drag and place', 'body' => 'The shape floats above your finger so you can see under it, its place shows as a glowing outline, and the lines it would fill light up before you let go.'],
                ['title' => 'Clears and streaks', 'body' => 'A cleared line flashes and throws sparks, and two lines at once or a clear after a clear shows "×2!" and raises the points.'],
            ],
            'pillars_title' => 'A light game to play any time',
            'pillars' => [
                ['icon' => 'star', 'title' => 'A score that grows with thinking', 'body' => 'One point a square, many more for several lines at once, and clears one after another multiply the points up to 4 times.'],
                ['icon' => 'refresh', 'title' => 'Continue after you lose', 'body' => 'Once a game you can continue for 2 credits: the middle of the board empties and you get 3 small shapes that fit. You start with 3 credits and get one a day.'],
                ['icon' => 'phone', 'title' => 'Works with no internet', 'body' => 'No account, no sign-in and no ads, and the game is saved after every move. The internet is needed only for the weekly table, or if you choose to buy credits from your wallet balance.'],
            ],
            'metrics' => [
                ['value' => '64', 'label' => 'Cells on the board, 8 by 8'],
                ['value' => '31', 'label' => 'Shapes, all our own'],
            ],
            'details' => ['Each round gives you 3 shapes to place on the board in any order, and when they are used 3 new ones come. Shapes never turn. Any full row or column clears, and a square in both counts once. The game ends when none of the shapes in your hand fits anywhere. While the board has room for a small shape, every hand holds at least one shape that fits.'],
            'list' => [
                'An 8 x 8 board, and 31 shapes in 7 colours',
                'Drag a shape with one thumb; it floats above your finger',
                'The landing place shows before you let go, and the lines that will clear light up',
                'A full row or column clears, and several lines at once score more',
                'Clears one after another build a streak that multiplies points up to 4 times',
                'While there is room for a small shape, every hand has a shape that fits',
                '"Continue" once a game for 2 credits: the middle of the board empties and you get 3 small shapes',
                '3 credits at first, one a day, and credit packs from your balance on the website',
                'The game is saved after every move, and you finish it later from home',
                'A weekly table on the website, with your name shown in full, first name only, or hidden, as you choose',
                'A "Share" button sends your score to friends with a picture',
                'Calm motion and a light vibration that you can turn off in settings',
                'The screen stays on while you play',
                'Plays with no internet, no account and no ads',
            ],
            'faq' => [
                ['q' => 'Do I need an account to play?', 'a' => 'No, the game opens straight away with no sign-in and works fully with no internet. A website account is needed only if you want your name on the weekly table, or to buy credits from your wallet balance.'],
                ['q' => 'How does the weekly table work?', 'a' => 'Each player\'s best score from Saturday to Friday counts, and the table starts again every week. See it in the game or at /games/rassa/leaderboard, and choose to show your name in full, first name only, or hidden.'],
                ['q' => 'How much are credits?', 'a' => 'You get 3 credits at first and one free every day. For more: 20 credits for 10 EGP, or 60 credits for 25 EGP, from your balance on the website.'],
                ['q' => 'Can I change the shapes or the points in the code?', 'a' => 'Yes. The shapes, the points and the way shapes are dealt each sit in their own file away from the screen, with tests.'],
            ],
            'cta_title' => 'Ready to beat your best score?',
            'shared' => self::sharedEn('Rassa', 'the board and clear rules, points and streaks, the fair dealer, the drawing, motion and sparks, credits and buying them from the website, the weekly table, and sharing'),
        ];
    }

    private static function alliAr(): array
    {
        return [
            'tagline' => 'لعبة سكور بلمسة واحدة: الطوبة بتتحرك فوق البرج، تدوس في الوقت الصح فتنزل، والزيادة بتتقص. برج 3D بيعلى والسما بتتغير. مجانية، من غير حساب ومن غير إعلانات.',
            'kicker' => 'لعبة سكور مجانية بلمسة واحدة',
            'headline' => 'دوس في الوقت الصح، والبرج يعلى.',
            'subheadline' => 'الطوبة بتتحرك فوق البرج، ولما تدوس بتنزل، واللي طالع برّه الطوبة اللي تحتها بيتقص ويقع. كل ما تعلى الطوبة بتسرع والسما بتتغير من الصبح لليل. العب ببلاش من معرض التطبيقات، من غير حساب ومن غير إعلانات ومن غير نت.',
            'who' => 'أي حد عايز لعبة يلعبها بإيد واحدة في أي وقت، صغير أو كبير. وكمان للمبرمج أو الشركة اللي عايزة لعبة سكور جاهزة تبني عليها.',
            'problems_kicker' => 'مشاكل ألعاب الموبايل',
            'problems_title' => 'ليه ألعاب السكور على الموبايل بتزهّق؟',
            'problems' => [
                ['icon' => 'zap', 'title' => 'إعلان بعد كل دور', 'body' => 'تخسر فيطلعلك إعلان، وعشان تكمّل لازم تتفرج على إعلان تاني.'],
                ['icon' => 'lock', 'title' => 'حساب ونت عشان تلعب', 'body' => 'لعبة بسيطة وعايزة تسجيل دخول ونت شغال، ولو النت قطع اللعب يقف.'],
                ['icon' => 'search', 'title' => 'اللمسة مش بتتحسب صح', 'body' => 'تدوس في الوقت الصح والطوبة تنزل متأخرة، فتحس إن اللعبة هي اللي غلطت مش انت.'],
            ],
            'showcase_title' => 'برج بيعلى وسما بتتغير',
            'showcase' => [
                ['title' => 'الشاشة الرئيسية', 'body' => 'البرج قدامك والسما وراه، وأحسن سكور ليك، والفرص اللي معاك، وترتيب الأسبوع.'],
                ['title' => 'وانت بتلعب', 'body' => 'السكور كبير فوق والبرج هو كل حاجة. الطوبة بتيجي مرة من الشمال ومرة من اليمين، ولونها بيتغير شوية مع كل دور.'],
                ['title' => 'لما تخسر', 'body' => 'البرج بيطلع لفوق ويبان كله، وكارت فيه السكور وعدد الأدوار وأحسن سكور، و"كمّل" و"شارك".'],
            ],
            'pillars_title' => 'لعبة خفيفة تتلعب في أي وقت',
            'pillars' => [
                ['icon' => 'star', 'title' => 'النزلة المظبوطة ليها مكافأة', 'body' => 'لو الطوبة نزلت مظبوط على اللي تحتها مش بتتقص ونقطها بتزيد، ومن تالت نزلة مظبوطة ورا بعض الطوبة بتكبر تاني شوية.'],
                ['icon' => 'refresh', 'title' => 'كمّل بعد ما تخسر', 'body' => 'مرة واحدة في كل لعبة تقدر تكمّل بفرصتين: طوبة كاملة بتتحط فوق البرج وتكمّل بنفس السكور. معاك 3 فرص من الأول، وفرصة كل يوم.'],
                ['icon' => 'phone', 'title' => 'شغالة من غير نت', 'body' => 'مفيش حساب ولا تسجيل دخول ولا إعلانات. النت بيلزم بس لترتيب الأسبوع أو لو حبيت تشتري فرص من رصيد محفظتك.'],
            ],
            'metrics' => [
                ['value' => '1', 'label' => 'لمسة في أي حتة في الشاشة، هي كل التحكم'],
                ['value' => '2', 'label' => 'فرص بس عشان تكمّل بعد ما تخسر'],
            ],
            'details' => ['البرج بيتبني من طوب طين في شكل 3D. كل طوبة بتتحرك فوق البرج في اتجاه، واللي بعدها في الاتجاه التاني. لمسة واحدة في أي حتة بتنزّلها، واللمسة بتتحسب في نفس اللحظة اللي دست فيها. الجزء اللي طالع برّه الطوبة اللي تحتها بيتقص ويقع وهو بيلف، فالبرج بيضيق. اللعبة بتخلص لما الطوبة تنزل برّه البرج خالص.'],
            'list' => [
                'برج 3D من طوب طين، كل طوبة ليها وش فوق وجنبين بإضاءة',
                'لمسة واحدة في أي حتة تنزّل الطوبة، وبتتحسب في لحظتها',
                'الجزء اللي طالع برّه بيتقص ويقع وهو بيلف',
                'النزلة المظبوطة مش بتتقص، ومن تالت واحدة ورا بعض الطوبة بتكبر',
                'الطوبة بتسرع شوية مع كل دور',
                'لون الطين بيتغير مع كل دور، والسما من الصبح للعصر لليل بالنجوم',
                '"كمّل" مرة في كل لعبة بفرصتين: طوبة كاملة فوق البرج وبنفس السكور',
                '3 فرص من الأول، وفرصة كل يوم، وباقات فرص من رصيدك على الموقع',
                'ترتيب الأسبوع على الموقع، والاسم بيظهر كامل أو أول اسم أو من غير اسم زي ما تختار',
                'زرار "شارك" يبعت ارتفاع برجك لصحابك بصورة',
                'حركة هادية واهتزاز خفيف تقدر تقفلهم من الإعدادات',
                'الشاشة مش بتقفل وانت بتلعب',
                'شغالة من غير نت، ومن غير حساب ولا إعلانات',
            ],
            'faq' => [
                ['q' => 'محتاج حساب عشان ألعب؟', 'a' => 'لا، اللعبة بتفتح على طول من غير تسجيل دخول، وبتشتغل كلها من غير نت. حساب الموقع بيلزم بس لو عايز اسمك يظهر في ترتيب الأسبوع، أو تشتري فرص من رصيد محفظتك.'],
                ['q' => 'ترتيب الأسبوع بيشتغل إزاي؟', 'a' => 'كل لاعب بيتحسبله أحسن سكور من السبت للجمعة، والترتيب بيبدأ من جديد كل أسبوع. تقدر تشوفه في اللعبة أو على صفحة /games/alli/leaderboard، وتختار اسمك يظهر كامل أو أول اسم أو من غير اسم.'],
                ['q' => 'الفرص بكام؟', 'a' => 'معاك 3 فرص من الأول وفرصة كل يوم ببلاش. ولو عايز أكتر: 20 فرصة بـ 10 جنيه، أو 60 فرصة بـ 25 جنيه من رصيدك على الموقع.'],
                ['q' => 'أقدر أغيّر السرعة أو الألوان في الكود؟', 'a' => 'أيوه. السرعة والنقط والقص مكتوبين لوحدهم بأرقام واضحة ومعاهم اختبارات بالأرقام بالظبط، والألوان والسما كل واحدة في ملف.'],
            ],
            'cta_title' => 'جاهز تبني أعلى برج؟',
            'shared' => self::sharedAr('علّي', 'قواعد النزول والقص والمكافأة، والسرعة، ورسم البرج 3D والسما والطوب اللي بيقع، والفرص وشراها من الموقع، وترتيب الأسبوع، والمشاركة'),
        ];
    }

    private static function alliEn(): array
    {
        return [
            'tagline' => 'A one-tap score game: the block slides over the tower, tap at the right moment to drop it, and the overhang is cut off. A 3D tower that rises while the sky changes. Free, with no account and no ads.',
            'kicker' => 'A free one-tap score game',
            'headline' => 'Tap at the right moment, and the tower rises.',
            'subheadline' => 'The block slides over the tower, a tap drops it, and whatever hangs past the block below is cut off and falls. The higher you go, the faster the block and the later the sky, from morning to night. Play free from the apps gallery, with no account, no ads and no internet.',
            'who' => 'Anyone, young or old, who wants a game to play with one hand at any time. Also for a developer or a company that wants a ready score game to build on.',
            'problems_kicker' => 'Phone game problems',
            'problems_title' => 'Why do score games on the phone get tiring?',
            'problems' => [
                ['icon' => 'zap', 'title' => 'An ad after every round', 'body' => 'You lose and an ad shows up, and to go on you must watch another ad.'],
                ['icon' => 'lock', 'title' => 'An account and internet to play', 'body' => 'A simple game that wants a sign-in and a working internet, and when the internet drops the game stops.'],
                ['icon' => 'search', 'title' => 'Taps that land late', 'body' => 'You tap at the right moment and the block drops late, so it feels like the game made the mistake, not you.'],
            ],
            'showcase_title' => 'A tower that rises under a changing sky',
            'showcase' => [
                ['title' => 'Home', 'body' => 'The tower in front of you with the sky behind it, your best score, your credits and the weekly table.'],
                ['title' => 'While you play', 'body' => 'A big score at the top and the tower is everything else. The block comes from the left on one floor and from the right on the next, and its colour turns a little every floor.'],
                ['title' => 'When you lose', 'body' => 'The tower moves up so you see all of it, with a card showing the score, the floors and your best, plus "Continue" and "Share".'],
            ],
            'pillars_title' => 'A light game to play any time',
            'pillars' => [
                ['icon' => 'star', 'title' => 'A perfect drop pays', 'body' => 'When the block lands exactly on the one below it is not cut and scores more, and from the third perfect in a row the block grows back a little.'],
                ['icon' => 'refresh', 'title' => 'Continue after you lose', 'body' => 'Once a game you can continue for 2 credits: a full block goes on top of the tower and you go on with the same score. You start with 3 credits and get one a day.'],
                ['icon' => 'phone', 'title' => 'Works with no internet', 'body' => 'No account, no sign-in and no ads. The internet is needed only for the weekly table, or if you choose to buy credits from your wallet balance.'],
            ],
            'metrics' => [
                ['value' => '1', 'label' => 'Tap anywhere on the screen is the whole control'],
                ['value' => '2', 'label' => 'Credits are all it takes to continue after you lose'],
            ],
            'details' => ['The tower is built of clay blocks in 3D. Each block slides over the tower in one direction, and the next one in the other. One tap anywhere drops it, and the tap counts at the very moment you made it. The part hanging past the block below is cut off and tumbles away, so the tower gets narrower. The game ends when a block misses the tower completely.'],
            'list' => [
                'A 3D tower of clay blocks, each with a lit top and two shaded sides',
                'One tap anywhere drops the block, counted at the moment of the tap',
                'The overhang is cut off and tumbles away',
                'A perfect drop is not cut, and from the third in a row the block grows back',
                'The block gets a little faster every floor',
                'The clay colour turns every floor, and the sky goes from morning to evening to a starry night',
                '"Continue" once a game for 2 credits: a full block on top, with the same score',
                '3 credits at first, one a day, and credit packs from your balance on the website',
                'A weekly table on the website, with your name shown in full, first name only, or hidden, as you choose',
                'A "Share" button sends your tower height to friends with a picture',
                'Calm motion and a light vibration that you can turn off in settings',
                'The screen stays on while you play',
                'Plays with no internet, no account and no ads',
            ],
            'faq' => [
                ['q' => 'Do I need an account to play?', 'a' => 'No, the game opens straight away with no sign-in and works fully with no internet. A website account is needed only if you want your name on the weekly table, or to buy credits from your wallet balance.'],
                ['q' => 'How does the weekly table work?', 'a' => 'Each player\'s best score from Saturday to Friday counts, and the table starts again every week. See it in the game or at /games/alli/leaderboard, and choose to show your name in full, first name only, or hidden.'],
                ['q' => 'How much are credits?', 'a' => 'You get 3 credits at first and one free every day. For more: 20 credits for 10 EGP, or 60 credits for 25 EGP, from your balance on the website.'],
                ['q' => 'Can I change the speed or the colours in the code?', 'a' => 'Yes. Speed, points and cutting are written on their own with plain numbers and tested with exact numbers, and the colours and the sky each have their own file.'],
            ],
            'cta_title' => 'Ready to build the tallest tower?',
            'shared' => self::sharedEn('Alli', 'the drop, cut and bonus rules, the speed, the 3D tower, the sky and the falling pieces, credits and buying them from the website, the weekly table, and sharing'),
        ];
    }

    /** The shared blocks that differ for a free score game with credits and a weekly table. */
    private static function sharedAr(string $name, string $parts): array
    {
        return [
            'overview' => [
                ['title' => 'إيه اللي بتشتريه هنا؟', 'body' => "الكود المصدري الكامل للعبة {$name} (Flutter): قواعد اللعبة مكتوبة لوحدها ومختبرة، والرسم والحركة، والفرص وشراها، وترتيب الأسبوع، مع الأجزاء المشتركة ودليل البناء. تغيّر الاسم والشكل وتنشرها باسمك. اللعبة نفسها مجانية من معرض التطبيقات في تطبيق Musoftwares."],
                ['title' => 'بعد الدفع إيه اللي بيحصل؟', 'body' => 'بيظهرلك رابط تنزيل ملف الكود على طول. ولو محتاج مساعدة في تغيير الاسم أو النشر على جوجل بلاي، أو تربط الفرص والترتيب بموقعك انت، بنسعّرها حسب الطلب.'],
            ],
            'pillars' => [
                ['icon' => 'check', 'title' => 'كود نضيف ومختبر', 'body' => 'Flutter، وقواعد اللعبة بعيد عن الشاشة، واختبارات آلية على القواعد والنقط والفرص والترتيب، وعلى الشاشات في موبايل صغير وكبير وتابلت.'],
            ],
            'steps' => ['kicker' => 'خطوات البداية', 'title' => 'من اللعب للعبة باسمك', 'items' => [
                ['title' => 'جرّبها ببلاش', 'body' => 'نزّلها مجاناً من معرض التطبيقات والعب.'],
                ['title' => 'اشتري الكود', 'body' => 'دفعة واحدة، وملف الكود بينزل بعد الدفع على طول.'],
                ['title' => 'غيّر الاسم والشكل', 'body' => 'الاسم والألوان والأيقونة واسم الباكدج، ودليل البناء بيشرح كل خطوة.'],
                ['title' => 'ابنيها وانشرها', 'body' => 'اعمل APK بمفتاحك أو انشرها على جوجل بلاي باسمك.'],
            ]],
            'metrics' => [['value' => '0', 'label' => 'إعلانات، ومن غير حساب ولا نت عشان تلعب']],
            'details' => "الملف فيه اللعبة والأجزاء المشتركة: {$parts}، والاختبارات، ودليل البناء. كل الرسومات من شغلنا ومرسومة بالكود. الفرص والترتيب في نسختك بيكلموا موقعنا، ولو عايزهم على موقعك محتاجين سيرفر عندك. اللعبة متجربة على أندرويد بس.",
            'list_title' => 'اللي في اللعبة',
            'faq' => [
                ['q' => 'اللعبة نفسها بفلوس؟', 'a' => 'لا، اللعب مجاني من معرض التطبيقات في تطبيق Musoftwares، ومن غير إعلانات. الحاجة الوحيدة اللي بفلوس هي باقات الفرص لو حبيت تشتريها من رصيدك. الصفحة دي لبيع الكود المصدري.'],
                ['q' => 'أقدر أنشرها باسمي؟', 'a' => 'أيوه، بعد ما تشتري الكود تغيّر الاسم واللوجو والألوان وتنشرها باسمك.'],
                ['q' => 'محتاج إيه عشان أبنيها؟', 'a' => 'Flutter وبرنامج أندرويد ستوديو على جهازك. دليل البناء جوه الملف خطوة بخطوة.'],
                ['q' => 'بتشتغل على آيفون؟', 'a' => 'الكود Flutter فممكن يتبني لآيفون، بس احنا جربناها واختبرناها على أندرويد بس.'],
                ['q' => 'عايز تعديل أو إضافة؟', 'a' => 'أي تعديل أو إضافة بنسعّرها حسب الطلب. كلمنا واتساب.'],
            ],
            'cta_body' => 'العب ببلاش، ولما تعجبك اشتري الكود وابني عليه لعبتك.',
        ];
    }

    private static function sharedEn(string $name, string $parts): array
    {
        return [
            'overview' => [
                ['title' => 'What do you buy here?', 'body' => "The full source code of {$name} (Flutter): the game rules written on their own and tested, the drawing and motion, credits and buying them, and the weekly table, with the shared parts and a build guide. Change the name and look and publish it under your name. The game itself is free from the apps gallery in the Musoftwares app."],
                ['title' => 'What happens after payment?', 'body' => 'The download link of the code file appears right away. If you need help changing the name, publishing on Google Play, or connecting credits and the table to your own website, we price it on request.'],
            ],
            'pillars' => [
                ['icon' => 'check', 'title' => 'Clean, tested code', 'body' => 'Flutter, with the game rules away from the screen, and automated tests on the rules, points, credits and the table, and on the screens on small and big phones and a tablet.'],
            ],
            'steps' => ['kicker' => 'Getting started', 'title' => 'From playing to a game under your name', 'items' => [
                ['title' => 'Try it for free', 'body' => 'Download it free from the apps gallery and play.'],
                ['title' => 'Buy the code', 'body' => 'One payment, and the code file downloads right after.'],
                ['title' => 'Change the name and look', 'body' => 'Name, colours, icon and package name; the build guide explains each step.'],
                ['title' => 'Build and publish', 'body' => 'Make an APK with your own key or publish it on Google Play under your name.'],
            ]],
            'metrics' => [['value' => '0', 'label' => 'Ads, and no account or internet needed to play']],
            'details' => "The file has the game and the shared parts: {$parts}, the tests and the build guide. All the art is our own, drawn in code. In your copy, credits and the table talk to our website; to run them on your own website you need your own server. The game is tested on Android only.",
            'list_title' => 'What is in the game',
            'faq' => [
                ['q' => 'Is the game itself paid?', 'a' => 'No, playing is free from the apps gallery in the Musoftwares app, with no ads. The only paid thing is credit packs, if you choose to buy them from your balance. This page sells the source code.'],
                ['q' => 'Can I publish it under my name?', 'a' => 'Yes, after buying the code you change the name, logo and colours and publish it under your name.'],
                ['q' => 'What do I need to build it?', 'a' => 'Flutter and Android Studio on your computer. The build guide in the file goes step by step.'],
                ['q' => 'Does it work on iPhone?', 'a' => 'The code is Flutter, so it can be built for iPhone, but we have tried and tested it on Android only.'],
                ['q' => 'Do you want a change or an addition?', 'a' => 'Any change or addition is priced on request. Message us on WhatsApp.'],
            ],
            'cta_body' => 'Play for free, and when you like it buy the code and build your own game on it.',
        ];
    }
}

<?php

namespace Modules\SoftwareStore\Database\Seeders;

/** Page text of the phone apps for families: the bride's trousseau, the child's vaccines, the family's medicines. */
class PhoneAppsCopyFamily
{
    public static function brideTrousseau(): array
    {
        return [
            'slug' => 'bride-trousseau-app',
            'name_ar' => 'جهازي: قايمة جهاز العروسة',
            'name_en' => 'Gehazy: Bride\'s Trousseau List',
            'colors' => ['accent' => '#be185d', 'ink' => '#3b0a1f'],
            'ar' => [
                'tagline' => 'قايمة الجهاز كلها على موبايلك: اتشرى إيه وفاضل إيه، والميزانية، ومين دفع إيه.',
                'kicker' => 'لكل عروسة وأمها',
                'headline' => 'الجهاز كله في جيبك، من المطبخ للمفروشات.',
                'subheadline' => 'قايمة جاهزة أوضة أوضة تعدّل عليها، وتعرف اتشرى إيه وفاضل إيه، والفلوس راحت فين، ونصيب العروسة ونصيب العريس.',
                'who' => 'العروسة وأهلها وهما بيجهزوا البيت قبل الفرح، والعريس كمان لو عايز يتابع نصيبه.',
                'problems_kicker' => 'مشاكل الجهاز',
                'problems_title' => 'ليه الجهاز بيتعب البيت كله؟',
                'problems' => [
                    ['icon' => 'box', 'title' => 'قايمة طويلة', 'body' => 'مطبخ وأجهزة ومفروشات وحمام، ومحدش فاكر اتشرى إيه ولسه إيه.'],
                    ['icon' => 'calculator', 'title' => 'الميزانية بتطير', 'body' => 'كل حاجة بتتشترى بسعر غير اللي في الدماغ، ومحدش عارف وصلنا لفين.'],
                    ['icon' => 'users', 'title' => 'مين دفع إيه؟', 'body' => 'الاتفاق بين العروسة والعريس بيتلخبط مع كل حاجة بتتشترى.'],
                ],
                'showcase_title' => 'الجهاز خطوة بخطوة',
                'showcase' => [
                    ['title' => 'العد التنازلي والتقدم', 'body' => 'فاضل كام يوم على الفرح، واتشرى كام حاجة من كام، واتصرف كام من الميزانية.'],
                    ['title' => 'الأقسام والحاجات', 'body' => 'كل حاجة بسعرها المتوقع واللي اتشترت بيه، ومين بيدفعها، ولو اتأجلت.'],
                    ['title' => 'الميزانية وقايمة المشتريات', 'body' => 'الميزانية لكل قسم ولكل طرف، وقايمة اللي لسه تتبعت على واتساب لأي حد نازل يشتري.'],
                ],
                'pillars_title' => 'جهاز منظم من غير خناق',
                'pillars' => [
                    ['icon' => 'check', 'title' => 'قايمة مصرية جاهزة', 'body' => 'أقسام وحاجات زي اللي في كل بيت مصري، وتضيف أو تشيل براحتك.'],
                    ['icon' => 'users', 'title' => 'نصيب كل طرف', 'body' => 'العروسة وأهلها أو العريس أو مشترك بنسبة، والحساب لكل طرف واضح.'],
                    ['icon' => 'file', 'title' => 'قايمة للطباعة', 'body' => 'قايمة الجهاز بالأسعار PDF، وقايمة باللي اتشرى وقيمته تساعدك وانت بتكتب قايمة المنقولات.'],
                ],
                'metrics' => [['value' => '3', 'label' => 'أطراف للدفع: العروسة، العريس، ومشترك بنسبة']],
                'details' => ['جهازي بيحسب الميزانية لكل قسم ولكل طرف، والمشترك بيتقسم بالنسبة اللي تكتبها. القايمة اللي بيطلعها التطبيق مساعدة بس، مش ورقة رسمية: قايمة المنقولات الرسمية بتتكتب وتتمضي زي ما هي عادةً.'],
                'list' => [
                    'قايمة جاهزة بالأقسام والحاجات تعدّل عليها',
                    'لكل حاجة: السعر المتوقع، وسعر الشرا، والمحل، والأولوية، ومين بيدفع',
                    'عد تنازلي للفرح ونسبة اللي اتشرى',
                    'الميزانية لكل قسم ولكل طرف، والأقسام اللي عدّت الميزانية',
                    'قايمة مشتريات تتبعت على واتساب',
                    'قايمة الجهاز PDF، وقايمة باللي اتشرى وقيمته',
                    'تنبيهات قبل الفرح وقبل ميعاد شرا أي حاجة',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'القايمة اللي بيطلعها التطبيق دي قايمة منقولات رسمية؟', 'a' => 'لا، دي قايمة مساعدة بالحاجات وقيمها. قايمة المنقولات الرسمية بتتكتب وتتمضي زي العادة.'],
                    ['q' => 'ينفع أمي وأنا نتابع مع بعض؟', 'a' => 'كل موبايل بياناته لوحده. تقدري تبعتي قايمة المشتريات على واتساب، أو تعملي نسخة احتياطية وتفتحيها على موبايل تاني.'],
                ],
                'cta_title' => 'جاهزة تنظمي جهازك؟',
            ],
            'en' => [
                'tagline' => 'The whole trousseau list on your phone: what was bought and what is left, the budget, and who paid for what.',
                'kicker' => 'For every bride and her mother',
                'headline' => 'The whole trousseau in your pocket, from the kitchen to the linens.',
                'subheadline' => 'A ready list room by room that you can edit. Know what was bought and what is left, where the money went, and the bride\'s and the groom\'s shares.',
                'who' => 'The bride and her family preparing the home before the wedding, and the groom too if he wants to follow his share.',
                'problems_kicker' => 'Trousseau problems',
                'problems_title' => 'Why does the trousseau wear out the whole family?',
                'problems' => [
                    ['icon' => 'box', 'title' => 'A long list', 'body' => 'Kitchen, appliances, linens and bathroom, and nobody remembers what was bought and what is left.'],
                    ['icon' => 'calculator', 'title' => 'The budget runs away', 'body' => 'Everything costs more than expected, and nobody knows where the total stands.'],
                    ['icon' => 'users', 'title' => 'Who paid for what?', 'body' => 'The agreement between the bride\'s side and the groom gets mixed up with every purchase.'],
                ],
                'showcase_title' => 'The trousseau step by step',
                'showcase' => [
                    ['title' => 'Countdown and progress', 'body' => 'Days left to the wedding, items bought out of all, and money spent out of the budget.'],
                    ['title' => 'Sections and items', 'body' => 'Each item with its planned price, what it was bought for, who pays, and whether it was postponed.'],
                    ['title' => 'Budget and shopping list', 'body' => 'The budget per section and per side, and the list of what is left, sent on WhatsApp to whoever goes shopping.'],
                ],
                'pillars_title' => 'An organized trousseau with no arguments',
                'pillars' => [
                    ['icon' => 'check', 'title' => 'A ready Egyptian list', 'body' => 'Sections and items like in every Egyptian home, and you add or remove as you like.'],
                    ['icon' => 'users', 'title' => 'Each side\'s share', 'body' => 'The bride\'s side, the groom, or shared by a percentage, with a clear account for each side.'],
                    ['icon' => 'file', 'title' => 'A list to print', 'body' => 'The trousseau list with prices as PDF, and a list of bought items and their values to help when writing the official list.'],
                ],
                'metrics' => [['value' => '3', 'label' => 'Payers: the bride, the groom, and shared by a percentage']],
                'details' => ['Gehazy works out the budget per section and per side, and splits shared items by the percentage you set. The list the app makes is a helper, not an official paper: the official list of household goods is written and signed as usual.'],
                'list' => [
                    'A ready list of sections and items to edit',
                    'For each item: planned price, bought price, shop, priority and who pays',
                    'A wedding countdown and the share bought',
                    'The budget per section and per side, and sections over budget',
                    'A shopping list sent on WhatsApp',
                    'The trousseau list as PDF, and a list of bought items and their values',
                    'Reminders before the wedding and before an item\'s buy-by date',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'Is the list the app makes an official document?', 'a' => 'No, it is a helper list of items and their values. The official list is written and signed as usual.'],
                    ['q' => 'Can my mother and I follow it together?', 'a' => 'Each phone has its own data. You can send the shopping list on WhatsApp, or make a backup and open it on another phone.'],
                ],
                'cta_title' => 'Ready to organize your trousseau?',
            ],
        ];
    }

    public static function childVaccines(): array
    {
        return [
            'slug' => 'child-vaccines-app',
            'name_ar' => 'تطعيماتي: تطعيمات الطفل',
            'name_en' => 'Tateemati: Child Vaccines',
            'colors' => ['accent' => '#0f766e', 'ink' => '#062b28'],
            'ar' => [
                'tagline' => 'تطعيمات طفلك ومواعيدها وتنبيه قبلها، ووزنه وطوله وزيارات الدكتور، على موبايلك.',
                'kicker' => 'لكل أم وأب',
                'headline' => 'متفوّتيش تطعيمة لطفلك تاني.',
                'subheadline' => 'جدول التطعيمات الإجبارية في مصر محسوب من يوم ميلاد طفلك، وتنبيه قبل كل ميعاد، وتسجيل اللي اتعمل فين وإمتى، ووزنه وطوله.',
                'who' => 'الأم والأب، لطفل واحد أو أكتر، من أول يوم ولحد آخر تطعيمة.',
                'problems_kicker' => 'مشاكل التطعيمات',
                'problems_title' => 'ليه التطعيمات بتقلق؟',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'ميعاد بيفوت', 'body' => 'مع الشغل والبيت، ميعاد التطعيمة ممكن يعدّي من غير ما تاخدي بالك.'],
                    ['icon' => 'file', 'title' => 'الكارت بيضيع', 'body' => 'كارت التطعيم الورق بيضيع أو بيتقطع، ومحدش فاكر اتعمل إيه.'],
                    ['icon' => 'chart', 'title' => 'الوزن والطول', 'body' => 'الدكتور بيسأل عن الوزن الأخير، والأرقام متفرقة في كل حتة.'],
                ],
                'showcase_title' => 'صحة طفلك في مكان واحد',
                'showcase' => [
                    ['title' => 'الرئيسية', 'body' => 'تطعيمات الأسبوع ده، والمتأخر بلون واضح، والتطعيمة الجاية لكل طفل.'],
                    ['title' => 'جدول الطفل', 'body' => 'كل التطعيمات بمواعيدها، واللي اتعمل بتاريخه ومكانه، وتطعيمات اختيارية تضيفها بضغطة.'],
                    ['title' => 'النمو والدكتور', 'body' => 'الوزن والطول ومحيط الراس برسم بسيط، وزيارات الدكتور والزيارة الجاية.'],
                ],
                'pillars_title' => 'اطمني على مواعيد طفلك',
                'pillars' => [
                    ['icon' => 'clock', 'title' => 'تنبيه قبل الميعاد', 'body' => 'تنبيه قبل التطعيمة بكام يوم ويوم الميعاد، في الساعة اللي تختاريها.'],
                    ['icon' => 'check', 'title' => 'جدول مصري', 'body' => 'التطعيمات الإجبارية محسوبة من تاريخ الميلاد، وتقدري تعدّلي أي ميعاد.'],
                    ['icon' => 'file', 'title' => 'ملف للدكتور', 'body' => 'سجل التطعيمات والنمو PDF تبعتيه على واتساب للدكتور أو للجدة.'],
                ],
                'metrics' => [['value' => '18', 'label' => 'شهر: التطعيمات الإجبارية من الولادة لحد سنة ونص']],
                'details' => ['تطعيماتي بيحسب مواعيد التطعيمات الإجبارية من تاريخ الميلاد، وكل ميعاد ممكن يتعدّل. التطبيق مساعد للتذكير بس: المرجع الرسمي هو كارت التطعيم ومكتب الصحة أو دكتور الأطفال، والمواعيد ممكن تتغير.'],
                'list' => [
                    'أكتر من طفل، وعمر كل طفل والتطعيمة الجاية',
                    'التطعيمات الإجبارية محسوبة من تاريخ الميلاد ومواعيدها بتتعدّل',
                    'تسجيل اللي اتعمل بالتاريخ والمكان والملاحظات',
                    'تطعيمات اختيارية تضيفها بضغطة',
                    'تنبيهات قبل الميعاد ويوم الميعاد',
                    'الوزن والطول ومحيط الراس برسم بسيط',
                    'زيارات الدكتور والزيارة الجاية',
                    'سجل التطعيمات والنمو PDF، ونسخة احتياطية',
                ],
                'faq' => [
                    ['q' => 'المواعيد دي مضمونة؟', 'a' => 'دي مواعيد الجدول المعروف، والتطبيق بيقول بوضوح إن المرجع هو كارت التطعيم ومكتب الصحة ودكتور الأطفال. تقدري تعدّلي أي ميعاد.'],
                    ['q' => 'التطبيق بيدي نصايح طبية؟', 'a' => 'لا، هو بيفكّر ويسجّل بس. أي قرار طبي من الدكتور.'],
                ],
                'cta_title' => 'جاهزة تطمني على تطعيمات طفلك؟',
            ],
            'en' => [
                'tagline' => 'Your child\'s vaccines and their dates with a reminder before each, plus weight, height and doctor visits, on your phone.',
                'kicker' => 'For every mother and father',
                'headline' => 'Never miss your child\'s vaccine again.',
                'subheadline' => 'Egypt\'s compulsory vaccine schedule worked out from your child\'s birth date, a reminder before each date, a record of where and when each was given, and weight and height.',
                'who' => 'Mothers and fathers, of one child or more, from the first day to the last vaccine.',
                'problems_kicker' => 'Vaccine worries',
                'problems_title' => 'Why do vaccines cause worry?',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'A date slips by', 'body' => 'With work and home, a vaccine date can pass without you noticing.'],
                    ['icon' => 'file', 'title' => 'The card gets lost', 'body' => 'The paper vaccination card gets lost or torn, and nobody remembers what was given.'],
                    ['icon' => 'chart', 'title' => 'Weight and height', 'body' => 'The doctor asks for the last weight, and the numbers are scattered everywhere.'],
                ],
                'showcase_title' => 'Your child\'s health in one place',
                'showcase' => [
                    ['title' => 'Home', 'body' => 'This week\'s vaccines, late ones in a clear colour, and the next vaccine for each child.'],
                    ['title' => 'The child\'s schedule', 'body' => 'All vaccines with their dates, the ones given with date and place, and optional vaccines added in one tap.'],
                    ['title' => 'Growth and the doctor', 'body' => 'Weight, height and head size with a simple chart, and doctor visits with the next one.'],
                ],
                'pillars_title' => 'Rest easy about your child\'s dates',
                'pillars' => [
                    ['icon' => 'clock', 'title' => 'A reminder before', 'body' => 'A reminder some days before a vaccine and on the day, at the hour you choose.'],
                    ['icon' => 'check', 'title' => 'The Egyptian schedule', 'body' => 'Compulsory vaccines worked out from the birth date, and you can edit any date.'],
                    ['icon' => 'file', 'title' => 'A file for the doctor', 'body' => 'The vaccine and growth record as PDF, sent on WhatsApp to the doctor or the grandmother.'],
                ],
                'metrics' => [['value' => '18', 'label' => 'Months: compulsory vaccines from birth to a year and a half']],
                'details' => ['Tateemati works out the compulsory vaccine dates from the birth date, and every date can be edited. The app only reminds: the official reference is the vaccination card and the health office or pediatrician, and schedules can change.'],
                'list' => [
                    'Several children, each with their age and next vaccine',
                    'Compulsory vaccines worked out from the birth date, with editable dates',
                    'A record of each vaccine given, with date, place and notes',
                    'Optional vaccines added in one tap',
                    'Reminders before the date and on the day',
                    'Weight, height and head size with a simple chart',
                    'Doctor visits and the next visit',
                    'The vaccine and growth record as PDF, and backup',
                ],
                'faq' => [
                    ['q' => 'Are these dates guaranteed?', 'a' => 'They follow the known schedule, and the app says plainly that the reference is the vaccination card, the health office and the pediatrician. You can edit any date.'],
                    ['q' => 'Does the app give medical advice?', 'a' => 'No, it only reminds and records. Any medical decision is the doctor\'s.'],
                ],
                'cta_title' => 'Ready to rest easy about your child\'s vaccines?',
            ],
        ];
    }

    public static function homeMedicines(): array
    {
        return [
            'slug' => 'home-medicines-app',
            'name_ar' => 'دوايا: أدوية البيت',
            'name_en' => 'Dawaya: Family Medicines',
            'colors' => ['accent' => '#0369a1', 'ink' => '#05223a'],
            'ar' => [
                'tagline' => 'مواعيد أدوية البيت كله وتنبيه بكل جرعة، والدوا اللي قرّب يخلص، وتقرير للدكتور.',
                'kicker' => 'لأدوية بابا وماما وكل البيت',
                'headline' => 'كل جرعة في ميعادها، ومحدش ينسى.',
                'subheadline' => 'سجّل أدوية كل فرد في البيت بمواعيدها، وتنبيه بكل جرعة، ودوس "خدتها" بضغطة. والتطبيق يقولك الدوا اللي قرّب يخلص، ويطلّع تقرير للدكتور.',
                'who' => 'اللي بيتابع أدوية أبوه وأمه الكبار، أو أدويته هو، للضغط والسكر والقلب أو أي كورس علاج.',
                'problems_kicker' => 'مشاكل الأدوية',
                'problems_title' => 'ليه الأدوية بتتلخبط؟',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'جرعة بتتنسي', 'body' => 'كذا دوا بكذا ميعاد، وسهل جرعة تتنسي أو تتاخد مرتين.'],
                    ['icon' => 'box', 'title' => 'الدوا بيخلص فجأة', 'body' => 'العلبة بتخلص ليلة الجمعة والصيدلية بعيدة.'],
                    ['icon' => 'message', 'title' => 'الدكتور بيسأل', 'body' => 'بياخد إيه بالظبط ومن إمتى؟ وكان منتظم ولا لأ؟'],
                ],
                'showcase_title' => 'أدوية البيت في مكان واحد',
                'showcase' => [
                    ['title' => 'النهارده', 'body' => 'جرعات النهارده لكل البيت حسب الساعة، وزرارين كبار: خدتها وفوّتها، والمتأخر بلون واضح.'],
                    ['title' => 'أدوية كل فرد', 'body' => 'الدوا بشكله وجرعته ومواعيده، كل يوم أو كل كام يوم، وكورس ليه آخر.'],
                    ['title' => 'الانتظام والنواقص', 'body' => 'خد كام جرعة من كام، والأدوية اللي قرّبت تخلص في رسالة واتساب للصيدلية.'],
                ],
                'pillars_title' => 'اطمن على أدوية أهلك',
                'pillars' => [
                    ['icon' => 'clock', 'title' => 'تنبيه بكل جرعة', 'body' => 'تنبيه في ميعاد كل جرعة باسم الشخص والدوا، حتى والتطبيق مقفول.'],
                    ['icon' => 'box', 'title' => 'قبل ما يخلص', 'body' => 'التطبيق بيعد الأقراص اللي فاضلة وينبهك قبل ما الدوا يخلص بكام يوم.'],
                    ['icon' => 'file', 'title' => 'تقرير للدكتور', 'body' => 'الأدوية الحالية والانتظام آخر 30 يوم PDF تبعته للدكتور.'],
                ],
                'metrics' => [['value' => '30', 'label' => 'يوم انتظام في تقرير الدكتور']],
                'details' => ['دوايا بيفكّر ويسجّل بس. الجرعات وأي تغيير فيها قرار الدكتور، والتطبيق مش بيدي نصايح طبية. التنبيهات شغالة من غير إنترنت، وبترجع لوحدها بعد ما الموبايل يتقفل ويفتح.'],
                'list' => [
                    'أكتر من شخص، ولكل واحد ملاحظاته (حساسية، أمراض)',
                    'الدوا بشكله وجرعته ومواعيده، كل يوم أو كل كام يوم أو أيام معينة',
                    'كورس علاج بتاريخ بداية ونهاية',
                    'جرعات النهارده وزرار خدتها أو فوّتها',
                    'تنبيه بكل جرعة',
                    'عدّ الأقراص وتنبيه قبل ما الدوا يخلص، ورسالة للصيدلية',
                    'الانتظام آخر 7 و30 يوم',
                    'تقرير للدكتور PDF، ونسخة احتياطية',
                ],
                'faq' => [
                    ['q' => 'التطبيق بيحدد الجرعة؟', 'a' => 'لا، انت بتكتب الجرعة اللي الدكتور قالها، والتطبيق بيفكّر ويسجّل بس.'],
                    ['q' => 'التنبيه بيوصل والتطبيق مقفول؟', 'a' => 'أيوه، التنبيهات متسجلة على الموبايل نفسه، وبترجع لوحدها بعد إعادة التشغيل.'],
                ],
                'cta_title' => 'جاهز تطمن على أدوية البيت؟',
            ],
            'en' => [
                'tagline' => 'The whole family\'s medicine times with a reminder for each dose, medicines running low, and a report for the doctor.',
                'kicker' => 'For mum, dad and the whole home',
                'headline' => 'Every dose on time, and nobody forgets.',
                'subheadline' => 'Record each family member\'s medicines with their times, get a reminder for each dose, and tap "Taken" in one touch. The app tells you what is running low and makes a report for the doctor.',
                'who' => 'Anyone following their elderly parents\' medicines, or their own, for blood pressure, diabetes, the heart, or any course of treatment.',
                'problems_kicker' => 'Medicine problems',
                'problems_title' => 'Why do medicines get mixed up?',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'A forgotten dose', 'body' => 'Several medicines at several times, and a dose is easily forgotten or taken twice.'],
                    ['icon' => 'box', 'title' => 'It runs out suddenly', 'body' => 'The box runs out on a Thursday night and the pharmacy is far.'],
                    ['icon' => 'message', 'title' => 'The doctor asks', 'body' => 'What exactly is being taken, and since when? Was it taken regularly?'],
                ],
                'showcase_title' => 'The home\'s medicines in one place',
                'showcase' => [
                    ['title' => 'Today', 'body' => 'Today\'s doses for everyone by the hour, two big buttons: Taken and Skipped, and late ones in a clear colour.'],
                    ['title' => 'Each person\'s medicines', 'body' => 'Each medicine with its form, dose and times, daily or every few days, and courses with an end.'],
                    ['title' => 'Regularity and running low', 'body' => 'How many doses were taken out of how many, and medicines running low in a WhatsApp message to the pharmacy.'],
                ],
                'pillars_title' => 'Rest easy about your family\'s medicines',
                'pillars' => [
                    ['icon' => 'clock', 'title' => 'A reminder for each dose', 'body' => 'A reminder at each dose time with the person\'s and the medicine\'s name, even with the app closed.'],
                    ['icon' => 'box', 'title' => 'Before it runs out', 'body' => 'The app counts the pills left and warns you some days before a medicine runs out.'],
                    ['icon' => 'file', 'title' => 'A report for the doctor', 'body' => 'Current medicines and the last 30 days of regularity as PDF to send to the doctor.'],
                ],
                'metrics' => [['value' => '30', 'label' => 'Days of regularity in the doctor\'s report']],
                'details' => ['Dawaya only reminds and records. Doses and any change to them are the doctor\'s decision, and the app gives no medical advice. Reminders work without internet and come back by themselves after the phone restarts.'],
                'list' => [
                    'Several people, each with notes (allergies, conditions)',
                    'Each medicine with form, dose and times: daily, every few days or chosen days',
                    'A course of treatment with a start and end date',
                    'Today\'s doses with Taken or Skipped',
                    'A reminder for each dose',
                    'Pill counting, a warning before it runs out, and a message to the pharmacy',
                    'Regularity over the last 7 and 30 days',
                    'A report for the doctor as PDF, and backup',
                ],
                'faq' => [
                    ['q' => 'Does the app decide the dose?', 'a' => 'No, you type the dose the doctor gave, and the app only reminds and records.'],
                    ['q' => 'Does the reminder arrive with the app closed?', 'a' => 'Yes, reminders are set on the phone itself and come back by themselves after a restart.'],
                ],
                'cta_title' => 'Ready to rest easy about the home\'s medicines?',
            ],
        ];
    }
}

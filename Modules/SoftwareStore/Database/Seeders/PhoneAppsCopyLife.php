<?php

namespace Modules\SoftwareStore\Database\Seeders;

/** Page text of the phone apps for daily life: study planner, Quran memorizing, diet and water, farm schedule. */
class PhoneAppsCopyLife
{
    public static function studyPlanner(): array
    {
        return [
            'slug' => 'study-planner-app',
            'name_ar' => 'مذاكرتي: جدول المذاكرة والحصص',
            'name_en' => 'Mozakrty: Study and Lessons Planner',
            'colors' => ['accent' => '#4f46e5', 'ink' => '#14123a'],
            'ar' => [
                'tagline' => 'جدول الحصص والمذاكرة، ومواعيد الصلاة، وعداد بومودورو للتركيز، على موبايل الطالب.',
                'kicker' => 'لكل طالب، وخصوصاً الثانوية العامة',
                'headline' => 'يومك كله قدامك: حصص ومذاكرة وصلاة.',
                'subheadline' => 'جدول الأسبوع بالحصص والسناتر ومواعيد المذاكرة، ومواعيد الصلاة في محافظتك، وعداد تركيز يحسب ذاكرت كام دقيقة في كل مادة.',
                'who' => 'طلاب الإعدادي والثانوي والجامعة، وأولياء الأمور اللي عايزين يرتبوا يوم ولادهم.',
                'problems_kicker' => 'مشاكل المذاكرة',
                'problems_title' => 'ليه اليوم بيضيع من غير مذاكرة؟',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'حصص كتير ومواعيد متلخبطة', 'body' => 'كل مادة في سنتر وميعاد، وحصة بتفوت أو تتأخر عليها.'],
                    ['icon' => 'zap', 'title' => 'الموبايل بيسرق الوقت', 'body' => 'تقعد تذاكر ساعة، تلاقي نص الساعة راح في الموبايل.'],
                    ['icon' => 'chart', 'title' => 'مش عارف ذاكرت قد إيه', 'body' => 'مادة واخدة وقتك كله ومادة تانية مهملة من غير ما تاخد بالك.'],
                ],
                'showcase_title' => 'اليوم والأسبوع والتركيز',
                'showcase' => [
                    ['title' => 'النهارده بالترتيب', 'body' => 'الصلاة الجاية وفاضل عليها قد إيه، وبعدها حصصك ومذاكرتك وصلواتك بالساعة.'],
                    ['title' => 'جدول الأسبوع', 'body' => 'من السبت للجمعة: كل حصة بالمادة والمدرس والسنتر، وكل ميعاد مذاكرة بمدته.'],
                    ['title' => 'عداد التركيز', 'body' => '25 دقيقة تركيز على مادة وبعدها راحة، وكل جلسة بتتسجل للمادة بتاعتها.'],
                ],
                'pillars_title' => 'مذاكرة منظمة من غير زن',
                'pillars' => [
                    ['icon' => 'clock', 'title' => 'مواعيد الصلاة من غير نت', 'body' => 'محسوبة على الموبايل بطريقة الهيئة المصرية العامة للمساحة، لكل محافظات مصر.'],
                    ['icon' => 'message', 'title' => 'تنبيه قبل الحصة', 'body' => 'قبل الحصة بالوقت اللي تختاره، وعند ميعاد المذاكرة، وعند كل صلاة.'],
                    ['icon' => 'chart', 'title' => 'دقايقك لكل مادة', 'body' => 'جلسات النهارده، وأيام التركيز ورا بعض، ودقايق كل مادة في آخر 7 أيام.'],
                ],
                'metrics' => [['value' => '27', 'label' => 'محافظة بمواعيد الصلاة بتاعتها']],
                'details' => ['مواعيد الصلاة بتتحسب على الموبايل نفسه من موقع عاصمة المحافظة، فممكن تفرق دقيقة أو اتنين عن مسجد جنبك. عداد التركيز بيكمّل حتى لو قفلت التطبيق، وبيجيلك إشعار لما يخلص.'],
                'list' => [
                    'جدول أسبوعي للحصص والمذاكرة، والسبت أول الأسبوع',
                    'لكل حصة: المادة والأيام والساعة والمدة والمدرس أو السنتر',
                    'مواد بألوان تعرفها بيها في الجدول',
                    'مواعيد الصلاة لـ 27 محافظة والصلاة الجاية بعدّاد',
                    'عداد بومودورو: 25 أو 45 أو 50 دقيقة، وراحة 5 أو 10 أو 15',
                    'دقايق المذاكرة لكل مادة في آخر 7 أيام',
                    'تنبيهات قبل الحصة وعند المذاكرة والصلاة',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'مواعيد الصلاة محتاجة نت؟', 'a' => 'لا، بتتحسب على الموبايل نفسه. بس بتختار محافظتك مرة واحدة من الإعدادات.'],
                    ['q' => 'لو قفلت التطبيق والعداد شغال؟', 'a' => 'العداد بيكمّل، وبيجيلك إشعار لما الجلسة تخلص، والجلسة بتتسجل لما تفتح التطبيق.'],
                ],
                'cta_title' => 'جاهز ترتّب مذاكرتك؟',
            ],
            'en' => [
                'tagline' => 'The lessons and study timetable, prayer times, and a pomodoro focus timer, on the student\'s phone.',
                'kicker' => 'For every student, especially in the final secondary year',
                'headline' => 'Your whole day in front of you: lessons, study and prayer.',
                'subheadline' => 'The week\'s timetable with lessons, centres and study times, the prayer times of your governorate, and a focus timer that counts your minutes per subject.',
                'who' => 'Preparatory, secondary and university students, and parents who want to organize their children\'s day.',
                'problems_kicker' => 'Study problems',
                'problems_title' => 'Why does the day go by without studying?',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'Many lessons, mixed-up times', 'body' => 'Every subject at a different centre and time, and a lesson gets missed or you arrive late.'],
                    ['icon' => 'zap', 'title' => 'The phone steals the time', 'body' => 'You sit to study for an hour, and half of it goes on the phone.'],
                    ['icon' => 'chart', 'title' => 'No idea how much you studied', 'body' => 'One subject takes all your time and another is left behind without you noticing.'],
                ],
                'showcase_title' => 'The day, the week and the focus',
                'showcase' => [
                    ['title' => 'Today in order', 'body' => 'The next prayer and how long until it, then your lessons, study and prayers by the hour.'],
                    ['title' => 'The week\'s timetable', 'body' => 'Saturday to Friday: each lesson with its subject, teacher and centre, and each study block with its length.'],
                    ['title' => 'The focus timer', 'body' => '25 minutes of focus on one subject, then a break, and every session is saved under its subject.'],
                ],
                'pillars_title' => 'Organized studying without nagging',
                'pillars' => [
                    ['icon' => 'clock', 'title' => 'Prayer times with no internet', 'body' => 'Worked out on the phone with the Egyptian General Authority of Survey method, for every governorate.'],
                    ['icon' => 'message', 'title' => 'A reminder before the lesson', 'body' => 'Before each lesson by the time you choose, at study time, and at every prayer.'],
                    ['icon' => 'chart', 'title' => 'Your minutes per subject', 'body' => 'Today\'s sessions, focus days in a row, and each subject\'s minutes over the last 7 days.'],
                ],
                'metrics' => [['value' => '27', 'label' => 'Governorates, each with its own prayer times']],
                'details' => ['Prayer times are worked out on the phone from the governorate capital\'s location, so they can differ by a minute or two from a mosque near you. The focus timer keeps going when the app is closed and sends a notification when it ends.'],
                'list' => [
                    'A weekly timetable of lessons and study, starting on Saturday',
                    'For each lesson: subject, days, time, length and teacher or centre',
                    'Coloured subjects you can spot in the timetable',
                    'Prayer times for 27 governorates and a countdown to the next prayer',
                    'A pomodoro timer: 25, 45 or 50 minutes, with a 5, 10 or 15 minute break',
                    'Study minutes per subject over the last 7 days',
                    'Reminders before lessons, at study time and at prayer times',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'Do the prayer times need the internet?', 'a' => 'No, they are worked out on the phone. You choose your governorate once in the settings.'],
                    ['q' => 'What if I close the app while the timer runs?', 'a' => 'The timer keeps going, a notification comes when the session ends, and the session is saved when you open the app.'],
                ],
                'cta_title' => 'Ready to organize your studying?',
            ],
        ];
    }

    public static function quranMemorizer(): array
    {
        return [
            'slug' => 'quran-memorizer-app',
            'name_ar' => 'حافظ: ورد حفظ القرآن',
            'name_en' => 'Hafez: Daily Quran Memorizing',
            'colors' => ['accent' => '#0f766e', 'ink' => '#05302c'],
            'ar' => [
                'tagline' => 'كل يوم إشعار بالآيات اللي هتحفظها، وبعد ما تحفظ التطبيق يختبرك قبل ما تنتقل للي بعدها.',
                'kicker' => 'لكل حد عايز يحفظ القرآن',
                'headline' => 'وردك كل يوم، واختبار قبل ما تكمّل.',
                'subheadline' => 'اختار تبدأ منين وكام آية في اليوم، والتطبيق يبعتلك وردك الصبح، ويختبرك بالليل، ويرجّعلك اللي حفظته للمراجعة في ميعادها.',
                'who' => 'الكبير والصغير اللي بيحفظ لوحده، وأولياء الأمور اللي عايزين ولادهم يحفظوا بانتظام.',
                'problems_kicker' => 'مشاكل الحفظ',
                'problems_title' => 'ليه الحفظ بيقف في النص؟',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'مفيش ورد ثابت', 'body' => 'يوم تحفظ كتير ويوم مفيش، وبعد أسبوع الحفظ يقف.'],
                    ['icon' => 'refresh', 'title' => 'الحفظ القديم بيروح', 'body' => 'من غير مراجعة، اللي اتحفظ من شهر بيتنسي.'],
                    ['icon' => 'check', 'title' => 'مش متأكد إنك حفظت', 'body' => 'بتقرا الآيات وتحس إنك حفظتها، ولما تسمّع تلاقي نفسك ناسي.'],
                ],
                'showcase_title' => 'ورد واختبار ومراجعة',
                'showcase' => [
                    ['title' => 'ورد النهارده', 'body' => 'الآيات اللي هتحفظها النهارده، والمراجعة اللي عليك، وأيام الحفظ ورا بعض.'],
                    ['title' => 'الاختبار', 'body' => 'كمّل الآية، والكلمة الناقصة، وإيه الآية اللي بعدها. تنجح بـ 80% وتنتقل للي بعدها.'],
                    ['title' => 'تقدّمك', 'body' => 'حفظت كام آية وكام سورة، ونسبتها من القرآن، وميعاد مراجعة كل جزء حفظته.'],
                ],
                'pillars_title' => 'حفظ ثابت يفضل معاك',
                'pillars' => [
                    ['icon' => 'message', 'title' => 'إشعار كل يوم', 'body' => 'الصبح بوردك وأول كلماته، وبالليل يفكّرك تختبر نفسك لو لسه.'],
                    ['icon' => 'check', 'title' => 'اختبار قبل ما تكمّل', 'body' => 'الورد مش بيتغيّر غير لما تنجح في اختباره، فمفيش آيات بتعدّي من غير حفظ.'],
                    ['icon' => 'refresh', 'title' => 'مراجعة في ميعادها', 'body' => 'اللي حفظته بيرجعلك بعد يوم و3 و7 و14 و30 يوم عشان يثبت.'],
                ],
                'metrics' => [['value' => '6236', 'label' => 'آية، المصحف كامل على الموبايل من غير نت']],
                'details' => ['نص القرآن من مشروع تنزيل زي ما هو بالظبط، ومتخزّن على الموبايل. التطبيق بيساعدك تنظّم حفظك وتختبر نفسك، بس مش بديل عن الشيخ أو المحفّظ اللي يسمّعلك ويصحّح تلاوتك.'],
                'list' => [
                    'تبدأ من أول المصحف أو من آخره (جزء عمّ)',
                    'تختار كام آية في اليوم: 3 أو 5 أو 7 أو 10 أو 15',
                    'الورد عمره ما بيعدّي آخر السورة',
                    'شاشة حفظ بخط كبير، وتخبّي أي آية عشان تسمّعها',
                    'اختبار: كمّل الآية، والكلمة الناقصة، وإيه الآية اللي بعدها',
                    'مراجعة بعد 1 و3 و7 و14 و30 يوم',
                    'إشعار الصبح بالورد وإشعار بالليل للاختبار، وأيام إجازة تختارها',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'لو مذاكرتش يوم، الورد هيعدّي؟', 'a' => 'لا، الورد بيفضل زي ما هو لحد ما تنجح في اختباره، فمفيش آيات بتفوتك.'],
                    ['q' => 'التطبيق بيسمع صوتي؟', 'a' => 'لا، انت بتسمّع لنفسك وتكشف الآية وتقيّم نفسك، وباقي الأسئلة اختيارات بتتصحح لوحدها.'],
                ],
                'cta_title' => 'جاهز تبدأ وردك؟',
            ],
            'en' => [
                'tagline' => 'A daily notification with the ayahs to memorize, and after you memorize them the app tests you before you move on.',
                'kicker' => 'For anyone who wants to memorize the Quran',
                'headline' => 'Your daily portion, and a test before you continue.',
                'subheadline' => 'Choose where to start and how many ayahs a day. The app sends your portion in the morning, tests you in the evening, and brings back what you memorized for review on time.',
                'who' => 'Adults and children memorizing on their own, and parents who want their children to memorize regularly.',
                'problems_kicker' => 'Memorizing problems',
                'problems_title' => 'Why does memorizing stop halfway?',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'No fixed portion', 'body' => 'One day you memorize a lot and another day nothing, and after a week it stops.'],
                    ['icon' => 'refresh', 'title' => 'Old memorizing fades', 'body' => 'Without review, what you memorized a month ago is forgotten.'],
                    ['icon' => 'check', 'title' => 'Not sure you memorized it', 'body' => 'You read the ayahs and feel you know them, then find you forgot them when you recite.'],
                ],
                'showcase_title' => 'Portion, test and review',
                'showcase' => [
                    ['title' => 'Today\'s portion', 'body' => 'The ayahs to memorize today, the reviews due, and your days in a row.'],
                    ['title' => 'The test', 'body' => 'Complete the ayah, the missing word, and which ayah comes next. Pass with 80% and move on.'],
                    ['title' => 'Your progress', 'body' => 'Ayahs and surahs memorized, their share of the Quran, and the review date of each part.'],
                ],
                'pillars_title' => 'Steady memorizing that stays with you',
                'pillars' => [
                    ['icon' => 'message', 'title' => 'A notification every day', 'body' => 'In the morning with your portion and its first words, and in the evening a reminder to test yourself.'],
                    ['icon' => 'check', 'title' => 'A test before you continue', 'body' => 'The portion only changes after you pass its test, so no ayahs pass without being memorized.'],
                    ['icon' => 'refresh', 'title' => 'Review on time', 'body' => 'What you memorized comes back after 1, 3, 7, 14 and 30 days so it stays.'],
                ],
                'metrics' => [['value' => '6236', 'label' => 'Ayahs: the whole Quran on the phone, with no internet']],
                'details' => ['The Quran text comes unchanged from the Tanzil project (tanzil.net) and is kept on the phone. The app helps you organize your memorizing and test yourself, but it does not replace a teacher who listens to you and corrects your recitation.'],
                'list' => [
                    'Start from the beginning of the Mushaf or from its end (Juz Amma)',
                    'Choose how many ayahs a day: 3, 5, 7, 10 or 15',
                    'A portion never runs past the end of a surah',
                    'A memorizing screen in large text, where you hide any ayah to recite it',
                    'A test: complete the ayah, the missing word, and which ayah comes next',
                    'Review after 1, 3, 7, 14 and 30 days',
                    'A morning notification with the portion, an evening one for the test, and days off you choose',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'If I miss a day, does the portion move on?', 'a' => 'No, the portion stays the same until you pass its test, so no ayahs are skipped.'],
                    ['q' => 'Does the app listen to my voice?', 'a' => 'No, you recite to yourself, reveal the ayah and grade yourself; the other questions are choices graded by the app.'],
                ],
                'cta_title' => 'Ready to start your daily portion?',
            ],
        ];
    }

    public static function dietWater(): array
    {
        return [
            'slug' => 'diet-water-app',
            'name_ar' => 'رشاقة: الرجيم والمية والوزن',
            'name_en' => 'Reshaqa: Diet, Water and Weight',
            'colors' => ['accent' => '#ea580c', 'ink' => '#3a1405'],
            'ar' => [
                'tagline' => 'بيحسب السعرات اللي محتاجها، وعداد كل يوم للأكل والمية، ومتابعة وزنك لحد هدفك.',
                'kicker' => 'لكل حد عايز يخس أو يثبت وزنه',
                'headline' => 'أكلك ومياهك ووزنك في مكان واحد.',
                'subheadline' => 'اكتب طولك ووزنك وهدفك، والتطبيق يحسب سعراتك ومياهك، وانت تسجل أكلك من أكلات مصرية جاهزة وتشوف وزنك نازل إزاي.',
                'who' => 'اللي عامل رجيم أو عايز يثبت وزنه أو يزوده، واللي ناسي يشرب مية.',
                'problems_kicker' => 'مشاكل الرجيم',
                'problems_title' => 'ليه الرجيم بيقف بعد أسبوع؟',
                'problems' => [
                    ['icon' => 'calculator', 'title' => 'مش عارف تاكل قد إيه', 'body' => 'سعراتك كام في اليوم؟ والطبق ده فيه كام؟ من غير أرقام الرجيم تخمين.'],
                    ['icon' => 'clock', 'title' => 'المية بتتنسي', 'body' => 'اليوم يخلص وانت شارب كوبايتين بس.'],
                    ['icon' => 'chart', 'title' => 'الوزن مش باين بينزل', 'body' => 'الميزان بيطلع وينزل كل يوم، ومن غير رسم مش شايف إنك ماشي صح.'],
                ],
                'showcase_title' => 'يومك ووزنك',
                'showcase' => [
                    ['title' => 'عداد النهارده', 'body' => 'فاضلك كام سعر حراري من هدفك، وشربت كام كوباية مية من كام، ووجباتك.'],
                    ['title' => 'أكلات مصرية جاهزة', 'body' => 'فول وطعمية وكشري وفراخ ورز وفاكهة وحلويات، كل أكلة بسعراتها للحصة العادية.'],
                    ['title' => 'وزنك لحد هدفك', 'body' => 'رسم وزنك من أول يوم، ونزلت كام، وفاضلك كام على الوزن اللي عايزه.'],
                ],
                'pillars_title' => 'رجيم بالأرقام، مش بالتخمين',
                'pillars' => [
                    ['icon' => 'calculator', 'title' => 'سعراتك محسوبة', 'body' => 'من سنك وطولك ووزنك ونشاطك وهدفك، ومن غير ما تنزل تحت الحد الآمن.'],
                    ['icon' => 'message', 'title' => 'فكّرني أشرب', 'body' => 'تنبيه مية كل ساعة أو اتنين أو تلاتة من صحيانك لنومك، وتنبيه للوزن الصبح.'],
                    ['icon' => 'chart', 'title' => 'السجل', 'body' => 'متوسط آخر 7 و30 يوم، وأيام ورا بعض كنت فيها على هدفك في الأكل والمية.'],
                ],
                'metrics' => [['value' => '67', 'label' => 'أكلة مصرية جاهزة بسعراتها، وتضيف أكلاتك']],
                'details' => ['السعرات بتتحسب بمعادلة ميفلين سان جيور المعروفة، والهدف عمره ما بينزل عن 1200 سعر للستات و1500 للرجالة. التطبيق مش نصيحة طبية: الحامل والمرضعة والمريض واللي سنه أقل من 18 سنة يسألوا الدكتور الأول.'],
                'list' => [
                    'حساب السعرات ومؤشر كتلة الجسم والمية والبروتين',
                    'هدف: تخس أو تثبت أو تزيد، بسرعة تختارها',
                    'عداد يومي للسعرات والمية، ووجبات: فطار وغدا وعشا وسناك',
                    '67 أكلة مصرية بسعراتها، وبحث، وأكلاتك انت',
                    'متابعة الوزن برسم وخط للهدف',
                    'السجل: آخر 7 و30 يوم، وأيام ورا بعض على الهدف',
                    'تنبيهات المية والوزن وتسجيل الأكل',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'السعرات دي مظبوطة؟', 'a' => 'دي أرقام تقريبية للحصة العادية، كفاية عشان تمشي صح. لو عندك أكلة بسعرات مختلفة، ضيفها بأرقامك.'],
                    ['q' => 'ينفع لو عندي سكر أو ضغط؟', 'a' => 'التطبيق بيساعدك تتابع، بس الأكل المناسب لحالتك يحدده الدكتور.'],
                ],
                'cta_title' => 'جاهز تبدأ؟',
            ],
            'en' => [
                'tagline' => 'Works out the calories you need, gives a daily counter for food and water, and follows your weight to your goal.',
                'kicker' => 'For anyone who wants to lose or keep their weight',
                'headline' => 'Your food, water and weight in one place.',
                'subheadline' => 'Enter your height, weight and goal, and the app works out your calories and water. You log your food from ready Egyptian dishes and see how your weight goes down.',
                'who' => 'People on a diet, keeping or gaining weight, and anyone who forgets to drink water.',
                'problems_kicker' => 'Diet problems',
                'problems_title' => 'Why does a diet stop after a week?',
                'problems' => [
                    ['icon' => 'calculator', 'title' => 'No idea how much to eat', 'body' => 'How many calories a day? How many in this plate? Without numbers a diet is guesswork.'],
                    ['icon' => 'clock', 'title' => 'Water gets forgotten', 'body' => 'The day ends and you have drunk two glasses.'],
                    ['icon' => 'chart', 'title' => 'The weight loss does not show', 'body' => 'The scale goes up and down every day, and without a chart you cannot see you are on track.'],
                ],
                'showcase_title' => 'Your day and your weight',
                'showcase' => [
                    ['title' => 'Today\'s counter', 'body' => 'Calories left from your target, glasses of water out of your goal, and your meals.'],
                    ['title' => 'Ready Egyptian dishes', 'body' => 'Foul, taameya, koshari, chicken, rice, fruit and sweets, each with its calories for a usual portion.'],
                    ['title' => 'Your weight to your goal', 'body' => 'A chart of your weight from day one, how much you lost, and how much is left to your goal.'],
                ],
                'pillars_title' => 'A diet by numbers, not guesses',
                'pillars' => [
                    ['icon' => 'calculator', 'title' => 'Your calories worked out', 'body' => 'From your age, height, weight, activity and goal, never below a safe floor.'],
                    ['icon' => 'message', 'title' => 'Remind me to drink', 'body' => 'A water reminder every one, two or three hours from waking to sleep, and a morning weigh-in reminder.'],
                    ['icon' => 'chart', 'title' => 'The history', 'body' => 'Averages over 7 and 30 days, and days in a row on target for food and water.'],
                ],
                'metrics' => [['value' => '67', 'label' => 'Ready Egyptian dishes with calories, plus your own']],
                'details' => ['Calories are worked out with the well-known Mifflin-St Jeor formula, and the target never goes below 1200 for women and 1500 for men. The app is not medical advice: pregnant or breastfeeding women, sick people and anyone under 18 should ask a doctor first.'],
                'list' => [
                    'Calories, body mass index, water and protein worked out',
                    'A goal: lose, keep or gain, at a pace you choose',
                    'A daily counter for calories and water, with breakfast, lunch, dinner and snacks',
                    '67 Egyptian dishes with calories, search, and your own dishes',
                    'Weight tracking with a chart and a goal line',
                    'History: the last 7 and 30 days, and days in a row on target',
                    'Reminders for water, weighing and logging food',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'Are these calories exact?', 'a' => 'They are close numbers for a usual portion, enough to stay on track. If a dish of yours differs, add it with your own numbers.'],
                    ['q' => 'Can I use it with diabetes or high blood pressure?', 'a' => 'The app helps you track, but the right food for your condition is for your doctor to decide.'],
                ],
                'cta_title' => 'Ready to start?',
            ],
        ];
    }

    public static function farmIrrigation(): array
    {
        return [
            'slug' => 'farm-irrigation-app',
            'name_ar' => 'غيط: مواعيد الري والسماد',
            'name_en' => 'Gheet: Irrigation and Fertilizer Schedule',
            'colors' => ['accent' => '#92400e', 'ink' => '#2b1504'],
            'ar' => [
                'tagline' => 'مواعيد الري والسماد والرش لكل أرض ومحصول، ومصاريف الموسم ومكسبه، على موبايل الفلاح.',
                'kicker' => 'لكل فلاح وصاحب أرض',
                'headline' => 'كل ريّة وكل سمادة في ميعادها.',
                'subheadline' => 'أراضيك وزرعاتك، والريّة الجاية لكل زرعة، وخطة سماد ورش مقترحة لكل محصول، وتنبيه الصبح بشغل اليوم، وحساب المكسب للفدان.',
                'who' => 'الفلاح وصاحب الأرض اللي عنده حوشة أو أكتر، والخولي اللي بيتابع الشغل.',
                'problems_kicker' => 'مشاكل الغيط',
                'problems_title' => 'ليه المحصول بيقل؟',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'ريّة بتتأخر', 'body' => 'مع كذا أرض وكذا زرعة، ريّة تتأخر يومين والزرع يعطش.'],
                    ['icon' => 'box', 'title' => 'السماد في غير ميعاده', 'body' => 'اليوريا والرش ليهم مواعيد، ولو فاتت المحصول بيتأثر.'],
                    ['icon' => 'calculator', 'title' => 'مش عارف كسبت كام', 'body' => 'تقاوي وسماد وعمالة وسولار وإيجار، وفي الآخر مش عارف الموسم كسب ولا خسر.'],
                ],
                'showcase_title' => 'شغل اليوم والموسم',
                'showcase' => [
                    ['title' => 'شغل النهارده', 'body' => 'المتأخر وشغل النهارده والأيام الجاية لكل الأراضي، وزرار خلصت لكل شغلانة.'],
                    ['title' => 'الري والسماد لكل زرعة', 'body' => 'الريّة الجاية وآخر ريّة وميعاد النوبة، وخطة السماد والرش بمواعيدها وكمياتها.'],
                    ['title' => 'الأراضي', 'body' => 'كل أرض بمساحتها بالفدان والقيراط، وزرعاتها والمواسم.'],
                ],
                'pillars_title' => 'غيط منظم من الموبايل',
                'pillars' => [
                    ['icon' => 'refresh', 'title' => 'الريّة الجاية لوحدها', 'body' => 'تدوس رويت، والريّة الجاية تتحسب بعد عدد الأيام بتاع المحصول، أو تحدد ميعاد النوبة بإيدك.'],
                    ['icon' => 'message', 'title' => 'شغل اليوم للخولي', 'body' => 'تبعت شغل النهارده والمتأخر للخولي على واتساب بزرار.'],
                    ['icon' => 'calculator', 'title' => 'مكسب الفدان', 'body' => 'مصاريف السماد والرش والتقاوي والعمالة، وقيمة المحصول، والمكسب لكل فدان، وتقرير PDF للموسم.'],
                ],
                'metrics' => [['value' => '11', 'label' => 'محصول جاهز بخطته، وتضيف أي محصول']],
                'details' => ['خطة السماد والرش اللي بيقترحها التطبيق لكل محصول بداية عامة بس، وكل حاجة فيها بتتعدّل. عدّل الكميات والمواعيد حسب كلام المهندس الزراعي وأرضك ونوع التقاوي.'],
                'list' => [
                    'أراضي بالفدان والقيراط، وزرعات لكل موسم',
                    'محاصيل جاهزة: قمح وبرسيم وذرة وأرز وقطن وبطاطس وطماطم وغيرها',
                    'الري كل كام يوم، أو ميعاد النوبة بإيدك، وسجل الريّات',
                    'خطة سماد ورش مقترحة تتعدّل، وتضيف شغل جديد',
                    'شغل النهارده والمتأخر والأسبوع الجاي لكل الأراضي',
                    'المصاريف والمحصول والمكسب للفدان، وتقرير PDF للموسم',
                    'تنبيه الصبح بشغل اليوم، ورسالة واتساب للخولي',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'التطبيق يعرف أرضي محتاجة إيه؟', 'a' => 'لا، هو بيقترح خطة عامة لكل محصول وبيفكّرك بمواعيدها. الكميات الصح لأرضك يحددها المهندس الزراعي، وتعدّلها في التطبيق.'],
                    ['q' => 'ينفع لعزبة فيها مواشي؟', 'a' => 'غيط للزرع والأرض. للمواشي والألبان عندنا تطبيق عزبة.'],
                ],
                'cta_title' => 'جاهز تنظّم غيطك؟',
            ],
            'en' => [
                'tagline' => 'Irrigation, fertilizer and spraying dates for every plot and crop, and the season\'s costs and profit, on the farmer\'s phone.',
                'kicker' => 'For every farmer and landowner',
                'headline' => 'Every watering and every fertilizing on time.',
                'subheadline' => 'Your plots and plantings, the next watering of each, a suggested fertilizer and spray plan per crop, a morning reminder with the day\'s work, and the profit per feddan.',
                'who' => 'Farmers and landowners with one plot or more, and the foreman who follows the work.',
                'problems_kicker' => 'Field problems',
                'problems_title' => 'Why does the harvest shrink?',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'A late watering', 'body' => 'With several plots and crops, a watering is two days late and the crop goes thirsty.'],
                    ['icon' => 'box', 'title' => 'Fertilizer at the wrong time', 'body' => 'Urea and sprays have their dates, and missing them hurts the crop.'],
                    ['icon' => 'calculator', 'title' => 'No idea what you earned', 'body' => 'Seeds, fertilizer, labour, diesel and rent, and in the end nobody knows if the season made money.'],
                ],
                'showcase_title' => 'The day\'s work and the season',
                'showcase' => [
                    ['title' => 'Today\'s work', 'body' => 'Late work, today\'s work and the coming days across all plots, with a done button for each job.'],
                    ['title' => 'Watering and fertilizer per planting', 'body' => 'The next watering, the last one and the rota date, and the fertilizer and spray plan with dates and amounts.'],
                    ['title' => 'The plots', 'body' => 'Each plot with its area in feddan and qirat, its plantings and seasons.'],
                ],
                'pillars_title' => 'An organized field from the phone',
                'pillars' => [
                    ['icon' => 'refresh', 'title' => 'The next watering by itself', 'body' => 'Tap watered and the next one is set after the crop\'s number of days, or set the rota date by hand.'],
                    ['icon' => 'message', 'title' => 'The day\'s work to the foreman', 'body' => 'Send today\'s and late work to the foreman on WhatsApp with one button.'],
                    ['icon' => 'calculator', 'title' => 'Profit per feddan', 'body' => 'Fertilizer, spray, seed and labour costs, the harvest value, the profit per feddan, and a PDF season report.'],
                ],
                'metrics' => [['value' => '11', 'label' => 'Ready crops with their plan, and you can add any crop']],
                'details' => ['The fertilizer and spray plan the app suggests for each crop is only a general start, and everything in it can be changed. Adjust the amounts and dates with your agricultural engineer, for your land and seed variety.'],
                'list' => [
                    'Plots in feddan and qirat, and plantings per season',
                    'Ready crops: wheat, clover, maize, rice, cotton, potatoes, tomatoes and more',
                    'Watering every few days, or the rota date by hand, with a watering history',
                    'A suggested fertilizer and spray plan you can edit, and new jobs you add',
                    'Today\'s work, late work and next week across all plots',
                    'Costs, harvest and profit per feddan, and a PDF season report',
                    'A morning reminder with the day\'s work, and a WhatsApp message to the foreman',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'Does the app know what my land needs?', 'a' => 'No, it suggests a general plan per crop and reminds you of its dates. The right amounts for your land are for the agricultural engineer to set, and you edit them in the app.'],
                    ['q' => 'Is it for a farm with livestock?', 'a' => 'Gheet is for crops and land. For livestock and dairy we have the Ezba app.'],
                ],
                'cta_title' => 'Ready to organize your field?',
            ],
        ];
    }
}

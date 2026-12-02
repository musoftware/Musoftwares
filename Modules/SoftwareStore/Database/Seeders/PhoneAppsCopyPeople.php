<?php

namespace Modules\SoftwareStore\Database\Seeders;

/** Page text of the phone apps that track people and their money: the tutor, the savings circle, the workers. */
class PhoneAppsCopyPeople
{
    public static function tutorBook(): array
    {
        return [
            'slug' => 'tutor-book-app',
            'name_ar' => 'سبّورة: دفتر المدرس',
            'name_en' => 'Sabbora: Tutor Book',
            'colors' => ['accent' => '#3949ab', 'ink' => '#141a3d'],
            'ar' => [
                'tagline' => 'مجموعاتك وطلبتك والحضور والمصاريف الشهرية على موبايلك، ورسايل لولي الأمر على واتساب.',
                'kicker' => 'دفتر المدرس الخصوصي',
                'headline' => 'اعرف مين حضر ومين مدفعش الشهر ده، من غير كشكول.',
                'subheadline' => 'سجّل الحضور بضغطة لكل طالب، وتابع مصاريف كل شهر، وابعت لولي الأمر تذكير الدفع أو الغياب أو تقرير الشهر على واتساب.',
                'who' => 'المدرس الخصوصي اللي عنده مجموعات في سنتر أو في البيت، لأي مادة وأي سنة دراسية.',
                'problems_kicker' => 'مشاكل المدرس',
                'problems_title' => 'ليه الحسابات بتتلخبط؟',
                'problems' => [
                    ['icon' => 'users', 'title' => 'مجموعات كتير', 'body' => 'طلبة في كذا مجموعة وكذا يوم، ومش فاكر مين حضر الحصة اللي فاتت.'],
                    ['icon' => 'calculator', 'title' => 'مصاريف ناقصة', 'body' => 'آخر الشهر مش عارف مين دفع كامل ومين دفع نص ومين لسه.'],
                    ['icon' => 'message', 'title' => 'التواصل مع الأهل', 'body' => 'رسالة الغياب أو التذكير بتاخد وقت لو كتبتها لكل ولي أمر لوحده.'],
                ],
                'showcase_title' => 'من الحصة للتقرير',
                'showcase' => [
                    ['title' => 'حصص النهارده', 'body' => 'المجموعات اللي عندها حصة النهارده بزرار "سجّل الحضور"، ومصاريف الشهر: اتحصّل كام وفاضل كام.'],
                    ['title' => 'الحضور', 'body' => 'الكل حاضر من الأول، وضغطة واحدة تخلي الطالب غايب، وزرار يبعت الغياب لولي أمره.'],
                    ['title' => 'المصاريف والتقارير', 'body' => 'مين دفع ومين لسه في كل مجموعة، ونسبة الحضور لكل مجموعة وكل طالب.'],
                ],
                'pillars_title' => 'دفتر المدرس في جيبه',
                'pillars' => [
                    ['icon' => 'check', 'title' => 'حضور في ثواني', 'body' => 'حصة لكل مجموعة في اليوم، والحصص القديمة تقدر تعدّلها.'],
                    ['icon' => 'calculator', 'title' => 'مصاريف مظبوطة', 'body' => 'مصاريف لكل مجموعة، وخصم أو مجاني لطالب معيّن، ودفع جزء من الشهر.'],
                    ['icon' => 'message', 'title' => 'رسايل لولي الأمر', 'body' => 'تذكير الدفع، والغياب، وتقرير الشهر، بنصوص انت بتكتبها مرة واحدة.'],
                ],
                'metrics' => [['value' => '3', 'label' => 'رسايل جاهزة لولي الأمر: الدفع والغياب وتقرير الشهر']],
                'details' => ['سبّورة بيحسب مصاريف كل طالب في الشهر حسب مصاريف المجموعة أو المصاريف الخاصة بيه، وبيعرف المدفوع كامل والمدفوع جزء واللي لسه. الطالب اللي وقف بيفضل تاريخه محفوظ ومبيتحسبش عليه مصاريف.'],
                'list' => [
                    'مجموعات بالمادة والسنة والأيام والميعاد والمكان والمصاريف',
                    'طلبة بموبايل الطالب وموبايل ولي الأمر، ونقل لمجموعة تانية',
                    'حضور وغياب لكل حصة، وتعديل الحصص القديمة',
                    'مصاريف شهرية بالدفع الكامل أو الجزئي، وخصم أو مجاني',
                    'رسايل واتساب لولي الأمر بنصوص بتكتبها',
                    'كشف شهري للمجموعة PDF: الحضور والمدفوع والباقي',
                    'تقارير: المتحصّل والمتوقع ونسبة الحضور',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'الطلبة أو الأهل بينزّلوا التطبيق؟', 'a' => 'لا، التطبيق للمدرس بس. الأهل بتوصلهم رسايل واتساب عادية.'],
                    ['q' => 'ينفع أكتر من مادة وأكتر من مكان؟', 'a' => 'أيوه، كل مجموعة بمادتها وسنتها ومكانها وميعادها.'],
                ],
                'cta_title' => 'جاهز تنظم مجموعاتك؟',
            ],
            'en' => [
                'tagline' => 'Your groups, students, attendance and monthly fees on your phone, with WhatsApp messages to parents.',
                'kicker' => 'Private tutor book',
                'headline' => 'Know who came and who has not paid this month, without a notebook.',
                'subheadline' => 'Mark attendance with one tap per student, follow each month\'s fees, and send parents a payment reminder, an absence notice or the monthly report on WhatsApp.',
                'who' => 'A private tutor with groups at a centre or at home, for any subject and any school year.',
                'problems_kicker' => 'Tutor problems',
                'problems_title' => 'Why do the accounts get mixed up?',
                'problems' => [
                    ['icon' => 'users', 'title' => 'Many groups', 'body' => 'Students in several groups and days, and you do not remember who came last time.'],
                    ['icon' => 'calculator', 'title' => 'Missing fees', 'body' => 'At the end of the month you do not know who paid in full, who paid half and who has not.'],
                    ['icon' => 'message', 'title' => 'Talking to parents', 'body' => 'An absence or reminder message takes time when you write it to each parent.'],
                ],
                'showcase_title' => 'From the lesson to the report',
                'showcase' => [
                    ['title' => 'Today\'s lessons', 'body' => 'The groups that meet today with a "Mark attendance" button, and the month\'s fees: collected and left.'],
                    ['title' => 'Attendance', 'body' => 'Everyone starts present, one tap marks a student absent, and a button sends the absence to the parent.'],
                    ['title' => 'Fees and reports', 'body' => 'Who paid and who has not in each group, and the attendance rate per group and per student.'],
                ],
                'pillars_title' => 'The tutor\'s book in the pocket',
                'pillars' => [
                    ['icon' => 'check', 'title' => 'Attendance in seconds', 'body' => 'One lesson per group per day, and old lessons can be edited.'],
                    ['icon' => 'calculator', 'title' => 'Exact fees', 'body' => 'A fee per group, a discount or free place for a student, and part payments.'],
                    ['icon' => 'message', 'title' => 'Messages to parents', 'body' => 'Payment reminder, absence and monthly report, with texts you write once.'],
                ],
                'metrics' => [['value' => '3', 'label' => 'Ready messages to parents: payment, absence and monthly report']],
                'details' => ['Sabbora counts each student\'s monthly fee from the group fee or the student\'s own fee, and knows who paid in full, in part, or not yet. A stopped student keeps their history and is not charged.'],
                'list' => [
                    'Groups with subject, year, days, time, place and fee',
                    'Students with their own and their parent\'s mobile, and moving to another group',
                    'Present and absent for every lesson, and editing old lessons',
                    'Monthly fees paid in full or in part, with discounts or free places',
                    'WhatsApp messages to parents with texts you write',
                    'A monthly group sheet as PDF: attendance, paid and remaining',
                    'Reports: collected, expected and attendance rate',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'Do students or parents install the app?', 'a' => 'No, the app is for the tutor only. Parents get normal WhatsApp messages.'],
                    ['q' => 'Can I have several subjects and places?', 'a' => 'Yes, each group has its own subject, year, place and time.'],
                ],
                'cta_title' => 'Ready to organize your groups?',
            ],
        ];
    }

    public static function gameya(): array
    {
        return [
            'slug' => 'gameya-app',
            'name_ar' => 'جمعيتي: إدارة الجمعية',
            'name_en' => 'Gameyati: Savings Circle',
            'colors' => ['accent' => '#ad1457', 'ink' => '#33081c'],
            'ar' => [
                'tagline' => 'الجمعية على موبايلك: الأدوار والقرعة ومين دفع الشهر ده، ومين هيقبض، ورسايل واتساب جاهزة.',
                'kicker' => 'إدارة الجمعية',
                'headline' => 'اعرف مين دفع ومين عليه الدور، من غير ورقة ولا حسابات.',
                'subheadline' => 'اعمل الجمعية بأعضائها وأدوارها، أو اعمل قرعة، وعلّم على اللي دفع كل شهر، وابعت الجدول للجروب والتذكير للمتأخر.',
                'who' => 'أي حد بيدير جمعية بين العيلة أو الجيران أو زمايل الشغل، سهم كامل أو نص سهم.',
                'problems_kicker' => 'مشاكل اللي شايل الجمعية',
                'problems_title' => 'ليه الجمعية بتتعب صاحبها؟',
                'problems' => [
                    ['icon' => 'users', 'title' => 'مين دفع؟', 'body' => 'كل شهر بتسأل وتفتكر مين دفع ومين لسه، ومين متأخر من الشهر اللي فات.'],
                    ['icon' => 'calculator', 'title' => 'نص السهم', 'body' => 'اتنين شايلين دور واحد أو واحد شايل سهمين، والحساب بيتلخبط.'],
                    ['icon' => 'message', 'title' => 'الجدول والتذكير', 'body' => 'كل شوية حد يسأل دوره إمتى، والتذكير بالفلوس محرج.'],
                ],
                'showcase_title' => 'الجمعية كلها في شاشة',
                'showcase' => [
                    ['title' => 'الشهر', 'body' => 'اللي هيقبض الشهر ده وميعاده، وقايمة اللي دفع واللي لسه، وزرار "سلّمت الفلوس".'],
                    ['title' => 'الأدوار', 'body' => 'دور لكل شهر بتاريخه، تحرّكه لفوق ولتحت أو تعمل قرعة، وتبعت الجدول للجروب.'],
                    ['title' => 'الأعضاء', 'body' => 'كل عضو بسهمه، سهم أو اتنين أو نص سهم مع حد تاني.'],
                ],
                'pillars_title' => 'جمعية منظمة من غير خناق',
                'pillars' => [
                    ['icon' => 'refresh', 'title' => 'قرعة بضغطة', 'body' => 'ترتيب عشوائي للأدوار اللي لسه مقبضتش، بعد ما تأكد.'],
                    ['icon' => 'calculator', 'title' => 'نص سهم مظبوط', 'body' => 'كل واحد بيدفع نصيبه من السهم، والقبض بيتقسم بينهم.'],
                    ['icon' => 'message', 'title' => 'رسايل جاهزة', 'body' => 'جدول الأدوار للجروب، وتذكير للمتأخر، وتبليغ بميعاد القبض.'],
                ],
                'metrics' => [['value' => '2', 'label' => 'ورقة PDF: جدول الأدوار وكشف الدفع']],
                'details' => ['جمعيتي بيحسب لكل شهر مين المفروض يدفع وكام حسب سهمه، ومين المتأخر من الشهور اللي فاتت، ومين اللي عليه الدور. تقدر تدير أكتر من جمعية في نفس الوقت، والجمعية اللي خلصت بتفضل محفوظة.'],
                'list' => [
                    'أكتر من جمعية: قيمة السهم والشهر الأول ويوم القبض',
                    'أعضاء بسهم أو سهمين أو نص سهم',
                    'دور لكل شهر بتاريخ القبض، وترتيب بإيدك أو بالقرعة',
                    'علامة على اللي دفع كل شهر، والمتأخرين من الشهور اللي فاتت',
                    'علامة "سلّمت الفلوس" لكل دور',
                    'رسايل واتساب: الجدول والتذكير وميعاد القبض',
                    'جدول الأدوار وكشف الدفع PDF',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'الأعضاء محتاجين التطبيق؟', 'a' => 'لا، اللي شايل الجمعية بس. الأعضاء بتوصلهم رسايل واتساب.'],
                    ['q' => 'ينفع حد يدفع جزء من سهمه؟', 'a' => 'لا، العلامة بتعني إنه دفع نصيبه كامل للشهر ده. نص السهم بيتعمل من الأول كنص سهم.'],
                ],
                'cta_title' => 'جاهز تريّح دماغك من حسابات الجمعية؟',
            ],
            'en' => [
                'tagline' => 'Your savings circle on your phone: turns, the draw, who paid this month and who receives, with ready WhatsApp messages.',
                'kicker' => 'Savings circle manager',
                'headline' => 'Know who paid and whose turn it is, with no paper and no sums.',
                'subheadline' => 'Set up the circle with its members and turns, or draw lots, tick who paid each month, and send the schedule to the group and a reminder to a late member.',
                'who' => 'Anyone running a savings circle (gameya) among family, neighbours or coworkers, with full or half shares.',
                'problems_kicker' => 'The organizer\'s problems',
                'problems_title' => 'Why does a circle wear out its organizer?',
                'problems' => [
                    ['icon' => 'users', 'title' => 'Who paid?', 'body' => 'Every month you ask and try to remember who paid, who has not, and who is late from last month.'],
                    ['icon' => 'calculator', 'title' => 'Half shares', 'body' => 'Two people share one turn, or one person holds two shares, and the sums get mixed up.'],
                    ['icon' => 'message', 'title' => 'Schedule and reminders', 'body' => 'People keep asking when their turn is, and asking for money is awkward.'],
                ],
                'showcase_title' => 'The whole circle on one screen',
                'showcase' => [
                    ['title' => 'The month', 'body' => 'Who receives this month and when, the list of who paid and who has not, and a "Handed over" button.'],
                    ['title' => 'Turns', 'body' => 'One turn per month with its date, moved up or down or drawn by lot, and the schedule sent to the group.'],
                    ['title' => 'Members', 'body' => 'Each member with their share: one, two, or half a share with someone else.'],
                ],
                'pillars_title' => 'An organized circle with no arguments',
                'pillars' => [
                    ['icon' => 'refresh', 'title' => 'A draw in one tap', 'body' => 'A random order for the turns not paid out yet, after you confirm.'],
                    ['icon' => 'calculator', 'title' => 'Half shares done right', 'body' => 'Each pays their part of the share, and the payout is split between them.'],
                    ['icon' => 'message', 'title' => 'Ready messages', 'body' => 'The turn schedule for the group, a reminder to a late member, and the payout date.'],
                ],
                'metrics' => [['value' => '2', 'label' => 'PDF papers: the turn schedule and the payment sheet']],
                'details' => ['Gameyati works out for each month who should pay and how much from their share, who is late from earlier months, and whose turn it is. You can run several circles at once, and a finished circle stays saved.'],
                'list' => [
                    'Several circles: share amount, first month and payout day',
                    'Members with one share, two shares or half a share',
                    'One turn per month with its payout date, ordered by hand or by lot',
                    'A tick for who paid each month, and members late from earlier months',
                    'A "Handed over" mark for each turn',
                    'WhatsApp messages: schedule, reminder and payout date',
                    'Turn schedule and payment sheet as PDF',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'Do members need the app?', 'a' => 'No, only the organizer. Members get WhatsApp messages.'],
                    ['q' => 'Can someone pay part of their share?', 'a' => 'No, the tick means they paid their full part for that month. A half share is set up as a half share from the start.'],
                ],
                'cta_title' => 'Ready to stop doing the circle sums by hand?',
            ],
        ];
    }

    public static function workersDaily(): array
    {
        return [
            'slug' => 'workers-wages-app',
            'name_ar' => 'يومية: حساب العمال',
            'name_en' => 'Yawmeya: Workers\' Wages',
            'colors' => ['accent' => '#b45309', 'ink' => '#2e1703'],
            'ar' => [
                'tagline' => 'حضور العمال واليوميات والسلف، وحساب كل عامل آخر الأسبوع، على موبايلك.',
                'kicker' => 'حساب العمال باليومية',
                'headline' => 'آخر الأسبوع اعرف كل عامل ليه كام في دقيقة.',
                'subheadline' => 'علّم على حضور الطاقم كل يوم: يوم كامل أو نص يوم أو غياب وساعات زيادة، وسجّل السلف والخصومات، والتطبيق يطلعلك حساب الأسبوع لكل عامل.',
                'who' => 'المقاول وصاحب الورشة وصاحب المزرعة، وأي حد بيشغّل عمال باليومية وبيحاسبهم كل أسبوع.',
                'problems_kicker' => 'مشاكل حساب اليومية',
                'problems_title' => 'ليه حساب آخر الأسبوع بيعمل مشاكل؟',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'مين جه إمتى؟', 'body' => 'نص يوم هنا وساعات زيادة هناك، والورقة بتضيع قبل الخميس.'],
                    ['icon' => 'calculator', 'title' => 'السلف', 'body' => 'العامل خد سلفة نص الأسبوع، وآخر الأسبوع الحساب بيبقى خناقة.'],
                    ['icon' => 'chart', 'title' => 'تكلفة الموقع', 'body' => 'مش عارف كل موقع أو شغلانة كلفتك كام عمالة.'],
                ],
                'showcase_title' => 'من الحضور للقبض',
                'showcase' => [
                    ['title' => 'حضور النهارده', 'body' => 'كل العمال قدامك: يوم كامل أو نص يوم أو غياب، وساعات زيادة والموقع. وزرار يعلّم الباقي يوم كامل.'],
                    ['title' => 'حساب الأسبوع', 'body' => 'لكل عامل: الأيام واليومية والزيادة والسلف والخصم والرصيد القديم، والصافي. وزرار "اقبض".'],
                    ['title' => 'التقارير', 'body' => 'تكلفة العمالة لكل موقع في الأسبوع والشهر، وأيام كل عامل.'],
                ],
                'pillars_title' => 'حساب عادل للعامل ولصاحب الشغل',
                'pillars' => [
                    ['icon' => 'calculator', 'title' => 'اليومية بتتغير صح', 'body' => 'لو زوّدت يومية عامل من يوم معيّن، الأيام القديمة بتفضل بالسعر القديم.'],
                    ['icon' => 'refresh', 'title' => 'الباقي بيترحّل', 'body' => 'لو قبّضته جزء، أو السلفة أكتر من شغله، الفرق بيروح على الأسبوع الجاي.'],
                    ['icon' => 'message', 'title' => 'كشف للعامل', 'body' => 'كشف الأسبوع PDF أو رسالة واتساب للعامل بحسابه كله.'],
                ],
                'metrics' => [['value' => '8', 'label' => 'ساعات اليوم: سعر ساعة الزيادة = اليومية على 8، أو سعر تحدده']],
                'details' => ['يومية بيحسب أسبوع الشغل من السبت للجمعة (وتقدر تغيّر يوم البداية من الإعدادات). لكل يوم بيستخدم يومية العامل في اليوم ده، وبيجمع الزيادة والسلف والخصم والرصيد اللي فات، ويطلع الصافي.'],
                'list' => [
                    'عمال بالحرفة والموبايل واليومية، وتغيير اليومية من تاريخ معيّن',
                    'مواقع أو شغلانات اختيارية لكل يوم',
                    'حضور: يوم كامل أو نص يوم أو غياب، وساعات زيادة',
                    'سلف وخصومات بسبب، وقبض كامل أو جزء',
                    'حساب أسبوع لكل عامل وإجمالي الأسبوع',
                    'كشف الأسبوع PDF ورسالة واتساب للعامل',
                    'تقارير: تكلفة كل موقع، وأيام كل عامل',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'العامل بيشوف حسابه إزاي؟', 'a' => 'بتبعتله كشف الأسبوع PDF أو رسالة واتساب فيها الأيام والسلف والصافي. العمال مش محتاجين التطبيق.'],
                    ['q' => 'ينفع أحاسب كل أسبوعين أو كل شهر؟', 'a' => 'الحساب أسبوعي. لو قبّضت كل أسبوعين، اللي ما اتقبضش بيترحّل للأسبوع اللي بعده لوحده.'],
                ],
                'cta_title' => 'جاهز تحاسب عمالك من غير ورق؟',
            ],
            'en' => [
                'tagline' => 'Workers\' attendance, daily wages and advances, and each worker\'s weekly account, on your phone.',
                'kicker' => 'Daily-wage workers',
                'headline' => 'At the end of the week, know what each worker gets in one minute.',
                'subheadline' => 'Mark the crew every day: full day, half day or absent, plus overtime hours. Record advances and deductions, and the app works out each worker\'s week.',
                'who' => 'Contractors, workshop owners, farm owners, and anyone who pays workers by the day and settles every week.',
                'problems_kicker' => 'Daily-wage problems',
                'problems_title' => 'Why does the weekly settlement cause trouble?',
                'problems' => [
                    ['icon' => 'clock', 'title' => 'Who came when?', 'body' => 'A half day here and overtime there, and the paper is lost before Thursday.'],
                    ['icon' => 'calculator', 'title' => 'Advances', 'body' => 'A worker took an advance mid-week, and the end-of-week account turns into an argument.'],
                    ['icon' => 'chart', 'title' => 'Site cost', 'body' => 'You do not know how much labour each site or job cost you.'],
                ],
                'showcase_title' => 'From attendance to payday',
                'showcase' => [
                    ['title' => 'Today\'s attendance', 'body' => 'All workers in front of you: full day, half day or absent, with overtime and site, and a button to mark the rest a full day.'],
                    ['title' => 'The week', 'body' => 'For each worker: days, wages, overtime, advances, deductions, old balance and net, with a "Pay" button.'],
                    ['title' => 'Reports', 'body' => 'Labour cost per site per week and month, and each worker\'s days.'],
                ],
                'pillars_title' => 'A fair account for worker and employer',
                'pillars' => [
                    ['icon' => 'calculator', 'title' => 'Wage changes done right', 'body' => 'Raise a worker\'s wage from a set day, and older days keep the old wage.'],
                    ['icon' => 'refresh', 'title' => 'The rest carries over', 'body' => 'Pay part, or an advance bigger than the work, and the difference moves to next week.'],
                    ['icon' => 'message', 'title' => 'A slip for the worker', 'body' => 'The weekly slip as PDF or a WhatsApp message with the whole account.'],
                ],
                'metrics' => [['value' => '8', 'label' => 'Hours in a day: overtime price is the daily wage over 8, or a price you set']],
                'details' => ['Yawmeya counts the work week from Saturday to Friday (the start day can be changed in the settings). Each day uses the worker\'s wage on that day, then it adds overtime, advances, deductions and the earlier balance to give the net.'],
                'list' => [
                    'Workers with trade, mobile and daily wage, and wage changes from a set date',
                    'Optional sites or jobs for each day',
                    'Attendance: full day, half day or absent, plus overtime hours',
                    'Advances and deductions with a reason, and full or part payment',
                    'A weekly account per worker and the week total',
                    'Weekly slip as PDF and a WhatsApp message to the worker',
                    'Reports: cost per site and days per worker',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'How does a worker see their account?', 'a' => 'You send them the weekly slip as PDF or a WhatsApp message with days, advances and net. Workers do not need the app.'],
                    ['q' => 'Can I settle every two weeks or monthly?', 'a' => 'The account is weekly. If you pay every two weeks, what was not paid carries over to the next week by itself.'],
                ],
                'cta_title' => 'Ready to pay your workers without paper?',
            ],
        ];
    }
}

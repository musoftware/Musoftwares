<?php

namespace Modules\SoftwareStore\Database\Seeders;

/** Page text of the phone apps for the home: building expenses and the home budget. */
class PhoneAppsCopyHome
{
    public static function buildingFund(): array
    {
        return [
            'slug' => 'building-expenses-app',
            'name_ar' => 'عمارتنا: مصاريف العمارة',
            'name_en' => 'Emaratna: Building Expenses',
            'colors' => ['accent' => '#9a3412', 'ink' => '#2f1004'],
            'ar' => [
                'tagline' => 'اشتراك الشقق كل شهر، ومصاريف العمارة، والمصروف الطارئ متقسم على الشقق، وكشف حساب PDF لجروب العمارة.',
                'kicker' => 'لاتحاد الشاغلين واللي ماسك فلوس العمارة',
                'headline' => 'فلوس العمارة كلها قدامك، وكل جار عارف اللي عليه.',
                'subheadline' => 'مين دفع الاشتراك الشهر ده ومين متأخر وعليه كام من الشهور اللي فاتت، وكل مصروف خرج من الصندوق، والباقي فيه كام.',
                'who' => 'رئيس اتحاد الشاغلين، أو الجار اللي متطوع يجمع الاشتراك ويصرف على العمارة.',
                'problems_kicker' => 'مشاكل فلوس العمارة',
                'problems_title' => 'ليه حساب العمارة دايماً فيه كلام؟',
                'problems' => [
                    ['icon' => 'users', 'title' => 'مش فاكر مين دفع', 'body' => 'كشكول ضاع أو ورقة متشخبطة، وجار يقولك أنا دفعت الشهر اللي فات.'],
                    ['icon' => 'calculator', 'title' => 'تصليح كبير ومحدش عارف يقسمه', 'body' => 'موتور الأسانسير باظ، وكل شقة عايزة تعرف نصيبها بالظبط وليه.'],
                    ['icon' => 'message', 'title' => 'الجيران عايزين حساب', 'body' => 'في الجروب كل شوية حد يسأل: الفلوس راحت فين والصندوق فيه كام؟'],
                ],
                'showcase_title' => 'الشهر والشقق والصندوق',
                'showcase' => [
                    ['title' => 'الشهر ده', 'body' => 'اللي دفعوا واللي لسه، وجنب كل شقة المتأخر عليها من قبل والمصروف الطارئ اللي عليها، وزرار دفع وزرار واتساب.'],
                    ['title' => 'صفحة الشقة', 'body' => 'الساكن ورقمه ومساحتها، وكل شهر دفعه أو لأ، ونصيبها من المصاريف الطارئة، وتسجل كل الشهور اللي عليها مرة واحدة.'],
                    ['title' => 'الصندوق', 'body' => 'الداخل والخارج والباقي من الأول، وكل شهر لوحده برصيد أوله وآخره، وكشف أي شهر PDF.'],
                ],
                'pillars_title' => 'حساب واضح من غير خناق',
                'pillars' => [
                    ['icon' => 'calculator', 'title' => 'المصروف الطارئ بيتقسم لوحده', 'body' => 'اكتب المبلغ واختار بالتساوي أو حسب المساحة، وكل شقة يظهر عليها نصيبها جنب اشتراكها لحد ما تدفع.'],
                    ['icon' => 'message', 'title' => 'تذكير واتساب جاهز', 'body' => 'رسالة فيها كل شهر متأخر وكل مصروف طارئ والإجمالي، تبعتها للشقة بدوسة.'],
                    ['icon' => 'file', 'title' => 'كشف الشهر للجروب', 'body' => 'ورقة PDF فيها اللي دخل من كل شقة، والمصاريف، ورصيد الصندوق، والشقق اللي لسه مدفعتش.'],
                ],
                'metrics' => [['value' => '2', 'label' => 'طريقة لتقسيم المصروف الطارئ: بالتساوي أو حسب المساحة']],
                'details' => ['الاشتراك الشهري واحد لكل الشقق، وتقدر تخلي شقة معينة اشتراكها مختلف. الفلوس بتتحسب في الصندوق يوم ما اتدفعت فعلاً، والمتأخر بيتحسب من الشهر اللي الشقة بدأت تدفع فيه.'],
                'list' => [
                    'الشقق بالرقم والدور واسم الساكن ورقمه والمساحة',
                    'اشتراك شهري واحد للعمارة، وشقة معينة ممكن يكون اشتراكها غير',
                    'كل شهر: مين دفع ومين متأخر، والمتأخر على كل شقة من الشهور اللي فاتت',
                    'دفع جزء من الشهر، أو كل الشهور المتأخرة مرة واحدة',
                    'المصاريف: الأسانسير، البواب، النضافة، المية، نور السلم، تصليحات، وغيرها',
                    'مصروف طارئ يتقسم على الشقق بالتساوي أو حسب المساحة',
                    'الصندوق: الداخل والخارج والباقي، وكل شهر لوحده',
                    'كشف حساب الشهر PDF لجروب العمارة',
                    'تذكير واتساب جاهز للشقة المتأخرة',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'لو الصندوق كان فيه فلوس قبل ما أبدأ؟', 'a' => 'اكتب المبلغ من الإعدادات في "الصندوق كان فيه كام"، وكل الحساب هيبدأ منه.'],
                    ['q' => 'لو شقة مساحتها أكبر وعايزين تدفع أكتر في التصليح؟', 'a' => 'اكتب مساحة كل شقة، ولما تسجل المصروف الطارئ اختار "حسب المساحة"، وكل شقة نصيبها على قد مساحتها.'],
                ],
                'cta_title' => 'جاهز تريّح نفسك من حساب العمارة؟',
            ],
            'en' => [
                'tagline' => 'Each flat\'s monthly share, the building\'s expenses, special costs split between the flats, and a PDF statement for the building\'s group.',
                'kicker' => 'For the residents\' union and whoever holds the building\'s money',
                'headline' => 'All the building\'s money in front of you, and every neighbour knows what they owe.',
                'subheadline' => 'Who paid this month\'s share and who is late and by how much from past months, every expense paid from the fund, and what is left in it.',
                'who' => 'The head of the residents\' union, or the neighbour who volunteers to collect the shares and pay for the building.',
                'problems_kicker' => 'Building money problems',
                'problems_title' => 'Why is the building\'s account always an argument?',
                'problems' => [
                    ['icon' => 'users', 'title' => 'You can\'t remember who paid', 'body' => 'A lost notebook or a scribbled paper, and a neighbour says he paid last month.'],
                    ['icon' => 'calculator', 'title' => 'A big repair nobody can split', 'body' => 'The lift motor broke, and every flat wants to know its exact part and why.'],
                    ['icon' => 'message', 'title' => 'The neighbours want an account', 'body' => 'In the group someone keeps asking: where did the money go, and what is in the fund?'],
                ],
                'showcase_title' => 'The month, the flats and the fund',
                'showcase' => [
                    ['title' => 'This month', 'body' => 'Who paid and who has not, with each flat\'s earlier late amount and its special cost next to it, and a pay button and a WhatsApp button.'],
                    ['title' => 'The flat page', 'body' => 'The resident, phone and area, every month paid or not, the flat\'s part of special costs, and paying all its late months at once.'],
                    ['title' => 'The fund', 'body' => 'Money in, money out and what is left since the start, each month with its opening and closing balance, and a PDF statement of any month.'],
                ],
                'pillars_title' => 'A clear account without arguments',
                'pillars' => [
                    ['icon' => 'calculator', 'title' => 'Special costs split by themselves', 'body' => 'Enter the amount and choose equal parts or by area, and each flat shows its part next to its share until it pays.'],
                    ['icon' => 'message', 'title' => 'A ready WhatsApp reminder', 'body' => 'A message with every late month, every special cost and the total, sent to the flat with one tap.'],
                    ['icon' => 'file', 'title' => 'The month\'s statement for the group', 'body' => 'A PDF with what came in from each flat, the expenses, the fund balance, and the flats that have not paid yet.'],
                ],
                'metrics' => [['value' => '2', 'label' => 'Ways to split a special cost: equal parts or by area']],
                'details' => ['The monthly share is the same for every flat, and you can give one flat a different share. Money counts in the fund on the day it was really paid, and late months count from the month each flat started paying.'],
                'list' => [
                    'Flats with number, floor, resident name, phone and area',
                    'One monthly share for the building, and a different share for any flat',
                    'Each month: who paid and who is late, and each flat\'s late amount from past months',
                    'Pay part of a month, or all late months at once',
                    'Expenses: the lift, the doorman, cleaning, water, stair lights, repairs and more',
                    'A special cost split between the flats equally or by area',
                    'The fund: money in, money out and what is left, and each month on its own',
                    'A monthly PDF statement for the building\'s group',
                    'A ready WhatsApp reminder for a late flat',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'What if the fund had money before I started?', 'a' => 'Enter the amount in the settings under the starting balance, and the whole account starts from it.'],
                    ['q' => 'What if a bigger flat should pay more for a repair?', 'a' => 'Enter each flat\'s area, and when you add the special cost choose "by area", so each flat pays by its size.'],
                ],
                'cta_title' => 'Ready to take the building\'s account off your mind?',
            ],
        ];
    }

    public static function homeBudget(): array
    {
        return [
            'slug' => 'home-budget-app',
            'name_ar' => 'مصروفي: مصروف البيت',
            'name_en' => 'Masrofy: Home Budget',
            'colors' => ['accent' => '#047857', 'ink' => '#03261b'],
            'ar' => [
                'tagline' => 'المرتب والمصاريف والإيجار والأقساط والجمعيات، وفاضلك كام لآخر الشهر، وتقدر تصرف كام في اليوم، على موبايلك.',
                'kicker' => 'لكل بيت مصري عايز يعدّي الشهر مرتاح',
                'headline' => 'تعرف فاضلك كام لآخر الشهر، وتصرف كام في اليوم.',
                'subheadline' => 'اكتب الدخل مرة في الشهر، وسجّل المصروف بدوستين، والتطبيق يطرح المصاريف والإيجار والأقساط اللي لسه عليك، ويقسم الباقي على الأيام الفاضلة.',
                'who' => 'الأم أو الأب اللي ماسك مصروف البيت، والعرسان الجداد، وأي حد عايز يعرف فلوسه بتروح فين.',
                'problems_kicker' => 'مشاكل مصروف البيت',
                'problems_title' => 'ليه المرتب بيخلص قبل الشهر؟',
                'problems' => [
                    ['icon' => 'calculator', 'title' => 'الفلوس بتروح ومش عارف فين', 'body' => 'شوية خضار وشوية مواصلات وشوية دروس، وفي نص الشهر تلاقي المرتب خلص.'],
                    ['icon' => 'clock', 'title' => 'قسط أو جمعية فات ميعادها', 'body' => 'قسط التلاجة ودفعة الجمعية والإيجار كل واحد في يوم، وواحد منهم بيتنسي.'],
                    ['icon' => 'chart', 'title' => 'مفيش ميزانية لكل حاجة', 'body' => 'مش عارف الأكل واخد قد إيه من المرتب، ولا الخروجات زادت عن اللازم ولا لأ.'],
                ],
                'showcase_title' => 'الشهر والمصاريف والأقساط',
                'showcase' => [
                    ['title' => 'الشهر ده', 'body' => 'فاضلك لآخر الشهر، وتقدر تصرف كام في اليوم، وأزرار للأقسام تسجّل بيها المصروف بدوستين، واللي لسه عليك تدفعه.'],
                    ['title' => 'الأقسام والميزانية', 'body' => 'أكل وخضار، وفواتير، ومواصلات، ومدارس ودروس، وعلاج، ولبس، وخروجات، ولكل قسم ميزانيته وصرفت منها قد إيه.'],
                    ['title' => 'الأقساط والجمعيات', 'body' => 'كل قسط ودفعت منه كام وفاضل كام، وكل جمعية بقسطها والشهر اللي هتقبض فيه.'],
                ],
                'pillars_title' => 'مصروف البيت تحت إيدك',
                'pillars' => [
                    ['icon' => 'calculator', 'title' => 'فاضلك في اليوم', 'body' => 'الدخل ناقص اللي اتصرف واللي اتدفع والثابت اللي لسه عليك، والباقي مقسوم على أيام الشهر الفاضلة.'],
                    ['icon' => 'message', 'title' => 'تنبيه قبل الميعاد', 'body' => 'قبل الإيجار والقسط والجمعية بيوم أو يومين أو 3، وفي يوم قبض الجمعية.'],
                    ['icon' => 'chart', 'title' => 'تقرير كل شهر', 'body' => 'أعمدة لكل قسم، والدخل والمصاريف في آخر 6 شهور، وملخص الشهر PDF تبعته لأي حد.'],
                ],
                'metrics' => [['value' => '8', 'label' => 'أقسام جاهزة للبيت المصري، وتقدر تزوّد وتغيّر']],
                'details' => ['كل البيانات على الموبايل نفسه من غير نت، ومحدش بيشوفها غيرك. تقدر تعمل نسخة احتياطية وتبعتها لنفسك على جوجل درايف أو واتساب، وترجّعها لما تغيّر الموبايل.'],
                'list' => [
                    'دخل كل شهر: المرتب ومرتب الزوجة والمعاش وأي شغل إضافي',
                    'زرار ينقل دخل الشهر اللي فات في دوسة',
                    'أقسام بميزانية لكل قسم، وتقدر تزوّد قسم أو تغيّر اسمه',
                    'تسجيل المصروف بدوستين من الشاشة الأولى',
                    'مصاريف ثابتة زي الإيجار والنت بيوم دفعها',
                    'أقساط بعددها ودفعت منها كام وفاضل كام',
                    'جمعيات بالقسط والمدة والشهر اللي هتقبض فيه',
                    'فاضلك لآخر الشهر وتقدر تصرف كام في اليوم',
                    'تاريخ كل شهر وأعمدة لكل قسم وملخص PDF',
                    'تنبيهات قبل ميعاد الدفع',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'لازم أكتب المرتب كل شهر؟', 'a' => 'في أول الشهر دوس "زي الشهر اللي فات" والدخل يتنقل لوحده، وتعدّل لو حاجة اتغيرت.'],
                    ['q' => 'التطبيق بيحسب فاضلي إزاي؟', 'a' => 'الدخل ناقص المصاريف، وناقص الإيجار والأقساط والجمعيات اللي اتدفعت واللي لسه عليك الشهر ده، والباقي يتقسم على الأيام الفاضلة.'],
                ],
                'cta_title' => 'جاهز تعدّي الشهر مرتاح؟',
            ],
            'en' => [
                'tagline' => 'The salary, the expenses, the rent, the installments and the savings circles, what is left until the end of the month, and how much you can spend each day, on your phone.',
                'kicker' => 'For every Egyptian home that wants to get through the month at ease',
                'headline' => 'Know what is left until the end of the month, and what you can spend each day.',
                'subheadline' => 'Enter the income once a month and add an expense in two taps. The app takes away the expenses, the rent and the installments still due, and shares the rest over the days left.',
                'who' => 'The mother or father who keeps the house money, newly married couples, and anyone who wants to know where the money goes.',
                'problems_kicker' => 'House money problems',
                'problems_title' => 'Why does the salary run out before the month ends?',
                'problems' => [
                    ['icon' => 'calculator', 'title' => 'The money goes and you do not know where', 'body' => 'Some vegetables, some transport, some private lessons, and by the middle of the month the salary is gone.'],
                    ['icon' => 'clock', 'title' => 'An installment or a savings circle payment missed', 'body' => 'The fridge installment, the savings circle and the rent each fall on a different day, and one of them gets forgotten.'],
                    ['icon' => 'chart', 'title' => 'No budget for each thing', 'body' => 'You do not know how much of the salary food takes, or whether outings went over the limit.'],
                ],
                'showcase_title' => 'The month, the expenses and the installments',
                'showcase' => [
                    ['title' => 'This month', 'body' => 'What is left until the end of the month, what you can spend each day, category buttons to add an expense in two taps, and what you still have to pay.'],
                    ['title' => 'Categories and budget', 'body' => 'Food, bills, transport, schools and lessons, medicine, clothes and outings, each with its budget and how much of it is spent.'],
                    ['title' => 'Installments and savings circles', 'body' => 'Each installment with how many are paid and how many are left, and each savings circle with its share and the month you receive.'],
                ],
                'pillars_title' => 'The house money in your hand',
                'pillars' => [
                    ['icon' => 'calculator', 'title' => 'What is left per day', 'body' => 'Income minus what was spent, what was paid and the fixed items still due, with the rest shared over the days left in the month.'],
                    ['icon' => 'message', 'title' => 'A reminder before the due day', 'body' => 'One, two or three days before the rent, the installment and the savings circle, and on the day you receive the circle.'],
                    ['icon' => 'chart', 'title' => 'A report every month', 'body' => 'Bars for each category, income and spending over the last 6 months, and the month\'s summary as a PDF you can send to anyone.'],
                ],
                'metrics' => [['value' => '8', 'label' => 'Ready categories for an Egyptian home, which you can add to and change']],
                'details' => ['All the data stays on the phone with no internet, and no one sees it but you. You can make a backup, send it to yourself on Google Drive or WhatsApp, and restore it when you change phones.'],
                'list' => [
                    'Monthly income: the salary, the wife\'s salary, a pension and any extra work',
                    'A button that copies last month\'s income in one tap',
                    'Categories with a budget each, and you can add a category or rename one',
                    'Add an expense in two taps from the first screen',
                    'Fixed items like the rent and the internet with their due day',
                    'Installments with their count, how many are paid and how many are left',
                    'Savings circles with the share, the length and the month you receive',
                    'What is left until the end of the month and what you can spend each day',
                    'Each month\'s history, bars per category and a PDF summary',
                    'Reminders before each due day',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'Do I have to enter the salary every month?', 'a' => 'At the start of the month tap "same as last month" and the income is copied, then change anything that is different.'],
                    ['q' => 'How does the app work out what is left?', 'a' => 'Income minus the expenses, minus the rent, installments and savings circles paid or still due this month, with the rest shared over the days left.'],
                ],
                'cta_title' => 'Ready to get through the month at ease?',
            ],
        ];
    }
}

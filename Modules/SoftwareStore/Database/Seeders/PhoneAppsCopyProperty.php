<?php

namespace Modules\SoftwareStore\Database\Seeders;

/** Page text of the phone apps for owners of property and farms: rents, and poultry and livestock records. */
class PhoneAppsCopyProperty
{
    public static function rentBook(): array
    {
        return [
            'slug' => 'rent-book-app',
            'name_ar' => 'إيجاري: حساب الإيجارات',
            'name_en' => 'Igari: Rent Book',
            'colors' => ['accent' => '#6d28d9', 'ink' => '#1e0b3d'],
            'ar' => [
                'tagline' => 'شققك ومحلاتك والمستأجرين على موبايلك: مين دفع أنهي شهر، والزيادة السنوية، والعقود اللي قربت تخلص، وإيصال الاستلام.',
                'kicker' => 'حساب الإيجارات للملاك',
                'headline' => 'اعرف مين دفع الإيجار ومين متأخر، والعقد ده بيخلص إمتى.',
                'subheadline' => 'سجّل العقارات والوحدات والعقود، والتطبيق بيحسب الإيجار كل شهر بالزيادة السنوية، وبيوريك المتأخرين، ويطلّعلك إيصال استلام إيجار.',
                'who' => 'صاحب عمارة أو كام شقة ومحل بيأجرهم، وعايز يتابع الإيجارات والعقود ومصاريف العقار من موبايله.',
                'problems_kicker' => 'مشاكل المالك',
                'problems_title' => 'ليه حسابات الإيجار بتتلخبط؟',
                'problems' => [
                    ['icon' => 'calculator', 'title' => 'أنهي شهر اتدفع؟', 'body' => 'المستأجر بيدفع جزء أو بيقدّم أو بيأخر، ومش عارف أنهي شهور خالصة.'],
                    ['icon' => 'chart', 'title' => 'الزيادة السنوية', 'body' => 'كل سنة الإيجار بيزيد نسبة، والحساب بيتلخبط مع الوقت.'],
                    ['icon' => 'clock', 'title' => 'عقود بتخلص', 'body' => 'العقد بيخلص من غير ما تاخد بالك، والشقة الفاضية بتضيع عليك شهور.'],
                ],
                'showcase_title' => 'العقار كله في جيبك',
                'showcase' => [
                    ['title' => 'الشهر ده', 'body' => 'الإيجار المتوقع والمتحصّل والباقي، والمتأخرين، والعقود اللي هتخلص في 60 يوم.'],
                    ['title' => 'العقد', 'body' => 'كل شهر مدفوع أو جزء أو لسه، والإيجار بعد الزيادة، وتسجيل الدفع وإيصال PDF.'],
                    ['title' => 'المصاريف والصافي', 'body' => 'كهربا ومية وصيانة وبواب وضرايب لكل عقار، والصافي كل شهر وكل سنة.'],
                ],
                'pillars_title' => 'حسابات مالك منظمة',
                'pillars' => [
                    ['icon' => 'calculator', 'title' => 'الإيجار بيتحسب لوحده', 'body' => 'من بداية العقد والإيجار ونسبة الزيادة كل سنة. الدفعة بتسدد أقدم شهر الأول.'],
                    ['icon' => 'file', 'title' => 'إيصال استلام', 'body' => 'إيصال باسم المستأجر والشهور اللي اتدفعت والباقي، تبعته أو تطبعه.'],
                    ['icon' => 'message', 'title' => 'تذكير المتأخر', 'body' => 'رسالة واتساب للمستأجر المتأخر بالمبلغ والشهور، بنص انت بتكتبه.'],
                ],
                'metrics' => [['value' => '60', 'label' => 'يوم: التطبيق بينبهك قبل ما العقد يخلص']],
                'details' => ['إيجاري مبيخزنش الإيجار الشهري، بيحسبه من العقد: يوم البداية والإيجار ونسبة الزيادة كل سنة عقد. الوحدة ليها عقد شغال واحد بس، والعقود اللي خلصت بتفضل في التاريخ.'],
                'list' => [
                    'عقارات بالعنوان، ووحدات: شقة أو محل أو جراج، بالرقم والدور',
                    'عقود: المستأجر والبداية والنهاية والإيجار والتأمين والزيادة السنوية ويوم الاستحقاق',
                    'إيجار كل شهر محسوب، والشهور المدفوعة والجزئية واللي لسه',
                    'دفعات بالكاش أو التحويل أو فودافون كاش',
                    'قوايم: المتأخرين، والعقود اللي هتخلص، والوحدات الفاضية',
                    'مصاريف كل عقار وصافي الدخل كل شهر وكل سنة',
                    'إيصال استلام إيجار PDF وتذكير على واتساب',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'بيتابع رجوع التأمين؟', 'a' => 'التأمين متسجل في العقد وبيظهر وانت بتقفله، لكن رجوعه مش بيتسجل كحركة.'],
                    ['q' => 'ينفع أكتر من عمارة؟', 'a' => 'أيوه، عقارات كتير وكل عقار بوحداته ومصاريفه، والتقرير لكلهم أو لعقار واحد.'],
                ],
                'cta_title' => 'جاهز تنظم إيجاراتك؟',
            ],
            'en' => [
                'tagline' => 'Your flats, shops and tenants on your phone: who paid which month, the yearly increase, contracts ending soon, and rent receipts.',
                'kicker' => 'Rent book for owners',
                'headline' => 'Know who paid the rent, who is late, and when each contract ends.',
                'subheadline' => 'Record properties, units and contracts. The app works out each month\'s rent with the yearly increase, shows who is late, and makes a rent receipt.',
                'who' => 'The owner of a building or a few flats and shops who rents them out and wants to follow rents, contracts and property costs from their phone.',
                'problems_kicker' => 'Owner problems',
                'problems_title' => 'Why do rent accounts get mixed up?',
                'problems' => [
                    ['icon' => 'calculator', 'title' => 'Which month was paid?', 'body' => 'A tenant pays part, pays ahead or pays late, and you do not know which months are settled.'],
                    ['icon' => 'chart', 'title' => 'The yearly increase', 'body' => 'Every year the rent goes up by a percentage, and the sums drift over time.'],
                    ['icon' => 'clock', 'title' => 'Contracts that end', 'body' => 'A contract ends without you noticing, and an empty flat loses you months.'],
                ],
                'showcase_title' => 'The whole property in your pocket',
                'showcase' => [
                    ['title' => 'This month', 'body' => 'Expected rent, collected and left, late tenants, and contracts ending within 60 days.'],
                    ['title' => 'A contract', 'body' => 'Each month paid, part paid or unpaid, the rent after increases, and recording a payment with a PDF receipt.'],
                    ['title' => 'Costs and net', 'body' => 'Electricity, water, repairs, doorman and taxes per property, and the net income per month and year.'],
                ],
                'pillars_title' => 'Organized owner accounts',
                'pillars' => [
                    ['icon' => 'calculator', 'title' => 'Rent worked out for you', 'body' => 'From the contract start, the rent and the yearly increase. A payment settles the oldest month first.'],
                    ['icon' => 'file', 'title' => 'Rent receipt', 'body' => 'A receipt with the tenant name, the months paid and what is left, to send or print.'],
                    ['icon' => 'message', 'title' => 'Late reminders', 'body' => 'A WhatsApp message to a late tenant with the amount and months, in your own words.'],
                ],
                'metrics' => [['value' => '60', 'label' => 'Days: the app warns you before a contract ends']],
                'details' => ['Igari does not store monthly rents; it works them out from the contract: the start day, the rent and the increase for each contract year. A unit has only one running contract, and ended contracts stay in the history.'],
                'list' => [
                    'Properties with address, and units: flat, shop or garage, with number and floor',
                    'Contracts: tenant, start and end, rent, deposit, yearly increase and due day',
                    'Each month\'s rent worked out, and the months paid, part paid and unpaid',
                    'Payments by cash, transfer or Vodafone Cash',
                    'Lists: late tenants, contracts ending soon, and empty units',
                    'Costs per property and net income per month and year',
                    'A rent receipt as PDF and a WhatsApp reminder',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'Does it track returning the deposit?', 'a' => 'The deposit is recorded in the contract and shown when you close it, but returning it is not recorded as a movement.'],
                    ['q' => 'Can I have more than one building?', 'a' => 'Yes, many properties, each with its units and costs, and reports for all of them or one.'],
                ],
                'cta_title' => 'Ready to organize your rents?',
            ],
        ];
    }

    public static function farmRecords(): array
    {
        return [
            'slug' => 'farm-records-app',
            'name_ar' => 'عزبة: سجلات المزرعة',
            'name_en' => 'Ezba: Farm Records',
            'colors' => ['accent' => '#4d7c0f', 'ink' => '#172806'],
            'ar' => [
                'tagline' => 'دورات الفراخ والمواشي على موبايلك: النافق والعلف والتحصينات والمصاريف والمبيعات، والربح لكل دورة.',
                'kicker' => 'سجلات مزرعة دواجن ومواشي',
                'headline' => 'اعرف الدورة دي كسبت ولا خسرت، قبل ما تخلص.',
                'subheadline' => 'سجّل النافق والعلف كل يوم في ثواني، والمصاريف والمبيعات، والتطبيق بيحسبلك العمر والعدد الحي ونسبة النافق ومعامل التحويل وتكلفة الفرخة والربح.',
                'who' => 'صاحب مزرعة فراخ تسمين أو بلدي أو بط أو رومي (عنبر أو أكتر)، أو اللي بيسمّن عجول وخراف.',
                'problems_kicker' => 'مشاكل المربي',
                'problems_title' => 'ليه الدورة بتخلص ومش عارف الربح؟',
                'problems' => [
                    ['icon' => 'chart', 'title' => 'النافق والعلف', 'body' => 'كل يوم نافق وشكاير علف، والورقة بتضيع، وآخر الدورة مش عارف استهلكت كام.'],
                    ['icon' => 'calculator', 'title' => 'المصاريف المتفرقة', 'body' => 'أدوية وتحصينات وفرشة وكهربا وعمالة، ومش عارف تكلفة الفرخة الحقيقية.'],
                    ['icon' => 'clock', 'title' => 'ميعاد التحصين', 'body' => 'التحصين بيفوت ميعاده لو مفيش حد فاكره.'],
                ],
                'showcase_title' => 'الدورة كلها في جيبك',
                'showcase' => [
                    ['title' => 'الرئيسية', 'body' => 'التحصينات المطلوبة النهارده أو المتأخرة، والدورات الشغالة بالعمر والعدد الحي وزرار "سجّل النهارده".'],
                    ['title' => 'الدورة', 'body' => 'النافق ونسبته، والعلف، ومعامل التحويل، والتكلفة، وتكلفة الفرخة، والإيراد والربح.'],
                    ['title' => 'الدورات القديمة', 'body' => 'كل دورة خلصت بملخصها وربحها أو خسارتها، وملخص PDF تبعته أو تحتفظ بيه.'],
                ],
                'pillars_title' => 'مزرعة بالأرقام',
                'pillars' => [
                    ['icon' => 'zap', 'title' => 'يوم في ثواني', 'body' => 'النافق، والعلف بالشيكارة أو بالكيلو، ووزن عينة لو حبيت. سجل واحد لكل يوم.'],
                    ['icon' => 'chart', 'title' => 'معامل التحويل', 'body' => 'العلف على الوزن، أول ما يبقى عندك وزن عينة أو مبيعات.'],
                    ['icon' => 'check', 'title' => 'خطة تحصين', 'body' => 'خطة مقترحة حسب النوع تقدر تعدّلها، والمطلوب النهارده قدامك. راجعها دايماً مع الدكتور البيطري.'],
                ],
                'metrics' => [['value' => '6', 'label' => 'أنواع: فراخ بيضاء، بلدي، بط، رومي، عجول، خراف']],
                'details' => ['عزبة بيحسب العمر من يوم وصول الكتكوت، والعدد الحي من العدد في الأول ناقص النافق والمبيع. تكلفة الفرخة = كل المصاريف وتمن الكتاكيت على الفراخ الحية والمبيعة. البيع الأكبر من العدد الحي بيترفض.'],
                'list' => [
                    'دورات بالنوع والعنبر وتاريخ البداية والعدد وتمن الكتكوت أو الراس',
                    'سجل يومي: النافق والعلف ووزن العينة والملاحظات',
                    'مصاريف بالنوع: علف بالطن والسعر، وأدوية وتحصينات وفرشة وكهربا وعمالة ونقل',
                    'خطة تحصينات مقترحة حسب النوع، وتعليم اللي اتعمل',
                    'مبيعات بالوزن وسعر الكيلو أو بالراس، والبيع على مراحل',
                    'العمر والحي ونسبة النافق ومعامل التحويل وتكلفة الفرخة والربح',
                    'ملخص الدورة PDF لما تقفلها',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'خطة التحصينات دي مضمونة؟', 'a' => 'دي خطة مقترحة من الممارسة المعروفة في مصر، والتطبيق بيقول بوضوح تراجعها مع الدكتور البيطري. تقدر تعدّل كل ميعاد.'],
                    ['q' => 'ينفع أكتر من عنبر في نفس الوقت؟', 'a' => 'أيوه، كل عنبر أو دفعة دورة لوحدها بحساباتها، وكلهم قدامك في الرئيسية.'],
                ],
                'cta_title' => 'جاهز تعرف ربح دورتك الجاية؟',
            ],
            'en' => [
                'tagline' => 'Poultry and livestock batches on your phone: deaths, feed, vaccines, costs and sales, and the profit of every batch.',
                'kicker' => 'Poultry and livestock records',
                'headline' => 'Know if this batch is making money before it ends.',
                'subheadline' => 'Log deaths and feed every day in seconds, plus costs and sales. The app works out age, birds alive, death rate, feed conversion, cost per bird and profit.',
                'who' => 'Owners of broiler, local breed, duck or turkey farms (one house or more), or anyone fattening cattle and sheep.',
                'problems_kicker' => 'Farmer problems',
                'problems_title' => 'Why does a batch end without a clear profit?',
                'problems' => [
                    ['icon' => 'chart', 'title' => 'Deaths and feed', 'body' => 'Deaths and feed bags every day, the paper gets lost, and at the end you do not know how much was used.'],
                    ['icon' => 'calculator', 'title' => 'Scattered costs', 'body' => 'Medicine, vaccines, litter, power and labour, and you do not know the real cost per bird.'],
                    ['icon' => 'clock', 'title' => 'Vaccine dates', 'body' => 'A vaccine misses its date when nobody remembers it.'],
                ],
                'showcase_title' => 'The whole batch in your pocket',
                'showcase' => [
                    ['title' => 'Home', 'body' => 'Vaccines due today or late, and the active batches with age, birds alive and a "Log today" button.'],
                    ['title' => 'A batch', 'body' => 'Deaths and death rate, feed, feed conversion, cost, cost per bird, revenue and profit.'],
                    ['title' => 'Past batches', 'body' => 'Every finished batch with its summary and profit or loss, and a PDF summary to send or keep.'],
                ],
                'pillars_title' => 'A farm run by numbers',
                'pillars' => [
                    ['icon' => 'zap', 'title' => 'A day in seconds', 'body' => 'Deaths, feed in bags or kilos, and a weight sample if you like. One log per day.'],
                    ['icon' => 'chart', 'title' => 'Feed conversion', 'body' => 'Feed over weight, as soon as you have a weight sample or sales.'],
                    ['icon' => 'check', 'title' => 'Vaccine plan', 'body' => 'A suggested plan per kind that you can edit, with what is due today in front of you. Always check it with your vet.'],
                ],
                'metrics' => [['value' => '6', 'label' => 'Kinds: broilers, local breed, ducks, turkeys, cattle, sheep']],
                'details' => ['Ezba counts age from the day the chicks arrive, and birds alive as the starting count minus deaths and sales. Cost per bird is all costs plus the chick price over the birds alive and sold. A sale bigger than the birds alive is refused.'],
                'list' => [
                    'Batches with kind, house, start date, count and price per chick or head',
                    'A daily log: deaths, feed, weight sample and notes',
                    'Costs by kind: feed by the ton and price, medicine, vaccines, litter, power, labour and transport',
                    'A suggested vaccine plan per kind, marked as done',
                    'Sales by weight and price per kilo or per head, sold in stages',
                    'Age, alive, death rate, feed conversion, cost per bird and profit',
                    'A batch summary as PDF when you close it',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'Is the vaccine plan guaranteed?', 'a' => 'It is a suggested plan from common practice in Egypt, and the app says plainly to check it with your vet. You can edit every date.'],
                    ['q' => 'Can I run several houses at once?', 'a' => 'Yes, each house or batch is its own batch with its own numbers, and they all show on the home screen.'],
                ],
                'cta_title' => 'Ready to know the profit of your next batch?',
            ],
        ];
    }
}

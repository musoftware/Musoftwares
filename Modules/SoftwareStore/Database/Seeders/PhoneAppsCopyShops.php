<?php

namespace Modules\SoftwareStore\Database\Seeders;

/** Page text of the phone apps for shops and small businesses: the debt book, the cashier, invoices and quotes. */
class PhoneAppsCopyShops
{
    public static function debtBook(): array
    {
        return [
            'slug' => 'debt-book-app',
            'name_ar' => 'كشكول: دفتر الديون',
            'name_en' => 'Kashkol: Debt Book',
            'colors' => ['accent' => '#1f6f5c', 'ink' => '#0b2620'],
            'ar' => [
                'tagline' => 'دفتر الشكك على موبايلك: مين عليه كام، واللي دفعه، وتذكير على واتساب بضغطة.',
                'kicker' => 'دفتر ديون للمحلات',
                'headline' => 'سيب الكشكول الورق. حساب كل زبون ومورد على موبايلك.',
                'subheadline' => 'سجّل اللي الزبون أخده بالأجل واللي دفعه في ثانية، وشوف رصيده على طول، وابعتله تذكير أو كشف حساب PDF على واتساب.',
                'who' => 'البقالة والسوبر ماركت الصغير، ومحل الخضار والجزارة، والصيدلية، وأي محل بيبيع بالأجل لزباينه أو بياخد بضاعة بالأجل من موردين.',
                'problems_kicker' => 'مشاكل الدفتر الورق',
                'problems_title' => 'ليه الشكك بيضيع فلوسك؟',
                'problems' => [
                    ['icon' => 'users', 'title' => 'حسابات منسية', 'body' => 'الدفتر بيتقطع أو بيضيع، والزبون بيقول دفعت وانت مش فاكر.'],
                    ['icon' => 'calculator', 'title' => 'جمع بالإيد', 'body' => 'كل مرة عايز تعرف الرصيد بتجمع وتطرح سطور كتير.'],
                    ['icon' => 'message', 'title' => 'إحراج التذكير', 'body' => 'مش عارف مين متأخر من شهر، وتفكير الزبون بالفلوس محرج.'],
                ],
                'showcase_title' => 'من الزبون للتقرير',
                'showcase' => [
                    ['title' => 'الزباين والموردين', 'body' => 'كل واحد برصيده، اللي عليه بالأحمر واللي ليه بالأخضر، والأكبر رصيد فوق.'],
                    ['title' => 'حساب الزبون', 'body' => 'زرارين: أخد بالأجل ودفع. كل سطر بالتاريخ والبيان والرصيد بعده، وكشف حساب PDF.'],
                    ['title' => 'التقارير والمتأخرين', 'body' => 'إجمالي اللي على الزباين واللي عليك، اللي اتحصّل الشهر ده، والزباين اللي مدفعوش من شهر.'],
                ],
                'pillars_title' => 'دفتر منظم في جيبك',
                'pillars' => [
                    ['icon' => 'zap', 'title' => 'تسجيل في ثانية', 'body' => 'المبلغ والبيان والتاريخ، وبيقبل الأرقام العربي. الرصيد بيتحسب لوحده بالقرش.'],
                    ['icon' => 'phone', 'title' => 'تذكير على واتساب', 'body' => 'رسالة التذكير جاهزة باسم الزبون والمبلغ واسم محلك، وانت بتكتبها بطريقتك.'],
                    ['icon' => 'check', 'title' => 'كشف حساب PDF', 'body' => 'كل السطور بالرصيد بعد كل سطر، باسم محلك وتليفونك، تبعته أو تطبعه.'],
                ],
                'metrics' => [['value' => '2', 'label' => 'دفتر في تطبيق واحد: الزباين والموردين']],
                'details' => ['كشكول بيحسب رصيد كل زبون: اللي أخده بالأجل ناقص اللي دفعه، ورصيد كل مورد: البضاعة اللي استلمتها بالأجل ناقص اللي دفعته. أي سطر تقدر تعدّله أو تمسحه والرصيد بيتظبط لوحده.'],
                'list' => [
                    'زباين وموردين بالاسم والموبايل والملاحظة، وبحث بالاسم أو الرقم',
                    'تسجيل أخد بالأجل ودفع بالمبلغ والبيان والتاريخ',
                    'رصيد كل واحد والرصيد بعد كل سطر',
                    'تذكير على واتساب برسالة انت بتكتبها',
                    'كشف حساب PDF باسم محلك تبعته أو تطبعه',
                    'تقرير: إجمالي اللي على الزباين واللي عليك، والمحصّل والمتباع بالأجل الشهر ده',
                    'قايمة الزباين اللي عليهم فلوس ومدفعوش من 30 يوم',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'ينفع أسجل الموردين كمان؟', 'a' => 'أيوه، فيه تبويب للموردين: البضاعة اللي استلمتها بالأجل واللي دفعتها، وإجمالي اللي عليك.'],
                    ['q' => 'التذكير بيتبعت لوحده؟', 'a' => 'لا، التطبيق بيفتح واتساب والرسالة مكتوبة، وانت اللي بتدوس إرسال. مفيش رسايل بتتبعت من غير ما تشوفها.'],
                ],
                'cta_title' => 'جاهز تسيب الكشكول الورق؟',
            ],
            'en' => [
                'tagline' => 'Your shop credit book on your phone: who owes what, what they paid, and a WhatsApp reminder in one tap.',
                'kicker' => 'Debt book for shops',
                'headline' => 'Leave the paper notebook. Every customer and supplier account on your phone.',
                'subheadline' => 'Record what a customer took on credit and what they paid in a second, see the balance at once, and send them a reminder or a PDF statement on WhatsApp.',
                'who' => 'Groceries and small supermarkets, greengrocers and butchers, pharmacies, and any shop that sells on credit to its customers or buys on credit from suppliers.',
                'problems_kicker' => 'Paper notebook problems',
                'problems_title' => 'Why does credit cost you money?',
                'problems' => [
                    ['icon' => 'users', 'title' => 'Forgotten accounts', 'body' => 'The notebook tears or gets lost, and the customer says they paid while you do not remember.'],
                    ['icon' => 'calculator', 'title' => 'Adding by hand', 'body' => 'Every time you want the balance you add and subtract many lines.'],
                    ['icon' => 'message', 'title' => 'Awkward reminders', 'body' => 'You do not know who has been late for a month, and asking for money is awkward.'],
                ],
                'showcase_title' => 'From the customer to the report',
                'showcase' => [
                    ['title' => 'Customers and suppliers', 'body' => 'Each one with their balance, what they owe in red and what you owe in green, the biggest first.'],
                    ['title' => 'A customer account', 'body' => 'Two buttons: took on credit and paid. Each line with date, note and the balance after it, and a PDF statement.'],
                    ['title' => 'Reports and late payers', 'body' => 'What customers owe and what you owe, what was collected this month, and the customers who have not paid for a month.'],
                ],
                'pillars_title' => 'An organized book in your pocket',
                'pillars' => [
                    ['icon' => 'zap', 'title' => 'Record in a second', 'body' => 'Amount, note and date, and it accepts Arabic digits. The balance is counted to the piastre.'],
                    ['icon' => 'phone', 'title' => 'WhatsApp reminders', 'body' => 'The reminder is ready with the customer name, the amount and your shop name, in your own words.'],
                    ['icon' => 'check', 'title' => 'PDF statement', 'body' => 'Every line with the balance after it, with your shop name and phone, to send or print.'],
                ],
                'metrics' => [['value' => '2', 'label' => 'Books in one app: customers and suppliers']],
                'details' => ['Kashkol counts each customer balance as what they took on credit minus what they paid, and each supplier balance as the goods you received on credit minus what you paid. You can edit or delete any line and the balance follows.'],
                'list' => [
                    'Customers and suppliers with name, mobile and a note, and search by name or number',
                    'Record credit and payments with amount, note and date',
                    'Each balance, and the balance after every line',
                    'WhatsApp reminders with a message you write',
                    'A PDF statement with your shop name, to send or print',
                    'A report: what customers owe and what you owe, collected and sold on credit this month',
                    'A list of customers who owe money and have not paid for 30 days',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'Can I record suppliers too?', 'a' => 'Yes, there is a suppliers tab: goods you received on credit and what you paid, and the total you owe.'],
                    ['q' => 'Is the reminder sent by itself?', 'a' => 'No, the app opens WhatsApp with the message written, and you press send. No message goes out without you seeing it.'],
                ],
                'cta_title' => 'Ready to leave the paper notebook?',
            ],
        ];
    }

    public static function pocketCashier(): array
    {
        return [
            'slug' => 'mobile-cashier-app',
            'name_ar' => 'درج: كاشير الموبايل',
            'name_en' => 'Dorg: Pocket Cashier',
            'colors' => ['accent' => '#1565c0', 'ink' => '#0a1f3d'],
            'ar' => [
                'tagline' => 'كاشير ومخزن على موبايلك: بيع بالباركود من الكاميرا، وإيصال، وربح اليوم، والنواقص.',
                'kicker' => 'كاشير للمحلات الصغيرة',
                'headline' => 'موبايلك يبقى كاشير. من غير جهاز ولا كمبيوتر.',
                'subheadline' => 'امسح الباركود بالكاميرا أو دوّر بالاسم، واحسب الخصم والباقي، واطبع إيصال أو ابعته واتساب. وآخر اليوم اعرف بعت كام وكسبت كام.',
                'who' => 'الكشك والبقالة الصغيرة، ومحل الإكسسوارات أو مستحضرات التجميل، وأي حد بيبيع من البيت أو في معرض ومعندوش جهاز كاشير.',
                'problems_kicker' => 'مشاكل البيع من غير كاشير',
                'problems_title' => 'ليه آخر اليوم مش عارف كسبت كام؟',
                'problems' => [
                    ['icon' => 'calculator', 'title' => 'حساب بالورقة', 'body' => 'بتجمع المبيعات بالإيد، ومش عارف الربح الحقيقي بعد التكلفة.'],
                    ['icon' => 'box', 'title' => 'بضاعة بتخلص فجأة', 'body' => 'الصنف بيخلص من غير ما تاخد بالك لحد ما زبون يطلبه.'],
                    ['icon' => 'zap', 'title' => 'جهاز الكاشير غالي', 'body' => 'جهاز وطابعة وبرنامج تكلفتهم كبيرة على محل صغير.'],
                ],
                'showcase_title' => 'من البيع لقفل اليوم',
                'showcase' => [
                    ['title' => 'شاشة البيع', 'body' => 'امسح بالكاميرا أو دوّر، أو دوس على الأصناف المفضلة. الكمية والخصم والإجمالي قدامك.'],
                    ['title' => 'الدفع والإيصال', 'body' => 'كاش أو فودافون كاش أو إنستاباي أو كارت أو آجل، والباقي بيتحسب، وإيصال 58 أو 80 مم.'],
                    ['title' => 'المخزن والتقارير', 'body' => 'النواقص وقيمة المخزون، ومبيعات وربح اليوم والشهر، والأكتر مبيعاً، وقفل اليوم.'],
                ],
                'pillars_title' => 'كاشير كامل في جيبك',
                'pillars' => [
                    ['icon' => 'search', 'title' => 'باركود بالكاميرا', 'body' => 'كل مسحة بتضيف قطعة، وصنف جديد تضيفه من نفس الشاشة. والكيلو بيقبل كسور.'],
                    ['icon' => 'chart', 'title' => 'ربح حقيقي', 'body' => 'تكلفة كل صنف بتتسجل وقت البيع، فالربح صح حتى لو سعر الشراء اتغير بعدين.'],
                    ['icon' => 'file', 'title' => 'إيصال وقفل يوم', 'body' => 'إيصال باسم محلك تطبعه أو تبعته، وقفل اليوم بالفلوس اللي المفروض في الدرج.'],
                ],
                'metrics' => [['value' => '5', 'label' => 'طرق دفع: كاش وفودافون كاش وإنستاباي وكارت وآجل']],
                'details' => ['درج بيقلل المخزون مع كل بيعة، ولو ألغيت فاتورة بترجع البضاعة للمخزن والفاتورة بتفضل متسجلة إنها ملغية. البيع بالآجل بيعمل حساب للزبون وتقدر تسجل دفعاته بعدين.'],
                'list' => [
                    'أصناف بالباركود والقسم وسعر البيع والتكلفة والكمية والوحدة',
                    'بيع بمسح الباركود بالكاميرا أو بالبحث أو بالأصناف المفضلة',
                    'خصم بمبلغ أو بنسبة، وحساب الباقي',
                    'كاش وفودافون كاش وإنستاباي وكارت وآجل بحساب للزبون',
                    'إيصال 58 أو 80 مم تطبعه أو تبعته واتساب',
                    'استلام بضاعة، وجرد وتالف، وقايمة النواقص وقيمة المخزون',
                    'تقارير: مبيعات وربح اليوم والشهر، وطرق الدفع، والأكتر مبيعاً',
                    'قفل اليوم بملخص تبعته أو تطبعه',
                ],
                'faq' => [
                    ['q' => 'بيطبع على طابعة بلوتوث؟', 'a' => 'الطباعة من خلال الطباعة العادية في أندرويد، فبتشتغل مع الطابعات اللي ليها خدمة طباعة على أندرويد. وتقدر دايماً تبعت الإيصال PDF على واتساب.'],
                    ['q' => 'بيبعت فواتير للضرايب؟', 'a' => 'لا، درج مش مربوط بالفاتورة أو الإيصال الإلكتروني بتاع مصلحة الضرايب.'],
                ],
                'cta_title' => 'جاهز تحوّل موبايلك لكاشير؟',
            ],
            'en' => [
                'tagline' => 'A cashier and stock on your phone: barcode selling with the camera, receipts, the day\'s profit and low stock.',
                'kicker' => 'Cashier for small shops',
                'headline' => 'Your phone becomes a cashier. No device, no computer.',
                'subheadline' => 'Scan barcodes with the camera or search by name, work out the discount and change, and print a receipt or send it on WhatsApp. At day end, see what you sold and what you earned.',
                'who' => 'Kiosks and small groceries, accessories or cosmetics shops, and anyone selling from home or at a fair with no cashier device.',
                'problems_kicker' => 'Selling without a cashier',
                'problems_title' => 'Why don\'t you know your profit at day end?',
                'problems' => [
                    ['icon' => 'calculator', 'title' => 'Paper sums', 'body' => 'You add up sales by hand and do not know the real profit after cost.'],
                    ['icon' => 'box', 'title' => 'Goods run out suddenly', 'body' => 'An item runs out without you noticing until a customer asks for it.'],
                    ['icon' => 'zap', 'title' => 'Cashier devices cost a lot', 'body' => 'A device, a printer and software are a big cost for a small shop.'],
                ],
                'showcase_title' => 'From the sale to closing the day',
                'showcase' => [
                    ['title' => 'The sales screen', 'body' => 'Scan with the camera, search, or tap your favourite items. Quantity, discount and total in front of you.'],
                    ['title' => 'Payment and receipt', 'body' => 'Cash, Vodafone Cash, InstaPay, card or credit, the change worked out, and a 58 or 80 mm receipt.'],
                    ['title' => 'Stock and reports', 'body' => 'Low stock and stock value, the day\'s and month\'s sales and profit, best sellers, and closing the day.'],
                ],
                'pillars_title' => 'A full cashier in your pocket',
                'pillars' => [
                    ['icon' => 'search', 'title' => 'Camera barcodes', 'body' => 'Each scan adds one piece, and a new item is added from the same screen. Kilo items take fractions.'],
                    ['icon' => 'chart', 'title' => 'Real profit', 'body' => 'Each item\'s cost is saved at the time of sale, so profit stays right even when the buying price changes later.'],
                    ['icon' => 'file', 'title' => 'Receipts and day close', 'body' => 'A receipt with your shop name to print or send, and a day close with the cash that should be in the drawer.'],
                ],
                'metrics' => [['value' => '5', 'label' => 'Payment methods: cash, Vodafone Cash, InstaPay, card and credit']],
                'details' => ['Dorg lowers the stock with every sale. Cancelling a sale puts the goods back and keeps the sale recorded as cancelled. A credit sale opens an account for the customer, and you record their payments later.'],
                'list' => [
                    'Items with barcode, category, sell price, cost, quantity and unit',
                    'Selling by camera barcode scan, search or favourite items',
                    'Discount by amount or percent, and the change',
                    'Cash, Vodafone Cash, InstaPay, card and credit with a customer account',
                    'A 58 or 80 mm receipt to print or send on WhatsApp',
                    'Receiving goods, stock counts and damaged items, low stock and stock value',
                    'Reports: the day\'s and month\'s sales and profit, payment methods, best sellers',
                    'A day close summary to send or print',
                ],
                'faq' => [
                    ['q' => 'Does it print on a Bluetooth printer?', 'a' => 'Printing goes through normal Android printing, so it works with printers that have an Android print service. You can always send the receipt as PDF on WhatsApp.'],
                    ['q' => 'Does it send invoices to the tax authority?', 'a' => 'No, Dorg is not connected to the tax authority\'s e-invoice or e-receipt.'],
                ],
                'cta_title' => 'Ready to turn your phone into a cashier?',
            ],
        ];
    }

    public static function invoicesQuotes(): array
    {
        return [
            'slug' => 'invoices-quotes-app',
            'name_ar' => 'بيان: فواتير وعروض أسعار',
            'name_en' => 'Bayan: Invoices and Quotes',
            'colors' => ['accent' => '#0e7490', 'ink' => '#082f36'],
            'ar' => [
                'tagline' => 'عرض سعر أو فاتورة شيك من موبايلك، PDF على واتساب في دقيقة، وتعرف مين لسه عليه فلوس.',
                'kicker' => 'فواتير وعروض أسعار',
                'headline' => 'ابعت عرض سعر شيك لعميلك وانت لسه عنده.',
                'subheadline' => 'اكتب البنود من الأصناف المحفوظة، والخصم والضريبة بيتحسبوا لوحدهم، وابعت PDF باسم ورشتك على واتساب. ولما العميل يوافق، حوّل العرض فاتورة وسجّل الدفعات.',
                'who' => 'ورش الألوميتال والمطابخ والنجارة، والكهربائي والسباك، والمطابع، والفريلانسرز، وأي حد بيبعت عروض أسعار وفواتير لعملاءه.',
                'problems_kicker' => 'مشاكل العروض والفواتير',
                'problems_title' => 'ليه العرض بياخد وقت والفلوس بتتأخر؟',
                'problems' => [
                    ['icon' => 'file', 'title' => 'عرض على ورقة', 'body' => 'العرض المكتوب بالإيد مش شيك، وبيتلخبط لما تعدّل الكميات والأسعار.'],
                    ['icon' => 'calculator', 'title' => 'حسابات الخصم والضريبة', 'body' => 'خصم على بند وخصم على الإجمالي وضريبة 14%، والآلة الحاسبة بتغلط.'],
                    ['icon' => 'users', 'title' => 'مين لسه مدفعش؟', 'body' => 'فواتير مدفوعة جزء ومتأخرة، ومش عارف إجمالي فلوسك برّه.'],
                ],
                'showcase_title' => 'من العرض للتحصيل',
                'showcase' => [
                    ['title' => 'العروض', 'body' => 'كل عرض بحالته: مسودة أو اتبعت أو اتوافق عليه أو اترفض، وتاريخ آخر صلاحية.'],
                    ['title' => 'المستند', 'body' => 'البنود والكميات والخصم والضريبة والإجمالي، وزرار PDF وواتساب و"حوّلها فاتورة".'],
                    ['title' => 'الفواتير والتقارير', 'body' => 'المدفوع والجزئي واللي لسه، والمتحصّل الشهر ده، وحساب كل عميل.'],
                ],
                'pillars_title' => 'شغلك يبان محترم',
                'pillars' => [
                    ['icon' => 'file', 'title' => 'PDF باسمك', 'body' => 'اسم ورشتك وتليفونك وعنوانك وسطر آخر الورقة، وترقيم تلقائي للعروض والفواتير.'],
                    ['icon' => 'calculator', 'title' => 'حسابات مظبوطة', 'body' => 'خصم على كل بند وخصم على الإجمالي، والضريبة على اللي باقي، بالقرش.'],
                    ['icon' => 'refresh', 'title' => 'العرض يبقى فاتورة', 'body' => 'ضغطة واحدة تحوّل العرض فاتورة بنفس البنود، وتسجّل الدفعات عليها.'],
                ],
                'metrics' => [['value' => '14%', 'label' => 'ضريبة القيمة المضافة جاهزة، وتقدر تقفلها أو تغيّرها']],
                'details' => ['بيان بيحسب كل بند: الكمية في السعر ناقص خصم البند، وبعدين خصم الإجمالي، وبعدين الضريبة على اللي باقي. حالة الفاتورة بتتحسب من الدفعات: مدفوعة أو جزء أو لسه.'],
                'list' => [
                    'عملاء بالاسم والتليفون والعنوان',
                    'أصناف وخدمات محفوظة بالوحدة والسعر',
                    'عروض أسعار وفواتير بترقيم تلقائي منفصل',
                    'خصم على البند وعلى الإجمالي، وضريبة اختيارية',
                    'تحويل العرض لفاتورة، ونسخ أي مستند',
                    'دفعات على الفاتورة بالمبلغ والتاريخ والطريقة',
                    'PDF على واتساب، وتقارير: الفواتير والمتحصّل والمتبقي وحساب كل عميل',
                    'نسخة احتياطية واسترجاعها',
                ],
                'faq' => [
                    ['q' => 'دي فاتورة إلكترونية للضرايب؟', 'a' => 'لا، بيان بيعمل فاتورة PDF لعميلك، ومش مربوط بمنظومة الفاتورة الإلكترونية بتاعة مصلحة الضرايب.'],
                    ['q' => 'ينفع أحط لوجو؟', 'a' => 'الورقة فيها اسم نشاطك وتليفونك وعنوانك. نسخة بلوجو نشاطك ممكن كتعديل خاص.'],
                ],
                'cta_title' => 'جاهز تبعت عرضك الجاي من موبايلك؟',
            ],
            'en' => [
                'tagline' => 'A neat quote or invoice from your phone, as a PDF on WhatsApp in a minute, and you know who still owes you.',
                'kicker' => 'Invoices and quotes',
                'headline' => 'Send your client a neat quote while you are still at their place.',
                'subheadline' => 'Pick lines from your saved items, let the discount and tax add up by themselves, and send a PDF with your workshop name on WhatsApp. When the client agrees, turn the quote into an invoice and record payments.',
                'who' => 'Aluminium, kitchen and carpentry workshops, electricians and plumbers, print shops, freelancers, and anyone who sends quotes and invoices to clients.',
                'problems_kicker' => 'Quote and invoice problems',
                'problems_title' => 'Why do quotes take time and payments come late?',
                'problems' => [
                    ['icon' => 'file', 'title' => 'Quotes on paper', 'body' => 'A handwritten quote does not look professional and gets messy when quantities and prices change.'],
                    ['icon' => 'calculator', 'title' => 'Discount and tax sums', 'body' => 'A line discount, a total discount and 14% tax, and the calculator gets it wrong.'],
                    ['icon' => 'users', 'title' => 'Who has not paid?', 'body' => 'Part-paid and late invoices, and you do not know how much money is still out.'],
                ],
                'showcase_title' => 'From the quote to the payment',
                'showcase' => [
                    ['title' => 'Quotes', 'body' => 'Each quote with its state: draft, sent, accepted or rejected, and its valid-until date.'],
                    ['title' => 'A document', 'body' => 'Lines, quantities, discount, tax and total, with PDF, WhatsApp and "Turn into invoice" buttons.'],
                    ['title' => 'Invoices and reports', 'body' => 'Paid, part paid and unpaid, collected this month, and each client\'s account.'],
                ],
                'pillars_title' => 'Your work looks professional',
                'pillars' => [
                    ['icon' => 'file', 'title' => 'A PDF with your name', 'body' => 'Your workshop name, phone, address and a closing line, and automatic numbers for quotes and invoices.'],
                    ['icon' => 'calculator', 'title' => 'Exact sums', 'body' => 'A discount on each line and on the total, and tax on what is left, to the piastre.'],
                    ['icon' => 'refresh', 'title' => 'The quote becomes an invoice', 'body' => 'One tap turns a quote into an invoice with the same lines, and you record payments on it.'],
                ],
                'metrics' => [['value' => '14%', 'label' => 'VAT ready, and you can turn it off or change it']],
                'details' => ['Bayan works out each line as quantity times price minus the line discount, then the total discount, then the tax on what is left. An invoice\'s state comes from its payments: paid, part paid or unpaid.'],
                'list' => [
                    'Clients with name, phone and address',
                    'Saved items and services with unit and price',
                    'Quotes and invoices with separate automatic numbering',
                    'Line and total discounts, and optional tax',
                    'Turning a quote into an invoice, and duplicating any document',
                    'Payments on an invoice with amount, date and method',
                    'PDF on WhatsApp, and reports: invoiced, collected, outstanding and each client\'s account',
                    'Backup and restore',
                ],
                'faq' => [
                    ['q' => 'Is this a tax e-invoice?', 'a' => 'No, Bayan makes a PDF invoice for your client and is not connected to the tax authority\'s e-invoice system.'],
                    ['q' => 'Can I add a logo?', 'a' => 'The paper has your business name, phone and address. A version with your logo is possible as a custom change.'],
                ],
                'cta_title' => 'Ready to send your next quote from your phone?',
            ],
        ];
    }
}

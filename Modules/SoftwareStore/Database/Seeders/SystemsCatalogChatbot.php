<?php

namespace Modules\SoftwareStore\Database\Seeders;

/**
 * The AI customer service chatbot (Node.js and MySQL), sold as source code like the other systems. The setup service
 * at ai-chatbot-whatsapp-automation stays as it is (owner's choice, 2026-12-02).
 * The facts come from the system's SETUP.md, schema and test suite (27 tests on a real database, with a stand-in AI
 * and Meta server). Limits are stated on purpose: text only, the QR route is not Meta's official way and can get a
 * number blocked, AI and Meta fees are paid by the customer, Arabic interface only, needs a VPS (not cPanel).
 */
class SystemsCatalogChatbot
{
    public const SCREENS = 4;

    /** @return array<string, mixed> */
    public static function system(): array
    {
        return [
            'slug' => 'ai-chatbot-system', 'stack' => 'Node.js', 'demo_data' => false, 'screens' => self::SCREENS,
            'colors' => ['accent' => '#16a34a', 'ink' => '#0b2a1a'],
            'name_en' => 'AI Chatbot System for WhatsApp and Websites', 'name_ar' => 'نظام شات بوت بالذكاء الاصطناعي لواتساب والمواقع',
            'tagline_en' => 'An AI bot that answers your customers on your website and WhatsApp from your own files, and hands over to your team.',
            'tagline_ar' => 'بوت ذكاء اصطناعي بيرد على عملائك على موقعك وواتساب من ملفاتك انت، وبيحوّل لفريقك لما يحتاج.',
            'ar' => self::arabic(),
            'en' => self::english(),
        ];
    }

    private static function arabic(): array
    {
        return [
            'kicker' => 'خدمة عملاء بالذكاء الاصطناعي', 'headline' => 'شات بوت بيرد على عملائك ليل ونهار، من ملفاتك انت مش من دماغه.',
            'subheadline' => 'ارفع أسعارك وسياساتك وأسئلة عملائك، والبوت يرد منها على موقعك وعلى واتساب. لما ميعرفش أو العميل يطلب حد، بيحوّل لفريقك ويسكت. وتختار أي ذكاء اصطناعي: ChatGPT أو Claude أو Gemini أو DeepSeek أو غيرهم.',
            'who' => 'محل أو عيادة أو مطعم أو شركة بتجيلها نفس الأسئلة كل يوم على واتساب والموقع، وعايزة ترد بسرعة من غير ما تعيّن ناس أكتر.',
            'problems_title' => 'ليه الرد اليدوي بيضيّع عملاء؟',
            'problems' => [
                ['icon' => 'clock', 'title' => 'العميل بيستنى', 'body' => 'رسايل بالليل والإجازات بتستنى لبكرة، والعميل بيروح لغيرك.'],
                ['icon' => 'message', 'title' => 'نفس الأسئلة طول اليوم', 'body' => 'فريقك بيكرر نفس إجابات الأسعار والمواعيد والتوصيل بدل ما يشتغل.'],
                ['icon' => 'search', 'title' => 'بوتات بتألّف', 'body' => 'البوت العادي بيرد من دماغه وبيقول أسعار ومواعيد غلط.'],
            ],
            'showcase_title' => 'البوت وفريقك وصاحب الحساب', 'showcase' => [
                ['title' => 'صندوق المحادثات', 'body' => 'كل محادثات الموقع وواتساب في مكان واحد، اللي مستنية حد بتظهر الأول، وتحت كل رد للبوت المصادر اللي رد منها. الموظف يستلم من البوت ويرد ويرجّعها له.'],
                ['title' => 'المعرفة', 'body' => 'أسئلة وإجابات، وملفات PDF وWord ونصوص، وصفحات من موقعك. كله بيتقري ويتقطّع لأجزاء، والبوت بيدوّر فيه بالمعنى وبالكلمات قبل كل رد.'],
                ['title' => 'الإعدادات', 'body' => 'شركة الذكاء الاصطناعي والموديل، شخصية البوت وإمتى يحوّل، القنوات، الفريق، وصفحة تجرّب فيها البوت زي العميل.'],
            ],
            'pillars_title' => 'اللي بيفرق البوت ده',
            'pillars' => [
                ['icon' => 'database', 'title' => 'بيرد من معرفتك (RAG)', 'body' => 'بيدوّر في ملفاتك وأسئلتك قبل كل رد، ولو الإجابة مش موجودة مبيألفش وبيحوّل لفريقك.'],
                ['icon' => 'zap', 'title' => 'أي ذكاء اصطناعي', 'body' => 'OpenAI وClaude وGemini وDeepSeek وMistral وQwen وGroq وxAI وOpenRouter، أو Ollama على سيرفرك من غير اشتراك.'],
                ['icon' => 'phone', 'title' => 'موقعك وواتساب', 'body' => 'شات على موقعك بسطر واحد، وواتساب الرسمي Cloud API، أو رقم واتساب عادي بالـ QR.'],
                ['icon' => 'users', 'title' => 'فريقك جاهز', 'body' => 'لما البوت يحوّل بيوصل تنبيه لفريقك، والموظف يرد من نفس الصفحة والرسالة تروح للعميل على قناته.'],
            ],
            'before_after' => ['kicker' => 'الفرق العملي', 'title' => 'قبل وبعد البوت', 'before_title' => 'رد يدوي', 'after_title' => 'مع البوت',
                'before' => [['b' => 'الرد', 't' => 'لما حد يفضى.'], ['b' => 'الإجابة', 't' => 'كل موظف بيقول حاجة.'], ['b' => 'بالليل', 't' => 'العميل بيستنى للصبح.']],
                'after' => [['b' => 'الرد', 't' => 'في ثواني.'], ['b' => 'الإجابة', 't' => 'من نفس المعرفة دايماً.'], ['b' => 'بالليل', 't' => 'البوت بيرد، والصعب بيستنى فريقك.']]],
            'metrics' => [['value' => '11', 'label' => 'نوع خدمة ذكاء اصطناعي جاهز'], ['value' => '3', 'label' => 'قنوات: الموقع، واتساب الرسمي، واتساب QR'], ['value' => '27', 'label' => 'اختبار آلي في الكود على قاعدة بيانات حقيقية']],
            'paragraphs' => [
                'البوت بيقرا كل ملف أو صفحة في الخلفية ويقطّعه لأجزاء صغيرة. مع كل سؤال بيدوّر فيها بالمعنى وبالكلمات مع بعض، وياخد أقرب الأجزاء ويديها للموديل مع آخر رسايل المحادثة، فالرد بيبقى من كلامك انت وبنفس لهجة العميل.',
                'مفاتيح الذكاء الاصطناعي وتوكن واتساب بيتحفظوا متشفّرين ومش بيظهروا تاني. رسايل واتساب الرسمي بتتأكد إنها من Meta بالتوقيع، والشات بيظهر بس في المواقع اللي انت تحددها.',
            ],
            'list' => ['صندوق محادثات للفريق بحالات (البوت بيرد، مع الفريق، مقفولة)', 'تحويل للفريق بتنبيه لما البوت ميعرفش أو العميل يطلب حد', 'معرفة من أسئلة وإجابات وملفات PDF وWord وصفحات ويب', 'بحث بالمعنى والكلمات مع بعض، والمصادر ظاهرة تحت كل رد', '11 نوع خدمة ذكاء اصطناعي، وأي خدمة بصيغة OpenAI', 'شات للموقع بسطر واحد، وتحديد المواقع المسموحة', 'واتساب الرسمي Cloud API بتوقيع Meta', 'ربط رقم واتساب عادي بالـ QR', 'صفحة تجرّب فيها البوت زي العميل', 'حسابات للفريق بصلاحيات', 'أرقام الاستخدام والتوكنز لكل موديل', 'ملفات تشغيل nginx و systemd ونسخ احتياطي يومي'],
            'faq' => [
                ['q' => 'ممكن البوت يقول حاجة غلط؟', 'a' => 'ممكن، زي أي ذكاء اصطناعي. علشان كده بيرد من معرفتك بس (لو مفعّلها)، وبيحوّل لفريقك لما ميعرفش، وكل رد تحته المصادر اللي رد منها. اقرا أول المحادثات بنفسك وظبط المعرفة.'],
                ['q' => 'مين بيدفع للذكاء الاصطناعي وواتساب؟', 'a' => 'انت، مباشرة للشركة: OpenAI أو Google أو غيرهم على قد الاستخدام، وMeta على محادثات واتساب الرسمي. Gemini فيه استخدام مجاني بحدود، وOllama على سيرفرك من غير فواتير.'],
                ['q' => 'إيه الفرق بين واتساب الرسمي والـ QR؟', 'a' => 'الرسمي من Meta والرقم مبيتحظرش، بس محتاج حساب Meta Business متوثّق. الـ QR بيربط أي رقم زي واتساب ويب وأسهل في البداية، بس مش طريقة Meta الرسمية، وواتساب ممكن يحظر الرقم لو بعت كتير أو اتعمل عليه بلاغ.'],
            ],
            'cta_title' => 'جاهز تخلّي البوت يرد على عملائك؟',
            'included' => ['واجهة عربية بالكامل، والبوت بيرد بلغة العميل', 'الرسايل المكتوبة بس (الصوت والصور مش مدعومين)'],
            'payments_faq' => ['q' => 'البوت بيستقبل دفع أو طلبات؟', 'a' => 'لا، البوت بيرد ويحوّل لفريقك. استقبال الطلبات أو الحجز أو ربطه بنظامك ممكن في باقة التعديلات.'],
            'need_body' => 'سيرفر لينكس VPS عليه Node.js 20 أو أحدث وقاعدة بيانات MySQL 8، ودومين بشهادة HTTPS، وحساب عند شركة ذكاء اصطناعي واحدة على الأقل. مش بيشتغل على استضافة cPanel العادية.',
            'install_faq' => ['q' => 'التركيب صعب؟', 'a' => 'الخطوات مكتوبة في دليل مرفق: قاعدة البيانات، ملف الإعدادات، تنزيل المكتبات، وتشغيله بملفات systemd و nginx الجاهزة، وإزاي تجيب مفتاح الذكاء الاصطناعي وتوصّل واتساب الرسمي.'],
            'language_faq' => ['q' => 'النظام بيدعم اللغتين؟', 'a' => 'الواجهة عربي بس، والبوت نفسه بيرد بأي لغة العميل كتب بيها. إضافة الإنجليزي للواجهة وتغيير الاسم والألوان ممكنين في باقة التعديلات.'],
        ];
    }

    private static function english(): array
    {
        return [
            'kicker' => 'AI customer service', 'headline' => 'A chatbot that answers your customers day and night, from your own files, not from guesses.',
            'subheadline' => 'Upload your prices, policies and common questions, and the bot answers from them on your website and WhatsApp. When it does not know or the customer asks for a person, it hands over to your team and goes quiet. Use any AI: ChatGPT, Claude, Gemini, DeepSeek and more.',
            'who' => 'Shops, clinics, restaurants and companies that get the same questions every day on WhatsApp and their website, and want fast answers without hiring more people.',
            'problems_title' => 'Why does answering by hand lose customers?',
            'problems' => [
                ['icon' => 'clock', 'title' => 'Customers wait', 'body' => 'Messages at night and on holidays wait until tomorrow, and the customer goes elsewhere.'],
                ['icon' => 'message', 'title' => 'The same questions all day', 'body' => 'Your team repeats the same prices, hours and delivery answers instead of working.'],
                ['icon' => 'search', 'title' => 'Bots that make things up', 'body' => 'A plain bot answers from guesses and gives wrong prices and hours.'],
            ],
            'showcase_title' => 'The bot, your team and the owner', 'showcase' => [
                ['title' => 'The inbox', 'body' => 'Every website and WhatsApp chat in one place, the ones waiting for a person first, and under each bot answer the sources it used. A team member takes over, replies and gives it back.'],
                ['title' => 'The knowledge', 'body' => 'Questions and answers, PDF and Word files, texts and pages from your website. Everything is read, cut into pieces and turned into vectors, and the bot searches it by meaning and by words before each answer.'],
                ['title' => 'The settings', 'body' => 'The AI company and model, the bot\'s voice and when it hands over, the channels, the team, and a page to try the bot as a customer would.'],
            ],
            'pillars_title' => 'What makes this bot different',
            'pillars' => [
                ['icon' => 'database', 'title' => 'Answers from your knowledge (RAG)', 'body' => 'It searches your files and questions before each answer, and when the answer is not there it does not make one up: it hands over to your team.'],
                ['icon' => 'zap', 'title' => 'Any AI', 'body' => 'OpenAI, Claude, Gemini, DeepSeek, Mistral, Qwen, Groq, xAI and OpenRouter, or Ollama on your own server with no subscription.'],
                ['icon' => 'phone', 'title' => 'Your website and WhatsApp', 'body' => 'A website chat box from one line, the official WhatsApp Cloud API, or a normal WhatsApp number linked by QR.'],
                ['icon' => 'users', 'title' => 'Your team is ready', 'body' => 'When the bot hands over your team is alerted, and a team member replies from the same page; the message goes to the customer on their channel.'],
            ],
            'before_after' => ['kicker' => 'The practical difference', 'title' => 'Before and after the bot', 'before_title' => 'Answering by hand', 'after_title' => 'With the bot',
                'before' => [['b' => 'Reply', 't' => 'When someone is free.'], ['b' => 'Answer', 't' => 'Each person says something else.'], ['b' => 'At night', 't' => 'The customer waits for morning.']],
                'after' => [['b' => 'Reply', 't' => 'In seconds.'], ['b' => 'Answer', 't' => 'Always from the same knowledge.'], ['b' => 'At night', 't' => 'The bot answers, the hard ones wait for your team.']]],
            'metrics' => [['value' => '11', 'label' => 'Kinds of AI service ready'], ['value' => '3', 'label' => 'Channels: website, official WhatsApp, WhatsApp by QR'], ['value' => '27', 'label' => 'Automated tests on a real database']],
            'paragraphs' => [
                'The bot reads every file or page in the background and cuts it into small pieces. With each question it searches them by meaning (vectors) and by words together, and gives the closest pieces to the model with the latest messages of the chat, so the answer comes from your own words in the customer\'s dialect.',
                'AI keys and the WhatsApp token are stored encrypted and never shown again. Official WhatsApp messages are checked against Meta\'s signature, and the chat box shows only on the websites you list.',
            ],
            'list' => ['A team inbox with states (bot answering, with the team, closed)', 'Hand-over to the team with an alert when the bot does not know or the customer asks for a person', 'Knowledge from questions and answers, PDF and Word files and web pages', 'Search by meaning and words together, with the sources shown under each answer', '11 kinds of AI service, and any OpenAI-format service', 'A website chat box from one line, with a list of allowed sites', 'The official WhatsApp Cloud API with Meta\'s signature', 'A normal WhatsApp number linked by QR', 'A page to try the bot as a customer', 'Team accounts with roles', 'Usage and tokens per model', 'Ready nginx and systemd files and a daily backup'],
            'faq' => [
                ['q' => 'Can the bot say something wrong?', 'a' => 'It can, like any AI. That is why it answers only from your knowledge (when turned on), hands over to your team when it does not know, and shows the sources under each answer. Read the first chats yourself and adjust the knowledge.'],
                ['q' => 'Who pays the AI company and WhatsApp?', 'a' => 'You do, directly: OpenAI, Google or others by usage, and Meta for official WhatsApp conversations. Gemini has a free tier with limits, and Ollama on your server has no bills.'],
                ['q' => 'What is the difference between official WhatsApp and QR?', 'a' => 'The official one is Meta\'s and the number does not get blocked, but it needs a verified Meta Business account. QR links any number like WhatsApp Web and is easier to start, but it is not Meta\'s official way, and WhatsApp may block a number that sends a lot or gets reported.'],
            ],
            'cta_title' => 'Ready to let the bot answer your customers?',
            'included' => ['A fully Arabic interface; the bot answers in the customer\'s language', 'Text messages only (voice and pictures are not supported)'],
            'payments_faq' => ['q' => 'Does the bot take payments or orders?', 'a' => 'No, the bot answers and hands over to your team. Taking orders or bookings, or connecting it to your system, is possible in the plan with changes.'],
            'need_body' => 'A Linux VPS with Node.js 20 or newer and a MySQL 8 database, a domain with HTTPS, and an account with at least one AI company. It does not run on normal cPanel shared hosting.',
            'install_faq' => ['q' => 'Is it hard to install?', 'a' => 'The steps are in an included guide: the database, the settings file, installing the packages and running it with the ready systemd and nginx files, plus how to get an AI key and connect official WhatsApp.'],
            'language_faq' => ['q' => 'Does it support both languages?', 'a' => 'The interface is Arabic only, and the bot answers in whatever language the customer writes. Adding English to the interface and changing the name and colors are possible in the plan with changes.'],
        ];
    }
}

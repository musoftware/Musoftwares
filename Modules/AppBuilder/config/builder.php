<?php

return [
    // A cheap model talks with the customer. The expensive build model is set on the worker on the owner's PC.
    'chat_model' => env('BUILDER_CHAT_MODEL', 'claude-haiku-5-5'),
    'chat_effort' => env('BUILDER_CHAT_EFFORT', 'low'),
    // Server-side refusal fallback. Haiku does not support it, so turn it on only for Opus or Sonnet chat models.
    'chat_fallback' => (bool) env('BUILDER_CHAT_FALLBACK', false),
    // the chat may search the web before answering about something the team has not built before (a game, a
    // new kind of system); Haiku has only the basic search tool. About $0.01 per search.
    // a guest's first messages before any price go to Google's free Gemini tier; Claude answers everyone else and
    // whenever Gemini fails or its free limit is reached. Off while GEMINI_API_KEY is empty.
    'free_chat' => [
        'key' => env('GEMINI_API_KEY', ''),
        'model' => env('BUILDER_FREE_CHAT_MODEL', 'gemini-3.6-flash'),
        'url' => env('BUILDER_FREE_CHAT_URL', 'https://generativelanguage.googleapis.com/v1beta/models'),
        'turns' => (int) env('BUILDER_FREE_CHAT_TURNS', 15),
    ],
    // a customer who went quiet before paying: a reminder email after these days, then the discount email
    'follow_up' => [
        'remind_after_days' => (int) env('BUILDER_FOLLOW_UP_DAYS', 2),
        'offer_after_days' => (int) env('BUILDER_FOLLOW_UP_OFFER_DAYS', 7),
    ],
    // after delivery the price follows the real build cost plus this share (more when a referrer also earns);
    // a signed-in customer gets what they paid above it back as site balance
    'settlement' => [
        'enabled' => (bool) env('BUILDER_SETTLEMENT', true),
        'markup' => (float) env('BUILDER_SETTLEMENT_MARKUP', 0.20),
        'referral_markup' => (float) env('BUILDER_SETTLEMENT_REFERRAL_MARKUP', 0.50),
    ],
    'chat_web_search' => [
        'enabled' => (bool) env('BUILDER_CHAT_WEB_SEARCH', true),
        'tool' => env('BUILDER_CHAT_WEB_SEARCH_TOOL', 'web_search_20250305'),
        'max_uses' => (int) env('BUILDER_CHAT_WEB_SEARCH_MAX', 3),
    ],
    // what the chat model costs, to show the owner what each chat cost (the same prices the worker uses)
    'chat_prices' => [
        'input_usd_per_mtok' => (float) env('BUILDER_CHAT_INPUT_USD_PER_MTOK', 0.1),
        'output_usd_per_mtok' => (float) env('BUILDER_CHAT_OUTPUT_USD_PER_MTOK', 0.5),
    ],

    // What Claude costs us is a business cost, once the credit Claude gave us for free is used up
    'ai_cost' => [
        'free_credit_usd' => (float) env('BUILDER_AI_FREE_CREDIT_USD', 200),
        'reason' => 'Claude AI',
    ],

    // the cards of Musoftware's ready programs a new project can start from; empty means Resources/starters.json
    'starters_file' => env('BUILDER_STARTERS_FILE', ''),
    // the free ready designs a customer without a design picks from; empty means Resources/designs.json
    'designs_file' => env('BUILDER_DESIGNS_FILE', ''),

    // Shared secret the worker sends as a Bearer token. Empty means the worker API is closed.
    'worker_token' => env('BUILDER_WORKER_TOKEN', ''),

    // Price = build cost in USD x markup, never below the minimum. Build cost comes from Claude's token estimate
    // and the build model's price. A markup of 3 also covers a build that runs past its estimate: the worker can
    // spend up to budget x 1.5 = 3 x the estimate, so even the worst build does not lose money.
    'pricing' => [
        'currency' => 'USD',
        // an agent that writes N tokens of code also thinks, re-reads files and runs tests; this covers that work.
        // It is the starting value: once a kind of project has enough delivered builds, their real cost is used.
        'work_factor' => (float) env('BUILDER_WORK_FACTOR', 4),
        // a change reads, runs and tests the whole existing project before it writes a line, so each estimated
        // token costs more than in a new build (the ZainArena paywall change cost 14x its estimate)
        'change_work_factor' => (float) env('BUILDER_CHANGE_WORK_FACTOR', 14),
        'learning' => [
            'samples' => 10,
            'min_samples' => 5,
            'min_factor' => 1,
            'max_factor' => 20,
        ],
        'markup' => (float) env('BUILDER_MARKUP', 3),
        'minimum' => (float) env('BUILDER_MINIMUM_PRICE', 0),
        // a change to a delivered or imported program is priced by its own work, never by the minimum of a whole
        // project of its type (a change to a Flutter app is not a new app); this is the least a change costs
        'change_minimum' => (float) env('BUILDER_CHANGE_MINIMUM', 5),
        // the worker stops spending once real cost passes the estimate times this
        'budget_factor' => (float) env('BUILDER_BUDGET_FACTOR', 2),
        'min_tokens' => 8000,
        'max_tokens' => 200000,
    ],

    // The least a project of each type costs, whatever the token estimate says: the price follows what the work
    // is worth, and the build gets enough budget to finish it properly. USD.
    'project_types' => [
        'page' => (float) env('BUILDER_MIN_PAGE', 1),
        'website' => (float) env('BUILDER_MIN_WEBSITE', 40),
        'web_app' => (float) env('BUILDER_MIN_WEB_APP', 60),
        'system' => (float) env('BUILDER_MIN_SYSTEM', 150),
        'extension' => (float) env('BUILDER_MIN_EXTENSION', 25),
        'desktop' => (float) env('BUILDER_MIN_DESKTOP', 80),
        'app_simple' => (float) env('BUILDER_MIN_APP_SIMPLE', 60),
        'app_full' => (float) env('BUILDER_MIN_APP_FULL', 200),
        'app_fancy' => (float) env('BUILDER_MIN_APP_FANCY', 250),
        // a game is a joint project: design, art, sounds and several rounds of play-testing with the customer
        'game' => (float) env('BUILDER_MIN_GAME', 300),
        // a copy of a site the customer shows us: its screens and features, found by walking through it (SiteTours)
        'clone' => (float) env('BUILDER_MIN_CLONE', 200),
        'other' => (float) env('BUILDER_MIN_OTHER', 20),
    ],

    // The site's own estimator prices a new program too: its pages or screens at the platform's rate, plus each
    // module from the price list at its own price (an admin panel is one module, never counted by its pages).
    // The quote is never below it. Types not listed here (a one-page tool, an extension, a game) skip it, so the
    // cheap entry stays cheap.
    'estimator' => [
        'platforms' => [
            'website' => 'web',
            'web_app' => 'web',
            'system' => 'web',
            'clone' => 'web',
            'desktop' => 'desktop',
            'app_simple' => 'mobile',
            'app_full' => 'mobile',
            'app_fancy' => 'mobile',
        ],
    ],

    // The build model is picked per job: Sonnet builds by default; only a job the chat marks as hard (`complex`) gets
    // Opus. Size alone does not make a job hard: a big but ordinary system is still Sonnet's work.
    'build_models' => [
        'standard' => ['model' => env('BUILDER_STANDARD_MODEL', 'claude-sonnet-5-5'), 'output_usd_per_mtok' => (float) env('BUILDER_STANDARD_USD_PER_MTOK', 10)],
        'strong' => ['model' => env('BUILDER_STRONG_MODEL', 'claude-opus-5-5'), 'output_usd_per_mtok' => (float) env('BUILDER_STRONG_USD_PER_MTOK', 20)],
    ],

    // A full feasibility study for bigger projects, offered with the price and written by the strong model only
    // after the customer buys it. What they paid comes off the project's first price when they go on to build it.
    'study' => [
        'for_types' => ['system', 'web_app', 'desktop', 'app_full', 'app_fancy'],
        'price' => (float) env('BUILDER_STUDY_PRICE', 5),
        'model' => env('BUILDER_STUDY_MODEL', 'claude-opus-5-5'),
        'effort' => env('BUILDER_STUDY_EFFORT', 'medium'),
        'input_usd_per_mtok' => (float) env('BUILDER_STUDY_INPUT_USD_PER_MTOK', 4),
        'output_usd_per_mtok' => (float) env('BUILDER_STUDY_OUTPUT_USD_PER_MTOK', 20),
    ],

    // The first payment can be part of the price; the files are handed over when the rest is paid.
    'deposit_shares' => [100, 50, 25],

    // The page shows the price as an estimate in a range. The customer pays the price; if the work turns out
    // bigger, the owner can ask for more before the files are handed over, never above the top of the range.
    'price_range' => ['from' => 0.9, 'to' => 1.5],

    // Offered once to a customer who starts to leave after seeing the price. It comes off the programming part
    // only (the designer and the study are real costs), and the build's spending cap goes down with it.
    'leave_discount' => [
        'percent' => (int) env('BUILDER_LEAVE_DISCOUNT_PERCENT', 10),
        // a customer with notifications on who closed the page on a price hears about the discount this much later
        'remind_after_minutes' => (int) env('BUILDER_LEAVE_REMIND_AFTER_MINUTES', 30),
    ],

    // A professional design by the Musoftware designer is a fixed fee on top of the programming (not multiplied).
    'design' => [
        'minimum_fee' => (float) env('BUILDER_DESIGN_MINIMUM_FEE', 200),
    ],

    // A customer from a referral link pays the normal price plus this share (0.30 = 30%). After payment the
    // share is the referrer's earning, moved into their balance after the clearing days.
    'referral' => [
        'share' => (float) env('BUILDER_REFERRAL_SHARE', 0.30),
        'clearing_days' => (int) env('BUILDER_REFERRAL_CLEARING_DAYS', 14),
    ],

    // The first small program is free only for a customer invited by a paying customer (InvitedFreeBuild); someone who
    // came on their own pays. Every check must pass, and the owner still approves the build like any other.
    'free_build' => [
        'enabled' => (bool) env('BUILDER_FREE_BUILD', true),
        'types' => array_values(array_filter(explode(',', (string) env('BUILDER_FREE_BUILD_TYPES', 'page')))),
        'budget_usd' => (float) env('BUILDER_FREE_BUILD_BUDGET', 1.0),
        // the account must be opened within this many days after the invite link was opened
        'account_days' => (int) env('BUILDER_FREE_BUILD_ACCOUNT_DAYS', 7),
        // one inviter cannot hand out more than this many free builds in 30 days
        'per_inviter_month' => (int) env('BUILDER_FREE_BUILD_PER_INVITER', 3),
    ],

    // The warranty: for this many days after the first delivery (or the import) every fix to what the program has or
    // promises is free, however many. Something new is always paid, and after the warranty a fix is paid too.
    // the owner reads and approves every request (from a phone notification) before the engineer starts it
    'owner_approval' => (bool) env('BUILDER_OWNER_APPROVAL', true),
    // a new request of a WhatsApp group is filed into the work file of its part of the program by the AI (off: a file of its own)
    'group_works' => (bool) env('BUILDER_GROUP_WORKS', true),
    // a WhatsApp group's approved requests wait this long after its last message, to be built together (up to 6)
    'intake_batch_quiet_minutes' => (int) env('BUILDER_INTAKE_BATCH_QUIET', 20),

    // the engineer's delivery note is retold in plain words by the chat before the customer reads it
    'retell_delivery' => (bool) env('BUILDER_RETELL_DELIVERY', true),

    'warranty_days' => (int) env('BUILDER_WARRANTY_DAYS', 30),
    // the first days of the warranty: a few changes within the program's main idea are free, new work included;
    // something that is really another program always has a price. After them, new work is priced and fixes stay free.
    'free_changes_days' => (int) env('BUILDER_FREE_CHANGES_DAYS', 30),
    // how many pieces of new work are free in those days, so a customer does not ask for every idea they get;
    // fixes are never counted. Counted from the project's requests, so it holds for projects that started before it.
    // When they are used, the customer opens the same number again by paying the rest up to the top of the estimate
    // they saw with the price (the most the project costs); with nothing left to pay, new work is priced one by one.
    'free_changes' => (int) env('BUILDER_FREE_CHANGES', 5),

    // A customer's own project, brought as a Google Drive link: a fixed fee to inspect it in a locked box (no internet,
    // nothing else on the build PC), and the maintenance price shows after it. The fee is its own price.
    'inspection' => [
        'price' => (float) env('BUILDER_INSPECTION_PRICE', 5),
    ],

    // The chat marks an answer to a message that only plays with it (insults, sexual talk, joke requests). After this
    // many marked answers in one chat, the visitor's chat closes until the owner opens it again on the admin page.
    'abuse' => ['strikes' => (int) env('BUILDER_ABUSE_STRIKES', 3)],

    // A site the customer wants copied is walked through by the worker before the price: pages per walk, walks a day.
    'tours' => [
        'max_pages' => (int) env('BUILDER_TOUR_MAX_PAGES', 15),
        'per_day' => (int) env('BUILDER_TOURS_PER_DAY', 3),
    ],

    'limits' => [
        'message_chars' => 3000,
        'files_per_message' => 5,
        // 5 MB is the most Claude accepts for one image
        'file_kb' => 5120,
        // Excel, Word and CSV files are read by the worker, not sent to Claude as they are
        'office_file_kb' => 10240,
        // the full-quality design pictures and PDFs uploaded after payment, for the build only; no file a customer
        // sends is larger than 10 MB
        'original_file_kb' => 10240,
        'original_files' => 15,
        'originals_wait_minutes' => 30,
        'messages_per_project' => 60,
        // any project, paid or not, in the last 24 hours
        'messages_per_day' => 150,
        // a guest who talks this long without a price is asked to sign in to go on
        'guest_messages_before_sign_in' => (int) env('BUILDER_GUEST_MESSAGES', 15),
        // many customers on mobile data share one address, so this stays generous; admins have no limit
        'projects_per_ip_per_day' => (int) env('BUILDER_CHATS_PER_IP_PER_DAY', 30),
        // PHP programs come with vendor/ (thousands of files); the server's upload_max_filesize must allow archive_kb
        'archive_kb' => (int) env('BUILDER_ARCHIVE_KB', 409600),
        'archive_files' => (int) env('BUILDER_ARCHIVE_FILES', 30000),
        // screenshots the build sends to the chat when a big part works
        'snapshots_per_build' => 20,
        'snapshot_kb' => 4096,
        'lease_minutes' => 120,
        'max_attempts' => 3,
        // a build that crashed goes back to the worker by itself this many times, after this wait
        'auto_retries' => (int) env('BUILDER_AUTO_RETRIES', 2),
        'auto_retry_after_minutes' => 5,
    ],
];

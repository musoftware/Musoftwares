<?php

// /download-app and the "sign the app in" page.
return [
    'title' => 'Musoftwares on your phone',
    'intro' => 'Follow and pay your invoices, talk to the AI engineer, and download free Musoftwares apps from the built-in apps gallery. It uses the same account as the website.',
    'soon' => 'This version is coming soon.',
    'ios' => [
        'title' => 'iPhone',
        'about' => 'The iPhone version is installed through TestFlight, the official Apple app for trying new apps.',
        'step_testflight' => 'Install TestFlight from the App Store.',
        'step_invite' => 'Come back to this page on your iPhone and press the button below.',
        'step_install' => 'In TestFlight, press Install.',
        'button' => 'Open in TestFlight',
    ],
    // the web version added to the iPhone home screen
    'web' => [
        'about' => 'On iPhone the app is added straight from Safari, without the App Store. Opened from its icon it fills the screen.',
        'step_open' => 'Open this page in Safari on your iPhone and press the button below.',
        'step_share' => 'Press the Share button in Safari.',
        'step_add' => 'Choose Add to Home Screen, then Add.',
        'button' => 'Open the app',
    ],
    'android' => [
        'title' => 'Android',
        'about' => 'The Android version is downloaded straight from this page, and from inside it you can download our other Android apps for free.',
        'step_download' => 'Press the button below to download the file.',
        'step_allow' => 'Open the file. If the phone asks, allow your browser to install apps.',
        'step_install' => 'Press Install, then open the app and sign in.',
        'button' => 'Download for Android',
        'file' => 'Version :version, APK file, :size MB, updated :date',
        'protect' => [
            'title' => 'The phone will not install the app?',
            'first' => 'If Play Protect shows a warning, press "More details", then "Install anyway". If that choice is not there, turn the protection off for a moment:',
            'steps' => [
                'Open the Google Play Store and press your picture at the top.',
                'Choose Play Protect, then the gear icon at the top.',
                'Turn off "Scan apps with Play Protect".',
                'Go back to the file you downloaded and install it.',
                'After installing, come back to the same place and turn the protection on again.',
            ],
            'note' => 'The warning shows because the app comes from our website, not from the store. The app itself is signed by us.',
        ],
    ],
    'inside' => [
        'title' => 'What is inside',
        'apps' => ['title' => 'Free apps gallery', 'body' => 'Download and install Musoftwares Android apps for free straight from the main app, with updates as they come out.'],
        'apps_browse' => 'Browse available apps',
        'invoices' => ['title' => 'Invoices', 'body' => 'What you still owe, what you paid, and each invoice as a PDF.'],
        'payment' => ['title' => 'Payment', 'body' => 'Pay from your balance or by card, and add money to your balance.'],
        'ai' => ['title' => 'AI engineer', 'body' => 'Describe the program you need, get a price, and follow the work.'],
    ],
    // the full ready message copied from the invite tab
    'invite' => [
        'message_site' => 'I work with Musoftware for my business software.

They build websites, apps and systems that fit your business, and you follow your project and invoices from your account.

Sign up with this link:
:url',
        'message_ai' => 'Need a program, website or app?

Tell your idea to the Musoftware AI engineer. It asks about the details, gives you a price, and starts the work when you agree.

Start here:
:url',
        'message_app' => 'I use the Musoftwares app to follow my projects, pay invoices, and talk to the AI engineer straight from my phone.

Sign up with my link:
:url

Download the app here:
:app_url',
    ],
    // the payment reminder an admin sends a client
    'reminder' => [
        'hello' => 'Hello :name,',
        'invoices' => 'Open invoices:',
        'invoice' => '- Invoice #:number :title: :amount',
        'more' => '- and :count more invoices',
        'balance' => 'Your balance (already taken off): :amount',
        'due' => 'Amount to pay: :amount',
        'pay' => 'You can pay here: :url',
        'app' => 'You can also download our mobile app to follow and pay your invoices easily: :url',
        'thanks' => 'Thank you, :brand',
    ],
    'connect' => [
        'title' => 'Sign in to the app',
        'body' => 'The Musoftwares app on this phone will open with this account:',
        'button' => 'Continue to the app',
        'warning' => 'Press the button only if you asked to sign in from the app just now.',
    ],
];

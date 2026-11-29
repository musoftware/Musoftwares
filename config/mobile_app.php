<?php

return [
    // The public TestFlight invite link from App Store Connect; the page says "coming soon" until it is set
    'testflight_url' => env('MOBILE_TESTFLIGHT_URL'),

    // The Android file offered on /download-app, inside public/
    'android_apk' => env('MOBILE_ANDROID_APK', 'uploads/app/musoftwares.apk'),

    // The web version of the app (iPhone without the App Store), inside public/
    'web_app' => env('MOBILE_WEB_APP', 'webapp'),

    // The scheme the website sends the sign-in code back to; the app registers the same one
    'callback' => 'musoftwares://auth',

    'code_store' => env('MOBILE_APP_CACHE_STORE', 'file'),
];

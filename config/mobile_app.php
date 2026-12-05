<?php

return [
    // The public TestFlight invite link from App Store Connect; the page says "coming soon" until it is set
    'testflight_url' => env('MOBILE_TESTFLIGHT_URL'),

    // The Android file offered on /download-app, inside public/
    'android_apk' => env('MOBILE_ANDROID_APK', 'uploads/app/musoftwares.apk'),
    'android_package' => env('MOBILE_ANDROID_PACKAGE', 'com.musoftwares.app'),
    'android_version_name' => env('MOBILE_ANDROID_VERSION_NAME', '1.4.0'),
    'android_version_code' => (int) env('MOBILE_ANDROID_VERSION_CODE', 5),
    'android_min_version_code' => (int) env('MOBILE_ANDROID_MIN_VERSION_CODE', 1),
    'android_changelog' => env('MOBILE_ANDROID_CHANGELOG', ''),

    // The web version of the app (iPhone without the App Store), inside public/
    'web_app' => env('MOBILE_WEB_APP', 'webapp'),

    // The owner's WhatsApp: a phone app that needs a subscription opens it to ask for one
    'support_whatsapp' => env('MOBILE_SUPPORT_WHATSAPP', '201015218548'),

    // The scheme the website sends the sign-in code back to; the app registers the same one
    'callback' => 'musoftwares://auth',

    'code_store' => env('MOBILE_APP_CACHE_STORE', 'file'),
];

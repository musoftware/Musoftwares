<?php

// Pushes to the phones of people who use the app (App\Services\AppPush). Each has a title and a body.
return [
    'daily_gift' => [
        'title' => 'هديتك النهارده مستنياك',
        'body' => 'افتح التطبيق وخد هدية اليوم قبل ما اليوم يخلص.',
    ],
    'daily_gift_streak' => [
        'title' => 'متقطعش السلسلة',
        'body' => 'إنت فاتح التطبيق :days يوم ورا بعض. افتحه النهارده وخد هديتك.',
    ],
    'apk' => [
        'title' => 'تطبيق جديد: :name',
        'body' => ':summary نزّله ببلاش من التطبيق.',
    ],
    'balance' => [
        'title' => 'وصلك :amount',
        'body' => ':reason',
    ],
];

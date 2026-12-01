<?php

// Pushes to the phones of people who use the app (App\Services\AppPush). Each has a title and a body.
return [
    'daily_gift' => [
        'title' => 'Your gift for today is waiting',
        'body' => 'Open the app and take today\'s gift before the day ends.',
    ],
    'daily_gift_streak' => [
        'title' => 'Keep your streak',
        'body' => 'You opened the app :days days in a row. Open it today and take your gift.',
    ],
    'apk' => [
        'title' => 'New app: :name',
        'body' => ':summary Get it free from the app.',
    ],
    'balance' => [
        'title' => 'You received :amount',
        'body' => ':reason',
    ],
];

<?php

/**
 * Monthly subscriptions to our ready systems (the "اشترك" button on /services). The copies run on our hosting
 * server, whose agent calls the site with SAAS_HOST_TOKEN; the site never calls the server.
 */
return [
    // The hosting agent's token. Empty means the agent API is closed and the button never shows.
    'host_token' => env('SAAS_HOST_TOKEN', ''),

    // The button shows only while the agent has called within this many seconds (it calls every few seconds).
    'host_fresh_seconds' => (int) env('SAAS_HOST_FRESH_SECONDS', 300),

    // Each copy gets {subdomain}.{domain}.
    'domain' => env('SAAS_HOST_DOMAIN', 'musoftwares.com'),

    // The monthly price is the source code price divided by this (5000 -> 500 a month).
    'price_months' => 10,

    // Days after an unpaid monthly bill before the copy shows the pay screen (the first month is paid before setup).
    'grace_days' => 3,
];

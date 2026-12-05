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

    // The base monthly price is the source code price divided by this (5000 -> 500 a month).
    'price_months' => 10,

    // Days after an unpaid monthly bill before the copy shows the pay screen (the first month is paid before setup).
    'grace_days' => 3,
    // a free week on any plan, once per account and system; the first bill comes when it ends (owner, 2026-12-05)
    'trial_days' => 7,

    /*
     * The plans (owner's choice, 2026-12-05): price = base x price_factor. The copy refuses a new user or an upload
     * past its plan (users, storage_mb); memory_mb and cpus are Docker caps on the host, so one copy cannot slow
     * down the others. The first plan is the default.
     */
    'plans' => [
        'basic' => ['price_factor' => 1.0, 'users' => 3, 'storage_mb' => 1024, 'memory_mb' => 512, 'cpus' => 0.5],
        'pro' => ['price_factor' => 1.2, 'users' => 10, 'storage_mb' => 5120, 'memory_mb' => 768, 'cpus' => 1.0],
        'business' => ['price_factor' => 1.5, 'users' => 25, 'storage_mb' => 15360, 'memory_mb' => 1024, 'cpus' => 1.5],
    ],
];

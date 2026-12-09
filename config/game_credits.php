<?php

/*
 * Hint credits that phone games sell for the user's website wallet balance. Credits live on the phone;
 * the site only sells the packs and keeps a record of each purchase. Only games listed here are sellable.
 * Prices are in the pack currency; a wallet in another currency is charged at today's exchange rate.
 */
return [
    'games' => [
        'fanar' => [
            // shown in the wallet history next to the charge, like "فنار: 20 حل"
            'name' => 'فنار',
            'currency' => 'EGP',
            'packs' => [
                'small' => ['credits' => 20, 'price' => '10.00'],
                'big' => ['credits' => 60, 'price' => '25.00'],
            ],
        ],
        'dawwar' => [
            'name' => 'دوّار',
            'currency' => 'EGP',
            'packs' => [
                'small' => ['credits' => 20, 'price' => '10.00'],
                'big' => ['credits' => 60, 'price' => '25.00'],
            ],
        ],
        'rassa' => [
            'name' => 'رُصّة',
            'currency' => 'EGP',
            'packs' => [
                'small' => ['credits' => 20, 'price' => '10.00'],
                'big' => ['credits' => 60, 'price' => '25.00'],
            ],
        ],
        'alli' => [
            'name' => 'علّي',
            'currency' => 'EGP',
            'packs' => [
                'small' => ['credits' => 20, 'price' => '10.00'],
                'big' => ['credits' => 60, 'price' => '25.00'],
            ],
        ],
        'makhzan' => [
            'name' => 'مخزن',
            'currency' => 'EGP',
            'packs' => [
                'small' => ['credits' => 20, 'price' => '10.00'],
                'big' => ['credits' => 60, 'price' => '25.00'],
            ],
        ],
    ],
];

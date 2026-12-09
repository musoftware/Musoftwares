<?php

/*
 * The PRO systems listed on /services/pro, each with its own page at /services/pro/{key}.
 * Each one has a language file (lang/{ar,en}/{lang}.php) with its page text, and a deposit in EGP that books
 * the live demo and is taken off the price on purchase (paid online as a hidden store product, see ProDeposit).
 * Add a line here and its language file to list a new PRO system.
 */
return [
    'erp' => ['lang' => 'pro_erp', 'icon' => 'ri-building-4-line', 'deposit' => 10000, 'price' => 300000, 'currency' => 'EGP'],
    'market' => ['lang' => 'pro_market', 'icon' => 'ri-shopping-bag-3-line', 'deposit' => 10000, 'price' => 300000, 'currency' => 'EGP'],
];

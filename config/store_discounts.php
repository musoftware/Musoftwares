<?php

/*
 * Discounts on the ready code systems (/services) and the PRO systems (owner, 2026-12-09).
 * Both sell at their full price (5,000 and 300,000) with no everyday discount (owner, 2026-12-12: "5000 not 500").
 * On an occasion, or else on one of the month's random sale days, an extra discount comes off that price.
 * Days follow Cairo time.
 *
 * Islamic dates are from the Umm al-Qura calendar (a country may announce a day earlier or later;
 * fix the date here when it does). Sham El-Nessim is the Monday after Coptic Easter.
 */
return [
    'timezone' => 'Africa/Cairo',

    'base_percent' => 0,

    // Each month this many days, picked at random once per month, get one of these extra percents.
    'random_days_per_month' => 15,
    'random_percents' => [10, 15, 20, 25],

    /*
     * key => extra percent (on top of the base discount), days (how long it lasts from its first day), and either a fixed day every year
     * ('every_year' => 'MM-DD'), a list of first days ('dates'), or a rule ('rule').
     */
    'occasions' => [
        // Islamic, all four countries
        'ramadan' => ['percent' => 30, 'days' => 3, 'dates' => ['2026-02-18', '2027-02-08', '2028-01-28', '2029-01-16', '2030-01-05', '2030-12-26', '2031-12-16']],
        'eid_al_fitr' => ['percent' => 50, 'days' => 3, 'dates' => ['2026-03-20', '2027-03-09', '2028-02-26', '2029-02-14', '2030-02-04', '2031-01-24', '2032-01-14']],
        'eid_al_adha' => ['percent' => 50, 'days' => 4, 'dates' => ['2026-05-26', '2027-05-15', '2028-05-04', '2029-04-23', '2030-04-12', '2031-04-01', '2032-03-21']],
        'hijri_new_year' => ['percent' => 20, 'days' => 1, 'dates' => ['2026-06-16', '2027-06-06', '2028-05-25', '2029-05-14', '2030-05-04', '2031-04-23']],
        'mawlid' => ['percent' => 20, 'days' => 1, 'dates' => ['2026-08-25', '2027-08-14', '2028-08-03', '2029-07-24', '2030-07-13', '2031-07-02']],
        'isra_miraj' => ['percent' => 20, 'days' => 1, 'dates' => ['2026-01-16', '2027-01-05', '2027-12-25', '2028-12-14', '2029-12-04', '2030-11-23', '2031-11-13']],

        // Egypt
        'coptic_christmas' => ['percent' => 20, 'days' => 1, 'every_year' => '01-07'],
        'january_25' => ['percent' => 20, 'days' => 1, 'every_year' => '01-25'],
        'mothers_day' => ['percent' => 20, 'days' => 1, 'every_year' => '03-21'],
        'sham_el_nessim' => ['percent' => 20, 'days' => 1, 'dates' => ['2026-04-13', '2027-05-03', '2028-04-17', '2029-04-09', '2030-04-29', '2031-04-14', '2032-05-03']],
        'sinai_liberation' => ['percent' => 20, 'days' => 1, 'every_year' => '04-25'],
        'labour_day' => ['percent' => 20, 'days' => 1, 'every_year' => '05-01'],
        'june_30' => ['percent' => 20, 'days' => 1, 'every_year' => '06-30'],
        'july_23' => ['percent' => 30, 'days' => 1, 'every_year' => '07-23'],
        'october_6' => ['percent' => 30, 'days' => 1, 'every_year' => '10-06'],

        // Saudi Arabia
        'saudi_founding_day' => ['percent' => 30, 'days' => 1, 'every_year' => '02-22'],
        'saudi_national_day' => ['percent' => 30, 'days' => 1, 'every_year' => '09-23'],

        // Oman
        'oman_accession_day' => ['percent' => 20, 'days' => 1, 'every_year' => '01-11'],
        'oman_national_day' => ['percent' => 30, 'days' => 2, 'every_year' => '11-20'],

        // United Arab Emirates
        'uae_commemoration_day' => ['percent' => 20, 'days' => 1, 'every_year' => '11-30'],
        'uae_national_day' => ['percent' => 30, 'days' => 2, 'every_year' => '12-02'],

        // Everyone
        'new_year' => ['percent' => 20, 'days' => 1, 'every_year' => '01-01'],
        'white_friday' => ['percent' => 50, 'days' => 4, 'rule' => 'last_friday_of_november'],
    ],
];

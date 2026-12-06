<?php

/*
 * Weekly score tables of the phone score games. A week runs Saturday to Friday in Cairo time; each player keeps
 * their best score of the week. A score bigger than base + per_second x played seconds is refused as not real.
 * 'words' picks another set of page words in lang/../game_scores.php for an app that is not a game.
 */
return [
    'timezone' => 'Africa/Cairo',
    'top' => 50,
    'games' => [
        'rassa' => ['name' => 'رُصّة', 'name_en' => 'Rassa', 'base' => 500, 'per_second' => 400],
        'alli' => ['name' => 'علّي', 'name_en' => 'Alli', 'base' => 100, 'per_second' => 20],
        // the Quran memorizing app: the score is the week's points (new ayahs, reviews, the daily goal)
        'hafez' => ['name' => 'حافظ', 'name_en' => 'Hafez', 'base' => 300, 'per_second' => 4, 'words' => 'hifz'],
    ],
];

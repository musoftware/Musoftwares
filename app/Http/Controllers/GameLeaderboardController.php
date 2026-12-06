<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Mobile\GameScores;
use Illuminate\View\View;

/** The public page of a phone score game's weekly table. Names show the way each player chose. */
class GameLeaderboardController extends Controller
{
    public function show(string $game, GameScores $scores): View
    {
        $config = $scores->game($game) ?? abort(404);
        $name = app()->getLocale() === 'ar' ? $config['name'] : $config['name_en'];
        $words = isset($config['words']) ? 'game_scores.'.$config['words'].'.' : 'game_scores.';

        return view('games.leaderboard', [
            'game' => $game,
            'gameName' => $name,
            'words' => $words,
            'board' => $scores->board($game, null),
            'title' => __('game_scores.title', ['game' => $name]),
            'pageUrl' => route('games.leaderboard', $game),
        ]);
    }
}

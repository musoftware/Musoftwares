<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Mobile\GameScores;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

/** The weekly table of a phone score game: read it (signed in or not), send a score, choose how the name shows. */
class GameScoresController extends Controller
{
    private const MOST_SECONDS = 6 * 3600;

    public function __construct(private readonly GameScores $scores) {}

    public function index(Request $request, string $game): JsonResponse
    {
        abort_if($this->scores->game($game) === null, 404);
        $viewer = auth('sanctum')->user();

        return response()->json(['game' => $game] + $this->scores->board($game, $viewer instanceof User ? $viewer : null, 'ar'));
    }

    public function store(Request $request, string $game): JsonResponse
    {
        abort_if($this->scores->game($game) === null, 404);
        $input = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:100000000'],
            'seconds' => ['required', 'integer', 'min:0', 'max:'.self::MOST_SECONDS],
            'request_id' => ['nullable', 'string', 'uuid'],
            'name_shown' => ['nullable', Rule::in(GameScores::NAME_CHOICES)],
            'played_at' => ['nullable', 'date'],
        ]);
        $user = $request->user();
        if (! $this->scores->believable($game, (int) $input['score'], (int) $input['seconds'])) {
            Log::warning('game_scores.not_real', ['user_id' => $user->id, 'game' => $game, 'score' => $input['score'], 'seconds' => $input['seconds']]);

            return response()->json(['message' => __('game_scores.not_real', [], 'ar')], 422);
        }
        if (isset($input['name_shown'])) {
            $user->forceFill(['game_name_shown' => $input['name_shown']])->save();
        }
        $week = $this->scores->weekOf(isset($input['played_at']) ? Carbon::parse($input['played_at']) : null);
        $row = $this->scores->record($user, $game, (int) $input['score'], (int) $input['seconds'], $week);

        return response()->json(['best' => $row->score, 'rank' => $this->scores->rankOf($row), 'week' => $row->week]);
    }

    public function nameShown(Request $request): JsonResponse
    {
        $choice = $request->validate(['name_shown' => ['required', Rule::in(GameScores::NAME_CHOICES)]])['name_shown'];
        $request->user()->forceFill(['game_name_shown' => $choice])->save();

        return response()->json(['name_shown' => $choice]);
    }
}

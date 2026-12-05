<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Services\Mobile\GameCredits;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

/** A phone game lists its hint credit packs and buys one with the user's wallet balance. Messages are in Arabic. */
class GameCreditsController extends Controller
{
    public function __construct(private readonly GameCredits $credits) {}

    public function index(Request $request, string $game): JsonResponse
    {
        $config = $this->credits->game($game) ?? abort(404);

        return response()->json([
            'game' => $game,
            'currency' => $config['currency'],
            'wallet_balance' => $this->credits->walletBalance($request->user(), $game),
            'packs' => $this->credits->packList($game),
        ]);
    }

    public function buy(Request $request, string $game, string $pack): JsonResponse
    {
        abort_if($this->credits->pack($game, $pack) === null, 404);
        $requestId = strtolower((string) $request->validate(['request_id' => ['required', 'string', 'uuid']])['request_id']);

        try {
            $purchase = $this->credits->buy($request->user(), $game, $pack, $requestId);
        } catch (Throwable $e) {
            Log::error('game_credits.failed', ['user_id' => $request->user()->id, 'game' => $game, 'pack' => $pack, 'request_id' => $requestId, 'error' => $e->getMessage()]);

            return $this->message('failed', 503);
        }

        if ($purchase === null) {
            return $this->message('not_enough', 402);
        }
        if (! $purchase->isFor($game, $pack)) {
            return $this->message('request_used', 422);
        }

        return response()->json([
            'purchase_id' => $purchase->id,
            'credits' => $purchase->credits,
            'wallet_balance' => $this->credits->walletBalance($request->user()->refresh(), $game),
        ]);
    }

    private function message(string $key, int $status): JsonResponse
    {
        return response()->json(['message' => __('game_credits.'.$key, [], 'ar')], $status);
    }
}

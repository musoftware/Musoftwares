<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Services\DailyGift;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DailyGiftController extends Controller
{
    public function __construct(private readonly DailyGift $gift) {}

    public function show(Request $request): JsonResponse
    {
        return response()->json($this->gift->state($request->user()));
    }

    public function open(Request $request): JsonResponse
    {
        return response()->json($this->gift->open($request->user()));
    }
}

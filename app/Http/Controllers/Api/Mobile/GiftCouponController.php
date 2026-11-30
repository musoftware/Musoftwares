<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\GiftCoupons;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GiftCouponController extends Controller
{
    public function __construct(private readonly GiftCoupons $gifts) {}

    /** The admin runs the business and gets no gifts. */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json(['coupon' => $user->isAdmin() ? null : $this->gifts->state($user)]);
    }

    public function applyToInvoice(Request $request, string $uuid): JsonResponse
    {
        $invoice = Invoice::where('uuid', $uuid)->where('user_id', $request->user()->id)->firstOrFail();
        $saved = $this->gifts->applyToInvoice($request->user(), $invoice);
        if ($saved <= 0) {
            return response()->json(['message' => __('gifts.cannot_use')], 422);
        }

        return response()->json(['saved' => $saved]);
    }
}

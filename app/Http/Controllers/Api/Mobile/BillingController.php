<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Billing\InvoiceController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FinancialController;
use App\Models\Invoice;
use App\Services\GiftCoupons;
use App\Support\InvoiceSummary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function __construct(private readonly InvoiceController $invoices) {}

    public function index(Request $request): JsonResponse
    {
        $listing = $this->invoices->listing($request->user());
        $unpaid = $listing['total_outstanding'];

        return response()->json([
            // the due is what the balance does not cover, never below zero
            'total_outstanding' => max(0, round($unpaid - $listing['client_balance'], 2)),
            'total_invoices' => $unpaid,
        ] + $listing);
    }

    public function show(Request $request, string $uuid): JsonResponse
    {
        $user = $request->user();
        $invoice = Invoice::where('uuid', $uuid)->where('user_id', $user->id)->where('is_suspended', false)
            ->with(['items', 'currency'])->firstOrFail();
        // null when there is no exchange rate: the app then hides the pay button, like the web page
        $due = $this->invoices->walletAmountOrNull($invoice->unpaid_total(), $invoice->currency_id, $user->currency_id);

        return response()->json([
            'invoice' => InvoiceSummary::of($invoice),
            // what this week's coupon would take off, so the app can offer it on this invoice
            'gift_discount' => app(GiftCoupons::class)->discountFor($user, $invoice),
            'wallet' => [
                'balance' => round((float) $user->balance(), 2),
                'currency' => $user->currency_name(),
                'due' => $due,
            ],
        ]);
    }

    public function topUp(Request $request, FinancialController $financial): JsonResponse
    {
        $input = $request->validate(['amount' => ['required', 'numeric', 'min:5']]);

        return response()->json(['url' => $financial->depositUrl($request->user(), (float) $input['amount'])]);
    }
}

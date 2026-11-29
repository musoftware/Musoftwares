<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Admin\PaymentLinkController;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\PaymentLink;
use App\Models\User;
use App\Services\InvoiceService;
use App\Services\TransactionService;
use App\Support\MobileAdminRows;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/** The admin's money actions from the phone. Each one runs the same code as the admin pages of the site. */
class AdminMoneyController extends Controller
{
    private const REPEAT_WINDOW_SECONDS = 86400;

    public function createInvoice(Request $request, User $user, InvoiceService $invoices): JsonResponse
    {
        $input = $request->validate([
            'request_id' => ['required', 'uuid'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.title' => ['required', 'string', 'max:255'],
            'items.*.amount' => ['required', 'numeric', 'min:0.01'],
            'items.*.qty' => ['required', 'numeric', 'min:1'],
        ]);
        if (! $user->currency_id) {
            return response()->json(['message' => "Client {$user->id} has no currency yet. Set it on the website first."], 422);
        }

        return $this->once($input['request_id'], function () use ($input, $user, $invoices) {
            $invoice = DB::transaction(function () use ($input, $user, $invoices) {
                $invoice = Invoice::createInvoice($user, null, null);
                $invoices->updateInvoice($invoice->refresh(), ['items' => array_map(fn (array $item) => [
                    'item_title' => $item['title'],
                    'amount' => $item['amount'],
                    'qty' => $item['qty'],
                    'item_type' => 'quantity',
                ], $input['items'])]);

                return $invoice->refresh();
            });

            return response()->json(['id' => $invoice->id, 'total' => round((float) $invoice->total(), 2)], 201);
        });
    }

    /** Money the client paid us. It goes to their balance, in their currency. */
    public function receive(Request $request, User $user, TransactionService $transactions): JsonResponse
    {
        $input = $request->validate([
            'request_id' => ['required', 'uuid'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['required', 'string', 'max:255'],
            'pay_invoices' => ['required', 'boolean'],
        ]);
        if (! $user->currency_id) {
            return response()->json(['message' => "Client {$user->id} has no currency yet. Set it on the website first."], 422);
        }

        return $this->once($input['request_id'], function () use ($input, $user, $transactions) {
            $type = 'out-timer-received';
            $entry = ['amount' => (float) $input['amount'], 'reason' => $input['reason'], 'fee' => 0];
            $batch = new Request(['type' => $type, 'unpaid_invoices' => (bool) $input['pay_invoices']]);
            $transactions->processTransactionBatch($batch, $user, null, [$entry], $type);

            return response()->json(['balance' => round((float) $user->refresh()->user_balance, 2)], 201);
        });
    }

    public function links(Request $request): JsonResponse
    {
        $query = MobileAdminRows::paymentLinks()
            ->when($request->query('status'), fn (Builder $q, $status) => $q->where('status', $status));

        return response()->json(MobileAdminRows::page($query, MobileAdminRows::link(...)));
    }

    public function createLink(Request $request, PaymentLinkController $web): JsonResponse
    {
        $link = $web->createLink($request);

        return response()->json(MobileAdminRows::link($link->refresh()), 201);
    }

    public function cancelLink(PaymentLink $paymentLink): JsonResponse
    {
        if (! $paymentLink->markCancelled()) {
            return response()->json(['message' => __('admin.payment_link_cancel_failed')], 409);
        }

        return response()->json(MobileAdminRows::link($paymentLink));
    }

    /** A second tap, or a retry after a lost connection, must never record the same money twice. */
    private function once(string $requestId, Closure $action): JsonResponse
    {
        $store = Cache::store(config('mobile_app.code_store'));
        $key = 'mobile_money:'.$requestId;
        if (! $store->add($key, true, self::REPEAT_WINDOW_SECONDS)) {
            return response()->json(['message' => 'This was already saved. Refresh to see it.'], 409);
        }

        try {
            return $action();
        } catch (Throwable $e) {
            $store->forget($key);
            throw $e;
        }
    }
}

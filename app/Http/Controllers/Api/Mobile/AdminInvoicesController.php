<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\InvoiceService;
use App\Support\MobileAdminRows;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

/** Every client's invoices for the admin, with the same two ways to settle one as the website. */
class AdminInvoicesController extends Controller
{
    private const FILTERS = ['unpaid', 'paid', 'suspended', 'all'];

    public function index(Request $request): JsonResponse
    {
        $input = $request->validate([
            'filter' => ['nullable', Rule::in(self::FILTERS)],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $query = Invoice::query()->with(['items:id,invoice_id,item_title', 'user:id,name,whatsapp_number,mobile_1'])->latest('id')
            ->tap(fn (Builder $q) => $this->filter($q, $input['filter'] ?? 'unpaid'))
            ->when($input['search'] ?? null, fn (Builder $q, string $text) => $this->search($q, $text));

        return response()->json(MobileAdminRows::page($query, fn (Invoice $invoice) => MobileAdminRows::invoice($invoice) + [
            'client' => $invoice->user ? [
                'id' => $invoice->user->id,
                'name' => $invoice->user->name,
                'whatsapp' => $invoice->user->whatsapp_number ?: $invoice->user->mobile_1,
            ] : null,
        ]));
    }

    /** Takes what is left from the client's balance, only when the balance covers it. */
    public function payFromBalance(Invoice $invoice): JsonResponse
    {
        $left = (float) $invoice->unpaid_total();
        if ($left <= 0 || (float) $invoice->user->balance($invoice->currency_id) < $left) {
            return $this->refused(__('admin.insufficient_balance'));
        }

        return $this->settle(fn () => $invoice->bill_invoice(), $invoice);
    }

    /** The money arrived outside the site. */
    public function markPaid(Invoice $invoice, InvoiceService $invoices): JsonResponse
    {
        return $this->settle(fn () => $invoices->markPaid($invoice), $invoice);
    }

    private function settle(callable $action, Invoice $invoice): JsonResponse
    {
        try {
            $action();
        } catch (Throwable $e) {
            report($e);

            return $this->refused($e->getMessage());
        }

        return response()->json(['status' => $invoice->refresh()->status]);
    }

    private function refused(string $message): JsonResponse
    {
        return response()->json(['message' => $message], 422);
    }

    private function filter(Builder $query, string $filter): void
    {
        match ($filter) {
            'unpaid' => $query->whereIn('status', ['unpaid', 'partially_paid'])->where('is_suspended', false),
            'paid' => $query->where('status', 'paid'),
            'suspended' => $query->where('is_suspended', true),
            default => null,
        };
    }

    private function search(Builder $query, string $text): void
    {
        $like = '%'.$text.'%';
        $query->where(function (Builder $q) use ($like, $text) {
            $q->whereHas('user', fn (Builder $u) => $u->where('name', 'like', $like)->orWhere('email', 'like', $like))
                ->orWhereHas('items', fn (Builder $i) => $i->where('item_title', 'like', $like));
            if (ctype_digit(ltrim($text, '#'))) {
                $q->orWhere('id', (int) ltrim($text, '#'));
            }
        });
    }
}

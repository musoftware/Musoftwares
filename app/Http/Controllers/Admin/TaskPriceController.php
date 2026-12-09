<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvoiceItem;
use App\Services\AI\TaskPriceAdvisor;
use App\Services\ServicePricing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/** The final price of a timed task: the AI suggests it, the admin approves it, and it becomes one invoice line. */
class TaskPriceController extends Controller
{
    public function suggest(InvoiceItem $item, TaskPriceAdvisor $advisor): JsonResponse
    {
        if (! TaskPriceAdvisor::available()) {
            return response()->json(['message' => __('service_pricing.ai_not_configured')], 503);
        }

        $suggestion = $advisor->suggest($item);
        if (! $suggestion) {
            Log::warning('AI task price evaluation failed.', ['invoice_item_id' => $item->id]);

            return response()->json(['message' => __('service_pricing.ai_failed')], 502);
        }

        return response()->json($suggestion);
    }

    public function approve(Request $request, InvoiceItem $item): RedirectResponse
    {
        if ($item->invoice && ! $item->invoice->canBeEdited()) {
            return redirect()->back()->with('error', __('admin.cannot_add_timers_to_old_invoices', ['days' => 3]));
        }

        $data = $request->validate([
            'price' => 'required|numeric|min:0|max:100000000',
            'market_minutes' => 'nullable|integer|min:0|max:100000',
        ]);

        $item->forceFill(['market_minutes' => $data['market_minutes'] ?? null])->save();
        ServicePricing::approve($item, (float) $data['price']);

        return redirect()->back()->with('success', __('service_pricing.price_approved'));
    }
}

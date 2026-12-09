<?php

namespace Modules\Marketplace\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Services\WithdrawalOverview;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Marketplace\Enums\EscrowStatus;
use Modules\Marketplace\Enums\OrderStep;
use Modules\Marketplace\Enums\ServiceOrderStatus;
use Modules\Marketplace\Models\MarketplaceEscrow;
use Modules\Marketplace\Models\Service;
use Modules\Marketplace\Models\ServiceOrder;

/**
 * The one seller dashboard, light like a simple shop: Home, Products, Orders, Withdraw.
 * Any signed-in user can open it; every query reads only that user's own services and orders.
 */
class SellerPortalController extends Controller
{
    /** Order statuses where the seller still has work to do. */
    private const TO_DO = ['pending', 'pending_requirements', 'processing', 'in_progress', 'active', 'need_more_information', 'extension_requested', 'revision', 'cancellation_requested'];

    public function dashboard(Request $request)
    {
        $sellerId = $request->user()->id;

        return Inertia::render('Marketplace/Seller/Dashboard', [
            'stats' => [
                'total_sales' => ServiceOrder::where('seller_id', $sellerId)
                    ->whereIn('status', [ServiceOrderStatus::COMPLETED, ServiceOrderStatus::DELIVERED])
                    ->sum('amount'),
                'active_products' => Service::where('seller_id', $sellerId)->where('status', 'active')->count(),
                'pending_payouts' => $this->heldForSeller($sellerId),
                'to_do' => ServiceOrder::where('seller_id', $sellerId)->whereIn('status', self::TO_DO)->count(),
            ],
            'recent_orders' => $this->ordersOf($sellerId)->take(5)->get()->map(fn (ServiceOrder $order) => $this->orderRow($order)),
        ]);
    }

    public function products(Request $request)
    {
        $products = Service::with(['category', 'packages'])
            ->withExists('landingPage')
            ->where('seller_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Marketplace/Seller/Products', ['products' => $products]);
    }

    public function orders(Request $request)
    {
        $toDoOnly = $request->query('show') === 'todo';
        $orders = $this->ordersOf($request->user()->id)
            ->when($toDoOnly, fn (Builder $query) => $query->whereIn('status', self::TO_DO))
            ->paginate(20)
            ->withQueryString()
            ->through(fn (ServiceOrder $order) => $this->orderRow($order));

        return Inertia::render('Marketplace/Seller/Orders', ['orders' => $orders, 'toDoOnly' => $toDoOnly]);
    }

    public function withdraw(Request $request, WithdrawalOverview $overview)
    {
        return Inertia::render('Marketplace/Seller/Withdraw', [
            ...$overview->for($request->user()),
            'held' => $this->heldForSeller($request->user()->id),
        ]);
    }

    private function ordersOf(int $sellerId): Builder
    {
        return ServiceOrder::with(['buyer', 'package.service', 'currency'])->where('seller_id', $sellerId)->latest();
    }

    /** Money from this seller's orders still held until the buyers confirm. */
    private function heldForSeller(int $sellerId): float
    {
        return (float) MarketplaceEscrow::withoutLegalWindow()
            ->whereHas('order', fn ($query) => $query->withoutLegalWindow()->where('seller_id', $sellerId))
            ->where('status', EscrowStatus::HELD)
            ->sum('amount');
    }

    private function orderRow(ServiceOrder $order): array
    {
        $step = OrderStep::of($order->status);

        return [
            'id' => $order->id,
            'title' => $order->snapshot['service_title'] ?? $order->package?->service?->title ?? '',
            'buyer' => $order->buyer?->name,
            'amount' => (float) $order->amount,
            'currency' => $order->currency?->currency,
            'step' => $step->value,
            'step_label' => $step->label(),
            'needs_action' => $step->sellerMustAct(),
            'url' => route('marketplace.orders.show', $order->id),
            'created_at' => $order->created_at?->toIso8601ZuluString(),
        ];
    }
}

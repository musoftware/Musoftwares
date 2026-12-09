<?php

namespace Modules\Marketplace\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Marketplace\Models\Service;

/**
 * The old two-mode marketplace dashboard. There is one seller dashboard now (/seller), so this
 * address sends sellers there and buyers to their orders.
 */
class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        $wantsSeller = $request->query('mode') === 'seller'
            || ($request->query('mode') !== 'client' && Service::where('seller_id', $request->user()->id)->exists());

        return redirect()->route($wantsSeller ? 'seller.dashboard' : 'marketplace.orders.index');
    }
}

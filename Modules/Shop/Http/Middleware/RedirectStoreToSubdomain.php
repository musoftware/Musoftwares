<?php

namespace Modules\Shop\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Modules\Shop\Support\ShopUrls;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends old /store page views to the same page on the store's own subdomain with a 301, so search
 * engines move their links there. Forms already open (cart, checkout) and the thanks page of an
 * order placed here still work, because they belong to this host's session.
 */
class RedirectStoreToSubdomain
{
    private const KEEP_ON_THIS_HOST = ['shop.thanks'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->shouldRedirect($request)) {
            return $next($request);
        }

        $path = Str::after('/'.ltrim($request->path(), '/'), '/store');
        $query = $request->getQueryString();
        $target = 'https://'.ShopUrls::domain().($path === '' ? '/' : $path).($query ? '?'.$query : '');

        return redirect()->to($target, 301);
    }

    private function shouldRedirect(Request $request): bool
    {
        if (! config('shop.redirect_store') || ! $request->isMethodSafe() || ShopUrls::isSubdomain()) {
            return false;
        }

        return ! in_array($request->route()?->getName(), self::KEEP_ON_THIS_HOST, true);
    }
}

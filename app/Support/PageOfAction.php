<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Throwable;

/** The page an action address belongs to: the page the visitor came from, else the nearest address above it that is a page. */
final class PageOfAction
{
    public static function for(Request $request): string
    {
        $previous = (string) $request->headers->get('referer', '');
        if ($previous !== '' && parse_url($previous, PHP_URL_HOST) === $request->getHost() && $previous !== $request->fullUrl()) {
            return $previous;
        }

        $segments = array_values(array_filter(explode('/', trim($request->path(), '/'))));
        while (count($segments) > 1) {
            array_pop($segments);
            $path = '/'.implode('/', $segments);
            try {
                Route::getRoutes()->match(Request::create($path, 'GET'));

                return url($path);
            } catch (Throwable) {
                // not a page: one level up
            }
        }

        return url('/');
    }
}

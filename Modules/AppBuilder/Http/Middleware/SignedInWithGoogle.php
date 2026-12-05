<?php

namespace Modules\AppBuilder\Http\Middleware;

use App\Models\User;
use App\Services\ReferralService;
use Closure;
use Illuminate\Http\Request;
use Modules\AppBuilder\Models\BuilderProject;
use Symfony\Component\HttpFoundation\Response;

/**
 * The AI builder is used only from an account that signed in with Google, so nobody can make throwaway accounts
 * with made-up emails to get free chats or trials. A visitor (or an account that never came through Google) first
 * sees a short page that asks, with one button to Google, and comes back to the same page. Admins are not asked.
 * Used as `SignedInWithGoogle::class.':trial'` (or ':subscription') on the system trial and subscription pages, which ask in their own words.
 */
class SignedInWithGoogle
{
    /** purpose => [the page a form sent without a session goes back to, the gate's texts] */
    private const PAGES = [
        'trial' => ['system-trials.show', 'builder.system_trial.google_gate'],
        'subscription' => ['system-subscriptions.show', 'builder.subscription.google_gate'],
    ];

    public function handle(Request $request, Closure $next, string $purpose = 'chat'): Response
    {
        if (self::allows($request->user())) {
            return $next($request);
        }

        // an invite in the address (/ai?ref=code) is kept before the sign-in, so the new account comes after it
        if (is_string($request->query('ref')) && $request->query('ref') !== '') {
            app(ReferralService::class)->rememberInvite($request, $request->query('ref'));
        }
        $google = route('social.google.redirect', ['redirect' => $this->pageToComeBackTo($request)]);

        if ($request->expectsJson()) {
            return response()->json(['message' => __('builder.errors.sign_in_with_google'), 'redirect' => $google], 401);
        }

        // a page opened in the browser asks first; a form sent without a session goes back to the start page
        if (! $request->isMethod('GET')) {
            $page = self::PAGES[$purpose] ?? null;

            return $page ? redirect()->route($page[0], $request->route('slug')) : redirect()->route('builder.index');
        }

        return response()->view('appbuilder::google-sign-in', ['googleUrl' => $google, 'texts' => self::PAGES[$purpose][1] ?? 'builder.google_gate']);
    }

    public static function allows(?User $user): bool
    {
        return $user !== null && ($user->provider_id !== null || $user->isAdmin());
    }

    /** The page itself when one was opened; for the chat's own calls, the chat they came from (or the start page). */
    private function pageToComeBackTo(Request $request): string
    {
        if ($request->isMethod('GET') && ! $request->expectsJson()) {
            return $request->getRequestUri();
        }
        $project = $request->route('project');

        return $project instanceof BuilderProject ? route('builder.show', $project, false) : route('builder.index', absolute: false);
    }
}

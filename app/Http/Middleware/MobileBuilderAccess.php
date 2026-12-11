<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\AppBuilder\Http\Middleware\SignedInWithGoogle;
use Modules\AppBuilder\Models\BuilderProject;
use Symfony\Component\HttpFoundation\Response;

/** The AI chat in the app: a Google account (or an admin), and only the account's own chats. */
class MobileBuilderAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! SignedInWithGoogle::allows($user)) {
            return response()->json(['code' => 'google_required', 'message' => __('builder.errors.sign_in_with_google')], 403);
        }

        $project = $request->route('project');
        abort_if($project instanceof BuilderProject && ($project->isOutsideWork() || ($project->user_id !== $user->id && ! $user->isAdmin())), 404);

        return $next($request);
    }
}

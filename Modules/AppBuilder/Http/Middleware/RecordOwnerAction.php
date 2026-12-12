<?php

namespace Modules\AppBuilder\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Services\OwnerActions;
use Symfony\Component\HttpFoundation\Response;

/**
 * Every change made from the builder's admin pages is written down: which button (the route), on which project, by
 * whom, from where, what was sent (secret values hidden) and whether it worked. Pages that only read are not written.
 * Writing it never breaks the action.
 */
class RecordOwnerAction
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (! $request->isMethodSafe()) {
            rescue(fn () => $this->record($request, $response), report: true);
        }

        return $response;
    }

    private function record(Request $request, Response $response): void
    {
        $project = $request->route('project');
        $action = str_replace('admin.builder.', '', (string) ($request->route()?->getName() ?: $request->path()));
        // the item the button acted on (a request, a secret, a publish) is in the address
        $target = collect($request->route()?->parameters() ?? [])->except('project')
            ->map(fn ($value) => is_object($value) && method_exists($value, 'getKey') ? $value->getKey() : $value)->all();
        // the session sends a redirect back even when validation failed: the flash tells which
        $failed = $response->getStatusCode() >= 400 || $request->session()->has('errors');

        app(OwnerActions::class)->record(
            $project instanceof BuilderProject ? $project : null,
            $action,
            $target + $request->except(array_keys($request->allFiles())),
            'web',
            $request->user()?->id,
            $request->ip(),
            $failed ? max(400, $response->getStatusCode()) : $response->getStatusCode(),
        );
    }
}

<?php

namespace Modules\AppBuilder\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\AppBuilder\Http\Requests\ImportProjectRequest;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Services\ProjectImports;

/** The owner brings in an existing project for a customer to keep changing, and releases its changes when they choose. */
class AdminImportController extends Controller
{
    public function __construct(private readonly ProjectImports $imports) {}

    public function store(ImportProjectRequest $request): RedirectResponse
    {
        $project = $this->imports->import($request->validated() + ['deploy_enabled' => $request->boolean('deploy_enabled')], (string) $request->ip());

        return redirect()->route('admin.builder.show', $project)->with('success', __('builder.admin.import_started'));
    }

    /**
     * Pushes and deploys the waiting changes now, whatever the project's release rule says. A second press while the
     * release already runs, or with nothing waiting, only tells the owner so; it never shows an error page.
     */
    public function release(BuilderProject $project): RedirectResponse
    {
        $started = $this->imports->queueRelease($project, again: true);

        return redirect()->route('admin.builder.show', $project)
            ->with($started ? 'success' : 'error', __($started ? 'builder.admin.release_started' : 'builder.admin.release_not_started'));
    }

    /** Marks an imported project as the owner's own work (or not), which decides who pays for its next builds. */
    public function ownWork(Request $request, BuilderProject $project): RedirectResponse
    {
        abort_unless($project->isOwnerImport(), 404);
        $project->update($request->validate(['own_work' => ['required', 'boolean']]));

        return redirect()->route('admin.builder.show', $project);
    }

    /** The standing yes: this project's group requests start by themselves, in order (the live program is never published by it). */
    public function preApproval(Request $request, BuilderProject $project): RedirectResponse
    {
        abort_unless($project->isOwnerImport(), 404);
        $project->update($request->validate(['intake_pre_approved' => ['required', 'boolean']]));

        return redirect()->route('admin.builder.show', $project);
    }

    /** Where the owner tries this project's changes before they go live. Only an http(s) address, or none. */
    public function stagingUrl(Request $request, BuilderProject $project): RedirectResponse
    {
        abort_unless($project->isOwnerImport(), 404);
        $url = $request->validate(['staging_url' => ['nullable', 'url:http,https', 'max:255']])['staging_url'] ?? null;
        $project->update(['staging_url' => $url]);

        return redirect()->route('admin.builder.show', $project);
    }

    /** The release address opened in the browser (a refresh, a copied link) goes back to the project. */
    public function showProject(BuilderProject $project): RedirectResponse
    {
        return redirect()->route('admin.builder.show', $project);
    }
}

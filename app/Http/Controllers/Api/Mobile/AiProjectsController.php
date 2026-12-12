<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\AppBuilder\Models\BuilderProject;

/** The signed-in customer's AI chats, newest first, and the words the chat page uses. */
class AiProjectsController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        // the same list as the website's: a chat the customer deleted, or an outside request's work chat, is not shown
        $projects = BuilderProject::where('user_id', $request->user()->id)
            ->whereNull('customer_deleted_at')->whereNull('outside_source')
            ->latest('updated_at')->limit(30)->get()
            ->map(fn (BuilderProject $project) => [
                'uuid' => $project->uuid,
                'title' => $project->title ?: __('builder.untitled'),
                'status' => __('builder.status_labels.'.$project->status),
                'updated_at' => $project->updated_at?->toIso8601String(),
            ]);

        return response()->json(['projects' => $projects]);
    }

    /** The chat page's texts in the app's language, and the file limits it checks: one source for the website and the app. */
    public function labels(): JsonResponse
    {
        $limits = config('builder.limits');

        return response()->json([
            'labels' => __('builder'),
            'limits' => [
                'files_per_message' => (int) $limits['files_per_message'],
                'file_kb' => (int) $limits['file_kb'],
                'office_file_kb' => (int) $limits['office_file_kb'],
                'original_files' => (int) $limits['original_files'],
                'original_file_kb' => (int) $limits['original_file_kb'],
            ],
        ]);
    }
}

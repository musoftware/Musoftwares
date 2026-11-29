<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\AppBuilder\Models\BuilderProject;

/** The signed-in customer's AI chats, newest first. */
class AiProjectsController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $projects = BuilderProject::where('user_id', $request->user()->id)->latest('updated_at')->limit(30)->get()
            ->map(fn (BuilderProject $project) => [
                'uuid' => $project->uuid,
                'title' => $project->title ?: __('builder.untitled'),
                'status' => __('builder.status_labels.'.$project->status),
                'updated_at' => $project->updated_at?->toIso8601String(),
            ]);

        return response()->json(['projects' => $projects]);
    }
}

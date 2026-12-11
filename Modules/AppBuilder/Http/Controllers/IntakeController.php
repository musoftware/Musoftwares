<?php

namespace Modules\AppBuilder\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\AppBuilder\Services\IntakeAlerts;

/** The build machine reports its own requests here, so the owner hears about them. */
class IntakeController extends Controller
{
    public function store(Request $request, IntakeAlerts $alerts): JsonResponse
    {
        $report = $request->validate([
            'source' => ['required', Rule::in(['whatsapp'])],
            'id' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['collecting', 'waiting', 'queued', 'running', 'asking', 'done', 'failed', 'ignored'])],
            'project' => ['nullable', 'uuid'],
            'group' => ['nullable', 'string', 'max:120'],
            'text' => ['nullable', 'string', 'max:20000'],
            'summary' => ['nullable', 'string', 'max:20000'],
            'question' => ['nullable', 'string', 'max:5000'],
            'branch' => ['nullable', 'url', 'max:500'],
        ]);
        $alerts->report($report);

        return response()->json(['ok' => true]);
    }
}

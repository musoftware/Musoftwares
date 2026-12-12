<?php

namespace Modules\AppBuilder\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\AppBuilder\Services\ChannelLink;

/** The build machine's side of the channels: what it sees, and the owner's changes it takes and answers. */
class ChannelController
{
    public function __construct(private readonly ChannelLink $channels) {}

    public function report(Request $request): JsonResponse
    {
        $data = $request->validate([
            'whatsapp' => ['nullable', 'array'],
            'telegram' => ['nullable', 'array'],
        ]);
        // the payload is only shown: its size is bounded, nothing in it is trusted as markup
        abort_if(strlen((string) json_encode($data)) > 200_000, 422);
        $this->channels->report($data);

        return response()->json(['ok' => true]);
    }

    public function take(): JsonResponse
    {
        return response()->json(['commands' => $this->channels->take()]);
    }

    public function finish(Request $request, int $id): JsonResponse
    {
        $data = $request->validate(['ok' => ['required', 'boolean'], 'note' => ['nullable', 'string', 'max:500']]);
        $this->channels->finish($id, (bool) $data['ok'], (string) ($data['note'] ?? ''));

        return response()->json(['ok' => true]);
    }
}

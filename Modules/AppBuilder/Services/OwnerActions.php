<?php

namespace Modules\AppBuilder\Services;

use Illuminate\Support\Facades\DB;
use Modules\AppBuilder\Models\BuilderProject;

/**
 * The record of what the owner did on the builder: every change from the admin pages and every Telegram button, with
 * who, from where and when. It is written, never edited, and it never holds a secret's value.
 */
class OwnerActions
{
    /** Fields whose value is never kept: access details, passwords, tokens. */
    private const HIDDEN = ['value', 'password', 'secret', 'token', 'confirm', '_token', '_method'];

    /** Longer text (a brief, a note) is kept in part: enough to know what changed. */
    private const TEXT_CHARS = 300;

    /** @param array<string, mixed> $details */
    public function record(?BuilderProject $project, string $action, array $details = [], string $channel = 'web', ?int $userId = null, ?string $ip = null, ?int $status = null): void
    {
        DB::table('builder_owner_actions')->insert([
            'project_id' => $project?->id,
            'user_id' => $userId,
            'action' => mb_substr($action, 0, 64),
            'channel' => $channel,
            'details' => $details === [] ? null : json_encode($this->clean($details), JSON_UNESCAPED_UNICODE),
            'status' => $status,
            'ip' => $ip,
            'created_at' => now(),
        ]);
    }

    /** @return list<array{action: string, channel: string, by: ?string, details: mixed, status: ?int, ip: ?string, at: string}> the latest first */
    public function forAdmin(BuilderProject $project, int $limit = 30): array
    {
        return DB::table('builder_owner_actions')
            ->leftJoin('users', 'users.id', '=', 'builder_owner_actions.user_id')
            ->where('project_id', $project->id)
            ->orderByDesc('builder_owner_actions.id')
            ->limit($limit)
            ->get(['builder_owner_actions.*', 'users.name as by'])
            ->map(fn ($row) => [
                'action' => $row->action,
                'channel' => $row->channel,
                'by' => $row->by,
                'details' => json_decode((string) $row->details, true),
                'status' => $row->status === null ? null : (int) $row->status,
                'ip' => $row->ip,
                'at' => (string) $row->created_at,
            ])->all();
    }

    /** @param array<string, mixed> $details */
    private function clean(array $details): array
    {
        $kept = [];
        foreach ($details as $key => $value) {
            if (in_array(strtolower((string) $key), self::HIDDEN, true)) {
                $kept[$key] = '••••';
            } elseif (is_array($value)) {
                $kept[$key] = $this->clean($value);
            } elseif (is_string($value)) {
                $kept[$key] = mb_strlen($value) > self::TEXT_CHARS ? mb_substr($value, 0, self::TEXT_CHARS).'…' : $value;
            } elseif (is_scalar($value) || $value === null) {
                $kept[$key] = $value;
            }
        }

        return $kept;
    }
}

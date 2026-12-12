<?php

namespace Modules\AppBuilder\Services;

use Illuminate\Support\Facades\DB;
use Modules\AppBuilder\Models\BuilderProject;

/**
 * The owner's channels, seen from the site. WhatsApp and Telegram (Instinct) live on the build PC: it reports what it
 * sees every pass, and the owner's changes wait here as commands until the PC takes them and says how they went.
 */
class ChannelLink
{
    /** The PC is taken as not answering when its last report is older than this. */
    private const FRESH_SECONDS = 180;

    public const ACTIONS = ['follow', 'unfollow', 'test_telegram'];

    /** What the build PC saw: WhatsApp (link, groups, followed groups, its projects) and Telegram (is Instinct up). */
    public function report(array $data): void
    {
        foreach (['whatsapp', 'telegram'] as $kind) {
            if (isset($data[$kind]) && is_array($data[$kind])) {
                DB::table('builder_channel_states')->upsert([['kind' => $kind, 'payload' => json_encode($data[$kind], JSON_UNESCAPED_UNICODE), 'reported_at' => now()]], ['kind'], ['payload', 'reported_at']);
            }
        }
    }

    /** @return array<string, mixed> for the admin page */
    public function forAdmin(): array
    {
        $rows = DB::table('builder_channel_states')->get()->keyBy('kind');
        $read = fn (string $kind) => isset($rows[$kind]) ? ['payload' => json_decode($rows[$kind]->payload, true), 'at' => $rows[$kind]->reported_at] : null;
        $whatsapp = $read('whatsapp');
        $telegram = $read('telegram');
        $latest = collect([$whatsapp['at'] ?? null, $telegram['at'] ?? null])->filter()->max();

        return [
            // the build PC answers when it reported lately; without it every button below would only wait
            'machine_up' => $latest !== null && now()->diffInSeconds($latest, true) <= self::FRESH_SECONDS,
            'reported_at' => $latest,
            'whatsapp' => $whatsapp['payload'] ?? null,
            'telegram' => $telegram['payload'] ?? null,
            'commands' => DB::table('builder_channel_commands')->latest('id')->limit(8)->get(['id', 'action', 'payload', 'status', 'result', 'created_at'])
                ->map(fn ($row) => ['id' => $row->id, 'action' => $row->action, 'payload' => json_decode((string) $row->payload, true), 'status' => $row->status, 'result' => $row->result, 'at' => $row->created_at])->all(),
        ];
    }

    /** The owner's change, checked, waiting for the build PC. @param array<string, mixed> $data */
    public function queue(string $action, array $data): int
    {
        abort_unless(in_array($action, self::ACTIONS, true), 422);
        $payload = match ($action) {
            'follow' => $this->follow($data),
            'unfollow' => ['group' => $this->group($data)],
            default => [],
        };

        return DB::table('builder_channel_commands')->insertGetId(['action' => $action, 'payload' => json_encode($payload, JSON_UNESCAPED_UNICODE), 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()]);
    }

    /** What the build PC takes now (each once); commands nobody took for ten minutes are dropped. @return list<array{id: int, action: string, payload: array<string, mixed>}> */
    public function take(): array
    {
        DB::table('builder_channel_commands')->whereIn('status', ['pending', 'taken'])->where('created_at', '<', now()->subMinutes(10))->update(['status' => 'failed', 'result' => 'The build PC did not take it in time.', 'updated_at' => now()]);
        $rows = DB::table('builder_channel_commands')->where('status', 'pending')->orderBy('id')->limit(5)->get();
        DB::table('builder_channel_commands')->whereIn('id', $rows->pluck('id'))->update(['status' => 'taken', 'updated_at' => now()]);

        return $rows->map(fn ($row) => ['id' => (int) $row->id, 'action' => $row->action, 'payload' => json_decode((string) $row->payload, true) ?? []])->all();
    }

    public function finish(int $id, bool $ok, string $note): void
    {
        DB::table('builder_channel_commands')->where('id', $id)->whereIn('status', ['taken', 'pending'])->update(['status' => $ok ? 'done' : 'failed', 'result' => mb_substr($note, 0, 480), 'updated_at' => now()]);
    }

    /** @param array<string, mixed> $data @return array<string, mixed> */
    private function follow(array $data): array
    {
        $project = BuilderProject::where('uuid', (string) ($data['project'] ?? ''))->first();
        abort_unless($project?->isOwnerImport(), 422, 'Choose one of the owner\'s imported projects.');

        return [
            'group' => $this->group($data),
            'name' => mb_substr((string) ($data['name'] ?? ''), 0, 100),
            'project' => $project->uuid,
            'announce' => (bool) ($data['announce'] ?? true),
            'budget' => min(30, max(1, (int) ($data['budget'] ?? 6))),
            // how many days back its talk is read; 0 follows from now on (old talk is never a request)
            'days' => min(30, max(0, (int) ($data['days'] ?? 0))),
        ];
    }

    private function group(array $data): string
    {
        $group = (string) ($data['group'] ?? '');
        abort_unless(preg_match('/^[0-9-]{5,40}@g\.us$/', $group) === 1, 422, 'Not a WhatsApp group address.');

        return $group;
    }
}

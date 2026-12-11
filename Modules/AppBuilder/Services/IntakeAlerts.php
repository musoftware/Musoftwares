<?php

namespace Modules\AppBuilder\Services;

use Illuminate\Support\Str;
use Modules\AppBuilder\Models\BuilderIntake;
use Modules\AppBuilder\Models\BuilderProject;

/**
 * Tells the owner about the build machine's own work: a new request, the start, a question, and the end. They approve
 * in their own chat with the machine, so there are no buttons here. Each is said once, when it happens.
 */
class IntakeAlerts
{
    public function __construct(private readonly OwnerAlerts $alerts) {}

    /** @param  array<string, mixed>  $report  the request as the machine has it now */
    public function report(array $report): BuilderIntake
    {
        $item = BuilderIntake::firstOrNew(['source' => $report['source'], 'local_id' => $report['id']]);
        $new = ! $item->exists;
        $before = ['status' => $item->status, 'text' => $item->text, 'question' => $item->question];
        $item->fill([
            'project_uuid' => $report['project'] ?? null,
            'group_name' => (string) ($report['group'] ?? ''),
            'status' => $report['status'],
            'text' => Str::limit((string) ($report['text'] ?? ''), 4000),
            'summary' => Str::limit((string) ($report['summary'] ?? ''), 3000) ?: null,
            'question' => Str::limit((string) ($report['question'] ?? ''), 1500) ?: null,
            'branch_url' => $report['branch'] ?? null,
        ]);
        $item->save();

        if ($message = $this->message($item, $new, $before)) {
            $this->tell($item, $message);
        }

        return $item;
    }

    /** @param  array{status: ?string, text: ?string, question: ?string}  $before */
    private function message(BuilderIntake $item, bool $new, array $before): ?string
    {
        $moved = $new || $before['status'] !== $item->status;
        $name = "طلب #{$item->local_id} من جروب {$item->group_name}";

        return match (true) {
            $item->status === 'waiting' && $moved => "طلب جديد مستني موافقتك: {$name}\n\n".Str::limit($item->text, 700),
            $item->status === 'waiting' && $before['text'] !== $item->text => "رسايل جديدة على {$name}\n\n".Str::limit(trim(Str::after($item->text, (string) $before['text'])) ?: $item->text, 700),
            $item->status === 'running' && $moved => "بدأت الشغل على {$name}",
            $item->status === 'asking' && $before['question'] !== $item->question => "سؤال مستني رد على {$name}:\n{$item->question}",
            $item->status === 'done' && $moved => "تم الانتهاء من {$name}\n\n".Str::limit((string) $item->summary, 600),
            $item->status === 'failed' && $moved => "ما اكتملش {$name}\n\n".Str::limit((string) $item->summary, 500),
            default => null,
        };
    }

    private function tell(BuilderIntake $item, string $message): void
    {
        $project = $item->project_uuid ? BuilderProject::where('uuid', $item->project_uuid)->first() : null;
        $title = $project?->title ?: 'AI builder';
        $url = $project ? route('admin.builder.show', $project) : url('/admin/builder');
        $links = [['افتح المشروع', $url]];
        if ($item->status === 'done' && str_starts_with((string) $item->branch_url, 'https://github.com/')) {
            $links[] = ['راجع التعديلات', $item->branch_url];
        }
        if (in_array($item->status, ['waiting', 'failed'], true)) {
            $message .= "\n\nللتنفيذ اكتب لـ Instinct: نفذ {$item->local_id}";
        }
        $card = ['text' => "{$title}\n\n{$message}", 'actions' => [], 'links' => $links];

        $project ? $this->alerts->send($project, $message, $url, $card) : $this->alerts->plain($title, $message, $url, $card);
    }
}

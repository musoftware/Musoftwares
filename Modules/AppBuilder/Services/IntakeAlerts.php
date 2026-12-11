<?php

namespace Modules\AppBuilder\Services;

use Illuminate\Support\Str;
use Modules\AppBuilder\Models\BuilderIntake;

/**
 * Tells the owner about outside work: a new request, the start, a question, and the end. They approve in their own
 * chat with the machine or on the site, so there are no buttons here. Each is said once, when it happens.
 */
class IntakeAlerts
{
    public function __construct(private readonly OwnerAlerts $alerts) {}

    /** @param  array{status: ?string, text: ?string, question: ?string}  $before  what the owner was last told */
    public function tell(BuilderIntake $item, array $before): void
    {
        $message = $this->message($item, $before);
        if ($message === null) {
            return;
        }
        $chat = $item->request()->first()?->project;
        $title = $chat?->parent?->title ?: 'AI builder';
        $url = $chat ? route('admin.builder.show', $chat) : url('/admin/builder');
        $links = [['افتح الطلب', $url]];
        if ($item->status === 'done' && str_starts_with((string) $item->branch_url, 'https://github.com/')) {
            $links[] = ['راجع التعديلات', $item->branch_url];
        }
        if (in_array($item->status, ['waiting', 'failed'], true)) {
            $message .= "\n\nللتنفيذ اكتب لـ Instinct: نفذ {$item->local_id}";
        }

        $this->alerts->plain($title, $message, $url, ['text' => "{$title}\n\n{$message}", 'actions' => [], 'links' => $links]);
    }

    /** @param  array{status: ?string, text: ?string, question: ?string}  $before */
    private function message(BuilderIntake $item, array $before): ?string
    {
        $moved = $before['status'] !== $item->status;
        $name = "طلب #{$item->local_id} من جروب {$item->group_name}";

        return match (true) {
            $item->status === 'waiting' && $moved => "طلب جديد مستني موافقتك: {$name}\n\n".Str::limit($item->text, 700),
            $item->status === 'waiting' && $before['text'] !== $item->text => "رسايل جديدة على {$name}\n\n".Str::limit(trim(Str::after($item->text, (string) $before['text'])) ?: $item->text, 700),
            // going on after an answer is not a new start
            $item->status === 'running' && $moved && $before['status'] !== 'asking' => "بدأت الشغل على {$name}",
            $item->status === 'asking' && $before['question'] !== $item->question => "سؤال مستني رد على {$name}:\n{$item->question}",
            $item->status === 'done' && $moved => "تم الانتهاء من {$name}\n\n".Str::limit((string) $item->summary, 600),
            $item->status === 'failed' && $moved => "ما اكتملش {$name}\n\n".Str::limit((string) $item->summary, 500),
            default => null,
        };
    }
}

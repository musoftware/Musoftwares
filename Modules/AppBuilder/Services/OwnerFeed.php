<?php

namespace Modules\AppBuilder\Services;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Modules\AppBuilder\Models\BuilderIntake;
use Modules\AppBuilder\Models\BuilderMessage;
use Modules\AppBuilder\Models\BuilderProject;

/**
 * A project's timeline for the owner who opens its chat: what arrived and when (the group's messages), what was written
 * back, the approval, the engineer's own lines (steps, screenshots, questions) and the end. It lives only in the owner's
 * view of the chat state; the customer's state never carries it.
 */
class OwnerFeed
{
    private const REQUESTS = 6;

    private const WORK_LINES = 40;

    public function __construct(private readonly IntakeRequests $requests) {}

    /** @return array{events: list<array<string, mixed>>, active: bool} */
    public function for(BuilderProject $project): array
    {
        $items = BuilderIntake::where('project_uuid', $project->uuid)->whereNotNull('request_id')->latest('id')->limit(self::REQUESTS)->get();
        $events = [];
        $active = false;
        foreach ($items as $item) {
            $state = $this->requests->state($item);
            $active = $active || in_array($state['status'], ['queued', 'running', 'asking'], true) || in_array($item->publish_status, ['requested', 'running'], true);
            array_push($events, ...$this->eventsOf($item, $project, $state));
        }
        usort($events, fn (array $a, array $b) => strcmp($a['at'], $b['at']));

        return ['events' => $events, 'active' => $active];
    }

    /**
     * Everything that happened to one request, in no particular order: the group's words (with their pictures, voice
     * notes and videos), what was written back, the approval, the engineer's lines, the end and the publishing.
     *
     * @param  array<string, mixed>|null  $state  the request's state when the caller already has it
     * @return list<array<string, mixed>>
     */
    public function eventsOf(BuilderIntake $item, BuilderProject $project, ?array $state = null): array
    {
        $state ??= $this->requests->state($item);
        $events = [];
        $media = app(IntakeMedia::class)->messages($item);
        $request = $item->request()->first();
        $work = $request?->project;
        $name = __('builder.work_request', ['id' => $item->local_id, 'group' => $item->group_name]);
        $url = $work ? route('admin.builder.show', $work) : null;

        // the group's own words and what was written back, each at its own time
        foreach ((array) $item->events as $index => $event) {
            $kind = $event['kind'] ?? '';
            $said = $kind === 'client';
            // where each line came from: the group's words and what we wrote back are WhatsApp; a note from Instinct is Telegram
            $channel = $said || $kind === 'sent' ? 'whatsapp' : (in_array($event['channel'] ?? '', ['telegram', 'site', 'builder'], true) ? $event['channel'] : 'builder');
            $line = $this->event(Carbon::createFromTimestampMs((int) ($event['at'] ?? 0)), __($said ? 'builder.feed_label_client' : ($kind === 'system' ? 'builder.feed_label_system' : 'builder.feed_label_sent')), ($said ? ($event['from'] ?? '').': ' : '').($event['text'] ?? ''), null, null, $channel, $item->group_name);
            if (! empty($media[$index]['media'])) {
                $line['media'] = $media[$index]['media'];
            }
            $events[] = $line;
        }
        $events[] = $this->event($item->created_at, __('builder.feed_label_new'), $name, $url, null, 'whatsapp', $item->group_name);
        if ($request?->approved_at) {
            // the owner's yes: a button on the site, a word to Instinct, or the project's standing approval
            $via = $item->approved_via === 'telegram' ? 'telegram' : 'site';
            $events[] = $this->event($request->approved_at, __('builder.feed_label_approved').($item->approved_via === 'auto' ? ' ('.__('builder.approved_auto').')' : ''), $name, $url, null, $via);
        }
        foreach ($this->workLines($work, $url) as $line) {
            $events[] = $line;
        }
        if ($state['status'] === 'done') {
            $done = $this->event($item->updated_at, __('builder.feed_label_done'), $name.($state['summary'] ? "\n".Str::limit($state['summary'], 600) : ''), $item->branch_url ?: $url, $item->branch_url ? __('builder.work_branch') : null);
            // the owner's button, once the change is finished and until it is published: the trial copy first, then publish
            if (in_array($item->publish_status, [null, 'failed'], true)) {
                $done['publish'] = ['url' => route('admin.builder.publish', [$project, $item->local_id]), 'label' => __('builder.publish_button'), 'confirm' => __('builder.publish_confirm'), 'staging' => $project->staging_url, 'staging_label' => __('builder.staging_open')];
            }
            $events[] = $done;
        }
        if ($item->publish_status) {
            $events[] = $this->event($item->updated_at, __('builder.feed_label_publish'), $name."\n".__('builder.publish_status_'.$item->publish_status).($item->publish_note ? "\n".Str::limit($item->publish_note, 500) : ''), null, null, 'site');
        }
        if ($state['status'] === 'failed') {
            $events[] = $this->event($item->updated_at, __('builder.feed_label_failed'), $name."\n".Str::limit((string) $state['error'], 400), $url);
        }

        return $events;
    }

    /** The engineer's and the build's own lines of the work chat (never the customer's words, which are the brief). */
    private function workLines(?BuilderProject $work, ?string $url): array
    {
        if ($work === null) {
            return [];
        }

        return $work->messages()->where('role', '!=', BuilderMessage::USER)->orderBy('id')->limit(self::WORK_LINES)->get()
            ->filter(fn (BuilderMessage $message) => trim((string) $message->content) !== '')
            ->map(fn (BuilderMessage $message) => $this->event($message->created_at, __('builder.feed_label_engineer'), Str::limit($message->content, 700), $url))
            ->values()->all();
    }

    /** @return array{at: string, label: string, text: string, url: ?string, url_label: ?string} */
    private function event(?\DateTimeInterface $at, string $label, string $text, ?string $url = null, ?string $urlLabel = null, string $channel = 'builder', ?string $place = null): array
    {
        // the channel a line came through: whatsapp (the group), telegram (Instinct), site (a button here) or builder (the machine and its engineer)
        $channelLabel = __('builder.channel_'.$channel).($channel === 'whatsapp' && $place ? ' · '.$place : '');

        return ['at' => ($at ?? now())->format('c'), 'label' => $label, 'text' => Str::limit($text, 1500), 'url' => $url, 'url_label' => $url ? ($urlLabel ?? __('builder.work_open')) : null, 'channel' => $channel, 'channel_label' => $channelLabel];
    }
}

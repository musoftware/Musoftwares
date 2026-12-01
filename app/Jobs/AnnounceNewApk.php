<?php

namespace App\Jobs;

use App\Models\AndroidApk;
use App\Services\AppPush;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Tells everyone with the app that a new app is in the gallery, once per app. The row is marked first, so a second
 * save or a retried job never sends it twice.
 */
class AnnounceNewApk implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public function __construct(public int $apkId) {}

    /** Queues the announcement when a published app has never been announced. */
    public static function whenDue(AndroidApk $apk): void
    {
        if ($apk->is_published && $apk->announced_at === null) {
            self::dispatch($apk->id)->afterCommit();
        }
    }

    public function handle(AppPush $push): void
    {
        $marked = AndroidApk::whereKey($this->apkId)->where('is_published', true)->whereNull('announced_at')->update(['announced_at' => now()]);
        $apk = AndroidApk::find($this->apkId);
        if ($marked !== 1 || ! $apk) {
            return;
        }

        $push->toEveryAppUser('apk', [
            'name' => $apk->name,
            'summary' => rtrim(mb_substr((string) $apk->summary, 0, 120), '.').'.',
        ], ['screen' => 'apk', 'slug' => $apk->slug]);
    }
}

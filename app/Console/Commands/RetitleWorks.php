<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\AppBuilder\Models\BuilderWork;
use Modules\AppBuilder\Services\WorkFiles;

/** Gives every work file whose title is only a suggestion a proper title, like a chat's title in a chat app. */
class RetitleWorks extends Command
{
    protected $signature = 'builder:work-titles';

    protected $description = 'Suggest a proper title for the work files the owner did not name';

    public function handle(WorkFiles $works): int
    {
        $done = 0;
        foreach (BuilderWork::where('auto_title', true)->with('intakes')->get() as $work) {
            $before = $work->title;
            if ($works->retitle($work)) {
                $done++;
                $this->line("  {$before}  ->  {$work->fresh()->title}");
            }
        }
        $this->info("Retitled {$done} work file(s).");

        return self::SUCCESS;
    }
}

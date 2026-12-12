<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A "work" is one file of the owner's work on a project: a change to one part of the program (the menu, the daily
 * close...). Every request from outside that is about it joins the same file, so its history reads as one timeline.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('builder_works')) {
            Schema::create('builder_works', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('builder_projects')->cascadeOnDelete();
                $table->string('title', 160);
                $table->timestamps();
            });
        }

        Schema::table('builder_intake_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('builder_intake_requests', 'work_id')) {
                $table->unsignedBigInteger('work_id')->nullable()->index();
            }
            if (! Schema::hasColumn('builder_intake_requests', 'approved_via')) {
                // where the owner's yes came from: site (a button), telegram (Instinct) or auto (the project's standing approval)
                $table->string('approved_via', 16)->nullable();
            }
        });

        // what is already there: each request becomes a work file of its own (the owner can move requests together)
        $now = now();
        foreach (DB::table('builder_intake_requests')->whereNull('work_id')->whereNotNull('project_uuid')->orderBy('local_id')->get() as $item) {
            $project = DB::table('builder_projects')->where('uuid', $item->project_uuid)->first(['id']);
            if ($project === null) {
                continue;
            }
            $first = trim((string) strtok((string) $item->text, "\n"));
            $title = mb_substr(preg_replace('/^[^:]{1,40}:\s*/u', '', $first) ?: '#'.$item->local_id, 0, 80);
            $id = DB::table('builder_works')->insertGetId(['project_id' => $project->id, 'title' => $title, 'created_at' => $now, 'updated_at' => $now]);
            DB::table('builder_intake_requests')->where('id', $item->id)->update(['work_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::table('builder_intake_requests', function (Blueprint $table) {
            foreach (['work_id', 'approved_via'] as $column) {
                if (Schema::hasColumn('builder_intake_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
        Schema::dropIfExists('builder_works');
    }
};

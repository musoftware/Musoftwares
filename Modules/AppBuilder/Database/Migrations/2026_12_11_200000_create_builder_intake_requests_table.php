<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Work that reaches the build machine outside the site (the owner's WhatsApp work groups): the site only keeps what it
 * needs to tell the owner. They approve it elsewhere (their own chat with the machine).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('builder_intake_requests')) {
            return;
        }
        Schema::create('builder_intake_requests', function (Blueprint $table) {
            $table->id();
            $table->string('source', 20);
            $table->unsignedInteger('local_id');
            $table->uuid('project_uuid')->nullable();
            $table->string('group_name', 120)->default('');
            $table->string('status', 20);
            $table->text('text');
            $table->text('summary')->nullable();
            $table->text('question')->nullable();
            $table->string('branch_url', 500)->nullable();
            $table->timestamps();
            $table->unique(['source', 'local_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('builder_intake_requests');
    }
};

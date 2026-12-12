<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** What the owner did on the builder (approve, publish, release, retry, secrets...), by whom, from where and when. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('builder_owner_actions')) {
            return;
        }

        Schema::create('builder_owner_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->index();
            $table->foreignId('user_id')->nullable();
            $table->string('action', 64);
            $table->string('channel', 16)->default('web');
            $table->json('details')->nullable();
            $table->unsignedSmallInteger('status')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('builder_owner_actions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** One row for each day a client opened the phone app's daily gift: the streak is read from these. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // the day in Cairo, as Y-m-d
            $table->string('day', 10)->index();
            $table->unsignedInteger('streak');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['user_id', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_checkins');
    }
};

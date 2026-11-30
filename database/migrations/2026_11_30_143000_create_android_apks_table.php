<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('android_apks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('package_name')->nullable()->index();
            $table->string('version_name', 50);
            $table->unsignedInteger('version_code')->default(1);
            $table->string('category', 80)->nullable()->index();
            $table->string('summary', 255)->nullable();
            $table->text('description')->nullable();
            $table->text('changelog')->nullable();
            $table->string('icon_path')->nullable();
            $table->string('apk_path');
            $table->string('apk_filename');
            $table->unsignedBigInteger('apk_size')->default(0);
            $table->string('apk_sha256', 64)->nullable();
            $table->unsignedInteger('downloads_count')->default(0);
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('android_apks');
    }
};

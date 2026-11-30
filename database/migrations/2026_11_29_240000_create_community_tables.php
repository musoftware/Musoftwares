<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The clients' community in the app: posts, comments, likes, reports and blocks. Text only. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('community_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);
            $table->timestamp('hidden_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('community_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('body', 500);
            $table->timestamp('hidden_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('community_likes', function (Blueprint $table) {
            $table->foreignId('community_post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['community_post_id', 'user_id']);
        });
        Schema::create('community_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 10);
            $table->unsignedBigInteger('item_id');
            $table->timestamps();
            $table->unique(['user_id', 'kind', 'item_id']);
        });
        Schema::create('community_blocks', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('blocked_user_id')->constrained('users')->cascadeOnDelete();
            $table->primary(['user_id', 'blocked_user_id']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('community_joined_at')->nullable();
            $table->timestamp('community_banned_at')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['community_blocks', 'community_reports', 'community_likes', 'community_comments', 'community_posts'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['community_joined_at', 'community_banned_at']);
        });
    }
};

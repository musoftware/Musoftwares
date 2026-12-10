<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Unpublishes (never deletes) the old auto-written blog posts about marketplace services that are now
 * banned or suspended. Their addresses then answer 410, so search engines drop them (BlogController).
 * The ids are saved so down() publishes exactly the same posts again.
 */
return new class extends Migration
{
    private const CLOSED = ['banned', 'suspended'];

    public function up(): void
    {
        $ids = DB::table('blog_articles')
            ->where('is_published', true)
            ->whereNull('deleted_at')
            ->whereIn('service_id', DB::table('marketplace_services')->whereIn('status', self::CLOSED)->select('id'))
            ->pluck('id');
        if ($ids->isEmpty()) {
            return;
        }

        // query builder, not the model: one save per post would queue thousands of AI-file rebuilds
        $ids->chunk(500)->each(fn ($chunk) => DB::table('blog_articles')->whereIn('id', $chunk)->update(['is_published' => false]));
        file_put_contents($this->savedIds(), json_encode($ids->values()));

        Log::info('Blog posts of closed services unpublished.', ['count' => $ids->count()]);
        $this->refreshAiFiles();
    }

    public function down(): void
    {
        $ids = is_file($this->savedIds()) ? json_decode((string) file_get_contents($this->savedIds()), true) : [];
        collect($ids)->chunk(500)->each(fn ($chunk) => DB::table('blog_articles')->whereIn('id', $chunk)->update(['is_published' => true]));
        $this->refreshAiFiles();
    }

    private function savedIds(): string
    {
        return storage_path('app/blog-posts-unpublished-2026-12-10.json');
    }

    private function refreshAiFiles(): void
    {
        try {
            Artisan::queue('marketplace:generate-ai-files');
        } catch (\Throwable $e) {
            Log::warning('Queueing generate-ai-files failed after unpublishing blog posts.', ['error' => $e->getMessage()]);
        }
    }
};

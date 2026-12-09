<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Gives each hands-on marketplace service its cover picture from public/uploads/marketplace-services,
 * matched by file name = service slug. A service that already has pictures keeps them.
 */
return new class extends Migration
{
    private const FOLDER = 'marketplace-services';

    public function up(): void
    {
        $attached = 0;
        foreach (glob(public_path('uploads/'.self::FOLDER.'/*.webp')) ?: [] as $file) {
            $attached += $this->attach(basename($file, '.webp'), self::FOLDER.'/'.basename($file));
        }
        Log::info('Marketplace service pictures attached.', ['attached' => $attached]);
    }

    public function down(): void
    {
        DB::table('marketplace_services')
            ->where('gallery', 'like', '["'.self::FOLDER.'/%')
            ->update(['gallery' => null]);
    }

    private function attach(string $slug, string $path): int
    {
        return DB::table('marketplace_services')
            ->where('slug', $slug)
            ->where(fn ($query) => $query->whereNull('gallery')->orWhere('gallery', '[]')->orWhere('gallery', ''))
            ->update(['gallery' => json_encode([$path], JSON_UNESCAPED_SLASHES)]);
    }
};

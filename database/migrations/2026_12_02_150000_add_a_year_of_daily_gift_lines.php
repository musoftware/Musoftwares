<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Fills the daily gift lines up to a year: one new line a day for each person (database/data/daily_gift_lines.json).
 * A line whose Arabic text is already there is skipped, so lines the owner added or edited stay as they are.
 */
return new class extends Migration
{
    public function up(): void
    {
        $lines = json_decode((string) file_get_contents(database_path('data/daily_gift_lines.json')), true, flags: JSON_THROW_ON_ERROR);
        $existing = DB::table('daily_gift_lines')->pluck('text_ar')->flip();
        $now = now();
        $rows = [];
        foreach ($lines as $line) {
            if (isset($existing[$line['ar']])) {
                continue;
            }
            $rows[] = ['kind' => $line['kind'], 'text_ar' => $line['ar'], 'text_en' => $line['en'], 'is_active' => true, 'created_at' => $now, 'updated_at' => $now];
            $existing[$line['ar']] = true;
        }
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('daily_gift_lines')->insert($chunk);
        }
    }

    public function down(): void
    {
        $lines = json_decode((string) file_get_contents(database_path('data/daily_gift_lines.json')), true, flags: JSON_THROW_ON_ERROR);
        DB::table('daily_gift_lines')->whereIn('text_ar', array_column($lines, 'ar'))->delete();
    }
};

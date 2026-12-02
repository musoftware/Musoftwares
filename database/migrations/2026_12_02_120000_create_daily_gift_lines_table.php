<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The tips and jokes the app shows with the daily gift, kept in the database so the owner adds more from
 * the admin. The lines that were in lang/{ar,en}/daily_gift.php are copied in, so nothing changes on day one.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_gift_lines', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 10)->index(); // tip or joke
            $table->text('text_ar');
            $table->text('text_en')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        $now = now();
        foreach (['tip' => 'tips', 'joke' => 'jokes'] as $kind => $key) {
            $arabic = (array) trans("daily_gift.{$key}", [], 'ar');
            $english = (array) trans("daily_gift.{$key}", [], 'en');
            $rows = array_map(fn (int $i) => [
                'kind' => $kind, 'text_ar' => $arabic[$i], 'text_en' => $english[$i] ?? null,
                'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ], array_keys(array_values($arabic)));
            if ($rows !== []) {
                DB::table('daily_gift_lines')->insert($rows);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_gift_lines');
    }
};

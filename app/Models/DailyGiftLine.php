<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** One tip or joke shown with the app's daily gift. The owner adds and edits them in the admin. */
class DailyGiftLine extends Model
{
    use SoftDeletes;

    public const KINDS = ['tip', 'joke'];

    protected $fillable = ['kind', 'text_ar', 'text_en', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** The text in the reader's language; English falls back to Arabic when it was left empty. */
    public function textFor(string $locale): string
    {
        return $locale === 'en' && filled($this->text_en) ? (string) $this->text_en : (string) $this->text_ar;
    }
}

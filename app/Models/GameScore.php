<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/** A player's best score of one week in one phone score game. */
class GameScore extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'game', 'week', 'score', 'seconds'];

    protected $casts = ['score' => 'integer', 'seconds' => 'integer'];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

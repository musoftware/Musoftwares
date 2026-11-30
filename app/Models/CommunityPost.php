<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $body
 * @property int $likes_count
 * @property int $comments_count
 * @property Carbon|null $hidden_at
 * @property Carbon $created_at
 */
class CommunityPost extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'body'];

    protected $casts = ['hidden_at' => 'datetime', 'likes_count' => 'integer', 'comments_count' => 'integer'];

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @return HasMany<CommunityComment, $this> */
    public function comments(): HasMany
    {
        return $this->hasMany(CommunityComment::class);
    }
}

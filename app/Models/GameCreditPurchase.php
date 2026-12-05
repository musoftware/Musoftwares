<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/** One pack of hint credits a phone game bought from the user's wallet; transaction_id is the wallet charge. */
class GameCreditPurchase extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'game', 'pack', 'credits', 'amount', 'currency', 'request_id', 'transaction_id'];

    protected $casts = ['credits' => 'integer', 'amount' => 'decimal:2'];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Transaction, $this> */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /** The same phone request again: same game and pack, so the retry gets this purchase back. */
    public function isFor(string $game, string $pack): bool
    {
        return $this->game === $game && $this->pack === $pack;
    }
}

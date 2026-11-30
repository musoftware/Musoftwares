<?php

namespace App\Models;

use App\Models\Concerns\ScopesToLegalWindow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CouponRedemption extends Model
{
    use HasFactory, ScopesToLegalWindow, SoftDeletes;

    protected $fillable = [
        'coupon_id',
        'user_id',
        'invoice_id',
        'transaction_id',
        'discount_amount',
        'currency',
        'currency_id',
    ];

    protected $casts = [
        'discount_amount' => 'decimal:10',
    ];

    // Relationships
    /** @return BelongsTo<Coupon, $this> */
    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function currencyRelation()
    {
        return $this->belongsTo(Currency::class, 'currency');
    }
}

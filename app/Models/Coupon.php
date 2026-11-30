<?php

namespace App\Models;

use App\Support\BusinessMoney;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int|null $currency_id
 */
class Coupon extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'discount_amount',
        'discount_percentage',
        'max_discount_amount',
        'user_id',
        'currency_id',
        'min_purchase_amount',
        'max_uses_per_user',
        'max_total_uses',
        'current_uses',
        'starts_at',
        'expires_at',
        'is_active',
        'admin_notes',
    ];

    protected $casts = [
        'discount_amount' => 'decimal:10',
        'discount_percentage' => 'decimal:2',
        'min_purchase_amount' => 'decimal:10',
        'max_uses_per_user' => 'integer',
        'max_total_uses' => 'integer',
        'current_uses' => 'integer',
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    // Relationships
    public function currencyRelation()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function redemptions()
    {
        return $this->hasMany(CouponRedemption::class);
    }

    // Helper methods
    public function isActive(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = Carbon::now();

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }

        if ($this->expires_at && $now->gt($this->expires_at)) {
            return false;
        }

        if ($this->max_total_uses && $this->current_uses >= $this->max_total_uses) {
            return false;
        }

        return true;
    }

    public function canBeUsedByUser(User $user, $purchaseAmount = null): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        if ($this->min_purchase_amount && $purchaseAmount && $purchaseAmount < $this->min_purchase_amount) {
            return false;
        }

        if ($this->max_uses_per_user) {
            $userRedemptions = $this->redemptions()
                ->where('user_id', $user->id)
                ->count();

            if ($userRedemptions >= $this->max_uses_per_user) {
                return false;
            }
        }

        return true;
    }

    /** A personal coupon works for its owner only. */
    public function belongsToOther(User $user): bool
    {
        return $this->user_id !== null && (int) $this->user_id !== (int) $user->id;
    }

    /** $currencyId is the currency of the purchase; a coupon with a maximum needs it. */
    public function calculateDiscount($purchaseAmount, ?int $currencyId = null): float
    {
        if ($this->type === 'percentage' && $this->discount_percentage) {
            $discount = $purchaseAmount * ($this->discount_percentage / 100);

            return round(min($discount, $purchaseAmount, $this->maximumIn($currencyId)), 2);
        }

        return min((float) $this->discount_amount, $purchaseAmount); // Don't exceed purchase amount
    }

    /** The most this coupon takes off, in the purchase currency. Without a rate it takes off nothing. */
    private function maximumIn(?int $currencyId): float
    {
        if ($this->max_discount_amount === null) {
            return PHP_FLOAT_MAX;
        }

        return (float) app(BusinessMoney::class)->convert((float) $this->max_discount_amount, $this->currency_id, $currencyId);
    }

    public static function findByCode(string $code): ?self
    {
        return self::where('code', strtoupper($code))->first();
    }
}

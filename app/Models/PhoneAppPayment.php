<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/** One invoice for one period of a paid phone app; paid_at is set once the license was extended for it. */
class PhoneAppPayment extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'serial_software_id', 'invoice_id', 'billing_cycle', 'paid_at'];

    protected $casts = ['paid_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function software(): BelongsTo
    {
        return $this->belongsTo(SerialSoftware::class, 'serial_software_id');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}

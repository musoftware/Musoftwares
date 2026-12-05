<?php

namespace Modules\AppBuilder\Models;

use App\Models\ClientSystem;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/** One customer renting one of our ready systems by the month, on its own copy on our hosting server. */
class SystemSubscription extends Model
{
    use SoftDeletes;

    /** Made, and the first month's invoice is not paid yet. Nothing runs on the host. */
    public const WAITING_PAYMENT = 'waiting_payment';

    /** Paid; the host is making the copy. */
    public const SETTING_UP = 'setting_up';

    public const LIVE = 'live';

    /** Stopped by the customer or the owner: no more bills, and the host removes the copy. */
    public const ENDED = 'ended';

    /** The host could not make the copy. The owner can try again from the admin. */
    public const FAILED = 'failed';

    /** Still counts as the customer's subscription to this system (one at a time per system). */
    public const OPEN = [self::WAITING_PAYMENT, self::SETTING_UP, self::LIVE, self::FAILED];

    protected $fillable = [
        'user_id', 'client_system_id', 'product_slug', 'starter', 'business_name', 'subdomain', 'plan', 'status',
        'url', 'login_email', 'password', 'failure', 'locale', 'started_at', 'trial_ends_at', 'ended_at',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'encrypted',
        'started_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (SystemSubscription $subscription): void {
            $subscription->uuid ??= (string) Str::uuid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clientSystem(): BelongsTo
    {
        return $this->belongsTo(ClientSystem::class);
    }

    public function isOpen(): bool
    {
        return in_array($this->status, self::OPEN, true);
    }

    /** In the free week: the copy runs with no bill yet. */
    public function onTrial(): bool
    {
        return $this->trial_ends_at !== null && $this->trial_ends_at->isFuture();
    }
}

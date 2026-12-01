<?php

namespace Modules\AppBuilder\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/** One visitor trying one of our ready systems for a day, on its own copy with demo data. */
class SystemTrial extends Model
{
    use SoftDeletes;

    /** Waiting for a free place on the worker PC. */
    public const REQUESTED = 'requested';

    /** The worker took it and is installing the system. */
    public const STARTING = 'starting';

    public const LIVE = 'live';

    public const ENDED = 'ended';

    public const FAILED = 'failed';

    public const OPEN = [self::REQUESTED, self::STARTING, self::LIVE];

    protected $fillable = [
        'user_id', 'product_slug', 'starter', 'status', 'url', 'login_email', 'password', 'failure',
        'locale', 'ip', 'user_agent', 'started_at', 'expires_at', 'ended_at',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'encrypted',
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (SystemTrial $trial): void {
            $trial->uuid ??= (string) Str::uuid();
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

    /** Live until its time is up, even before the worker or the hourly sweep marks it ended. */
    public function isLive(): bool
    {
        return $this->status === self::LIVE && $this->expires_at?->isFuture() === true;
    }

    public function isOpen(): bool
    {
        return $this->isLive() || in_array($this->status, [self::REQUESTED, self::STARTING], true);
    }

    /** What the page and the admin show, so an expired live row never reads as live. */
    public function shownStatus(): string
    {
        return $this->status === self::LIVE && ! $this->isLive() ? self::ENDED : $this->status;
    }
}

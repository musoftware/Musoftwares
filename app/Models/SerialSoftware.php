<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SerialSoftware extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'serial_softwares';

    public const DEFAULT_STATUS_ACTIVE = 'active';

    public const DEFAULT_STATUS_INACTIVE = 'inactive';

    public const PRICING_FREE = 'free';

    public const PRICING_SINGLE = 'single';

    public const PRICING_PACKAGES = 'packages';

    public const CYCLE_LIFETIME = 'lifetime';

    public const CYCLE_MONTHLY = 'monthly';

    public const CYCLE_ANNUAL = 'annual';

    public const CYCLE_CUSTOM = 'custom';

    protected $fillable = [
        'name',
        'logo_path',
        'is_active',
        'default_status',
        'api_secret',
        'pricing_type',
        'requires_payment',
        'free_until',
        'price',
        'reseller_price',
        'currency',
        'billing_cycle',
        'billing_days',
        'whatsapp_number',
        'payment_instructions',
        'show_price',
        'show_whatsapp',
        'trial_enabled',
        'trial_days',
    ];

    protected $hidden = ['api_secret'];

    protected $appends = ['logo_url'];

    /** Works without a subscription now: a free program, or a paid one still inside its free period. */
    public function isFreeNow(): bool
    {
        return ! $this->requires_payment || ($this->free_until !== null && $this->free_until->isFuture());
    }

    protected $casts = [
        'is_active' => 'boolean',
        'requires_payment' => 'boolean',
        'free_until' => 'datetime',
        'show_price' => 'boolean',
        'show_whatsapp' => 'boolean',
        'trial_enabled' => 'boolean',
        'trial_days' => 'integer',
        'price' => 'decimal:2',
        'reseller_price' => 'decimal:2',
        'billing_days' => 'integer',
    ];

    /**
     * @return string[]
     */
    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo_path) {
            return null;
        }

        if (str_starts_with($this->logo_path, 'http://') || str_starts_with($this->logo_path, 'https://')) {
            return $this->logo_path;
        }

        $path = ltrim($this->logo_path, '/');
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, 8);
        }

        return asset($path);
    }

    public static function statuses(): array
    {
        return [
            self::DEFAULT_STATUS_ACTIVE,
            self::DEFAULT_STATUS_INACTIVE,
        ];
    }

    public function isFree(): bool
    {
        return $this->pricing_type === self::PRICING_FREE;
    }

    public function isSinglePaid(): bool
    {
        return $this->pricing_type === self::PRICING_SINGLE;
    }

    public function hasPackages(): bool
    {
        return $this->pricing_type === self::PRICING_PACKAGES;
    }

    /**
     * @return HasMany<SerialSoftwarePackage>
     */
    public function packages(): HasMany
    {
        return $this->hasMany(SerialSoftwarePackage::class, 'serial_software_id')->orderBy('sort_order');
    }

    /**
     * @return HasMany<SerialDevice>
     */
    public function devices(): HasMany
    {
        return $this->hasMany(SerialDevice::class);
    }

    /**
     * @return HasMany<SerialSoftwareReseller>
     */
    public function resellers(): HasMany
    {
        return $this->hasMany(SerialSoftwareReseller::class, 'serial_software_id');
    }

    /**
     * @return HasMany<SerialSoftwareKey>
     */
    public function customKeys(): HasMany
    {
        return $this->hasMany(SerialSoftwareKey::class, 'serial_software_id');
    }

    /**
     * @return HasMany<SerialSoftwareLicense>
     */
    public function licenses(): HasMany
    {
        return $this->hasMany(SerialSoftwareLicense::class, 'serial_software_id');
    }

    /**
     * @return HasMany<StoreTool>
     */
    public function storeTools(): HasMany
    {
        return $this->hasMany(StoreTool::class, 'serial_software_id');
    }

    /**
     * @return HasMany<SerialDeviceTrialLog>
     */
    public function trialLogs(): HasMany
    {
        return $this->hasMany(SerialDeviceTrialLog::class, 'serial_software_id');
    }
}

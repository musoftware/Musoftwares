<?php

namespace Modules\SoftwareStore\Models;

use App\Exceptions\MissingExchangeRateException;
use App\Models\AndroidApk;
use App\Models\CurrenciesExchange;
use App\Models\Currency;
use App\Models\SerialSoftware;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Modules\SoftwareStore\Database\Seeders\PhoneAppsCatalog;

/**
 * @property int $id
 * @property string $slug
 * @property int|null $serial_software_id
 * @property string $name_en
 * @property string $name_ar
 * @property string|null $tagline_en
 * @property string|null $tagline_ar
 * @property string|float|int $price
 * @property string $currency
 * @property string|null $image_path
 * @property string|null $video_path
 * @property string|null $video_url
 * @property string|null $poster_path
 * @property array|null $plans
 */
class SoftwareProduct extends Model
{
    use SoftDeletes;

    /** Section order used when a program does not define its own. */
    public const DEFAULT_SECTIONS = ['overview', 'problems', 'stat', 'showcase', 'pillars', 'video', 'steps', 'metrics', 'before_after', 'gallery', 'details', 'faq'];

    /** Every section a landing page can show, including the price plans block. */
    public const ALL_SECTIONS = ['overview', 'problems', 'stat', 'showcase', 'pillars', 'video', 'steps', 'metrics', 'before_after', 'gallery', 'details', 'plans', 'faq'];

    /** Products that are services, not software. Slugs ending in -system are business systems; the rest are programs. */
    private const SERVICE_SLUGS = [
        'marketing-suite', 'whatsapp-official', 'company-website-design', 'landing-page-design', 'online-store-development',
        'custom-web-app-development', 'website-care-plans', 'social-media-management', 'paid-ads-management',
        'logo-and-brand-identity', 'ai-chatbot-whatsapp-automation',
    ];

    private const DEFAULT_THEME = ['accent' => '#4f46e5', 'ink' => '#111827'];

    protected $guarded = ['id'];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'gallery' => 'array',
        'theme' => 'array',
        'plans' => 'array',
        'landing' => 'array',
    ];

    public function serialSoftware(): BelongsTo
    {
        return $this->belongsTo(SerialSoftware::class, 'serial_software_id');
    }

    /** The serial system is the source of truth for price when it sells this program. */
    private function pricedBySerialSystem(): bool
    {
        $software = $this->serialSoftware;

        return $software && $software->requires_payment && $software->price !== null;
    }

    /** @return array<int, array{key: string, name: string, price: float|int|string}> */
    public function planList(): array
    {
        $isArabic = app()->getLocale() === 'ar';
        $plans = array_filter($this->plans ?? [], fn ($plan) => isset($plan['key'], $plan['name'], $plan['price']));

        return array_values(array_map(function (array $plan) use ($isArabic) {
            $plan['name'] = ($isArabic ? ($plan['name_ar'] ?? null) : null) ?: $plan['name'];
            $plan['description'] = ($isArabic ? ($plan['description_ar'] ?? null) : null) ?: ($plan['description'] ?? null);
            $plan['features'] = ($isArabic ? ($plan['features_ar'] ?? null) : null) ?: ($plan['features'] ?? []);

            return $plan;
        }, $plans));
    }

    public function hasPlans(): bool
    {
        return $this->planList() !== [];
    }

    public function planByKey(?string $key): ?array
    {
        foreach ($this->planList() as $plan) {
            if ($plan['key'] === $key) {
                return $plan;
            }
        }

        return null;
    }

    /** Lowest plan price, used for "from X" on the list page. */
    public function startingPrice(): float
    {
        return $this->hasPlans() ? (float) min(array_column($this->planList(), 'price')) : $this->salePrice();
    }

    public function salePrice(?string $planKey = null): float
    {
        $plan = $this->planByKey($planKey);
        if ($plan) {
            return (float) $plan['price'];
        }

        return (float) ($this->pricedBySerialSystem() ? $this->serialSoftware->price : $this->price);
    }

    /** Which block of the /services page this product belongs to: apps (phone apps), programs, systems or services. */
    public function group(): string
    {
        return match (true) {
            in_array($this->slug, self::SERVICE_SLUGS, true) => 'services',
            str_starts_with($this->slug, 'pro-') => 'pro',
            str_ends_with($this->slug, '-system'), str_ends_with($this->slug, '-platform') => 'systems',
            str_ends_with($this->slug, '-app') => 'apps',
            default => 'programs',
        };
    }

    /** The free APK of a phone app, from the APK gallery (matched by package name); null when it is not published. */
    public function freeApk(): ?AndroidApk
    {
        $package = PhoneAppsCatalog::packageName($this->slug);

        return $package ? AndroidApk::published()->where('package_name', $package)->first() : null;
    }

    /** Whole numbers without decimals, anything else with two (46.80). */

    public function money(float $amount): string
    {
        return number_format($amount, fmod($amount, 1.0) === 0.0 ? 0 : 2);
    }

    /**
     * A rough USD value next to an EGP price, for English pages only. The charge is always made in EGP,
     * so this is an estimate. With no rate on file nothing is shown (a rate is never guessed).
     */
    public function approxUsdLabel(float $amount): ?string
    {
        if (app()->getLocale() !== 'en' || $this->saleCurrency() !== 'EGP' || $amount <= 0) {
            return null;
        }

        $egpId = Currency::where('currency', 'EGP')->value('id');
        $usdId = Currency::where('currency', 'USD')->value('id');
        if (! $egpId || ! $usdId) {
            return null;
        }

        try {
            $usd = (float) CurrenciesExchange::RateToday($amount, $egpId, $usdId);
        } catch (MissingExchangeRateException) {
            return null;
        }

        if ($usd <= 0) {
            return null;
        }

        $rounded = $usd > 100 ? round($usd / 5) * 5 : max(1, round($usd));

        return __('software.approx_usd', ['amount' => number_format($rounded)]);
    }

    /** The plain-language warning that goes with the USD estimate; null when no estimate is shown. */
    public function approxUsdNote(): ?string
    {
        return $this->approxUsdLabel($this->startingPrice()) ? __('software.usd_estimate_note') : null;
    }

    /** What the price covers: "per year" unless the page copy says otherwise (for example "one payment"). */
    public function periodLabel(): string
    {
        return $this->landingCopy()['plans']['period'] ?? __('software.per_year');
    }

    public function saleCurrency(): string
    {
        return $this->pricedBySerialSystem() ? ($this->serialSoftware->currency ?: $this->currency) : $this->currency;
    }

    /** Length of one paid period in days. Null means the license never ends. */
    public function licenseDays(): ?int
    {
        $software = $this->serialSoftware;
        if ($software?->billing_days) {
            return (int) $software->billing_days;
        }

        return match ($software?->billing_cycle) {
            SerialSoftware::CYCLE_LIFETIME => null,
            SerialSoftware::CYCLE_MONTHLY => 30,
            default => 365,
        };
    }

    public function ownerWhatsapp(): ?string
    {
        $number = preg_replace('/\D+/', '', (string) $this->serialSoftware?->whatsapp_number);

        return $number ?: null;
    }

    /** Link opened by the desktop program so the store knows which device to activate. */
    public function purchaseUrl(?string $deviceId = null): string
    {
        $url = route('website-services.show', $this->slug);

        return $deviceId ? $url.'?device='.rawurlencode($deviceId) : $url;
    }

    /** A link for one customer that opens this page, hidden or not, for the given number of days. */
    public function shareUrl(int $days): string
    {
        return URL::temporarySignedRoute('software.shared', now()->addDays($days), ['slug' => $this->slug]);
    }

    /** Remembers, until the link's expiry, that this visitor came through a shared link, so the order form works. */
    public function rememberShare(int $expiresAt): void
    {
        session()->put("software_share.{$this->id}", $expiresAt);
    }

    /** A program can be ordered when it is on the website, or when this visitor holds an unexpired shared link. */
    public function canBeOrdered(): bool
    {
        return $this->is_active
            || (int) session("software_share.{$this->id}") > now()->timestamp
            || \Modules\SoftwareStore\Services\ProDeposit::isDeposit($this);
    }

    public function releases(): HasMany
    {
        return $this->hasMany(SoftwareRelease::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(SoftwareOrder::class);
    }

    /** The number of paid orders, as sales_count, for withCount() and loadCount(). */
    public static function salesCount(): array
    {
        return ['orders as sales_count' => fn ($orders) => $orders->where('status', SoftwareOrder::STATUS_PAID)];
    }

    public function scopeWithSalesCount(Builder $query): Builder
    {
        return $query->withCount(self::salesCount());
    }

    /** Adds one view to the public counter; bots are not counted. It never touches updated_at. */
    public function recordView(?string $userAgent): void
    {
        // the column comes with a migration; until it runs, pages keep working without counting
        static $hasCounter = null;
        $hasCounter ??= Schema::hasColumn($this->getTable(), 'views_count');
        if (! $hasCounter || \Modules\SoftwareStore\Services\VisitorAgent::isBot($userAgent)) {
            return;
        }

        $this->newQuery()->whereKey($this->getKey())->toBase()->increment('views_count');
        $this->views_count = (int) ($this->views_count ?? 0) + 1;
    }

    public function latestRelease(): ?SoftwareRelease
    {
        return $this->releases()
            ->where('is_published', true)
            ->orderByDesc('released_at')
            ->orderByDesc('id')
            ->first();
    }

    public function localized(string $field, ?string $locale = null): ?string
    {
        $suffix = ($locale ?? app()->getLocale()) === 'ar' ? 'ar' : 'en';

        return $this->{$field.'_'.$suffix} ?: $this->{$field.'_en'};
    }

    /** Landing copy for the current language, falling back to English. */
    public function landingCopy(?string $locale = null): array
    {
        $lang = ($locale ?? app()->getLocale()) === 'ar' ? 'ar' : 'en';

        return ($this->landing[$lang] ?? null) ?: ($this->landing['en'] ?? []);
    }

    public function themeColors(): array
    {
        return array_merge(self::DEFAULT_THEME, $this->theme['colors'] ?? []);
    }

    public function sectionOrder(): array
    {
        return $this->theme['sections'] ?? self::DEFAULT_SECTIONS;
    }

    public function imageUrl(): ?string
    {
        return $this->mediaUrl($this->image_path);
    }

    public function posterUrl(): ?string
    {
        return $this->mediaUrl($this->poster_path) ?? $this->mediaUrl($this->galleryPaths()[0] ?? null);
    }

    public function videoFileUrl(): ?string
    {
        return $this->mediaUrl($this->video_path);
    }

    /** @return string[] */
    public function galleryPaths(): array
    {
        return array_values(array_filter($this->gallery ?? []));
    }

    /** @return string[] */
    public function galleryUrls(): array
    {
        return array_map(fn (string $path) => $this->mediaUrl($path), $this->galleryPaths());
    }

    /**
     * Screenshots for a language. English pages use the English pictures kept in theme.gallery_en
     * when the product has them; every other case uses the normal gallery.
     *
     * @return string[]
     */
    public function galleryUrlsFor(?string $locale = null): array
    {
        $english = array_values(array_filter($this->theme['gallery_en'] ?? []));

        if (($locale ?? app()->getLocale()) === 'en' && $english !== []) {
            return array_map(fn (string $path) => $this->mediaUrl($path), $english);
        }

        return $this->galleryUrls();
    }

    /** Turns a YouTube link into an embeddable URL. Returns null for anything else. */
    public function embedUrl(): ?string
    {
        if (! $this->video_url) {
            return null;
        }

        $matched = preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/))([\w-]{11})~', $this->video_url, $m);

        return $matched ? 'https://www.youtube.com/embed/'.$m[1] : null;
    }

    public function mediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('uploads/'.ltrim($path, '/'));
    }
}

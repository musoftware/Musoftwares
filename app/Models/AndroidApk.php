<?php

namespace App\Models;

use App\Jobs\AnnounceNewApk;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Modules\SoftwareStore\Database\Seeders\PhoneAppsCatalog;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $package_name
 * @property string $version_name
 * @property int $version_code
 * @property string|null $category
 * @property string|null $summary
 * @property string|null $description
 * @property string|null $changelog
 * @property string|null $icon_path
 * @property string $apk_path
 * @property string $apk_filename
 * @property int $apk_size
 * @property string|null $apk_sha256
 * @property int $downloads_count
 * @property bool $is_published
 * @property bool $is_featured
 * @property int $sort_order
 */
class AndroidApk extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'package_name',
        'version_name',
        'version_code',
        'category',
        'summary',
        'description',
        'changelog',
        'icon_path',
        'apk_path',
        'apk_filename',
        'apk_size',
        'apk_sha256',
        'downloads_count',
        'is_published',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'version_code' => 'integer',
        'apk_size' => 'integer',
        'downloads_count' => 'integer',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
        'announced_at' => 'datetime',
    ];

    /** A newly published app is told to everyone with the app, once (AnnounceNewApk). */
    protected static function booted(): void
    {
        static::saved(fn (AndroidApk $apk) => AnnounceNewApk::whenDue($apk));
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('updated_at');
    }

    public function iconUrl(): ?string
    {
        if (! $this->icon_path) {
            return null;
        }

        // icons live in public/uploads (the server has no public storage link); older ones were on the public disk
        $uploads = Storage::disk('public_uploads');

        return $uploads->exists($this->icon_path) ? $uploads->url($this->icon_path) : Storage::disk('public')->url($this->icon_path);
    }

    /**
     * The pictures of the app's /services page (public/images/software/{slug}/1.webp to 3.webp), shown in the
     * phone gallery. Only the files that exist; empty for an APK that is not one of our phone apps.
     *
     * @return list<string>
     */
    public function screenshotUrls(): array
    {
        $slug = PhoneAppsCatalog::slugForPackage($this->package_name);
        if ($slug === null) {
            return [];
        }

        return collect([1, 2, 3])
            ->map(fn (int $n) => "images/software/{$slug}/{$n}.webp")
            ->filter(fn (string $path) => is_file(public_path($path)))
            ->map(fn (string $path) => asset($path))
            ->values()
            ->all();
    }

    /** @return array<string, mixed> */
    public function toMobileArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'package_name' => $this->package_name,
            'version_name' => $this->version_name,
            'version_code' => $this->version_code,
            'category' => $this->category,
            'summary' => $this->summary,
            'description' => $this->description,
            'changelog' => $this->changelog,
            'icon_url' => $this->iconUrl(),
            'screenshots' => $this->screenshotUrls(),
            'apk_filename' => $this->apk_filename,
            'apk_size' => $this->apk_size,
            'apk_sha256' => $this->apk_sha256,
            'downloads_count' => $this->downloads_count,
            'is_featured' => $this->is_featured,
            'download_path' => "apks/{$this->id}/download",
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }

    /** @return array<string, mixed> */
    /**
     * The license program name of one of our offline phone apps, found by its package name
     * (com.musoftwares.<program name in small letters>); null for any other APK.
     */
    public function programName(): ?string
    {
        return collect(PhoneAppsCatalog::SERIAL_NAMES)
            ->first(fn (string $name) => $this->package_name === 'com.musoftwares.'.strtolower($name));
    }

    public function serialSoftware(): ?SerialSoftware
    {
        $program = $this->programName();

        return $program ? SerialSoftware::where('name', $program)->first() : null;
    }

    public function toAdminArray(): array
    {
        return $this->toMobileArray() + [
            'is_published' => $this->is_published,
            'sort_order' => $this->sort_order,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}

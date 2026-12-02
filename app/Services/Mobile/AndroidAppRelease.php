<?php

namespace App\Services\Mobile;

use App\Models\AndroidApk;
use Illuminate\Support\Facades\Storage;

/**
 * The Android release of the Musoftwares app itself, read in one place so the app's update popup
 * (/api/mobile/app-update) and the /download-app page always offer the same version.
 * The latest published APK-gallery entry with the app's package name wins; otherwise the file in
 * public/ (config mobile_app.android_apk) with the version written in config/mobile_app.php.
 */
final class AndroidAppRelease
{
    /**
     * @return array{package_name: string, version_name: string, version_code: int, min_version_code: int, file_path: string,
     *     apk_filename: string, apk_size: int, changelog: string, updated_at: int, gallery: ?AndroidApk}|null
     */
    public function current(): ?array
    {
        return $this->fromGallery() ?? $this->fromPublicFile();
    }

    private function fromGallery(): ?array
    {
        $package = (string) config('mobile_app.android_package', 'com.musoftwares.app');
        $apk = $package === '' ? null : AndroidApk::query()->published()->where('package_name', $package)
            ->orderByDesc('version_code')->orderByDesc('updated_at')->first();
        if (! $apk || ! Storage::disk('public')->exists($apk->apk_path)) {
            return null;
        }

        return $this->release($apk->package_name, $apk->version_name, (int) $apk->version_code, Storage::disk('public')->path($apk->apk_path),
            $apk->apk_filename, (string) ($apk->changelog ?? $apk->summary ?? ''), $apk->updated_at?->getTimestamp(), $apk);
    }

    private function fromPublicFile(): ?array
    {
        $path = public_path((string) config('mobile_app.android_apk'));
        if (! is_file($path)) {
            return null;
        }

        return $this->release((string) config('mobile_app.android_package', 'com.musoftwares.app'), (string) config('mobile_app.android_version_name', '1.0.0'),
            (int) config('mobile_app.android_version_code', 1), $path, basename($path), (string) config('mobile_app.android_changelog', ''), null, null);
    }

    private function release(string $package, string $name, int $code, string $path, string $fileName, string $changelog, ?int $updatedAt, ?AndroidApk $gallery): array
    {
        return [
            'package_name' => $package,
            'version_name' => $name,
            'version_code' => $code,
            'min_version_code' => (int) config('mobile_app.android_min_version_code', 1),
            'file_path' => $path,
            'apk_filename' => $fileName,
            'apk_size' => (int) filesize($path),
            'changelog' => trim($changelog),
            'updated_at' => $updatedAt ?? (int) filemtime($path),
            'gallery' => $gallery,
        ];
    }
}

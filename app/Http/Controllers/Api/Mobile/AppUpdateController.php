<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\AndroidApk;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Self-update endpoint for the Musoftwares Android app itself.
 * Prefers the latest published entry in android_apks matching the app's package name,
 * and falls back to public/uploads/app/musoftwares.apk + config/mobile_app.php.
 */
class AppUpdateController extends Controller
{
    public function show(): JsonResponse
    {
        $galleryRelease = $this->latestGalleryRelease();
        if ($galleryRelease !== null) {
            return response()->json([
                'available' => true,
                'package_name' => $galleryRelease->package_name,
                'version_name' => $galleryRelease->version_name,
                'version_code' => $galleryRelease->version_code,
                'min_version_code' => (int) config('mobile_app.android_min_version_code', 1),
                'apk_filename' => $galleryRelease->apk_filename,
                'apk_size' => $galleryRelease->apk_size,
                'changelog' => $galleryRelease->changelog ?? $galleryRelease->summary,
                'download_path' => 'app-update/download',
                'updated_at' => $galleryRelease->updated_at?->toIso8601String(),
            ]);
        }

        $fallbackPath = public_path((string) config('mobile_app.android_apk'));
        if (! is_file($fallbackPath)) {
            return response()->json(['available' => false]);
        }

        return response()->json([
            'available' => true,
            'package_name' => (string) config('mobile_app.android_package', 'com.musoftwares.app'),
            'version_name' => (string) config('mobile_app.android_version_name', '1.0.0'),
            'version_code' => (int) config('mobile_app.android_version_code', 1),
            'min_version_code' => (int) config('mobile_app.android_min_version_code', 1),
            'apk_filename' => basename($fallbackPath),
            'apk_size' => (int) filesize($fallbackPath),
            'changelog' => (string) config('mobile_app.android_changelog', ''),
            'download_path' => 'app-update/download',
            'updated_at' => date(DATE_ATOM, (int) filemtime($fallbackPath)),
        ]);
    }

    public function download(): BinaryFileResponse
    {
        $galleryRelease = $this->latestGalleryRelease();
        if ($galleryRelease !== null) {
            $galleryRelease->increment('downloads_count');

            return response()->download(
                Storage::disk('public')->path($galleryRelease->apk_path),
                $galleryRelease->apk_filename,
                [
                    'Content-Type' => 'application/vnd.android.package-archive',
                    'Cache-Control' => 'no-store',
                ]
            );
        }

        $fallbackPath = public_path((string) config('mobile_app.android_apk'));
        if (! is_file($fallbackPath)) {
            abort(404, __('apk_gallery.file_missing'));
        }

        return response()->download($fallbackPath, basename($fallbackPath), [
            'Content-Type' => 'application/vnd.android.package-archive',
            'Cache-Control' => 'no-store',
        ]);
    }

    private function latestGalleryRelease(): ?AndroidApk
    {
        $package = (string) config('mobile_app.android_package', 'com.musoftwares.app');
        if ($package === '') {
            return null;
        }

        $apk = AndroidApk::query()
            ->published()
            ->where('package_name', $package)
            ->orderByDesc('version_code')
            ->orderByDesc('updated_at')
            ->first();

        if (! $apk || ! Storage::disk('public')->exists($apk->apk_path)) {
            return null;
        }

        return $apk;
    }
}

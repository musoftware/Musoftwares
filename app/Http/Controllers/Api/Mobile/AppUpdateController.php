<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Services\Mobile\AndroidAppRelease;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Self-update endpoint for the Musoftwares Android app itself. The app asks at start and shows an
 * update sheet when version_code is higher than its own (forced below min_version_code).
 */
class AppUpdateController extends Controller
{
    public function show(AndroidAppRelease $releases): JsonResponse
    {
        $release = $releases->current();
        if ($release === null) {
            return response()->json(['available' => false]);
        }

        return response()->json([
            'available' => true,
            ...collect($release)->only(['package_name', 'version_name', 'version_code', 'min_version_code', 'apk_filename', 'apk_size', 'changelog'])->all(),
            'download_path' => 'app-update/download',
            'updated_at' => date(DATE_ATOM, $release['updated_at']),
        ]);
    }

    public function download(AndroidAppRelease $releases): BinaryFileResponse
    {
        $release = $releases->current();
        abort_if($release === null, 404, __('apk_gallery.file_missing'));
        $release['gallery']?->increment('downloads_count');

        return response()->download($release['file_path'], $release['apk_filename'], [
            'Content-Type' => 'application/vnd.android.package-archive',
            'Cache-Control' => 'no-store',
        ]);
    }
}

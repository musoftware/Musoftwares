<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Services\Mobile\AndroidAppRelease;
use App\Support\ApkDownload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

    public function download(Request $request, AndroidAppRelease $releases): BinaryFileResponse
    {
        $release = $releases->current();
        abort_if($release === null, 404, __('apk_gallery.file_missing'));
        if (ApkDownload::isFirstPart($request)) {
            $release['gallery']?->increment('downloads_count');
        }

        return ApkDownload::send($release['file_path'], $release['apk_filename']);
    }
}

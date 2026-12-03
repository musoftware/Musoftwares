<?php

namespace App\Support;

use App\Models\AndroidApk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Sends an APK file to the phone. A 40-50 MB file on a phone network takes minutes, so there is no time limit,
 * and the response answers Range requests: a download that was cut (the app closed, the network dropped)
 * continues from where it stopped instead of starting again.
 */
final class ApkDownload
{
    public static function send(string $path, string $fileName): BinaryFileResponse
    {
        @set_time_limit(0);

        $response = new BinaryFileResponse($path, 200, [
            'Content-Type' => 'application/vnd.android.package-archive',
            'Cache-Control' => 'no-store',
        ], true, 'attachment');
        $response->setContentDisposition('attachment', $fileName);

        return $response;
    }

    /** Sends one APK gallery app, counting a download only when it starts, never for the rest of a cut one. */
    public static function galleryApp(Request $request, AndroidApk $apk): BinaryFileResponse
    {
        abort_unless(Storage::disk('public')->exists($apk->apk_path), 404, __('apk_gallery.file_missing'));

        if (self::isFirstPart($request)) {
            $apk->increment('downloads_count');
        }

        return self::send(Storage::disk('public')->path($apk->apk_path), $apk->apk_filename);
    }

    /** True for a new download, false when the phone only asks for the rest of a cut one (so it is counted once). */
    public static function isFirstPart(Request $request): bool
    {
        $range = (string) $request->header('Range', '');

        return $range === '' || str_starts_with($range, 'bytes=0-');
    }
}

<?php

namespace App\Support;

use Illuminate\Http\Request;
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

    /** True for a new download, false when the phone only asks for the rest of a cut one (so it is counted once). */
    public static function isFirstPart(Request $request): bool
    {
        $range = (string) $request->header('Range', '');

        return $range === '' || str_starts_with($range, 'bytes=0-');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AndroidApk;
use App\Support\ApkDownload;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** The free phone apps download straight from their /services page, without the Musoftwares app or an account. */
class FreeApkController extends Controller
{
    public function __invoke(Request $request, AndroidApk $androidApk): BinaryFileResponse
    {
        abort_unless($androidApk->is_published, 404);

        return ApkDownload::galleryApp($request, $androidApk);
    }
}

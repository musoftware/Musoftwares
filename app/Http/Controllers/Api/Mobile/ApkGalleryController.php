<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\AndroidApk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ApkGalleryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $baseQuery = AndroidApk::query()->published();

        $categories = (clone $baseQuery)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->values();

        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('package_name', 'like', "%{$search}%");
            });
        }

        if ($category !== '') {
            $baseQuery->where('category', $category);
        }

        $apks = $baseQuery->ordered()->get()->map(fn (AndroidApk $apk) => $apk->toMobileArray())->values();

        return response()->json([
            'apks' => $apks,
            'categories' => $categories,
        ]);
    }

    public function show(Request $request, AndroidApk $androidApk): JsonResponse
    {
        if (! $androidApk->is_published && ! $request->user()?->hasRole('admin')) {
            abort(404);
        }

        return response()->json([
            'apk' => $androidApk->toMobileArray(),
        ]);
    }

    public function download(Request $request, AndroidApk $androidApk): BinaryFileResponse
    {
        if (! $androidApk->is_published && ! $request->user()?->hasRole('admin')) {
            abort(404);
        }

        if (! Storage::disk('public')->exists($androidApk->apk_path)) {
            abort(404, __('apk_gallery.file_missing'));
        }

        $androidApk->increment('downloads_count');

        $fullPath = Storage::disk('public')->path($androidApk->apk_path);

        return response()->download($fullPath, $androidApk->apk_filename, [
            'Content-Type' => 'application/vnd.android.package-archive',
            'Cache-Control' => 'no-store',
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveAndroidApkRequest;
use App\Models\AndroidApk;
use App\Models\SerialDevice;
use App\Models\SerialSoftware;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Modules\SoftwareStore\Database\Seeders\PhoneAppsCatalog;

class AdminAndroidApkController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('q', ''));
        $query = AndroidApk::query()->ordered();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('package_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $phones = $this->phonesByProgram();
        $programs = SerialSoftware::whereIn('name', PhoneAppsCatalog::SERIAL_NAMES)->get()->keyBy('name');
        $apks = $query->paginate(20)->withQueryString()->through(fn (AndroidApk $apk) => $apk->toAdminArray() + [
            'phones_count' => $apk->programName() !== null ? ($phones[$apk->programName()] ?? 0) : null,
            'access' => ($program = $programs->get((string) $apk->programName())) ? AdminApkAccessController::settingsOf($program) : null,
        ]);

        return Inertia::render('Admin/ApkGallery/Index', [
            'apks' => $apks,
            'filters' => ['q' => $search],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/ApkGallery/Form', [
            'apk' => null,
        ]);
    }

    public function store(SaveAndroidApkRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $data = $this->extractMetadata($request, $validated);
        $data['slug'] = $this->uniqueSlug($validated['name']);

        if ($request->hasFile('icon')) {
            $data['icon_path'] = $request->file('icon')->store('apk-gallery/icons', 'public_uploads');
        }

        $data += $this->storeApkFile($request->file('apk_file'), $data['slug'], $validated['version_name']);

        AndroidApk::create($data);

        return redirect()->route('admin.apk-gallery.index')
            ->with('success', __('apk_gallery.created'));
    }

    public function edit(AndroidApk $apkGallery): Response
    {
        return Inertia::render('Admin/ApkGallery/Form', [
            'apk' => $apkGallery->toAdminArray(),
        ]);
    }

    public function update(SaveAndroidApkRequest $request, AndroidApk $apkGallery): RedirectResponse
    {
        $validated = $request->validated();
        $data = $this->extractMetadata($request, $validated);

        if ($request->hasFile('icon')) {
            if ($apkGallery->icon_path) {
                Storage::disk('public_uploads')->delete($apkGallery->icon_path);
                Storage::disk('public')->delete($apkGallery->icon_path);
            }
            $data['icon_path'] = $request->file('icon')->store('apk-gallery/icons', 'public_uploads');
        }

        if ($request->hasFile('apk_file')) {
            if ($apkGallery->apk_path) {
                Storage::disk('public')->delete($apkGallery->apk_path);
            }
            $data += $this->storeApkFile($request->file('apk_file'), $apkGallery->slug, $validated['version_name']);
        }

        $apkGallery->update($data);

        return redirect()->route('admin.apk-gallery.index')
            ->with('success', __('apk_gallery.updated'));
    }

    public function destroy(AndroidApk $apkGallery): RedirectResponse
    {
        $apkGallery->delete();

        return redirect()->route('admin.apk-gallery.index')
            ->with('success', __('apk_gallery.deleted'));
    }

    /** @return array<string, int> phones that ever opened each of our phone apps, by program name */
    private function phonesByProgram(): array
    {
        return SerialDevice::query()
            ->join('serial_softwares', 'serial_softwares.id', '=', 'serial_devices.serial_software_id')
            ->whereIn('serial_softwares.name', PhoneAppsCatalog::SERIAL_NAMES)
            ->groupBy('serial_softwares.name')
            ->selectRaw('serial_softwares.name as program, count(*) as phones')
            ->pluck('phones', 'program')
            ->map(fn ($count) => (int) $count)
            ->all();
    }

    /** @return array<string, mixed> */
    private function extractMetadata(SaveAndroidApkRequest $request, array $validated): array
    {
        return [
            'name' => trim($validated['name']),
            'package_name' => filled($validated['package_name'] ?? null) ? trim($validated['package_name']) : null,
            'version_name' => trim($validated['version_name']),
            'version_code' => (int) $validated['version_code'],
            'category' => filled($validated['category'] ?? null) ? trim($validated['category']) : null,
            'summary' => filled($validated['summary'] ?? null) ? trim($validated['summary']) : null,
            'description' => filled($validated['description'] ?? null) ? trim($validated['description']) : null,
            'changelog' => filled($validated['changelog'] ?? null) ? trim($validated['changelog']) : null,
            'is_published' => $request->boolean('is_published', true),
            'is_featured' => $request->boolean('is_featured', false),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }

    /** @return array<string, mixed> */
    private function storeApkFile(UploadedFile $file, string $slug, string $versionName): array
    {
        $safeVersion = preg_replace('/[^A-Za-z0-9._-]+/', '-', $versionName) ?: '1';
        $filename = "{$slug}-v{$safeVersion}.apk";
        $storedPath = $file->storeAs('apk-gallery/files', Str::uuid()->toString().'.apk', 'public');
        $fullPath = Storage::disk('public')->path($storedPath);

        return [
            'apk_path' => $storedPath,
            'apk_filename' => $filename,
            'apk_size' => (int) ($file->getSize() ?: filesize($fullPath)),
            'apk_sha256' => hash_file('sha256', $fullPath) ?: null,
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'app';
        $slug = $base;
        $counter = 2;

        while (AndroidApk::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AndroidApk;
use App\Models\SerialDevice;
use App\Models\SerialSoftware;
use App\Models\SerialSoftwareLicense;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/** Who uses one phone app from the APK gallery: each phone, the account on it, when it was last opened; and the switch to stop it. */
class AdminApkUsersController extends Controller
{
    private const RECENT_DAYS = 7;

    public function index(Request $request, AndroidApk $apkGallery): Response
    {
        $software = $apkGallery->serialSoftware();
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status' => in_array($request->query('status'), [SerialDevice::STATUS_ACTIVE, SerialDevice::STATUS_BLOCKED], true) ? $request->query('status') : '',
        ];

        return Inertia::render('Admin/ApkGallery/Users', [
            'apk' => ['id' => $apkGallery->id, 'name' => $apkGallery->name, 'icon_url' => $apkGallery->iconUrl()],
            'linked' => $software !== null,
            'stats' => $software ? $this->stats($software) : null,
            'access' => $software ? AdminApkAccessController::settingsOf($software) : null,
            'devices' => $software ? $this->devices($software, $filters) : null,
            'filters' => $filters,
        ]);
    }

    public function updateStatus(Request $request, AndroidApk $apkGallery, SerialDevice $serialDevice): RedirectResponse
    {
        abort_unless($serialDevice->serial_software_id === $apkGallery->serialSoftware()?->id, 404);
        $input = $request->validate(['status' => ['required', Rule::in([SerialDevice::STATUS_ACTIVE, SerialDevice::STATUS_BLOCKED])]]);
        $serialDevice->update(['status' => $input['status']]);

        return back()->with('success', __($input['status'] === SerialDevice::STATUS_BLOCKED ? 'apk_gallery.users_blocked' : 'apk_gallery.users_unblocked'));
    }

    /** @return array{phones: int, accounts: int, recent: int, blocked: int} */
    private function stats(SerialSoftware $software): array
    {
        $phones = SerialDevice::where('serial_software_id', $software->id);

        return [
            'phones' => (clone $phones)->count(),
            'accounts' => (clone $phones)->whereNotNull('user_id')->distinct()->count('user_id'),
            'recent' => (clone $phones)->where('last_check_date', '>=', now()->subDays(self::RECENT_DAYS))->count(),
            'blocked' => (clone $phones)->where('status', SerialDevice::STATUS_BLOCKED)->count(),
        ];
    }

    /** @param array{q: string, status: string} $filters */
    private function devices(SerialSoftware $software, array $filters)
    {
        $page = SerialDevice::with('user:id,name,email')
            ->where('serial_software_id', $software->id)
            ->when($filters['status'] !== '', fn (Builder $q) => $q->where('status', $filters['status']))
            ->when($filters['q'] !== '', fn (Builder $q) => $this->search($q, $filters['q']))
            ->orderByDesc('last_check_date')
            ->paginate(25)
            ->withQueryString();
        $licenses = SerialSoftwareLicense::where('serial_software_id', $software->id)
            ->whereIn('user_id', $page->getCollection()->pluck('user_id')->filter()->unique())
            ->get()->keyBy('user_id');

        return $page->through(fn (SerialDevice $device) => [
            'id' => $device->id,
            'user' => $device->user ? ['id' => $device->user->id, 'name' => $device->user->name, 'email' => $device->user->email] : null,
            'phone' => $device->machine_name,
            'os' => $device->os_version,
            'device_id' => $device->device_id,
            'blocked' => $device->status === SerialDevice::STATUS_BLOCKED,
            'first_seen' => $device->created_at?->toIso8601String(),
            'last_seen' => $device->last_check_date?->toIso8601String(),
            'subscription' => $this->subscriptionOf($licenses->get($device->user_id)),
        ]);
    }

    /** The account's subscription to this app, as the page shows it: null when it never had one. */
    private function subscriptionOf(?SerialSoftwareLicense $license): ?array
    {
        if ($license === null) {
            return null;
        }

        return [
            'active' => $license->isActive(),
            'until' => $license->expires_at?->toDateString(),
            'phones' => max(1, (int) $license->max_devices),
        ];
    }

    private function search(Builder $query, string $words): void
    {
        $query->where(fn (Builder $q) => $q
            ->where('machine_name', 'like', "%{$words}%")
            ->orWhere('device_id', 'like', "%{$words}%")
            ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$words}%")->orWhere('email', 'like', "%{$words}%")));
    }
}

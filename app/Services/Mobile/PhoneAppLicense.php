<?php

namespace App\Services\Mobile;

use App\Models\SerialDevice;
use App\Models\SerialSoftware;
use App\Models\SerialSoftwareLicense;
use App\Models\SerialUserDevice;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Modules\SoftwareStore\Database\Seeders\PhoneAppsCatalog;
use Modules\SoftwareStore\Models\SoftwareProduct;

/**
 * The license of one offline phone app for a signed-in website account. The license belongs to the
 * account (bought on /services while signed in, or given by the admin), and covers max_devices phones
 * (1 when empty). A phone past the limit is refused, unless the owner asks to move the license to it.
 * A free trial claimed on the phone (the serial system's claim-trial) also counts while it lasts.
 * An app whose license record asks for no payment (the owner's choice: the apps are free in the APK gallery,
 * and /services sells their source code) works for every signed-in account, on any number of phones.
 */
final class PhoneAppLicense
{
    /** @param array{machine_name?: ?string, os_version?: ?string} $facts */
    public function check(User $user, string $program, string $deviceId, array $facts = [], bool $takeOver = false): array
    {
        $software = $this->software($program);
        $device = $this->device($user, $software, $deviceId, $facts);
        if ($device->status === SerialDevice::STATUS_BLOCKED) {
            return $this->blocked($user, $software, $device);
        }
        if ($software->isFreeNow()) {
            return $this->free($user, $software, $device);
        }
        $license = SerialSoftwareLicense::where('user_id', $user->id)->where('serial_software_id', $software->id)->active()->first();

        return DB::transaction(function () use ($user, $software, $license, $device, $takeOver) {
            $reason = $license ? $this->claimSeat($user, $software, $license, $device, $takeOver) : null;
            $active = ($license && $reason === null) || $this->trialRunning($device);
            $device->update(['status' => $active ? SerialDevice::STATUS_ACTIVE : SerialDevice::STATUS_INACTIVE, 'last_check_date' => now()]);

            return $this->answer($user, $software, $device, $active, $active && $license ? $license->expires_at : $this->trialEnd($device), $reason);
        });
    }

    /** The admin stopped the app on this phone: it stays off until the admin turns it back on. */
    private function blocked(User $user, SerialSoftware $software, SerialDevice $device): array
    {
        $device->update(['last_check_date' => now()]);

        return $this->answer($user, $software, $device, false, null, 'blocked');
    }

    /** Free for everyone; inside a free period the phone is told when it ends, so it stops on time even offline. */
    private function free(User $user, SerialSoftware $software, SerialDevice $device): array
    {
        $device->update(['status' => SerialDevice::STATUS_ACTIVE, 'last_check_date' => now()]);

        return $this->answer($user, $software, $device, true, $software->requires_payment ? $this->freeEnd($user, $software) : null, null);
    }

    /** When the free period ends for this account: its own subscription counts when it lasts longer (null: never ends). */
    private function freeEnd(User $user, SerialSoftware $software): ?CarbonInterface
    {
        $license = SerialSoftwareLicense::where('user_id', $user->id)->where('serial_software_id', $software->id)->active()->first();
        if ($license && ($license->expires_at === null || $license->expires_at->greaterThan($software->free_until))) {
            return $license->expires_at;
        }

        return $software->free_until;
    }

    /** Only our offline phone apps; any other program name is refused. */
    private function software(string $program): SerialSoftware
    {
        abort_unless(in_array($program, PhoneAppsCatalog::licensePrograms(), true), 404);

        return SerialSoftware::where('name', $program)->firstOrFail();
    }

    /** The phone's record for this app, with the account that uses it now. */
    private function device(User $user, SerialSoftware $software, string $deviceId, array $facts): SerialDevice
    {
        $device = SerialDevice::withTrashed()->firstOrNew(['serial_software_id' => $software->id, 'device_id' => $deviceId]);
        $device->fill(array_filter(['machine_name' => $facts['machine_name'] ?? null, 'os_version' => $facts['os_version'] ?? null]));
        $device->user_id = $user->id;
        $device->status ??= SerialDevice::STATUS_INACTIVE;
        $device->save();
        if ($device->trashed()) {
            $device->restore();
        }

        return $device;
    }

    /**
     * Links this phone to the account. Returns null when the phone may use the license, or 'device_limit'
     * when other phones already fill it (they are switched off first when the owner moves it here).
     */
    private function claimSeat(User $user, SerialSoftware $software, SerialSoftwareLicense $license, SerialDevice $device, bool $takeOver): ?string
    {
        $others = SerialUserDevice::where('user_id', $user->id)->where('device_id', '!=', $device->device_id)
            ->where('status', SerialUserDevice::STATUS_ACTIVE)
            ->whereIn('device_id', SerialDevice::where('serial_software_id', $software->id)->select('device_id'));
        if ($others->count() >= max(1, (int) $license->max_devices)) {
            if (! $takeOver) {
                return 'device_limit';
            }
            SerialDevice::where('serial_software_id', $software->id)->whereIn('device_id', (clone $others)->select('device_id'))->update(['status' => SerialDevice::STATUS_INACTIVE]);
            $others->update(['status' => SerialUserDevice::STATUS_INACTIVE]);
        }
        $link = SerialUserDevice::withTrashed()->firstOrNew(['device_id' => $device->device_id]);
        $link->fill(['user_id' => $user->id, 'status' => SerialUserDevice::STATUS_ACTIVE, 'expires_at' => $license->expires_at])->save();
        if ($link->trashed()) {
            $link->restore();
        }

        return null;
    }

    private function trialRunning(SerialDevice $device): bool
    {
        $end = $this->trialEnd($device);

        return $end !== null && $end->isFuture();
    }

    private function trialEnd(SerialDevice $device): ?CarbonInterface
    {
        $link = SerialUserDevice::where('device_id', $device->device_id)->whereNotNull('trial_claimed_at')->first();

        return $device->trial_claimed_at && $link ? $link->expires_at : null;
    }

    /** The phone apps are not sold on a page, so the buy button asks the owner on WhatsApp, with what he needs to switch it on. */
    private function askOnWhatsapp(User $user, SerialSoftware $software, SerialDevice $device): string
    {
        $number = preg_replace('/\D+/', '', (string) ($software->whatsapp_number ?: config('mobile_app.support_whatsapp')));
        $text = "عايز أشترك في {$software->name}. حسابي: {$user->email}. كود الموبايل: {$device->device_id}";

        return 'https://wa.me/'.$number.'?text='.rawurlencode($text);
    }

    /** The sales page when there is one, else online payment when the record has a price and a period, else WhatsApp. */
    private function purchaseUrl(User $user, SerialSoftware $software, SerialDevice $device, ?SoftwareProduct $product): string
    {
        if ($product) {
            return $product->purchaseUrl($device->device_id);
        }
        $online = app(PhoneAppSubscriptions::class);

        return $online->sellsOnline($software) ? $online->payLink($user, $software) : $this->askOnWhatsapp($user, $software, $device);
    }

    private function answer(User $user, SerialSoftware $software, SerialDevice $device, bool $active, ?CarbonInterface $until, ?string $reason): array
    {
        $product = SoftwareProduct::where('serial_software_id', $software->id)->where('is_active', true)->first();
        $offer = ! $active && $reason !== 'blocked';

        return [
            'status' => $active ? 'active' : 'inactive',
            'reason' => $reason,
            'expires_at' => $until?->toIso8601String(),
            'is_expired' => false,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'price' => $software->price !== null ? (float) $software->price : null,
            'currency' => $software->currency ?? 'EGP',
            'whatsapp_number' => $software->whatsapp_number,
            'purchase_url' => $offer ? $this->purchaseUrl($user, $software, $device, $product) : null,
            'trial_days' => (int) ($software->trial_days ?? 0),
            'can_claim_trial' => $offer && (bool) $software->trial_enabled && $device->trial_claimed_at === null,
        ];
    }
}

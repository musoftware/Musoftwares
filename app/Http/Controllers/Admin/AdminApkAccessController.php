<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AndroidApk;
use App\Models\SerialSoftware;
use App\Models\SerialSoftwareLicense;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/**
 * How one phone app of the APK gallery may be used: free, free until a date and then by subscription, or by subscription;
 * and each account's subscription, given or stopped by the admin.
 */
class AdminApkAccessController extends Controller
{
    public const MODE_FREE = 'free';

    public const MODE_FREE_UNTIL = 'free_until';

    public const MODE_PAID = 'paid';

    /** The access settings as the admin page shows them. */
    public static function settingsOf(SerialSoftware $software): array
    {
        return [
            'mode' => self::modeOf($software),
            'free_until' => $software->free_until?->toDateString(),
            'price' => $software->price !== null ? (float) $software->price : null,
            // the phone apps are priced in Egyptian pounds; a free app never had its currency chosen
            'currency' => $software->requires_payment && $software->currency ? $software->currency : 'EGP',
            'billing_cycle' => in_array($software->billing_cycle, self::cycles(), true) ? $software->billing_cycle : SerialSoftware::CYCLE_MONTHLY,
            'trial_days' => $software->trial_enabled ? (int) $software->trial_days : 0,
        ];
    }

    public static function modeOf(SerialSoftware $software): string
    {
        if (! $software->requires_payment) {
            return self::MODE_FREE;
        }

        return $software->free_until?->isFuture() ? self::MODE_FREE_UNTIL : self::MODE_PAID;
    }

    /** @return string[] */
    private static function cycles(): array
    {
        return [SerialSoftware::CYCLE_MONTHLY, SerialSoftware::CYCLE_ANNUAL, SerialSoftware::CYCLE_LIFETIME];
    }

    public function update(Request $request, AndroidApk $apkGallery): RedirectResponse
    {
        $software = $this->softwareOf($apkGallery);
        $input = $request->validate([
            'mode' => ['required', Rule::in([self::MODE_FREE, self::MODE_FREE_UNTIL, self::MODE_PAID])],
            'free_until' => ['nullable', 'required_if:mode,'.self::MODE_FREE_UNTIL, 'date', 'after:today'],
            'price' => ['nullable', 'required_unless:mode,'.self::MODE_FREE, 'numeric', 'min:0', 'max:1000000'],
            'currency' => ['nullable', 'string', 'max:10'],
            'billing_cycle' => ['required', Rule::in(self::cycles())],
            'trial_days' => ['required', 'integer', 'min:0', 'max:90'],
        ]);
        $software->update($this->settingsFrom($input, $software));

        return back()->with('success', __('apk_gallery.access_saved'));
    }

    /** @param array<string, mixed> $input */
    private function settingsFrom(array $input, SerialSoftware $software): array
    {
        $paid = $input['mode'] !== self::MODE_FREE;

        return [
            'requires_payment' => $paid,
            'free_until' => $input['mode'] === self::MODE_FREE_UNTIL ? Carbon::parse($input['free_until'])->endOfDay() : null,
            'pricing_type' => $paid ? SerialSoftware::PRICING_SINGLE : SerialSoftware::PRICING_FREE,
            'price' => $paid ? $input['price'] : $software->price,
            'currency' => ($input['currency'] ?? null) ?: 'EGP',
            'billing_cycle' => $input['billing_cycle'],
            'billing_days' => null,
            'trial_enabled' => (int) $input['trial_days'] > 0,
            'trial_days' => (int) $input['trial_days'],
            'show_price' => $paid,
        ];
    }

    /** Gives the account a subscription until a date (none: it never ends), for a number of phones. */
    public function grant(Request $request, AndroidApk $apkGallery, User $user): RedirectResponse
    {
        $software = $this->softwareOf($apkGallery);
        $input = $request->validate([
            'until' => ['nullable', 'date', 'after:today'],
            'phones' => ['required', 'integer', 'min:1', 'max:20'],
        ]);
        SerialSoftwareLicense::updateOrCreate(
            ['user_id' => $user->id, 'serial_software_id' => $software->id],
            ['status' => SerialSoftwareLicense::STATUS_ACTIVE, 'expires_at' => $input['until'] ? Carbon::parse($input['until'])->endOfDay() : null, 'max_devices' => $input['phones']],
        );

        return back()->with('success', __('apk_gallery.subscription_given', ['name' => $user->name]));
    }

    public function stop(AndroidApk $apkGallery, User $user): RedirectResponse
    {
        $software = $this->softwareOf($apkGallery);
        SerialSoftwareLicense::where('user_id', $user->id)->where('serial_software_id', $software->id)
            ->update(['status' => SerialSoftwareLicense::STATUS_INACTIVE]);

        return back()->with('success', __('apk_gallery.subscription_stopped', ['name' => $user->name]));
    }

    private function softwareOf(AndroidApk $apk): SerialSoftware
    {
        $software = $apk->serialSoftware();
        abort_if($software === null, 404);

        return $software;
    }
}

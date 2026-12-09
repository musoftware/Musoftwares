<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SerialDevice;
use App\Models\SerialSoftware;
use App\Models\SerialSoftwareLicense;
use App\Models\SerialUserDevice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

/**
 * General Signed Serial Device Check-In API (v2) — for any desktop/service software.
 *
 * Leaves legacy `/api/serial/device` completely untouched while adding:
 * - HMAC-SHA256 request verification (X-Serial-Timestamp + X-Serial-Signature) with replay protection.
 * - HMAC-SHA256 response signing (X-Serial-Response-Timestamp + X-Serial-Response-Signature)
 *   to block local Hosts/Proxy spoofing.
 * - Automatic stripping of sensitive custom_keys (*_key, *_secret, *_token, *_password)
 *   whenever the device is not strictly active.
 * - Signed `server_time_utc` for clock-tampering protection.
 */
class SignedSerialDeviceController extends Controller
{
    private const MAX_CLOCK_SKEW_SECONDS = 300;

    private const SENSITIVE_KEY_SUFFIXES = ['_key', '_secret', '_token', '_password'];

    public function checkIn(Request $request): JsonResponse
    {
        $programName = (string) $request->input('program_name', '');
        $existingSoftware = $programName !== ''
            ? SerialSoftware::where('name', $programName)->first()
            : null;

        // Only the secret set on the software's settings page: there is no global fallback,
        // so a program without its own secret cannot check in, and no secret is shared between programs.
        $secret = trim((string) ($existingSoftware?->api_secret ?? ''));
        if ($secret === '') {
            return response()->json(['error' => 'Signed serial secret is not configured for this software.'], 503);
        }

        if (! $this->hasValidRequestSignature($request, $secret)) {
            return response()->json(['error' => 'Invalid or expired request signature.'], 401);
        }

        $validated = $request->validate([
            'program_name' => ['required', 'string', 'max:255'],
            'device_id' => ['required', 'string', 'max:255'],
            'user_name' => ['nullable', 'string', 'max:255'],
            'user_domain' => ['nullable', 'string', 'max:255'],
            'machine_name' => ['nullable', 'string', 'max:255'],
            'os_version' => ['nullable', 'string', 'max:255'],
            'framework_version' => ['nullable', 'string', 'max:255'],
            'current_directory' => ['nullable', 'string'],
            'current_culture' => ['nullable', 'string', 'max:100'],
            'current_ui_culture' => ['nullable', 'string', 'max:100'],
        ]);

        $software = SerialSoftware::firstOrCreate(
            ['name' => $validated['program_name']],
            [
                'default_status' => SerialSoftware::DEFAULT_STATUS_INACTIVE,
                'requires_payment' => true,
                'is_active' => true,
            ]
        );

        if (! ($software->is_active ?? true)) {
            return $this->signedJson([
                'status' => SerialDevice::STATUS_INACTIVE,
                'is_active' => false,
                'software_disabled' => true,
                'is_expired' => false,
                'expires_at' => null,
                'custom_keys' => [],
                'server_time_utc' => now()->toIso8601String(),
                'message' => 'Software disabled by administrator.',
            ], $secret);
        }

        $device = $this->syncDeviceRecord($software, $validated, $request);
        $userDevice = $this->syncUserDeviceRecord($software, $validated);

        [$status, $isExpired] = $this->evaluateStatus($software, $device, $userDevice);
        $customKeys = $device->getResolvedCustomKeys();
        $forceLogout = $this->isTruthy($customKeys['force_logout'] ?? null);

        $isStrictlyActive = $status === SerialDevice::STATUS_ACTIVE && ! $isExpired && ! $forceLogout;
        if (! $isStrictlyActive) {
            $customKeys = $this->stripSensitiveKeys($customKeys);
        }

        return $this->signedJson([
            'status' => $status,
            'is_active' => true,
            'software_disabled' => false,
            'is_expired' => $isExpired,
            'expires_at' => $userDevice->expires_at?->toIso8601String(),
            'custom_keys' => $customKeys,
            'server_time_utc' => now()->toIso8601String(),
            'message' => $isStrictlyActive ? 'Active' : 'Inactive or expired',
        ], $secret);
    }

    private function hasValidRequestSignature(Request $request, string $secret): bool
    {
        $timestamp = (string) $request->header('X-Serial-Timestamp', '');
        $signature = strtolower((string) $request->header('X-Serial-Signature', ''));

        if ($timestamp === '' || $signature === '' || ! ctype_digit($timestamp)) {
            return false;
        }

        $skew = abs(now()->timestamp - (int) $timestamp);
        if ($skew > self::MAX_CLOCK_SKEW_SECONDS) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret);

        return hash_equals($expected, $signature);
    }

    private function signedJson(array $payload, string $secret): JsonResponse
    {
        $body = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $timestamp = (string) now()->timestamp;
        $signature = hash_hmac('sha256', $timestamp.'.'.$body, $secret);

        return new JsonResponse(
            data: $body,
            status: 200,
            headers: [
                'Content-Type' => 'application/json',
                'X-Serial-Response-Timestamp' => $timestamp,
                'X-Serial-Response-Signature' => $signature,
            ],
            json: true
        );
    }

    /**
     * @param  array<string, string>  $keys
     * @return array<string, string>
     */
    private function stripSensitiveKeys(array $keys): array
    {
        $filtered = [];
        foreach ($keys as $name => $value) {
            if ($this->isSensitiveKey($name)) {
                continue;
            }
            $filtered[$name] = $value;
        }

        return $filtered;
    }

    private function isSensitiveKey(string $name): bool
    {
        $lower = strtolower($name);
        foreach (self::SENSITIVE_KEY_SUFFIXES as $suffix) {
            if (str_ends_with($lower, $suffix)) {
                return true;
            }
        }

        return false;
    }

    private function syncDeviceRecord(SerialSoftware $software, array $validated, Request $request): SerialDevice
    {
        $initialStatus = $software->requires_payment
            ? SerialDevice::STATUS_INACTIVE
            : $software->default_status;

        $device = SerialDevice::firstOrCreate(
            ['serial_software_id' => $software->id, 'device_id' => $validated['device_id']],
            ['status' => $initialStatus, 'last_check_date' => now()]
        );

        $updates = ['last_check_date' => now()];
        foreach (['user_name', 'user_domain', 'machine_name', 'os_version', 'framework_version', 'current_directory', 'current_culture', 'current_ui_culture'] as $field) {
            if (isset($validated[$field]) && $validated[$field] !== null) {
                $updates[$field] = $validated[$field];
            }
        }
        foreach (['is_64bit_os', 'is_64bit_process'] as $boolField) {
            if ($request->has($boolField)) {
                $updates[$boolField] = $request->boolean($boolField);
            }
        }

        $device->fill($updates);
        if ($device->isDirty()) {
            $device->save();
        }

        return $device;
    }

    private function syncUserDeviceRecord(SerialSoftware $software, array $validated): SerialUserDevice
    {
        $userDevice = SerialUserDevice::withTrashed()->where('device_id', $validated['device_id'])->first();
        if (! $userDevice) {
            return SerialUserDevice::create([
                'device_id' => $validated['device_id'],
                'user_id' => null,
                'status' => $software->requires_payment ? SerialUserDevice::STATUS_INACTIVE : SerialUserDevice::STATUS_ACTIVE,
                'notes' => 'Auto-registered (Signed v2): '.($validated['machine_name'] ?? $validated['user_name'] ?? 'Device'),
            ]);
        }

        if ($userDevice->trashed()) {
            $userDevice->restore();
        }

        return $userDevice;
    }

    /**
     * @return array{0: string, 1: bool}
     */
    private function evaluateStatus(SerialSoftware $software, SerialDevice $device, SerialUserDevice $userDevice): array
    {
        $status = $device->status;
        $isExpired = false;

        if ($software->requires_payment) {
            $hasActiveLicense = false;
            if ($userDevice->user_id && Schema::hasTable('serial_software_licenses')) {
                $license = SerialSoftwareLicense::where('user_id', $userDevice->user_id)
                    ->where('serial_software_id', $software->id)
                    ->active()
                    ->first();
                if ($license) {
                    $hasActiveLicense = true;
                    if ($license->expires_at && $userDevice->expires_at != $license->expires_at) {
                        $userDevice->update(['expires_at' => $license->expires_at]);
                    }
                    if ($device->status !== SerialDevice::STATUS_ACTIVE) {
                        $device->update(['status' => SerialDevice::STATUS_ACTIVE]);
                        $status = SerialDevice::STATUS_ACTIVE;
                    }
                }
            }

            if ($device->status !== SerialDevice::STATUS_ACTIVE && ! $hasActiveLicense) {
                $status = SerialDevice::STATUS_INACTIVE;
            } else {
                $status = SerialDevice::STATUS_ACTIVE;
            }
        }

        if ($userDevice->expires_at && now()->greaterThan($userDevice->expires_at)) {
            $isExpired = true;
            $status = SerialDevice::STATUS_INACTIVE;
            if ($device->status === SerialDevice::STATUS_ACTIVE) {
                $device->update(['status' => SerialDevice::STATUS_INACTIVE]);
            }
        }

        return [$status, $isExpired];
    }

    private function isTruthy(?string $value): bool
    {
        return $value !== null && (strtolower(trim($value)) === 'true' || trim($value) === '1');
    }
}

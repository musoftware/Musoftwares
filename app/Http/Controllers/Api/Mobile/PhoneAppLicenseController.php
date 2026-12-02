<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Services\Mobile\PhoneAppLicense;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The offline phone apps ask here, signed in with the website account, whether this phone may work. */
class PhoneAppLicenseController extends Controller
{
    public function show(Request $request, PhoneAppLicense $licenses): JsonResponse
    {
        $input = $request->validate([
            'program_name' => ['required', 'string', 'max:100'],
            'device_id' => ['required', 'string', 'max:255'],
            'machine_name' => ['nullable', 'string', 'max:255'],
            'os_version' => ['nullable', 'string', 'max:255'],
            'take_over' => ['nullable', 'boolean'],
        ]);

        return response()->json($licenses->check($request->user(), $input['program_name'], $input['device_id'], $input, $request->boolean('take_over')));
    }
}

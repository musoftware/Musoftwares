<?php

namespace App\Http\Requests\Admin;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class SaveAndroidApkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('admin');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $isUpdate = $this->route('apk_gallery') !== null;

        return [
            'name' => ['required', 'string', 'max:120'],
            'package_name' => ['nullable', 'string', 'max:160', 'regex:/^[a-zA-Z][a-zA-Z0-9_]*(\.[a-zA-Z0-9_]+)+$/'],
            'version_name' => ['required', 'string', 'max:50'],
            'version_code' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'category' => ['nullable', 'string', 'max:80'],
            'summary' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'changelog' => ['nullable', 'string', 'max:5000'],
            'is_published' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:-9999', 'max:9999'],
            'icon' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'apk_file' => [
                $isUpdate ? 'nullable' : 'required',
                'file',
                'max:256000',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! $value instanceof UploadedFile) {
                        return;
                    }
                    if (strtolower($value->getClientOriginalExtension()) !== 'apk') {
                        $fail(__('apk_gallery.invalid_apk_extension'));

                        return;
                    }
                    $handle = @fopen($value->getRealPath(), 'rb');
                    $header = $handle ? fread($handle, 4) : '';
                    if ($handle) {
                        fclose($handle);
                    }
                    if ($header !== "PK\x03\x04") {
                        $fail(__('apk_gallery.invalid_apk_file'));
                    }
                },
            ],
        ];
    }
}

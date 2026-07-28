<?php

namespace App\Http\Requests;

use App\Services\ShortcodeGenerator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShortlinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'original_url' => ['required', 'url:http,https', 'max:2048'],
            'short_code' => [
                'nullable', 'string', 'min:3', 'max:50',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::notIn(ShortcodeGenerator::reserved()),
                Rule::unique('shortlinks', 'short_code'),
            ],
            'custom_name' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'expires_at' => ['nullable', 'date', 'after:now'],
            'password' => ['nullable', 'string', 'min:3', 'max:100'],
            'domain_id' => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'short_code.regex' => 'Custom code hanya boleh huruf, angka, dash (-) dan underscore (_).',
            'short_code.unique' => 'Custom code tersebut sudah dipakai. Coba yang lain.',
            'short_code.not_in' => 'Custom code tersebut dipesan sistem. Coba yang lain.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Rules\ShortCodeRule;
use Illuminate\Foundation\Http\FormRequest;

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
            'short_code' => ['nullable', 'string', new ShortCodeRule],
            'custom_name' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'expires_at' => ['nullable', 'date', 'after:now'],
            'password' => ['nullable', 'string', 'min:3', 'max:100'],
            'domain_id' => ['nullable', 'integer'],
        ];
    }
}

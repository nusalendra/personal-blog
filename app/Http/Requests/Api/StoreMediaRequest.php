<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-portfolio') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:10240', 'dimensions:max_width=10000,max_height=10000'],
            'alt' => ['required', 'string', 'max:2000'],
            'caption' => ['required', 'string', 'max:2000'],
        ];
    }
}

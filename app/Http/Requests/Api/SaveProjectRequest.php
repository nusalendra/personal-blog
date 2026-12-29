<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-portfolio') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'id' => [$presence, 'string', 'alpha_dash:ascii', 'max:191', Rule::unique('projects', 'slug')->ignore($this->route('project'))],
            'name' => [$presence, 'string', 'max:255'],
            'initials' => ['sometimes', 'string', 'max:255'],
            'category' => [$presence, 'string', 'max:255'],
            'role' => [$presence, 'string', 'max:255'],
            'period' => ['sometimes', 'string', 'max:255'],
            'description' => [$presence, 'string', 'max:20000'],
            'stack' => ['sometimes', 'array', 'max:100'],
            'year' => ['sometimes', 'string', 'max:255'],
            'theme' => ['sometimes', 'string', 'max:255'],
            'challenge' => ['sometimes', 'string', 'max:20000'],
            'highlights' => ['sometimes', 'array', 'max:100'],
            'isPublished' => ['sometimes', 'boolean'],
            'sortOrder' => ['sometimes', 'integer', 'min:0'],
            'stack.*' => ['required', 'string', 'max:20000'],
            'highlights.*' => ['required', 'string', 'max:20000'],
        ];
    }
}

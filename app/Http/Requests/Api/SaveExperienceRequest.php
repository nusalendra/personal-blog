<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveExperienceRequest extends FormRequest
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
            'id' => [$presence, 'string', 'alpha_dash:ascii', 'max:191', Rule::unique('experiences', 'slug')->ignore($this->route('experience'))],
            'title' => [$presence, 'string', 'max:255'],
            'company' => [$presence, 'string', 'max:255'],
            'logo' => ['sometimes', 'string', 'max:2048', 'regex:~^/(?:images|storage/portfolio)/(?!.*\.\.)[a-zA-Z0-9_./-]+$~'],
            'location' => ['sometimes', 'nullable', 'string', 'max:255'],
            'isCurrent' => ['sometimes', 'boolean'],
            'positions' => ['sometimes', 'array', 'max:100'],
            'isPublished' => ['sometimes', 'boolean'],
            'sortOrder' => ['sometimes', 'integer', 'min:0'],
            'positions.*' => ['required', 'array:role,employment,period,description,highlights'],
            'positions.*.role' => ['required', 'string', 'max:255'],
            'positions.*.period' => ['required', 'string', 'max:255'],
            'positions.*.employment' => ['present', 'nullable', 'string', 'max:255'],
            'positions.*.description' => ['required', 'string', 'max:20000'],
            'positions.*.highlights' => ['present', 'array', 'max:100'],
            'positions.*.highlights.*' => ['required', 'string', 'max:20000'],
        ];
    }
}

<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveTalkRequest extends FormRequest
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
            'id' => [$presence, 'string', 'alpha_dash:ascii', 'max:191', Rule::unique('talks', 'slug')->ignore($this->route('talk'))],
            'title' => [$presence, 'string', 'max:255'],
            'event' => [$presence, 'string', 'max:255'],
            'format' => ['sometimes', 'string', 'max:255'],
            'date' => [$presence, 'string', 'max:255'],
            'dateTime' => [$presence, 'string', 'regex:/^\d{4}-\d{2}(-\d{2})?$/'],
            'location' => ['sometimes', 'nullable', 'string', 'max:255'],
            'paragraphs' => [$presence, 'array', 'max:100'],
            'photos' => ['sometimes', 'array', 'max:100'],
            'isPublished' => ['sometimes', 'boolean'],
            'sortOrder' => ['sometimes', 'integer', 'min:0'],
            'paragraphs.*' => ['required', 'string', 'max:20000'],
            'photos.*' => ['required', 'array:src,alt,caption,width,height'],
            'photos.*.src' => ['required', 'string', 'max:2048', 'regex:~^/(?:images|storage/portfolio)/(?!.*\.\.)[a-zA-Z0-9_./-]+$~'],
            'photos.*.alt' => ['required', 'string', 'max:2000'],
            'photos.*.caption' => ['required', 'string', 'max:2000'],
            'photos.*.width' => ['required', 'integer', 'min:1', 'max:10000'],
            'photos.*.height' => ['required', 'integer', 'min:1', 'max:10000'],
        ];
    }
}

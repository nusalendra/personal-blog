<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveBlogPostRequest extends FormRequest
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
            'id' => [$presence, 'string', 'alpha_dash:ascii', 'max:191', Rule::unique('blog_posts', 'slug')->ignore($this->route('post'))],
            'title' => [$presence, 'string', 'max:255'],
            'excerpt' => [$presence, 'string', 'max:20000'],
            'category' => [$presence, 'string', 'max:255'],
            'date' => [$presence, 'string', 'max:255'],
            'readTime' => [$presence, 'string', 'max:255'],
            'isExample' => ['sometimes', 'boolean'],
            'cover' => ['sometimes', 'nullable', 'array:src,alt,caption,width,height'],
            'paragraphs' => [$presence, 'array', 'max:100'],
            'sections' => ['sometimes', 'array', 'max:100'],
            'photos' => ['sometimes', 'array', 'max:100'],
            'sourceUrl' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'publishedAt' => ['sometimes', 'nullable', 'date'],
            'isPublished' => ['sometimes', 'boolean'],
            'sortOrder' => ['sometimes', 'integer', 'min:0'],
            'paragraphs.*' => ['required', 'string', 'max:20000'],
            'photos.*' => ['required', 'array:src,alt,caption,width,height'],
            'photos.*.src' => ['required', 'string', 'max:2048', 'regex:~^/(?:images|storage/portfolio)/(?!.*\.\.)[a-zA-Z0-9_./-]+$~'],
            'photos.*.alt' => ['required', 'string', 'max:2000'],
            'photos.*.caption' => ['required', 'string', 'max:2000'],
            'photos.*.width' => ['required', 'integer', 'min:1', 'max:10000'],
            'photos.*.height' => ['required', 'integer', 'min:1', 'max:10000'],
            'cover.src' => ['required_with:cover', 'string', 'max:2048', 'regex:~^/(?:images|storage/portfolio)/(?!.*\.\.)[a-zA-Z0-9_./-]+$~'],
            'cover.alt' => ['required_with:cover', 'string', 'max:2000'],
            'cover.caption' => ['required_with:cover', 'string', 'max:2000'],
            'cover.width' => ['required_with:cover', 'integer', 'min:1', 'max:10000'],
            'cover.height' => ['required_with:cover', 'integer', 'min:1', 'max:10000'],
            'sections.*' => ['required', 'array:title,paragraphs'],
            'sections.*.title' => ['required', 'string', 'max:255'],
            'sections.*.paragraphs' => ['required', 'array', 'max:100'],
            'sections.*.paragraphs.*' => ['required', 'string', 'max:20000'],
        ];
    }
}

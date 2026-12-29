<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePortfolioProfileRequest extends FormRequest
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
            'name' => [$presence, 'string', 'max:255'],
            'fullName' => [$presence, 'string', 'max:255'],
            'role' => [$presence, 'string', 'max:255'],
            'focus' => ['sometimes', 'string', 'max:255'],
            'availability' => ['sometimes', 'string', 'max:255'],
            'shortAvailability' => ['sometimes', 'string', 'max:255'],
            'enthusiasm' => ['sometimes', 'string', 'max:255'],
            'contactUrl' => ['sometimes', 'url:http,https', 'max:2048'],
            'contactLabel' => ['sometimes', 'string', 'max:255'],
            'introduction' => [$presence, 'string', 'max:20000'],
            'skills' => ['sometimes', 'array', 'max:100'],
            'about' => ['sometimes', 'array', 'max:100'],
            'education' => ['sometimes', 'array:institution,degree,period', 'required_array_keys:institution,degree,period'],
            'siteName' => ['sometimes', 'string', 'max:255'],
            'footerText' => ['sometimes', 'string', 'max:255'],
            'resumeUrl' => [$presence, 'url:http,https', 'max:2048'],
            'portrait' => ['sometimes', 'string', 'max:2048', 'regex:~^/(?:images|storage/portfolio)/(?!.*\.\.)[a-zA-Z0-9_./-]+$~'],
            'banners' => ['sometimes', 'array:projects,blog,talks', 'required_array_keys:projects,blog,talks'],
            'socialLinks' => ['sometimes', 'array', 'max:100'],
            'skills.*' => ['required', 'string', 'max:20000'],
            'about.*' => ['required', 'string', 'max:20000'],
            'education.institution' => ['required_with:education', 'string', 'max:255'],
            'education.degree' => ['required_with:education', 'string', 'max:255'],
            'education.period' => ['required_with:education', 'string', 'max:255'],
            'banners.projects' => ['required_with:banners', 'string', 'max:2048', 'regex:~^/(?:images|storage/portfolio)/(?!.*\.\.)[a-zA-Z0-9_./-]+$~'],
            'banners.blog' => ['required_with:banners', 'string', 'max:2048', 'regex:~^/(?:images|storage/portfolio)/(?!.*\.\.)[a-zA-Z0-9_./-]+$~'],
            'banners.talks' => ['required_with:banners', 'string', 'max:2048', 'regex:~^/(?:images|storage/portfolio)/(?!.*\.\.)[a-zA-Z0-9_./-]+$~'],
            'socialLinks.*' => ['required', 'array:label,href,icon'],
            'socialLinks.*.label' => ['required', 'string', 'max:100'],
            'socialLinks.*.href' => ['required', 'url:http,https', 'max:2048'],
            'socialLinks.*.icon' => ['required', Rule::in(['linkedin', 'instagram', 'github'])],
        ];
    }
}

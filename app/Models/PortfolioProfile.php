<?php

namespace App\Models;

use Database\Factories\PortfolioProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'full_name', 'role', 'focus', 'availability', 'short_availability', 'enthusiasm', 'contact_url', 'contact_label', 'introduction', 'skills', 'about', 'education', 'site_name', 'footer_text', 'resume_url', 'portrait', 'banners', 'social_links'])]
class PortfolioProfile extends Model
{
    /** @use HasFactory<PortfolioProfileFactory> */
    use HasFactory;

    protected $attributes = [
        'name' => '',
        'full_name' => '',
        'role' => '',
        'focus' => '',
        'availability' => '',
        'short_availability' => '',
        'enthusiasm' => '',
        'contact_url' => '',
        'contact_label' => '',
        'introduction' => '',
        'skills' => '[]',
        'about' => '[]',
        'education' => '[]',
        'site_name' => '',
        'footer_text' => '',
        'resume_url' => '',
        'portrait' => '',
        'banners' => '[]',
        'social_links' => '[]',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'about' => 'array',
            'education' => 'array',
            'banners' => 'array',
            'social_links' => 'array',
        ];
    }
}

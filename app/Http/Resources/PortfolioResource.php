<?php

namespace App\Http\Resources;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class PortfolioResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $data = [];

        foreach (is_array($this->resource) ? $this->resource : $this->resource->attributesToArray() as $key => $value) {
            if (in_array($key, ['created_at', 'updated_at'], true)) {
                continue;
            }

            if (in_array($key, ['cover', 'source_url', 'sections'], true) && empty($value)) {
                continue;
            }

            if ($key === 'photos' && empty($value) && ($this->resource instanceof BlogPost || (is_array($this->resource) && array_key_exists('published_at', $this->resource)))) {
                continue;
            }

            $data[Str::camel($key)] = $value;
        }

        if (isset($data['slug'])) {
            $data['databaseId'] = $data['id'];
            $data['id'] = $data['slug'];
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function modelAttributes(array $data): array
    {
        $attributes = [];

        foreach ($data as $key => $value) {
            $attributes[$key === 'id' ? 'slug' : Str::snake($key)] = $key === 'location' ? ($value ?? '') : $value;
        }

        return $attributes;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'sort_order',
        'is_published',
        'slug',
        'hero_image',
        'title',
        'subtitle',
        'client',
        'industry',
        'year',
        'duration',
        'hero_image_url',
        'live_url',
        'segment',
        'challenge',
        'solution',
        'results',
        'features',
        'tech',
        'testimonial',
    ];

    protected $casts = [
        'results' => 'array',
        'features' => 'array',
        'tech' => 'array',
        'testimonial' => 'array',
        'is_published' => 'boolean',
    ];

    public function previewImageUrl(): ?string
    {
        return $this->hero_image ? asset('storage/' . $this->hero_image) : $this->hero_image_url;
    }

    public function liveDomain(): ?string
    {
        if (! $this->live_url) {
            return null;
        }
        $host = parse_url($this->live_url, PHP_URL_HOST) ?: $this->live_url;

        return preg_replace('/^www\./', '', $host);
    }
}

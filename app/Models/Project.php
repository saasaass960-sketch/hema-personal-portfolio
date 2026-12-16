<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
        protected $fillable = [
        'title_en',
        'title_ar',
        'slug',
        'short_description_en',
        'short_description_ar',
        'description_en',
        'description_ar',
        'featured_image',
        'github_url',
        'live_demo_url',
        'project_type',
        'is_featured',
        'is_visible',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }


public function images(): HasMany
{
    return $this->hasMany(ProjectImage::class);
}

public function technologies(): BelongsToMany
{
    return $this->belongsToMany(Technology::class);
}

}

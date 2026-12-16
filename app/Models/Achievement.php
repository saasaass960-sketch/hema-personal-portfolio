<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
        protected $fillable = [
        'title_en',
        'title_ar',
        'organization_en',
        'organization_ar',
        'description_en',
        'description_ar',
        'certificate_image',
        'certificate_url',
        'issue_date',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }
}

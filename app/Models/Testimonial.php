<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
        protected $fillable = [
        'person_name',
        'person_position',
        'company_name',
        'content_en',
        'content_ar',
        'person_image',
        'rating',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_visible' => 'boolean',
        ];
    }
}

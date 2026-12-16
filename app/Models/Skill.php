<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
      protected $fillable = [
        'name_en',
        'name_ar',
        'category',
        'proficiency_level',
        'icon',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'proficiency_level' => 'integer',
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }
}

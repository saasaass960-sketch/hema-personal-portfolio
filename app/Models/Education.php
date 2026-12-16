<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';
        protected $fillable = [
        'institution_en',
        'institution_ar',
        'degree_en',
        'degree_ar',
        'field_en',
        'field_ar',
        'description_en',
        'description_ar',
        'grade',
        'start_date',
        'end_date',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
        ];
    }
}

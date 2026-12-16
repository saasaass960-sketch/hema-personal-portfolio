<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
        protected $fillable = [
        'company_en',
        'company_ar',
        'position_en',
        'position_ar',
        'description_en',
        'description_ar',
        'employment_type',
        'start_date',
        'end_date',
        'is_current',
        'company_logo',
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

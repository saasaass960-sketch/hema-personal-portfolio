<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'profiles';
    protected $fillable = [
        'name_en',
        'name_ar',
        'job_title_en',
        'job_title_ar',
        'tagline_en',
        'tagline_ar',
        'about_en',
        'about_ar',
        'profile_image',
        'cv_en',
        'cv_ar',
        'location_en',
        'location_ar',
    ];
}

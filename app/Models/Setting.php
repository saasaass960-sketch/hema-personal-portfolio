<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
       protected $fillable = [
        'github_url',
        'linkedin_url',
        'facebook_url',
        'instagram_url',
        'youtube_url',
    ];
}

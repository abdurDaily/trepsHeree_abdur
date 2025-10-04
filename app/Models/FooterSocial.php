<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterSocial extends Model
{
     // Allow mass assignment for these fields
    protected $fillable = [
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'youtube',
        'pinterest',
        'tiktok',
        'snapchat',
        'github',
        'reddit'
    ];
}

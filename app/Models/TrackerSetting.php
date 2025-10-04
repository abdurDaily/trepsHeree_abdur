<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackerSetting extends Model
{
    protected $fillable = [
        'google_tag_manager_id',
        'fb_dataset_id',
        'fb_access_token',
        'fb_catalog',
        'fb_test_event',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterCommonLink extends Model
{
 protected $fillable = ['links'];

    protected $casts = [
        'links' => 'array', // Laravel will automatically cast JSON to array
    ];
}

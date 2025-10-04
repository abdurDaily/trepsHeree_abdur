<?php

namespace App\Models\Country;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $table = 'countries';

    protected $fillable = [
        'created_by',
        'country_name',
        'slug',
        'image',
        'img_alt_text',
        'status',
        'feature',
        'meta_title',
        'meta_keywords',
        'meta_description',
    ];
}

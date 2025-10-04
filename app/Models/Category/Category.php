<?php

namespace App\Models\Category;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'created_by',
        'name',
        'slug',
        'thumbnail',
        'thumbnail_alt_text',
        'status',
        'is_featured',
        'meta_title',
        'meta_keywords',
        'meta_description',
    ];
}

<?php

namespace App\Models\Blog;

use App\Models\Category\Category;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'category_id',
        'author_name',
        'status',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'views'
    ];


    // Relationship with Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}

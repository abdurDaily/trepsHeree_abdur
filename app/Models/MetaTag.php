<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaTag extends Model
{
   protected $fillable = [
        'page_slug', 'meta_author', 'meta_title', 'meta_description', 'meta_keywords',
        'og_title', 'og_site_name', 'og_description', 'og_image_path', 'og_url', 'og_type',
        'twitter_card', 'twitter_title', 'twitter_description', 'twitter_image_path',
        'canonical_url', 'robots_directives'
    ];
}

<?php

namespace App\Models\TourPackage;


use App\Models\Duration\Duration;
use App\Models\TourImages\TourImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TourPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'duration_id',
        'title',
        'regular_price',
        'sale_price',
        'package_overview',
        'package_description',
        'featured_img_path',
        'featured_img_alt',
        'location',
        'inclusions',
        'exclusions',
        'status',
        'is_featured',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'daily_schedule'
    ];

    protected $casts = [
        'inclusions' => 'array',
        'exclusions' => 'array',
        'daily_schedule' => 'array',
    ];

    // TourPackage belongs to Duration
    public function duration()
    {
        return $this->belongsTo(Duration::class); // ✅ ensure FK defined
    }

    // TourPackage has many images
    public function images()
    {
        return $this->hasMany(TourImage::class, 'tourpackage_id');
    }
}

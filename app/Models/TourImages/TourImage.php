<?php

namespace App\Models\TourImages;

use App\Models\TourPackage\TourPackage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TourImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'tourpackage_id',
        'image',
        'additional_images',
        'alt',
    ];

    protected $casts = [
        'additional_images' => 'array',
    ];

    public function tourpackage()
    {
        return $this->belongsTo(TourPackage::class, 'tourpackage_id');
    }
}

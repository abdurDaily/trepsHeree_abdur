<?php

namespace App\Models\Duration;

use App\Models\TourPackage\TourPackage;

use Illuminate\Database\Eloquent\Model;

class Duration extends Model
{
    protected $fillable = ['name', 'slug', 'status'];

    // Duration has many TourPackages
    public function tourPackages()
    {
        return $this->hasMany(TourPackage::class);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Banner\Banner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $bannerData = [
            [
                'title' => 'Discover Your Next',
                'colortitle' => 'Adventure',
                'summary' => 'Discover the world with TripsHere – Your trusted travel partner for unforgettable journeys.',
            ],
        ];

        foreach ($bannerData as $data) {
            Banner::create($data);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\TourPackage\TourPackage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TourPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Data = [
            [
                'duration_id' => '1',
                'title' => 'Tour Mustamirun Agency',
                'regular_price' => '92000',
                'sale_price' => '85000',
                'package_overview' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quis ab sunt tenetur recusandae iusto.',
                'package_description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quis ab sunt tenetur recusandae iusto, impedit rerum consequatur sint eligendi architecto.',
                'featured_img_path' =>  'https://mustamirun.agency/wp-content/uploads/2025/09/mustamirun-marketing-agency-logo-for-gmb.jpg',
                'featured_img_alt' => 'mustamirun',
                'location' => 'Dhaka, Bangladesh',
                'inclusions' => json_encode(['Hotel Accommodation', 'Breakfast', 'Airport Pickup']),
                'exclusions' => json_encode(['Visa Fee', 'Personal Expenses']),
                'daily_schedule' => json_encode(['Day 1: Arrival', 'Day 2: City Tour', 'Day 3: Departure']),
                'is_featured' => 1,
                'meta_title' => 'text',
                'meta_keywords' => 'text',
                'meta_description' => 'text',
            ],
        ];

        foreach ($Data as $data) {
            $Data = new TourPackage();
            $Data->duration_id = $data['duration_id'];
            $Data->title = $data['title'];
            $Data->regular_price = $data['regular_price'];
            $Data->sale_price = $data['sale_price'];
            $Data->package_overview = $data['package_overview'];
            $Data->package_description = $data['package_description'];
            $Data->featured_img_path = $data['featured_img_path'];
            $Data->featured_img_alt = $data['featured_img_alt'];
            $Data->location = $data['location'];
            $Data->inclusions = $data['inclusions'];
            $Data->exclusions = $data['exclusions'];
            $Data->daily_schedule = $data['daily_schedule'];
            $Data->is_featured = $data['is_featured'];
            $Data->meta_title = $data['meta_title'];
            $Data->meta_keywords = $data['meta_keywords'];
            $Data->meta_description = $data['meta_description'];
            $Data->save();
        }
    }
}

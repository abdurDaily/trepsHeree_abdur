<?php

namespace Database\Seeders;

use App\Models\Country\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Data = [
            [
                'created_by' => '1',
                'country_name' => 'Mustamirun',
                'slug' => 'mustamirun',
                'feature' =>  1,
                'image' =>  'dummy/placeholder-image.webp',
                'img_alt_text' => 'text',
                'status' => 1,
                'meta_title' => 'text',
                'meta_keywords' => 'text',
                'meta_description' => 'text',
            ],
        ];

        foreach ($Data as $data) {
            $Data = new Country();
            $Data->created_by = $data['created_by'];
            $Data->country_name = $data['country_name'];
            $Data->slug = $data['slug'];
            $Data->feature = $data['feature'];
            $Data->image = $data['image'];
            $Data->img_alt_text = $data['img_alt_text'];
            $Data->status = $data['status'];
            $Data->meta_title = $data['meta_title'];
            $Data->meta_keywords = $data['meta_keywords'];
            $Data->meta_description = $data['meta_description'];
            $Data->save();
        }
    }
}

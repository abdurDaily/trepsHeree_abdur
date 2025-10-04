<?php

namespace Database\Seeders;

use App\Models\Category\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'created_by' => 1,
                'name' => 'Mustamirun',
                'slug' => 'tour-mustamirun-agency',
                'thumbnail' => 'dummy/placeholder-image.webp',
                'thumbnail_alt_text' => 'Mustamirun',
                'status' => 1,
                'is_featured' => 1,
                'meta_title' => 'Tour Mustamirun Visa',
                'meta_keywords' => 'visa, tour, mustamirun',
                'meta_description' => 'Visa info for Tour Mustamirun Agency',

                // Images
            ],
        ];

        foreach ($data as $item) {
            Category::create($item);
        }
    }
}

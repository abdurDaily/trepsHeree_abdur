<?php

namespace Database\Seeders;

use App\Models\Blog\Blog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'title' => 'Tour Mustamirun Agency',
                'slug' => 'tour-mustamirun-agency',
                'content' => 'Content mustamirun agency',
                'image' => 'dummy/placeholder-image.webp',
                'category_id' => 1,
                'status' => 1,
                'author_name' => 'Hamim Evan',
                'meta_title' => 'Tour Mustamirun Visa',
                'meta_keywords' => 'visa, tour, mustamirun',
                'meta_description' => 'Visa info for Tour Mustamirun Agency',

                // Images
            ],
        ];

        foreach ($data as $item) {
            Blog::create($item);
        }
    }
}

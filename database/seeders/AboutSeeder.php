<?php

namespace Database\Seeders;

use App\Models\About\About;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aboutData = [
            [
                'title' => 'About',
                'colortitle' => 'Us',
                'summary' => 'Experience the world like never before with our curated travel packages, seamless visa processing, and unforgettable journeys.',
                'mission' => 'Experience the world like never before with our curated travel packages, seamless visa processing, and unforgettable journeys.',
                'vision' => 'Experience the world like never before with our curated travel packages, seamless visa processing, and unforgettable journeys.',
                'values' => 'Experience the world like never before with our curated travel packages, seamless visa processing, and unforgettable journeys.',
            ],
        ];

        foreach ($aboutData as $data) {
            About::create($data);
        }
    }
}

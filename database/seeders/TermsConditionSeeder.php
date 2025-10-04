<?php

namespace Database\Seeders;

use App\Models\TermsCondition\TermsCondition;
use Illuminate\Database\Seeder;

class TermsConditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $termsCondition = [
            [
                'description' => 'Experience the world like never before with our curated travel packages, seamless visa processing, and unforgettable journeys.',
            ],
        ];

        foreach ($termsCondition as $data) {
            TermsCondition::create($data);
        }
    }
}

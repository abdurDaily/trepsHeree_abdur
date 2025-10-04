<?php

namespace Database\Seeders;

use App\Models\Visa\VisaProcessing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VisaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'country_id' => 1,
                'title' => 'Tour Mustamirun Agency',
                'slug' => 'tour-mustamirun-agency',

                // JSON fields
                'visa_type' => ['Free Visa'],
                'procedure' => ['Submit application', 'Wait for approval'],
                'eligibility' => ['18+ years', 'Valid passport'],
                'document_checklist' => ['Passport', 'Photo', 'Form'],
                'processing_steps' => ['Step 1', 'Step 2'],

                // Other fields
                'requirements' => 'Some requirement text',
                'overview' => 'Some overview text',
                'benefits' => 'Some benefits text',
                'notes' => 'Some notes text',

                'faqs' => [
                    ['question' => 'How to apply?', 'answer' => 'Submit online.'],
                    ['question' => 'Fee?', 'answer' => 'Check embassy.']
                ],

                'validity' => '6 months',
                'stay_duration' => '90 days',
                'processing_time' => '5 working days',
                'fee' => '100',
                'service_charge' => '100',
                'total_cost' => '1100',

                'embassy_fee_included' => true,
                'extension_available' => true,
                'support_contact' => 'mustamirun@example.com',
                'apply_link' => 'https://mustamirun.agency/',
                'status' => 1,
                'featured' => 1,

                'meta_title' => 'Tour Mustamirun Visa',
                'meta_keywords' => 'visa, tour, mustamirun',
                'meta_description' => 'Visa info for Tour Mustamirun Agency',

                // Images
                'featured_img' => 'dummy/placeholder-image.webp',
                'additional_img' => json_encode([
                    'dummy/placeholder-image.webp'
                ]),
            ],
        ];

        foreach ($data as $item) {
            VisaProcessing::create($item);
        }
    }
}

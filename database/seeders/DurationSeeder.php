<?php

namespace Database\Seeders;

use App\Models\Duration\Duration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $duration = new Duration();
        $duration->name = "7 Days, 6 Nights";
        $duration->slug = "7_Days_6_Nights";
        $duration->status = 1;
        $duration->save();
    }
}

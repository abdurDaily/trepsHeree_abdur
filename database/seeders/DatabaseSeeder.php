<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();



        $this->call([
            UserSeeder::class,
            DurationSeeder::class,
            RolePermissionSeeder::class,
            BannerSeeder::class,
            AboutSeeder::class,
            TourPackageSeeder::class,
            CountrySeeder::class,
            VisaSeeder::class,
            CategorySeeder::class,
            BlogSeeder::class,
            TermsConditionSeeder::class,
        ]);
    }
}

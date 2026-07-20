<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BadgeSeeder::class,
            AdminSeeder::class,
            UserSeeder::class,
            BloodRequestSeeder::class,
            DonationSeeder::class,
        ]);
    }
}

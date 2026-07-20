<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Badge;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            ['name' => 'First Donation',  'description' => 'Awarded for your very first blood donation.',        'icon' => '🩸', 'threshold' => 1],
            ['name' => 'Bronze Donor',    'description' => 'Awarded for completing 3 blood donations.',          'icon' => '🥉', 'threshold' => 3],
            ['name' => 'Silver Donor',    'description' => 'Awarded for completing 5 blood donations.',          'icon' => '🥈', 'threshold' => 5],
            ['name' => 'Gold Donor',      'description' => 'Awarded for completing 10 or more blood donations.', 'icon' => '🥇', 'threshold' => 10],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['name' => $badge['name']], $badge);
        }
    }
}

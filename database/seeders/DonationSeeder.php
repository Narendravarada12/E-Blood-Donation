<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donation;
use App\Models\User;
use App\Models\BloodRequest;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        $users    = User::pluck('id')->toArray();
        $requests = BloodRequest::where('status', 'approved')->pluck('id')->toArray();

        if (empty($requests)) return;

        foreach (range(1, 15) as $i) {
            Donation::create([
                'user_id'          => $users[array_rand($users)],
                'blood_request_id' => $requests[array_rand($requests)],
                'units'            => rand(1, 2),
                'donated_at'       => now()->subDays(rand(1, 200))->toDateString(),
                'status'           => 'completed',
            ]);
        }

        // Award badges to all users
        foreach (User::all() as $user) {
            $user->awardBadges();
        }
    }
}

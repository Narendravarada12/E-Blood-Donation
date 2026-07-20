<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name'=>'Arjun',   'email'=>'arjun@example.com',     'blood_group'=>'O+',  'city'=>'Hyderabad',     'state'=>'Telangana',         'age'=>22, 'phone'=>'9812345671'],
            ['name'=>'Narendra ',  'email'=>'narendra@example.com',  'blood_group'=>'A+',  'city'=>'Guntur', 'state'=>'AP',       'age'=>22, 'phone'=>'9812345672'],
            ['name'=>'Chaitanya ',  'email'=>'chaitanya@example.com', 'blood_group'=>'O-',  'city'=>'Karnool', 'state'=>'AP',        'age'=>21, 'phone'=>'9812345675'],
            ['name'=>'Anjali Gupta',   'email'=>'anjali@example.com',  'blood_group'=>'A-',  'city'=>'Jalandhar', 'state'=>'Punjab',        'age'=>22, 'phone'=>'9812345676'],
            ['name'=>'Deepak Verma',   'email'=>'deepak@example.com',  'blood_group'=>'B-',  'city'=>'Ludhiana',  'state'=>'Punjab',        'age'=>35, 'phone'=>'9812345677'],
            ['name'=>'Kavita Nair',    'email'=>'kavita@example.com',  'blood_group'=>'AB-', 'city'=>'Chennai',   'state'=>'Tamil Nadu',    'age'=>29, 'phone'=>'9812345678'],
            ['name'=>'Suresh Joshi',   'email'=>'suresh@example.com',  'blood_group'=>'B+',  'city'=>'Pune',      'state'=>'Maharashtra',   'age'=>40, 'phone'=>'9812345679'],
            ['name'=>'Nisha Agarwal',  'email'=>'nisha@example.com',   'blood_group'=>'A+',  'city'=>'Jaipur',    'state'=>'Rajasthan',     'age'=>26, 'phone'=>'9812345680'],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(['email' => $u['email']], [
                ...$u,
                'password'           => Hash::make('password123'),
                'last_donation_date' => now()->subDays(rand(100, 365))->toDateString(),
                'is_active'          => true,
                'is_available'       => true,
            ]);
        }
    }
}

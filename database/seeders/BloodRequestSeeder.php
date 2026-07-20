<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BloodRequest;
use App\Models\User;

class BloodRequestSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::pluck('id')->toArray();

        $requests = [
            ['blood_group'=>'O+',  'units_required'=>2, 'hospital_name'=>'Apollo Hospital',   'hospital_address'=>'21 Greams Lane', 'city'=>'Delhi',     'state'=>'Delhi',       'urgency_level'=>'critical','patient_name'=>'Ram Das',     'contact_number'=>'9900001111','status'=>'approved'],
            ['blood_group'=>'A+',  'units_required'=>1, 'hospital_name'=>'Fortis Hospital',   'hospital_address'=>'Mulund West',    'city'=>'Mumbai',    'state'=>'Maharashtra', 'urgency_level'=>'urgent',  'patient_name'=>'Sita Devi',   'contact_number'=>'9900002222','status'=>'approved'],
            ['blood_group'=>'B+',  'units_required'=>3, 'hospital_name'=>'Manipal Hospital',  'hospital_address'=>'HAL Airport Rd', 'city'=>'Bengaluru', 'state'=>'Karnataka',   'urgency_level'=>'normal',  'patient_name'=>'Gopal Rao',   'contact_number'=>'9900003333','status'=>'approved'],
            ['blood_group'=>'AB+', 'units_required'=>2, 'hospital_name'=>'KIMS Hospital',     'hospital_address'=>'Minister Rd',    'city'=>'Hyderabad', 'state'=>'Telangana',   'urgency_level'=>'urgent',  'patient_name'=>'Meena Kumari','contact_number'=>'9900004444','status'=>'approved'],
            ['blood_group'=>'O-',  'units_required'=>1, 'hospital_name'=>'DMC Hospital',      'hospital_address'=>'Tagore Nagar',   'city'=>'Ludhiana',  'state'=>'Punjab',      'urgency_level'=>'critical','patient_name'=>'Harpreet Singh','contact_number'=>'9900005555','status'=>'pending'],
            ['blood_group'=>'A-',  'units_required'=>2, 'hospital_name'=>'SPS Hospital',      'hospital_address'=>'Sherpur Road',   'city'=>'Ludhiana',  'state'=>'Punjab',      'urgency_level'=>'normal',  'patient_name'=>'Gurpreet Kaur','contact_number'=>'9900006666','status'=>'approved'],
            ['blood_group'=>'B-',  'units_required'=>1, 'hospital_name'=>'Civil Hospital',    'hospital_address'=>'GT Road',        'city'=>'Jalandhar', 'state'=>'Punjab',      'urgency_level'=>'urgent',  'patient_name'=>'Rajiv Bhatia','contact_number'=>'9900007777','status'=>'pending'],
        ];

        foreach ($requests as $r) {
            BloodRequest::create([...$r, 'user_id' => $users[array_rand($users)], 'notes' => 'Urgent need. Please contact immediately.']);
        }
    }
}

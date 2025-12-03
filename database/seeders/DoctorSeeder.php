<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    public function run()
    {
        $sampleDoctors = [
            ['name' => 'Dr. John Santos',      'email' => 'john@ebmc.com',    'department' => 'Internal Medicine', 'schedule' => 'Mon-Fri 9:00 AM - 4:00 PM'],
            ['name' => 'Dr. Maria Reyes',      'email' => 'maria@ebmc.com',   'department' => 'Pediatrics',        'schedule' => 'Mon-Fri 8:00 AM - 3:00 PM'],
            ['name' => 'Dr. Luisa Mendoza',    'email' => 'luisa@ebmc.com',   'department' => 'OB-GYN',            'schedule' => 'Tue-Sat 10:00 AM - 5:00 PM'],
            ['name' => 'Dr. Ramon Cruz',       'email' => 'ramon@ebmc.com',   'department' => 'Surgery',           'schedule' => 'Mon-Fri 7:00 AM - 1:00 PM'],
            ['name' => 'Dr. Sofia Villanueva', 'email' => 'sofia@ebmc.com',   'department' => 'Dermatology',       'schedule' => 'Wed-Sun 11:00 AM - 6:00 PM'],
        ];

        foreach ($sampleDoctors as $docData) {

            $dept = Department::where('name', $docData['department'])->first();

            // 1. Create User
            $user = User::create([
                'name'     => $docData['name'],
                'email'    => $docData['email'],
                'password' => Hash::make('pass1234'),
                'role'     => 'doctor',
            ]);

            // 2. Create Doctor Profile
            Doctor::create([
                'user_id'       => $user->id,
                'department_id' => $dept?->id,
                'specialization'=> $docData['department'],
                'schedule_info' => $docData['schedule'],
            ]);
        }
    }
}

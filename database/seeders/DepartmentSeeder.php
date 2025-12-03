<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $departments = [
            'Internal Medicine',
            'Pediatrics',
            'OB-GYN',
            'Surgery',
            'Dermatology',
            'Cardiology'
        ];

        foreach ($departments as $name) {
            Department::create(['name' => $name]);
        }
    }
}

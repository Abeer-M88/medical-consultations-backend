<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'user_id' => 1,
                'name' => 'Admin Staff',
                'user_name' => 'admin1',
                'password_hash' => Hash::make('Admin@12345'),
                'type_id' => 1,
                'user_status' => 'active',
            ],
            [
                'user_id' => 2,
                'name' => 'Nurse User',
                'user_name' => 'nurse1',
                'password_hash' => Hash::make('Nurse@12345'),
                'type_id' => 2,
                'user_status' => 'active',
            ],
            [
                'user_id' => 3,
                'name' => 'Doctor User',
                'user_name' => 'doctor1',
                'password_hash' => Hash::make('Doctor@12345'),
                'type_id' => 3,
                'user_status' => 'active',
            ],
            [
                'user_id' => 4,
                'name' => 'Patient User',
                'user_name' => 'patient1',
                'password_hash' => Hash::make('Patient@12345'),
                'type_id' => 4,
                'user_status' => 'active',
            ],
        ]);
    }
}


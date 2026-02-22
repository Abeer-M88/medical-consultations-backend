<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('patients')->insert([
            [
                'patient_id' => 1,
                'user_id' => 4, // link to patient user
                'national_number' => '12345678900',
                'first_name' => 'Ahmad',
                'surname' => 'Mousa',
                'father_name' => 'Omar',
                'mother_name' => 'Huda',
                'gender' => 'male',
                'dob' => '1995-05-10',
                'phone_number' => '0999999999',
                'address' => 'Damascus',
            ],
        ]);
    }
}


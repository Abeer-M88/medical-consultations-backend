<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \DB::table('user_types')->insert([
        ['type_id' => 1, 'user_type_name' => 'admin'],
        ['type_id' => 2, 'user_type_name' => 'nurse'],
        ['type_id' => 3, 'user_type_name' => 'doctor'],
        ['type_id' => 4, 'user_type_name' => 'patient'],
    ]);
}

}

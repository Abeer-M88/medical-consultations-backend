<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VisitSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Create one visit for patient_id = 1
        DB::table('visits')->insert([
            [
                'visit_id' => 1,
                'patient_id' => 1,
                'visit_time' => now(),
            ],
        ]);

        // 2) Create one nursing/vitals record (nurse user_id = 2)
        DB::table('primary_medical_info')->insert([
            [
                'pmd_id' => 1,
                'visit_id' => 1,
                'user_id' => 2,
                'bp' => 120/80,
                'spo2' => 98,
                'glucose' => 95,
                'temperature' => 37.0,
                'weight' => 72.50,
                'pulse' => 78,
            ],
        ]);

        // 3) Create one doctor clinical note (doctor user_id = 3)
        DB::table('clinical_notes')->insert([
            [
                'clinical_notes_id' => 1,
                'note_time' => now(),
                'visit_id' => 1,
                'user_id' => 3,
                'visit_reason' => 'Headache for 3 days',
                'medical_history' => 'No chronic diseases reported.',
                'medications' => 'No regular medications.',
                'exam_notes' => 'General exam normal. No neurological deficits.',
                'diagnosis' => 'Tension headache (suspected)',
                'prescription' => 'Paracetamol 500mg as needed',
                'referrals' => 'None',
            ],
        ]);

        // 4) Create one test result for the same visit
        DB::table('test_results')->insert([
            [
                'test_id' => 1,
                'visit_id' => 1,
                'test_type' => 'CBC',
                'test_time' => now(),
                'test_result' => 'Within normal range.',
                'test_attachment' => null,
            ],
        ]);
    }
}

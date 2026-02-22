<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicalNote extends Model
{
    protected $table = 'clinical_notes';
    protected $primaryKey = 'clinical_notes_id';

    protected $fillable = [
        'visit_id',
        'user_id',
        'note_time',
        'visit_reason',
        'medical_history',
        'medications',
        'exam_notes',
        'diagnosis',
        'prescription',
        'referrals'
    ];
}

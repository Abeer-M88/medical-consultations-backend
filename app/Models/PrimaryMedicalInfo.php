<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrimaryMedicalInfo extends Model
{
    protected $table = 'primary_medical_info';
    protected $primaryKey = 'pmd_id';

    protected $fillable = [
        'visit_id',
        'user_id',
        'bp',
        'spo2',
        'glucose',
        'temperature',
        'weight',
        'pulse'
    ];

}


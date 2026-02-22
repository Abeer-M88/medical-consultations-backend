<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $table = 'visits';
    protected $primaryKey = 'visit_id';

    protected $fillable = [
        'patient_id',
        'visit_time'
    ];
public function patient()
{
    return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
}
public function notes()
{
    return $this->hasMany(ClinicalNote::class, 'visit_id', 'visit_id');
}

public function primaryMedicalInfo()
{
    return $this->hasOne(PrimaryMedicalInfo::class, 'visit_id', 'visit_id');
}

public function testResults()
{
    return $this->hasMany(TestResult::class, 'visit_id', 'visit_id');
}

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $table = 'patients';
    protected $primaryKey = 'patient_id';
    public $timestamps = true;
    
    protected $fillable = [
        'user_id',
        'national_number',
        'first_name',
        'surname',
        'father_name',
        'mother_name',
        'gender',
        'dob',
        'phone_number',
        'address'
    ];
public function visits()
{
    return $this->hasMany(Visit::class, 'patient_id', 'patient_id');
}

}

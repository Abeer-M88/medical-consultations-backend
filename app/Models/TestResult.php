<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestResult extends Model
{
    protected $table = 'test_results';
    protected $primaryKey = 'test_id';

    protected $fillable = [
        'visit_id',
        'test_type',
        'test_time',
        'test_result',
        'test_attachment'
    ];
}


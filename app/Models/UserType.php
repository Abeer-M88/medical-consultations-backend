<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserType extends Model
{
    protected $table = 'user_types';    
    protected $primaryKey = 'type_id';


public function users()
{
    return $this->hasMany(User::class, 'type_id', 'type_id');
}
}

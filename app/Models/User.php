<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens;
    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'name',
        'user_name',
        'password_hash',
        'type_id',
        'user_status'
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function userType()
    {
        return $this->belongsTo(UserType::class, 'type_id', 'type_id');
    }
    public function getAuthPassword()
    {
    return $this->password_hash;
    }

}

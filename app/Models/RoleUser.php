<?php

namespace App\Models;
use MongoDB\Laravel\Eloquent\Model;
class RoleUser extends Model
{

    #protected $connection = 'mongodb';
    protected $table = 'role_user';
    protected $primaryKey = '_id';
    protected $keyType = 'string';
    protected $fillable = [
        'id',
        'role_id',
        'user_id',
    ];


    public function roles()
    {
        return $this->belongsTo(Role::class, 'role_id', '_id'); // Adjust based on your DB structure
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

<?php

namespace App\Models;

#use Illuminate\Database\Eloquent\Model;
use MongoDB\Laravel\Eloquent\Model;
class Role extends Model
{
    #protected $connection = 'mongodb';
    protected $table = 'roles';
    protected $primaryKey = '_id';
    protected $keyType = 'string';
    protected $fillable = ['name'];
    
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
    public function role_users()
    {
        return $this->hasMany(RoleUser::class, 'role_id');
    }
}

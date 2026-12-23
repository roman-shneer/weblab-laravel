<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Role extends Model
{
    use HasFactory;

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

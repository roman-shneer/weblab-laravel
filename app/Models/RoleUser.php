<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleUser extends Model
{
    protected $fillable = [
        'id',
        'role_id',
        'user_id',
    ];

    protected $table = "role_user";

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}

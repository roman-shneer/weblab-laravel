<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class RoleUser extends Model
{
    use HasFactory;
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
        return $this->belongsTo(Role::class, 'role_id', '_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use MongoDB\Laravel\Auth\User as Authenticatable;
use App\Models\RoleUser;
class User extends Authenticatable
{

    use HasFactory, Notifiable, HasRoles;
    protected $connection = 'mongodb';
    protected $table = 'users';
    protected $primaryKey = '_id';
    protected $keyType = 'string'; // 
    //protected $connection = 'mongodb';
    //protected $table = 'users';
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*

    // Define the relationship with the Role model
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
    */

    public function role_user()
    {
        return $this->hasMany(RoleUser::class, 'user_id', 'id'); // Assuming hasMany or belongsToMany
    }

    public function settings(){
        return $this->hasMany(Setting::class);
    }
}

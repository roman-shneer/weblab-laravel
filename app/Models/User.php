<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use MongoDB\Laravel\Auth\User as Authenticatable;
use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\HasMany;

use App\Models\RoleUser;
use App\Models\Setting;
use MongoDB\BSON\ObjectId;
class User extends Authenticatable
{

    use HasFactory, Notifiable, HasRoles;
    #protected $connection = 'mongodb';
    protected $table = 'users';
    #protected $primaryKey = 'id';
    protected $keyType = 'string'; // 
    public $incrementing = false;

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
        public function getIdAttribute($value = null)
        {
            // This overrides the default behavior to ensure the 
            // query builder receives an ObjectId object instance, not a string.
            return new ObjectId($value);
        }
    */
   

    // Define the relationship with the Role model
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
    

    public function role_user()
    {
        return $this->hasMany(RoleUser::class); // Assuming hasMany or belongsToMany
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany|\MongoDB\Laravel\Relations\HasMany
     */
    public function settings(){
        return $this->hasMany(Setting::class, 'user_id', '_id');
    }
}

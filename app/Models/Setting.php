<?php

namespace App\Models;

#use Illuminate\Database\Eloquent\Model;
use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo; // Import BelongsTo class

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use MongoDB\BSON\ObjectId;
class Setting extends Model
{
    use HasFactory, Notifiable;
    protected $table = 'settings';
    #protected $connection = 'mongodb';
    protected $keyType = 'string'; // 
    public $incrementing = false;
    #protected $primaryKey = 'id';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'setting_key',
        'setting_value',        
    ];
    
  

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }
}

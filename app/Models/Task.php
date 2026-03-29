<?php

namespace App\Models;

#use Illuminate\Database\Eloquent\Model;
use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use App\Models\Prints;

class Task extends Model
{
    use HasFactory, Notifiable;
    protected $primaryKey = "_id";
    protected $table = 'tasks';
    public $incrementing = true;
    #protected $connection = 'mongodb';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'exp_number',
        'title',
        'title2',
        'description',
        'status',
        'source',
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function prints()
    {
        return $this->hasMany(Prints::class);
    }

    
   
}

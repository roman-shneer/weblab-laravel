<?php


namespace App\Models;

#use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use MongoDB\Laravel\Eloquent\Model;
class Prints extends Model
{
    use HasFactory, Notifiable;
    protected $table = 'prints';
    #protected $connection = 'mongodb';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'title',
        'description',
        'date',
        'photo',
        'parents',        
        'user_id',
        'task_id',
        'exp_number'
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}

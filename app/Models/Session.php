<?php

namespace App\Models;

#use Illuminate\Database\Eloquent\Model;
use MongoDB\Laravel\Eloquent\Model;

class Session extends Model
{
    #protected $connection = 'mongodb';
    protected $table = 'sessions';
    protected $fillable = ['id','payload','last_activity','expires_at','user_id','ip_address','user_agent'];
}

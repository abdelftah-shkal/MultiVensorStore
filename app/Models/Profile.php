<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Profile extends Model
{
    
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'birthday',
        'gender',
        'street_address',
        'city',
        'state',
        'postal_code',
        'country',
        'local',
        'phone',
    ];  
    
    protected $casts = [
        'birthday' => 'date',
    ];
    
    protected $primaryKey = 'user_id';

    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }


}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'amount',
        'method',
        'status'
    ];

    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }

    public function course() 
    { 
        return $this->belongsTo(Course::class); 
    } // optional

}

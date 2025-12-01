<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTestAttempt extends Model
{
     protected $fillable = [
        'score',
        'started_at',
        'finished_at'
    ];
    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

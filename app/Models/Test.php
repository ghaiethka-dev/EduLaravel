<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = [
        'title',
        'description',
        'time_limit',
        'total_marks',
    ];
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function attempts()
    {
        return $this->hasMany(UserTestAttempt::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}

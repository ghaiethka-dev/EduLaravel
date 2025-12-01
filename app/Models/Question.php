<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'question_text',
        'type',
        'marks'
    ];
     public function test()
     {
        return $this->belongsTo(Test::class);
     }

     public function answers()
     {
        return $this->hasMany(Answer::class);
     }
}

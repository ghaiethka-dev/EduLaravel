<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'title',
        'description',
        'due_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

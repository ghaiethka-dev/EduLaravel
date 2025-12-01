<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'thumbnail',
        'price',
        'video_count',
        'is_published',
    ];
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
    public function videos()
    {
        return $this->hasMany(Video::class);
    }
    public function tests()
    {
        return $this->hasMany(Test::class);
    }
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    } // اختياري

}

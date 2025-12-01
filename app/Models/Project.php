<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'file_url',
        'images_folder',
    ];
    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }

}

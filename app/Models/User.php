<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function courses()  
    {
        return $this->belongsToMany(Course::class, 'instructor_id');
    }

    public function attempts()
    {
        return $this->hasMany(UserTestAttempt::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function notifications()
     {
         return $this->hasMany(Notification::class);
     }

    public function projects() 
    {
         return $this->hasMany(Project::class); 
    }

    public function favorites() 
    { 
        return $this->hasMany(Favorite::class); 
    }

    public function payments() 
    { 
        return $this->hasMany(Payment::class); 
    }


}

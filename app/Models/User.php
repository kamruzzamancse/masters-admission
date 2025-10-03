<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // যদি role column database-এ থাকে
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // 👇 Relationship
    public function applications()
    {
        return $this->hasMany(Application::class, 'user_id');
    }

    // 👇 নতুন যোগ: admin check
    public function isAdmin()
    {
        // ধরছি user table-এ role column আছে এবং 'admin' মানে অ্যাডমিন
        return $this->role === 'admin';
    }
}

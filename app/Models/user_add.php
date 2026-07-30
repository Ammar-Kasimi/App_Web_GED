<?php

namespace App\Models;

// Note: this is your existing User.php with 2 additions:
// 1. 'role' added to $fillable
// 2. a documents() relationship at the bottom
// Just merge these two changes into your current file, no need to replace it.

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
        'role', // <-- added
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Helper to check role in views/controllers without extra middleware
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignment
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin | panitia | user
        'phone',
        'avatar',
    ];

    /**
     * Hidden attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /* ======================
        RELATIONSHIP
    ====================== */

    // Jika user mendaftarkan peserta
    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

    /* ======================
        ACCESSOR
    ====================== */

    // Avatar default kalau kosong
    public function getAvatarUrlAttribute()
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : asset('assets/img/default-avatar.png');
    }

    /* ======================
        HELPER / ROLE
    ====================== */

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPanitia()
    {
        return $this->role === 'panitia';
    }
}
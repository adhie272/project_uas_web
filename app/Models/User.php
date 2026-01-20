<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'nickname',
        'profesi',
        'email',
        'password',
        'photo',
        'remember_token',
        'profile_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Add any additional methods or properties here

    /**
     * Generate unique profile token untuk akses edit profil tanpa login
     */
    public function generateProfileToken()
    {
        do {
            $token = bin2hex(random_bytes(32));
        } while (self::where('profile_token', $token)->exists());

        $this->profile_token = $token;
        $this->save();

        return $token;
    }

    /**
     * Mendapatkan URL untuk edit profil menggunakan token
     */
    public function getProfileEditUrl()
    {
        if (!$this->profile_token) {
            $this->generateProfileToken();
        }

        return route('guest.profile.edit', ['token' => $this->profile_token]);
    }

} // Ensure this closing brace is present

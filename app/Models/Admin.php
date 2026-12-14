<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'player_tag',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Admin selalu memiliki otoritas admin — tidak perlu flag is_admin.
     */
    public function isAdmin(): bool
    {
        return true;
    }

    /**
     * Admin bukan akun ekspedisi.
     */
    public function isExpedition(): bool
    {
        return false;
    }

    /**
     * URL Foto Profil / Avatar
     */
    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ? asset('storage/'.$this->avatar) : null;
    }
}

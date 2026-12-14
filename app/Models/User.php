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
        'role',
        'menu_access',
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
            'menu_access' => 'array',
        ];
    }

    /**
     * Apakah user boleh melihat menu dengan key tertentu.
     *
     * - Admin selalu boleh melihat semua menu.
     * - menu_access null (belum pernah diatur) = boleh lihat semua (default).
     * - menu_access array = hanya key yang terdaftar yang boleh dilihat
     *   (array kosong berarti tidak melihat menu operasional apa pun).
     */
    public function canSeeMenu(string $key): bool
    {
        if ($this->role === 'admin') {
            return true;
        }

        if (is_null($this->menu_access)) {
            return true;
        }

        return in_array($key, $this->menu_access, true);
    }

    /**
     * Daftar key menu yang diizinkan untuk user ini (untuk pre-check di UI admin).
     */
    public function allowedMenuKeys(): array
    {
        if (is_null($this->menu_access)) {
            return array_keys(config('menu.items', []));
        }

        return $this->menu_access;
    }
}

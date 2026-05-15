<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    const ROLE_NASABAH = 1;
    const ROLE_ADMIN = 2;
    const ROLE_PETUGAS = 3;


    protected $fillable = [
        'name',
        'email',
        'password',
        'no_telp',
        'kategori_nasabah',
        'nama_bank',
        'no_rekening',
        'no_buku_tabungan',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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

    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isNasabah()
    {
        return $this->role === self::ROLE_NASABAH;
    }

    public function alamats()
    {
        return $this->hasMany(Alamat::class, 'id_user');
    }
}

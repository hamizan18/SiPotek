<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'id_user';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_user',
        'nama',
        'username',
        'email',
        'password',
        'role',
        'no_hp',
        'status',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }

    public function getInisialAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->nama));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $clean = preg_replace('/[^A-Za-z]/', '', $word);
            if ($clean !== '') {
                $initials .= strtoupper($clean[0]);
            }
        }

        return $initials ?: 'SP';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    public function isApoteker(): bool
    {
        return $this->role === 'Apoteker';
    }

    public function isKasir(): bool
    {
        return $this->role === 'Kasir';
    }

    public function hasRole(string|array $roles): bool
    {
        return in_array($this->role, (array) $roles, true);
    }

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_user', 'id_user');
    }

    public function pembelian()
    {
        return $this->hasMany(Pembelian::class, 'id_user', 'id_user');
    }

    public function pengeluaran()
    {
        return $this->hasMany(Pengeluaran::class, 'id_user', 'id_user');
    }

    public function stokOpname()
    {
        return $this->hasMany(StokOpname::class, 'id_user', 'id_user');
    }

    public function riwayatStok()
    {
        return $this->hasMany(RiwayatStok::class, 'id_user', 'id_user');
    }
}

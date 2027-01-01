<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use Notifiable;

    // role sengaja tidak ada di sini supaya tidak bisa diisi lewat form daftar
    protected $fillable = ['name', 'email', 'no_hp', 'foto', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $attributes = ['role' => 'penulis'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    protected static function booted(): void
    {
        // Berita dihapus satu per satu supaya file fotonya ikut terhapus
        static::deleting(fn (User $user) => $user->berita->each->delete());
        static::deleted(function (User $user) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
        });
    }

    // Nomor ditulis seragam (08...) supaya satu nomor tidak bisa dipakai dua akun
    public static function rapikanHp(?string $nomor): ?string
    {
        $angka = preg_replace('/\D/', '', (string) $nomor);

        return $angka === '' ? null : preg_replace('/^(62|0)?8/', '08', $angka);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function berita(): HasMany
    {
        return $this->hasMany(Berita::class);
    }
}

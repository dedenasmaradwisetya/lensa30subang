<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Berita extends Model
{
    protected $table = 'berita';

    protected $fillable = ['judul', 'isi', 'foto', 'sumber', 'status', 'tanggal', 'kategori_id', 'kecamatan_id'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    protected static function booted(): void
    {
        // Alamat halaman (slug) dibuat otomatis dari judul
        static::creating(function (Berita $berita) {
            $berita->slug = Str::limit(Str::slug($berita->judul), 80, '').'-'.Str::lower(Str::random(5));
        });
        // File foto ikut terhapus
        static::deleted(function (Berita $berita) {
            if ($berita->foto) {
                Storage::disk('public')->delete($berita->foto);
            }
        });
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function scopeTerbit(Builder $query): void
    {
        $query->where('status', 'terbit');
    }

    // Pencarian dan filter dipakai di halaman depan dan halaman admin
    public function scopeSaring(Builder $query, array $saring): void
    {
        $query
            ->when($saring['q'] ?? null, fn ($q, $kata) => $q->where(fn ($w) => $w
                ->where('judul', 'like', "%{$kata}%")
                ->orWhere('isi', 'like', "%{$kata}%")))
            ->when($saring['kategori'] ?? null, fn ($q, $slug) => $q->whereRelation('kategori', 'slug', $slug))
            ->when($saring['kecamatan'] ?? null, fn ($q, $slug) => $q->whereRelation('kecamatan', 'slug', $slug))
            ->when($saring['status'] ?? null, fn ($q, $status) => $q->where('status', $status));
    }

    public function ringkasan(int $panjang = 120): string
    {
        return Str::limit($this->isi, $panjang);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Galeri extends Model
{
    protected $table = 'galeri';

    protected $fillable = ['judul', 'keterangan', 'foto', 'kecamatan_id'];

    protected static function booted(): void
    {
        static::deleted(fn (Galeri $galeri) => Storage::disk('public')->delete($galeri->foto));
    }

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class);
    }
}

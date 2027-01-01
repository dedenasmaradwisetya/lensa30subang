<?php

namespace App\Support;

use App\Models\Kecamatan;
use Illuminate\Support\Collection;

// Menggabungkan letak kecamatan (database/data/kecamatan.json) dengan jumlah beritanya
class PetaSubang
{
    private const ARAH = ['utara', 'timur laut', 'timur', 'tenggara', 'selatan', 'barat daya', 'barat', 'barat laut'];

    /** @return Collection<int, array> urut dari utara ke selatan per bagian, diberi nomor 1, 2, 3, ... */
    public static function kecamatan(): Collection
    {
        $letak = json_decode(file_get_contents(database_path('data/kecamatan.json')), true);
        $pusat = $letak['subang']['titik'];
        $urutan = ['Utara' => 1, 'Tengah' => 2, 'Selatan' => 3];

        return Kecamatan::withCount(['berita' => fn ($q) => $q->where('status', 'terbit')])->orderBy('nama')->get()
            // Kecamatan tanpa data letak tidak bisa digambar di peta
            ->filter(fn ($k) => isset($letak[$k->slug]))
            ->map(fn ($k) => [
                'slug' => $k->slug,
                'nama' => $k->nama,
                'bagian' => self::bagian($letak[$k->slug]['titik'][0]),
                'arah' => self::arah($pusat, $letak[$k->slug]['titik']),
                'berita' => $k->berita_count,
                'url' => route('beranda', ['kecamatan' => $k->slug]),
            ] + $letak[$k->slug])
            ->sortBy(fn ($k) => $urutan[$k['bagian']].$k['nama'])
            ->values()
            ->map(fn ($k, $i) => ['nomor' => $i + 1] + $k);
    }

    // Kabupaten Subang dibagi tiga sama tinggi menurut garis lintang (bukan pembagian resmi)
    private static function bagian(float $lintang): string
    {
        return match (true) {
            $lintang > -6.39 => 'Utara',
            $lintang > -6.60 => 'Tengah',
            default => 'Selatan',
        };
    }

    // Arah dan jarak garis lurus dari Kecamatan Subang, misalnya "18 km di sebelah utara Kecamatan Subang"
    private static function arah(array $dari, array $ke): string
    {
        $utara = ($ke[0] - $dari[0]) * 110.6;
        $timur = ($ke[1] - $dari[1]) * 111.3 * cos(deg2rad($dari[0]));
        $jarak = (int) round(hypot($utara, $timur));
        if ($jarak === 0) {
            return 'Ibu kota Kabupaten Subang';
        }
        $sudut = fmod(rad2deg(atan2($timur, $utara)) + 360, 360);

        return "Sekitar {$jarak} km di sebelah ".self::ARAH[(int) round($sudut / 45) % 8].' Kecamatan Subang';
    }
}

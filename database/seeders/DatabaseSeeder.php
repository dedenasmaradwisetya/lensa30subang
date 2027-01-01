<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Kecamatan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kecamatan = [
            'Binong', 'Blanakan', 'Ciasem', 'Ciater', 'Cibogo', 'Cijambe', 'Cikaum', 'Cipeundeuy', 'Cipunagara', 'Cisalak',
            'Compreng', 'Dawuan', 'Jalancagak', 'Kalijati', 'Kasomalang', 'Legonkulon', 'Pabuaran', 'Pagaden', 'Pagaden Barat', 'Pamanukan',
            'Patokbeusi', 'Purwadadi', 'Pusakajaya', 'Pusakanagara', 'Sagalaherang', 'Serangpanjang', 'Subang', 'Sukasari', 'Tambakdahan', 'Tanjungsiang',
        ];
        foreach ($kecamatan as $nama) {
            Kecamatan::firstOrCreate(['nama' => $nama], ['slug' => Str::slug($nama)]);
        }
        foreach (['Lingkungan', 'Acara Warga', 'UMKM', 'Infrastruktur', 'Pendidikan'] as $nama) {
            Kategori::firstOrCreate(['nama' => $nama], ['slug' => Str::slug($nama)]);
        }

        if (User::where('role', 'admin')->exists()) {
            return;
        }

        // Password admin diambil dari .env (ADMIN_PASSWORD). Kalau kosong, dibuat acak.
        $password = config('app.admin_password') ?: Str::password(12, symbols: false);
        $admin = new User(['name' => 'Admin', 'email' => 'admin@lensa30.test', 'password' => $password]);
        $admin->role = 'admin';
        $admin->save();
        $this->command?->warn("Akun admin: admin@lensa30.test | password: {$password}");

        $contoh = [
            ['Warga Gelar Kerja Bakti Bersihkan Saluran Air', 'Subang', 'Lingkungan'],
            ['Pentas Seni Warga di Balai Desa', 'Pagaden', 'Acara Warga'],
            ['Pedagang Olahan Nanas di Tepi Jalan', 'Jalancagak', 'UMKM'],
            ['Jalan Desa Berlubang Perlu Perbaikan', 'Kalijati', 'Infrastruktur'],
        ];
        foreach ($contoh as [$judul, $kec, $kat]) {
            $berita = new Berita([
                'judul' => "[Contoh] {$judul}",
                'isi' => 'Ini berita contoh untuk mencoba tampilan. Ganti dengan berita asli lewat halaman admin.',
                'status' => 'terbit',
                'tanggal' => now(),
                'kecamatan_id' => Kecamatan::where('nama', $kec)->value('id'),
                'kategori_id' => Kategori::where('nama', $kat)->value('id'),
            ]);
            $berita->user_id = $admin->id;
            $berita->save();
        }
    }
}

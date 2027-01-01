<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kategori;
use App\Models\Kecamatan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::where('role', 'admin')->first();
    }

    private function penulis(string $email = 'penulis@contoh.test'): User
    {
        return User::create(['name' => 'Penulis', 'email' => $email, 'password' => 'rahasia123']);
    }

    private function isian(array $ganti = []): array
    {
        return $ganti + [
            'judul' => 'Panen Raya di Sawah', 'isi' => 'Petani memanen padi.', 'tanggal' => '2027-01-02',
            'kategori_id' => Kategori::first()->id, 'kecamatan_id' => Kecamatan::first()->id, 'status' => 'terbit',
        ];
    }

    public function test_halaman_depan_terbuka_dan_ada_30_kecamatan(): void
    {
        $this->assertSame(30, Kecamatan::count());
        foreach (['/', '/galeri', '/tentang', '/masuk', '/daftar', '/berita/'.Berita::first()->slug] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_pencarian_dan_filter(): void
    {
        $this->get('/?q=Nanas')->assertSee('Olahan Nanas')->assertDontSee('Pentas Seni');
        $this->get('/?kecamatan=pagaden')->assertSee('Pentas Seni')->assertDontSee('Olahan Nanas');
        $this->get('/?kategori=infrastruktur')->assertSee('Jalan Desa Berlubang')->assertDontSee('Pentas Seni');
    }

    public function test_daftar_selalu_menjadi_penulis(): void
    {
        $this->post('/daftar', [
            'name' => 'Baru', 'email' => 'baru@contoh.test', 'no_hp' => '+62 812-3456-7890', 'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123', 'role' => 'admin',
        ])->assertRedirect('/admin');
        $this->assertSame('penulis', User::where('email', 'baru@contoh.test')->value('role'));
        $this->assertSame('081234567890', User::where('email', 'baru@contoh.test')->value('no_hp'));

        auth()->logout();
        $this->post('/daftar', [
            'name' => 'Kembar', 'email' => 'kembar@contoh.test', 'no_hp' => '0812 3456 7890',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('no_hp');
    }

    public function test_login_salah_dan_benar(): void
    {
        $this->penulis();
        $this->post('/masuk', ['email' => 'penulis@contoh.test', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/masuk', ['email' => 'penulis@contoh.test', 'password' => 'rahasia123'])->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_hak_akses(): void
    {
        $this->get('/admin/berita')->assertRedirect('/masuk');
        $penulis = $this->penulis();
        foreach (['/admin/galeri', '/admin/kategori', '/admin/kecamatan', '/admin/pengguna'] as $url) {
            $this->actingAs($penulis)->get($url)->assertForbidden();
            $this->actingAs($this->admin())->get($url)->assertOk();
        }
        $milikAdmin = Berita::first();
        $this->actingAs($penulis)->get("/admin/berita/{$milikAdmin->id}/edit")->assertForbidden();
        $this->actingAs($penulis)->delete("/admin/berita/{$milikAdmin->id}")->assertForbidden();
    }

    public function test_berita_penulis_menjadi_draf_dan_tidak_tampil(): void
    {
        Storage::fake('public');
        $this->actingAs($this->penulis())
            ->post('/admin/berita', $this->isian(['foto' => UploadedFile::fake()->image('panen.jpg')]))
            ->assertRedirect('/admin/berita');
        $berita = Berita::where('judul', 'Panen Raya di Sawah')->first();
        $this->assertSame('draf', $berita->status);
        Storage::disk('public')->assertExists($berita->foto);
        auth()->logout();
        $this->get('/berita/'.$berita->slug)->assertNotFound();
        $this->get('/')->assertDontSee('Panen Raya');

        $this->actingAs($this->admin())->put("/admin/berita/{$berita->id}", $this->isian());
        auth()->logout();
        $this->get('/')->assertSee('Panen Raya');

        $this->actingAs($this->admin())->delete("/admin/berita/{$berita->id}");
        Storage::disk('public')->assertMissing($berita->foto);
    }

    public function test_galeri_admin_tampil_di_depan(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin())->post('/admin/galeri', ['judul' => 'Foto Lapangan', 'foto' => UploadedFile::fake()->image('a.jpg')])
            ->assertRedirect('/admin/galeri');
        $this->get('/galeri')->assertSee('Foto Lapangan')->assertSee(Galeri::first()->foto);
        $this->actingAs($this->admin())->post('/admin/galeri', ['judul' => 'Bukan gambar', 'foto' => UploadedFile::fake()->create('a.php', 5)])
            ->assertSessionHasErrors('foto');
    }

    public function test_kategori_yang_dipakai_tidak_bisa_dihapus(): void
    {
        $dipakai = Berita::first()->kategori_id;
        $this->actingAs($this->admin())->delete("/admin/kategori/{$dipakai}")->assertSessionHas('gagal');
        $this->assertDatabaseHas('kategori', ['id' => $dipakai]);
        $this->actingAs($this->admin())->post('/admin/kategori', ['nama' => 'Olahraga'])->assertSessionHas('sukses');
        $this->assertDatabaseHas('kategori', ['slug' => 'olahraga']);
    }

    public function test_kategori_diketik_sendiri(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/berita', $this->isian(['kategori_id' => 'lainnya', 'kategori_baru' => '']))->assertSessionHasErrors('kategori_baru');
        $this->post('/admin/berita', $this->isian(['kategori_id' => 'lainnya', 'kategori_baru' => 'Olahraga Desa']))->assertSessionHasNoErrors();
        $this->post('/admin/berita', $this->isian(['kategori_id' => 'lainnya', 'kategori_baru' => ' olahraga desa ']))->assertSessionHasNoErrors();
        $this->assertSame(1, Kategori::where('slug', 'olahraga-desa')->count());
        $this->assertSame(2, Kategori::firstWhere('slug', 'olahraga-desa')->berita()->count());
        $this->get('/?kategori=olahraga-desa')->assertSee('Panen Raya');
    }

    public function test_peta_memuat_30_kecamatan(): void
    {
        $peta = $this->get('/peta')->assertOk()->viewData('kecamatan');

        $this->assertCount(30, $peta);
        $this->assertSame(range(1, 30), $peta->pluck('nomor')->all());
        $bagian = $peta->pluck('bagian', 'nama');
        $this->assertSame(['Utara', 'Tengah', 'Selatan'], [$bagian['Pamanukan'], $bagian['Subang'], $bagian['Ciater']]);
        $this->assertStringContainsString('utara Kecamatan Subang', $peta->firstWhere('nama', 'Pamanukan')['arah']);
    }

    public function test_admin_mengubah_peran_dan_tidak_bisa_hapus_diri(): void
    {
        $penulis = $this->penulis();
        $this->actingAs($this->admin())->put("/admin/pengguna/{$penulis->id}", ['role' => 'admin']);
        $this->assertSame('admin', $penulis->fresh()->role);
        $this->actingAs($this->admin())->delete('/admin/pengguna/'.$this->admin()->id)->assertForbidden();
    }

    public function test_ganti_kata_sandi(): void
    {
        $this->get('/admin/kata-sandi')->assertRedirect('/masuk');
        $user = User::create(['name' => 'Uji', 'email' => 'uji@contoh.test', 'password' => 'sandi-lama-1']);
        $baru = ['password' => 'sandi-baru-1', 'password_confirmation' => 'sandi-baru-1'];

        $this->actingAs($user)->get('/admin/kata-sandi')->assertOk();
        $this->put('/admin/kata-sandi', ['password_lama' => 'salah'] + $baru)->assertSessionHasErrors('password_lama');
        $this->put('/admin/kata-sandi', ['password_lama' => 'sandi-lama-1'] + $baru)->assertSessionHas('sukses');

        $this->assertFalse(auth()->validate(['email' => $user->email, 'password' => 'sandi-lama-1']));
        $this->assertTrue(auth()->validate(['email' => $user->email, 'password' => 'sandi-baru-1']));
    }

    public function test_lupa_kata_sandi(): void
    {
        Notification::fake();
        $user = $this->penulis();
        $this->post('/lupa-sandi', ['email' => 'tidak-ada@contoh.test'])->assertSessionHas('sukses');
        Notification::assertNothingSent();
        $this->post('/lupa-sandi', ['email' => $user->email])->assertSessionHas('sukses');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use (&$token) {
            $token = $n->token;

            return true;
        });
        $this->get("/reset-sandi/{$token}?email={$user->email}")->assertOk();
        $baru = ['email' => $user->email, 'password' => 'sandi-baru-1', 'password_confirmation' => 'sandi-baru-1'];
        $this->post('/reset-sandi', $baru + ['token' => 'palsu'])->assertSessionHasErrors('email');
        $this->post('/reset-sandi', $baru + ['token' => $token])->assertRedirect('/masuk');
        $this->assertTrue(auth()->validate(['email' => $user->email, 'password' => 'sandi-baru-1']));
    }

    public function test_profil_dan_hapus_akun(): void
    {
        Storage::fake('public');
        $user = $this->penulis();
        $this->actingAs($user)->put('/admin/profil', ['name' => 'Nama Baru', 'no_hp' => '', 'role' => 'admin', 'foto' => UploadedFile::fake()->image('a.jpg')])
            ->assertSessionHas('sukses');
        $user->refresh();
        $this->assertSame(['Nama Baru', 'penulis'], [$user->name, $user->role]);
        Storage::disk('public')->assertExists($user->foto);
        $this->get('/admin')->assertOk()->assertSee('Nama Baru');

        $this->delete('/admin/profil', ['password_hapus' => 'salah'])->assertSessionHasErrors('password_hapus');
        $this->delete('/admin/profil', ['password_hapus' => 'rahasia123'])->assertRedirect('/masuk');
        $this->assertModelMissing($user);
        Storage::disk('public')->assertMissing($user->foto);
    }

    public function test_admin_terakhir_tidak_bisa_hapus_akun(): void
    {
        $admin = $this->admin();
        $admin->update(['password' => 'sandi-admin-1']);
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('kecamatan belum punya berita');
        $this->delete('/admin/profil', ['password_hapus' => 'sandi-admin-1'])->assertSessionHas('gagal');
        $this->assertModelExists($admin);
    }
}

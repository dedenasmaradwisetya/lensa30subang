# Lensa 30 Subang

Cerita warga dari 30 kecamatan. Portal berita berbasis Laravel (MVC) dengan Bootstrap 5.

## Cara menjalankan (Windows + XAMPP)

1. Ekstrak ZIP, lalu buka folder `lensa30subang` di VS Code.
2. Nyalakan **Apache** dan **MySQL** di XAMPP.
3. Buka http://localhost/phpmyadmin, buat database `lensa30subang`.
4. Di terminal VS Code, jalankan satu per satu:

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

5. Buka http://127.0.0.1:8000

## Akun admin

- Email: `admin@lensa30.test`
- Kata sandi: dicetak di terminal saat `migrate --seed` (catat).
  Bisa juga diisi sendiri di `ADMIN_PASSWORD` pada file `.env` sebelum menjalankan `migrate --seed`.

Lupa kata sandi: selama belum memakai pengirim email sungguhan (`MAIL_MAILER=log`), isi emailnya
beserta tautannya tercatat di `storage/logs/laravel.log`.

Akun yang mendaftar sendiri menjadi **penulis**: beritanya tersimpan sebagai draf sampai diterbitkan admin.

## Letak kode

| Bagian | Folder / file |
|---|---|
| Alamat halaman (route) | `routes/web.php` |
| Controller | `app/Http/Controllers` |
| Model | `app/Models` |
| Tampilan (View) | `resources/views` |
| Skrip (ikon mata, mode gelap, pratinjau foto) | `public/js/lensa.js` |
| Struktur database | `database/migrations` |
| Pembatasan akses | `app/Http/Middleware/CekRole.php` |

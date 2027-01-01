<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['kategori', 'kecamatan'] as $nama) {
            Schema::create($nama, function (Blueprint $table) {
                $table->id();
                $table->string('nama', 60)->unique();
                $table->string('slug', 80)->unique();
                $table->timestamps();
            });
        }

        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->foreignId('kecamatan_id')->constrained('kecamatan')->restrictOnDelete();
            $table->string('judul', 150);
            $table->string('slug', 100)->unique();
            $table->text('isi');
            $table->string('foto')->nullable();
            $table->string('sumber', 200)->nullable();
            $table->enum('status', ['draf', 'terbit'])->default('draf')->index();
            $table->date('tanggal');
            $table->timestamps();
        });

        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kecamatan_id')->nullable()->constrained('kecamatan')->nullOnDelete();
            $table->string('judul', 100);
            $table->string('keterangan')->nullable();
            $table->string('foto');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri');
        Schema::dropIfExists('berita');
        Schema::dropIfExists('kecamatan');
        Schema::dropIfExists('kategori');
    }
};

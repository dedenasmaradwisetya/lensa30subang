<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Boleh kosong karena akun lama belum punya nomor HP
            $table->string('no_hp', 15)->nullable()->unique()->after('email');
            $table->string('foto')->nullable()->after('no_hp');
        });

        // Menyimpan kode untuk tautan lupa kata sandi
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['no_hp']);
            $table->dropColumn(['no_hp', 'foto']);
        });
    }
};

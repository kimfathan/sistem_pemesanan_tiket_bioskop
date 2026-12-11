<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan kolom "role" ke tabel users.
 *
 * Mengubah tabel users yang sudah ada (bukan membuat ulang), supaya user
 * yang sudah terdaftar sebelumnya tetap aman datanya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Role menentukan halaman mana yang boleh diakses oleh user.
            $table->enum('role', ['admin', 'kasir', 'penonton'])->default('penonton')->after('email');
            $table->string('phone', 30)->nullable()->after('role');
            $table->text('address')->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'address']);
        });
    }
};

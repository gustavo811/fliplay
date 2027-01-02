<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ============================================================================
     * [PENANDA D2 - KETENTUAN TEKNIS 1 & ATURAN BISNIS 1: TABEL CHECK-IN]
     * ============================================================================
     * Membuat tabel baru 'check_ins' untuk mencatat kunjungan harian pengguna.
     *
     * Struktur kolom wajib:
     * - id            : Identitas unik setiap catatan check-in (Primary Key).
     * - user_id       : Foreign key ke tabel 'users' (cascadeOnDelete).
     * - check_in_date : Tanggal kalender check-in (format Y-m-d, WIB).
     *
     * Unique Constraint ['user_id', 'check_in_date']:
     * Menjamin di level database bahwa satu pengguna hanya dapat melakukan
     * check-in maksimal 1 kali dalam 1 hari kalender yang sama.
     */
    public function up(): void
    {
        Schema::create('check_ins', function (Blueprint $table) {
            $table->id();                                                  // Identitas check-in
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Relasi ke tabel users
            $table->date('check_in_date');                                 // Tanggal check-in (WIB)
            $table->timestamps();

            // Proteksi duplikasi: 1 user hanya boleh punya 1 record per tanggal
            $table->unique(['user_id', 'check_in_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('check_ins');
    }
};

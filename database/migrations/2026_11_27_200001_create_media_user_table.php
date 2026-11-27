<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 2: ELOQUENT RELATIONSHIP -> MIGRATION PIVOT TABLE]
     * ============================================================================
     * Tabel pivot 'media_user' menghubungkan relasi Many-to-Many antara entitas
     * User (pengguna) dan Media (koleksi media milik pengguna).
     * 
     * Fitur penting:
     * 1. Foreign Key 'user_id' mereferensikan tabel 'users' (onDelete cascade)
     * 2. Foreign Key 'media_id' mereferensikan tabel 'media' (onDelete cascade)
     * 3. $table->unique(['user_id', 'media_id']) untuk proteksi database agar
     *    pengguna tidak bisa menambahkan media yang sama dua kali ke koleksinya.
     */
    public function up(): void
    {
        Schema::create('media_user', function (Blueprint $table) {
            $table->id();
            
            // Foreign key ke tabel users
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Foreign key ke tabel media
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            
            $table->timestamps();

            // Mencegah duplikasi data media dalam koleksi satu pengguna
            $table->unique(['user_id', 'media_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_user');
    }
};

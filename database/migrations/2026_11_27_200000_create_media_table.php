<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Membuat tabel media untuk platform FlipPlay.
     */
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique(); // Judul wajib dan unik
            $table->enum('type', ['movie', 'music']); // Jenis media
            $table->string('genre'); // Kategori / genre media
            $table->integer('duration'); // Durasi dalam menit
            $table->integer('release_year'); // Tahun rilis
            
            // Kolom khusus Film (nullable jika bertipe music)
            $table->string('director')->nullable();
            $table->string('resolution')->nullable(); // contoh: 4K UHD, 1080p FHD
            
            // Kolom khusus Musik (nullable jika bertipe movie)
            $table->string('artist')->nullable();
            $table->string('album')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};

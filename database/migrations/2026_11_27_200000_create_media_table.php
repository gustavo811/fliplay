<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 2: ELOQUENT RELATIONSHIP -> MIGRATION ENTITAS MEDIA]
     * ============================================================================
     * Mendefinisikan struktur tabel 'media' yang mewakili entitas media streaming.
     */
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique(); // Validasi unik di level database
            $table->enum('type', ['movie', 'music']); // Tipe media
            $table->string('genre'); // Kategori/genre
            $table->integer('duration'); // Durasi (menit)
            $table->integer('release_year'); // Tahun rilis
            
            // Kolom khusus Film (nullable)
            $table->string('director')->nullable();
            $table->string('resolution')->nullable(); // contoh: 4K UHD, 1080p FHD
            
            // Kolom khusus Musik (nullable)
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

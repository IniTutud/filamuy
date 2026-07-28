<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_images', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Item (Jika Item dihapus, semua fotonya ikut terhapus)
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            
            $table->string('image_path');               // Tempat simpan nama/path file gambar
            $table->boolean('is_primary')->default(false); // Penanda foto utama/thumbnail
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_images');
    }
};
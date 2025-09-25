<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id(); // Kolom ID otomatis
            $table->string('title'); // Untuk 'Judul Artikel'
            $table->string('category'); // Untuk 'Kategori' (misal: IoT Technology)
            $table->text('content'); // Untuk 'Isi Artikel'
            $table->string('image_url')->nullable(); // Untuk URL gambar, bisa dikosongkan
            $table->timestamps(); // Kolom 'created_at' dan 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};

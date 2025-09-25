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
        Schema::create('events', function (Blueprint $table) {
            $table->id(); // Kolom ID otomatis
            $table->string('name'); // Untuk 'Nama Event'
            $table->date('event_date'); // Untuk 'Tanggal'
            $table->string('location'); // Untuk 'Lokasi'
            $table->text('description')->nullable(); // Untuk 'Deskripsi Event', bisa dikosongkan
            $table->timestamps(); // Kolom 'created_at' dan 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};

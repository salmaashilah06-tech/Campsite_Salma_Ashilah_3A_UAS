<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dijalankan saat: php artisan migrate
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();                            // ID kategori
            $table->string('name', 100);             // Nama kategori
            $table->text('description')->nullable(); // Deskripsi kategori
            $table->timestamps();                    // Waktu dibuat dan diperbarui
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

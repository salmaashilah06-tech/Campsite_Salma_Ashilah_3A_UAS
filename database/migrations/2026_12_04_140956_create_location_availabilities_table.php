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
        Schema::create('location_availabilities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('location_id')
                  ->constrained('locations')
                  ->onDelete('cascade');             // Relasi ke lokasi camping

            $table->date('date');                    // Tanggal ketersediaan
            $table->integer('available_slots');      // Jumlah slot tersedia

            $table->unique(['location_id', 'date']); // Satu data per lokasi dan tanggal

            $table->timestamps();
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('location_availabilities');
    }
};

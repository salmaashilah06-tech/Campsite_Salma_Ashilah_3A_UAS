<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel check_ins sebelumnya hanya berisi id dan timestamps (kosong),
     * jadi dibuat ulang dengan struktur yang sama seperti check_outs.
     */
    public function up(): void
    {
        Schema::dropIfExists('check_ins');

        Schema::create('check_ins', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                  ->unique()
                  ->constrained('bookings')
                  ->onDelete('cascade');              // Relasi ke pemesanan

            $table->foreignId('verified_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();                   // Admin yang memverifikasi

            $table->dateTime('checked_in_at')->nullable(); // Waktu check-in

            $table->enum('status', [
                'waiting',
                'completed'
            ])->default('waiting');                    // Status check-in

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('check_ins');
    }
};

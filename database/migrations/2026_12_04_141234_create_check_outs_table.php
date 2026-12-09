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
        Schema::create('check_outs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                  ->unique()
                  ->constrained('bookings')
                  ->onDelete('cascade');              // Relasi ke pemesanan

            $table->foreignId('verified_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();                   // Admin yang memverifikasi

            $table->dateTime('checked_out_at')->nullable(); // Waktu check-out

            $table->enum('status', [
                'waiting',
                'completed'
            ])->default('waiting');                    // Status check-out

            $table->timestamps();
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('check_outs');
    }
};

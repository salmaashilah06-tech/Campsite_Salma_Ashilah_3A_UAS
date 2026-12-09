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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                  ->constrained('bookings')
                  ->onDelete('cascade');              // Relasi ke pemesanan

            $table->string('payment_method');         // Metode pembayaran
            $table->decimal('amount', 12, 2);         // Jumlah pembayaran
            $table->string('payment_proof')->nullable(); // Bukti pembayaran

            $table->enum('status', [
                'pending',
                'verified',
                'rejected'
            ])->default('pending');                    // Status pembayaran

            $table->timestamps();
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

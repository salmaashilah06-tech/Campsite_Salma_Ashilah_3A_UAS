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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');              // Relasi ke pengunjung

            $table->foreignId('location_id')
                  ->constrained('locations')
                  ->onDelete('restrict');             // Relasi ke lokasi camping

            $table->string('booking_code')->unique(); // Kode pemesanan
            $table->date('check_in_date');            // Tanggal kedatangan
            $table->date('check_out_date');           // Tanggal kepulangan
            $table->integer('guest_count');           // Jumlah pengunjung
            $table->integer('slot_count')->default(1);// Jumlah slot dipesan
            $table->decimal('total_price', 12, 2);    // Total biaya pemesanan
            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled',
                'completed'
            ])->default('pending');                    // Status pemesanan

            $table->text('notes')->nullable();        // Catatan tambahan

            $table->timestamps();
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

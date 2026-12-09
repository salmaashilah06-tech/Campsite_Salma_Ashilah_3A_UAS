<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('booking_id')
                ->nullable()
                ->after('id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            $table->string('payment_method')->nullable();

            $table->decimal('amount', 12, 2)->default(0);

            $table->string('payment_proof')->nullable();

            $table->enum('status', [
                'pending',
                'verified',
                'rejected'
            ])->default('pending');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['booking_id']);

            $table->dropColumn([
                'booking_id',
                'payment_method',
                'amount',
                'payment_proof',
                'status'
            ]);
        });
    }
};

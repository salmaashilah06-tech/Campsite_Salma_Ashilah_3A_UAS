<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('check_outs', function (Blueprint $table) {
            $table->foreignId('booking_id')
                ->nullable()
                ->after('id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            $table->foreignId('verified_by')
                ->nullable()
                ->after('booking_id')
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('checked_out_at')->nullable();

            $table->enum('status', [
                'waiting',
                'completed',
                'rejected'
            ])->default('waiting');
        });
    }

    public function down(): void
    {
        Schema::table('check_outs', function (Blueprint $table) {
            $table->dropForeign(['booking_id']);
            $table->dropForeign(['verified_by']);

            $table->dropColumn([
                'booking_id',
                'verified_by',
                'checked_out_at',
                'status'
            ]);
        });
    }
};
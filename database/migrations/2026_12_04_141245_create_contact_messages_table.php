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
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();                   // Relasi ke pengguna

            $table->string('name', 100);              // Nama pengirim
            $table->string('email');                  // Email pengirim
            $table->string('subject')->nullable();    // Subjek pesan
            $table->text('message');                  // Isi pesan

            $table->enum('status', [
                'unread',
                'read'
            ])->default('unread');                     // Status pesan

            $table->timestamps();
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};

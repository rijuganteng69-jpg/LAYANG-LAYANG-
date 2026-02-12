<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();

            // Relasi ke user (yang mendaftar)
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Data peserta
            $table->string('name');
            $table->string('team_name')->nullable();
            $table->string('origin'); // asal daerah
            $table->string('phone');

            // Kategori lomba
            $table->foreignId('category_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Bukti pembayaran
            $table->string('payment_proof')->nullable();

            // Status pendaftaran
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};

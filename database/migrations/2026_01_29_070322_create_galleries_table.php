<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();

            // Judul kegiatan (contoh: Pembukaan, Lomba Layangan, Penutupan)
            $table->string('title');

            // Tanggal kegiatan
            $table->date('date');

            // Waktu mulai & selesai
            $table->time('start_time');
            $table->time('end_time')->nullable();

            // Deskripsi kegiatan
            $table->text('description')->nullable();

            // Lokasi (opsional, kalau beda-beda)
            $table->string('location')->nullable();

            // Status jadwal (aktif / nonaktif)
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};

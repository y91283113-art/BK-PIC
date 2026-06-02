<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();

        // RELASI
        $table->foreignId('siswa_id')->constrained()->cascadeOnDelete();
        $table->foreignId('guru_id')->constrained()->cascadeOnDelete();

        // DATA BOOKING
        $table->date('tanggal');
        $table->time('jam');
        $table->text('keluhan');

        // STATUS
        $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending');

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

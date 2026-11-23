<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('peminjaman')) {
            Schema::create('peminjaman', function (Blueprint $table) {
                $table->id();
                // Sesuaikan dengan foreign key ke tabel pengguna dan alat
                $table->foreignId('pengguna_id')->constrained('pengguna')->onDelete('cascade');
                $table->foreignId('alat_id')->constrained('alat')->onDelete('cascade');
                $table->dateTime('tanggal_pinjam');
                $table->dateTime('tanggal_kembali')->nullable();
                $table->string('status')->default('pending'); // contoh status: pending, disetujui, dikembalikan
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
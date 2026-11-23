<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ukm')) {
            Schema::create('ukm', function (Blueprint $table) { // Ubah jadi 'ukms' jika di model pakai 'ukms', atau biarkan 'ukm' sesuai kebutuhan
                $table->id();
                $table->string('nama_ukm')->unique()->nullable();
                $table->string('email_ukm')->unique()->nullable();
                $table->unsignedBigInteger('admin_id')->unique()->nullable();
                $table->string('lokasi')->nullable();
                $table->string('no_telepon', 20)->nullable(); // Langsung masuk sini
                $table->text('deskripsi')->nullable();
                $table->string('logo')->nullable();
                $table->string('foto_sampul')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ukm');
    }
};
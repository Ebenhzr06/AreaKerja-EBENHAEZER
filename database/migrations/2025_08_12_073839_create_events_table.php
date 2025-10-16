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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->enum('status', ['buka', 'tutup'])->nullable();
            $table->string('judul')->nullable();
            $table->string('image')->nullable();
            $table->dateTime('pendaftaran')->nullable(); // penutupan pendaftaran
            $table->unsignedInteger('quota')->nullable();
            $table->time('mulai')->nullable();
            $table->time('selesai')->nullable();
            $table->dateTime('tanggal')->nullable();
            $table->longText('isi')->nullable();
            $table->string('lokasi')->nullable();
            $table->json('daftar_kegiatan')->nullable(); // simpan array kegiatan

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};

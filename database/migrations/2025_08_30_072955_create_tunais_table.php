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
        Schema::create('tunais', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('nomor_refrensi');
            $table->string('transaksi');
            $table->string('nama_perusahaan');
            $table->string('bank');
            $table->unsignedBigInteger('jumlah_tunai');
            $table->enum('status', ['Pending', 'Success']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tunais');
    }
};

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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role',['Admin','Nonuser'])->default('Nonuser');
            $table->string('nama_lengkap')->nullable();
            $table->integer('no_tlp')->nullable();

            $table->char('provinsi' )->nullable();
            $table->char('kabupaten' )->nullable();
            $table->char('kecamatan' )->nullable();
            $table->char('desa')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('image')->nullable();
            $table->text('alamat')->nullable();

            $table->text('detailalamat')->nullable();
            $table->text('alamatlengkap')->nullable();

            $table->text('deskripsi_diri')->nullable();
            $table->longText('pendidikan')->nullable();
            $table->longText('organisasi')->nullable();
            $table->longText('pengalaman_kerja')->nullable();
            $table->longText('skill')->nullable();

            $table->enum('gender',['Laki-Laki','Perempuan '])->nullable();
            $table->date('tanggal_lahir')->nullable();

            $table->bigInteger('minimal_gaji' )->nullable();
            $table->bigInteger('maksimal_gaji' )->nullable();

            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable(); // Diperbaiki penulisannya
            $table->string('website')->nullable();
            $table->string('twitter')->nullable();

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

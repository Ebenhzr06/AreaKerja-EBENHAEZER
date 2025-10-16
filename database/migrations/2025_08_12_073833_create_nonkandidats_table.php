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
        Schema::create('nonkandidats', function (Blueprint $table) {
            $table->id();
            // $table->string('id_pelamar')->unique();
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('skill');
            $table->string('pendidikan');
            $table->text('alamat')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nonkandidats');
    }
};

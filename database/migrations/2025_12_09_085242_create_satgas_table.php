<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('satgas', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->unsignedBigInteger('user_id')->unique();

            // Biodata Satgas
            $table->string('nama');
            $table->string('email');
            $table->string('no_wa')->nullable();
            $table->string('jabatan')->nullable();

            // Jenis penanganan kasus
            $table->string('penanganan')->nullable();
            // contoh: Bullying, Kekerasan Seksual, Diskriminasi

            $table->timestamps();

            // Foreign key users
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('satgas');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id('id_pengaduan');

            $table->string('nama_pelapor');
          $table->string('id_pelapor', 20);
            $table->string('email')->nullable();
            $table->string('no_hp', 20)->nullable();

            $table->string('jenis_kekerasan');
            $table->string('lokasi_kejadian');
            $table->text('deskripsi_kejadian');

            $table->enum('status', ['Pending', 'Disetujui', 'Ditolak'])->default('Pending');

            $table->date('tanggal_lapor')->nullable();
            $table->date('tanggal_penindakan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};

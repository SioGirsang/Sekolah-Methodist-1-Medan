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
    Schema::table('pengaduan', function (Blueprint $table) {
        $table->enum('status_admin', ['Pending', 'Disetujui', 'Ditolak'])
              ->default('Pending');

        $table->enum('status_satgas', ['Menunggu', 'Diterima', 'Ditolak'])
              ->default('Menunggu');

        $table->dateTime('tanggal_pertemuan')->nullable();
        $table->string('lokasi_pertemuan')->nullable();
        $table->text('catatan_pertemuan')->nullable();
    });
}

public function down(): void
{
    Schema::table('pengaduan', function (Blueprint $table) {
        $table->dropColumn([
            'status_admin',
            'status_satgas',
            'tanggal_pertemuan',
            'lokasi_pertemuan',
            'catatan_pertemuan'
        ]);
    });
}

};

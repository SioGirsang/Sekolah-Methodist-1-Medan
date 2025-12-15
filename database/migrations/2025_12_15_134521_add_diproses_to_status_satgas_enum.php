<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->enum('status_satgas', ['Menunggu', 'Diterima', 'Ditolak', 'Diproses'])
                  ->default('Menunggu')
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->enum('status_satgas', ['Menunggu', 'Diterima', 'Ditolak'])
                  ->default('Menunggu')
                  ->change();
        });
    }
};

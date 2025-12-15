     <?php

     use Illuminate\Database\Migrations\Migration;
     use Illuminate\Database\Schema\Blueprint;
     use Illuminate\Support\Facades\Schema;

     return new class extends Migration
     {
         public function up(): void
         {
             Schema::table('pengaduan', function (Blueprint $table) {
                 // Kolom untuk Step 1: Identitas Pelapor
                 $table->enum('kategori_pelapor', ['Korban', 'Saksi'])->nullable();
                 $table->enum('status_pelapor', ['Mahasiswa', 'Dosen', 'Tenaga Pendidikan'])->nullable();
                 $table->enum('jenis_identitas', ['NIM', 'NIP', 'Nomor Induk Dosen'])->nullable();
                 $table->string('nomor_identitas')->nullable();

                 // Kolom untuk Step 2: Identitas Terlapor
                 $table->enum('status_terlapor', ['Mahasiswa', 'Dosen', 'Tenaga Pendidikan'])->nullable();
                 $table->string('nama_terlapor')->nullable();
                 $table->text('ciri_terlapor')->nullable();

                 // Kolom untuk Step 3: Peristiwa Kejadian
                 $table->string('periode_kejadian')->nullable();  // Periode peristiwa
                 $table->string('bukti')->nullable();  // Path file bukti
             });
         }

         public function down(): void
         {
             Schema::table('pengaduan', function (Blueprint $table) {
                 $table->dropColumn([
                     'kategori_pelapor',
                     'status_pelapor',
                     'jenis_identitas',
                     'nomor_identitas',
                     'status_terlapor',
                     'nama_terlapor',
                     'ciri_terlapor',
                     'periode_kejadian',
                     'bukti'
                 ]);
             });
         }
     };
     
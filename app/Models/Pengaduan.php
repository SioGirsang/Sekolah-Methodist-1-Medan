<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'pengaduan';

    protected $primaryKey = 'id_pengaduan';

    public $incrementing = true;

   protected $fillable = [
    'nama_pelapor',
    'id_pelapor',
    'email',
    'no_hp',
    'jenis_kekerasan',
    'lokasi_kejadian',
    'deskripsi_kejadian',
    'status_admin',
    'status_satgas',
    'tanggal_lapor',
    'tanggal_penindakan',
    'kategori_pelapor',
    'status_pelapor',
    'jenis_identitas',
    'nomor_identitas',
    'status_terlapor',
    'nama_terlapor',
    'ciri_terlapor',
    'periode_kejadian',
    'bukti',

    'satgas_id',
    'tanggal_pertemuan',
    'lokasi_pertemuan',
    'catatan_pertemuan',
];
    public function satgas()
    {
        return $this->belongsTo(Satgas::class, 'satgas_id');
    }

protected $casts = [
    'tanggal_pertemuan' => 'datetime',
   
];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Satgas extends Model
{
    use HasFactory;

    protected $table = 'satgas';

    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'no_wa',
        'jabatan',
        'penanganan',
    ];

    // Relasi ke tabel users
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke aduan (satu satgas bisa menangani banyak aduan)
    public function aduan()
    {
        return $this->hasMany(Pengaduan::class, 'satgas_id', 'id');
    }
}

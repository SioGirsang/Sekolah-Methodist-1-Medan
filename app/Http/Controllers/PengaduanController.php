<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Satgas;  // TAMBAHKAN: Import Satgas
use Illuminate\Http\Request;

class PengaduanController extends Controller
{

    public function index()
    {
        $aduan = Pengaduan::orderBy('tanggal_lapor', 'desc')->get();
        return view('admin.aduan', compact('aduan'));
    }

    public function show($id)
    {
        $data = Pengaduan::findOrFail($id);
        return view('admin.detail_aduan', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelapor' => 'required',
            'id_pelapor' => 'required',
            'email' => 'required|email',
            'no_hp' => 'required',
            'jenis_kekerasan' => 'required',
            'lokasi_kejadian' => 'required',
            'deskripsi_kejadian' => 'required',
        ]);

        Pengaduan::create([
            'nama_pelapor' => $request->nama_pelapor,
            'id_pelapor' => $request->nim,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'jenis_kekerasan' => $request->jenis_kekerasan,
            'lokasi_kejadian' => $request->lokasi_kejadian,
            'deskripsi_kejadian' => $request->deskripsi_kejadian,
            'status' => 'Pending',
            'tanggal_lapor' => now(),
        ]);

        return redirect()->back()->with('success', 'Aduan berhasil dikirim!');
    }

    // GANTI NAMA METHOD: Dari updateStatus menjadi update (untuk sesuai route)
    public function update(Request $request, $id)
    {
        $data = Pengaduan::findOrFail($id);

        $data->update([
            'status_admin' => $request->status,
            'tanggal_penindakan' => $request->status === 'Disetujui' ? now() : null
        ]);

        return redirect()->back()->with('success', 'Status admin berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Pengaduan::destroy($id);
        return redirect()->back()->with('success', 'Aduan berhasil dihapus!');
    }

    // PERBAIKI: Gunakan Satgas::all() bukan SatgasController::all()
    public function pilihSatgas($id)
    {
        $aduan = Pengaduan::findOrFail($id);
        $satgas = Satgas::all();  // Ambil semua satgas

        return view('admin.aduan.pilih_satgas', compact('aduan', 'satgas'));
    }

    public function assignSatgas(Request $request, $id)
{
    $request->validate([
        'satgas_id' => 'required|exists:satgas,id',
    ]);

    $aduan = Pengaduan::findOrFail($id);
    $aduan->satgas_id = $request->satgas_id;
    $aduan->status_admin = 'Disetujui';
   $aduan->status_satgas = 'Menunggu';
    $aduan->save();

    return redirect()->route('admin.aduan.detail', $id)
        ->with('success', 'Aduan berhasil diteruskan ke satgas.');
}
}

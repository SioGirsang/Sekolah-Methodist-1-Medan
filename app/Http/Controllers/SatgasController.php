<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\JadwalPertemuanMail;

class SatgasController extends Controller
{
    public function daftar()
    {
        // Ambil aduan yang ditugaskan ke satgas login berdasarkan satgas_id
        $aduan = Pengaduan::where('satgas_id', auth()->user()->satgas->id ?? null)
            ->where('status_admin', 'Disetujui')
            ->get();

        return view('satgas.daftar_pengaduan', compact('aduan'));
    }

    public function terima($id)
    {
        return redirect()->route('satgas.jadwal.form', $id);
    }


    public function tolak($id)
    {
        Pengaduan::findOrFail($id)->update([
            'status_satgas' => 'Ditolak'
        ]);
        return redirect()->route('satgas.daftar')->with('success', 'Pengaduan ditolak oleh satgas.');
    }

    public function formJadwal($id)
    {
        $data = Pengaduan::findOrFail($id);
        return view('satgas.form_jadwal', compact('data'));
    }

    // TAMBAHKAN METHOD INI: Untuk dashboard satgas
    public function index()
    {
        // Hitung statistik berdasarkan status_satgas
        $total = Pengaduan::where('status_admin', 'Disetujui')->count();  // Total pengaduan yang disetujui admin
        $diproses = Pengaduan::where('status_satgas', 'Diproses')->count();  // Sedang diproses satgas
        $selesai = Pengaduan::where('status_satgas', 'Selesai')->count();  // Selesai (sesuaikan dengan status yang Anda gunakan)

        // Kembalikan view dengan data
        return view('satgas.dashboard', compact('total', 'diproses', 'selesai'));
    }
    public function simpanJadwal(Request $request, $id)

    {

        $request->validate([

        'tanggal_pertemuan' => 'required|date_format:Y-m-d\TH:i', 

        'lokasi_pertemuan' => 'required|string',

        'catatan_pertemuan' => 'nullable|string',

    ]);


        $pengaduan = Pengaduan::where('id_pengaduan', $id)

            ->where('satgas_id', auth()->user()->satgas->id)

            ->firstOrFail();


        $pengaduan->update([

            'tanggal_pertemuan' => $request->tanggal_pertemuan,

            'lokasi_pertemuan' => $request->lokasi_pertemuan,

            'catatan_pertemuan' => $request->catatan_pertemuan,

            'status_satgas' => 'Diterima',

        ]);


        // TAMBAHKAN: Kirim email jika diperlukan (pindahkan sebelum return)

        // Mail::to($pengaduan->email)->send(new JadwalPertemuanMail($pengaduan));


        return redirect()->route('satgas.daftar')

            ->with('success', 'Jadwal pertemuan berhasil ditetapkan.');
    }





    public function jadwal()
    {
        $satgasId = auth()->user()->satgas->id;

        $jadwal = Pengaduan::where('satgas_id', $satgasId)
            ->whereNotNull('tanggal_pertemuan')
            ->orderBy('tanggal_pertemuan', 'asc')
            ->get();

        return view('satgas.jadwal', compact('jadwal'));
    }

    public function editJadwal($id)
    {
        $data = Pengaduan::where('id_pengaduan', $id)
            ->where('satgas_id', auth()->user()->satgas->id)
            ->firstOrFail();

        return view('satgas.edit_jadwal', compact('data'));
    }

    public function updateJadwal(Request $request, $id)

    {

       $request->validate([

        'tanggal_pertemuan' => 'required|date_format:Y-m-d\TH:i',

        'lokasi_pertemuan' => 'required|string',

        'catatan_pertemuan' => 'nullable|string',

    ]);

        $data = Pengaduan::where('id_pengaduan', $id)

            ->where('satgas_id', auth()->user()->satgas->id)

            ->firstOrFail();


        $data->update([

            'tanggal_pertemuan' => $request->tanggal_pertemuan,

            'lokasi_pertemuan' => $request->lokasi_pertemuan,

            'catatan_pertemuan' => $request->catatan_pertemuan,

        ]);


        return redirect()

            ->route('satgas.jadwal')

            ->with('success', 'Jadwal pertemuan berhasil diperbarui.');
    }
}

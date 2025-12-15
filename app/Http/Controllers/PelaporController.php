<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Berita;

class PelaporController extends Controller
{
    public function dashboard()
{
   return view('pelapor.dashboard');
}

    // ============================
    // STEP 1
    // ============================
    public function formStep1()
    {
        return view('pelapor.form.step1');
    }

    public function step1Post(Request $request)
{
    $request->validate([
        'nama_pelapor' => 'required',
        'kategori_pelapor' => 'required',
        'status_pelapor' => 'required',
        'jenis_identitas' => 'required',
        'nomor_identitas' => 'required',
        'no_hp' => 'required',
        'email' => 'required|email|in:' . auth()->user()->email,  // Pastikan email sama dengan auth
    ]);

    session([
        'form_pelapor' => $request->all()
    ]);

    return redirect()->route('pelapor.form.step2');
}

    // ============================
    // STEP 2
    // ============================
    public function formStep2()
    {
        if (!session()->has('form_pelapor')) {
            return redirect()->route('pelapor.form');
        }

        return view('pelapor.form.step2');
    }

   public function step2Post(Request $request)
{
    $request->validate([
        'status_terlapor' => 'required',
        'nama_terlapor' => 'required',
        'ciri_terlapor' => 'required',
        'jenis_kekerasan' => 'required',  // TAMBAHKAN: Validasi jenis_kekerasan
    ]);

    session([
        'form_terlapor' => $request->all()
    ]);

    return redirect()->route('pelapor.form.step3');
}

    // ============================
    // STEP 3
    // ============================
    public function formStep3()
    {
        if (!session()->has('form_pelapor') || !session()->has('form_terlapor')) {
            return redirect()->route('pelapor.form');
        }

        return view('pelapor.form.step3');
    }

        public function step3Post(Request $request)
{
    $request->validate([
        'periode' => 'required',
        'lokasi' => 'required',
        'kronologi' => 'required',
        'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    // Ambil session
    $dataPelapor  = session('form_pelapor');
    $dataTerlapor = session('form_terlapor');

    // Upload file
    $buktiPath = null;
    if ($request->hasFile('bukti')) {
        $buktiPath = $request->file('bukti')->store('bukti', 'public');
    }

    // SIMPAN KE DATABASE
    $pengaduan = \App\Models\Pengaduan::create([
        // Step 1
        'nama_pelapor'       => $dataPelapor['nama_pelapor'],
        'kategori_pelapor'   => $dataPelapor['kategori_pelapor'],
        'status_pelapor'     => $dataPelapor['status_pelapor'],
        'jenis_identitas'    => $dataPelapor['jenis_identitas'],
        'nomor_identitas'    => $dataPelapor['nomor_identitas'],
        'id_pelapor'         => $dataPelapor['nomor_identitas'],
        'no_hp'              => $dataPelapor['no_hp'],
        'email'              => $dataPelapor['email'],

        // Step 2
        'status_terlapor'    => $dataTerlapor['status_terlapor'],
        'nama_terlapor'      => $dataTerlapor['nama_terlapor'],
        'ciri_terlapor'      => $dataTerlapor['ciri_terlapor'],
        'jenis_kekerasan'    => $dataTerlapor['jenis_kekerasan'],

        // Step 3
        'periode_kejadian'   => $request->periode,
        'lokasi_kejadian'    => $request->lokasi,
        'deskripsi_kejadian' => $request->kronologi,
        'bukti'              => $buktiPath,

        'status_admin'       => 'Pending',
        'status_satgas'      => 'Menunggu',
        'tanggal_lapor'      => now(),
    ]);

    // Hapus session form
    session()->forget(['form_pelapor', 'form_terlapor']);

    // Redirect ke halaman sukses sambil membawa ID
    return redirect()->route('pelapor.form.sukses', [
        'id' => $pengaduan->id_pengaduan
    ]);
}

    // Method formSukses (untuk route pelapor.form.sukses)
    public function formSukses($id)
{
    return view('pelapor.form.sukses', [
        'id_pengaduan' => $id
    ]);
}


    public function riwayat()
{
    // Gunakan email dari user yang login, bukan dari form
    $pengaduan = \App\Models\Pengaduan::where('email', auth()->user()->email)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('pelapor.riwayat.index', compact('pengaduan'));
}

    public function riwayatDetail($id)
    {
        $data = \App\Models\Pengaduan::where('id_pengaduan', $id)
            ->where('email', auth()->user()->email)
            ->firstOrFail();

        return view('pelapor.riwayat.detail', compact('data'));
    }
    public function index()
{
    $beritaSatgas = Berita::where('kategori', 'satgas')
        ->latest()
        ->take(5)
        ->get();

    return view('user.dashboard', compact('beritaSatgas'));
}

}

<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Berita;

class BeritaController extends Controller
{
    /**
     * ================================
     * HALAMAN /berita
     * ================================
     * Menampilkan semua berita:
     * - kategori umum
     * - kategori satgas
     */
    public function index()
    {
        $berita = Berita::where('status', 'publish')
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('user.berita.index', compact('berita'));
    }

    /**
     * ================================
     * DETAIL BERITA (BERDASARKAN SLUG)
     * ================================
     */
    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)
            ->where('status', 'publish')
            ->firstOrFail();

        return view('user.berita.show', compact('berita'));
    }

    /**
     * ================================
     * DATA BERITA UNTUK DASHBOARD USER
     * (SLIDESHOW SATGAS)
     * ================================
     */
    public static function beritaSatgas()
    {
        return Berita::where('kategori', 'satgas')
            ->where('status', 'publish')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    /**
     * ================================
     * HALAMAN BERANDA (/)
     * ================================
     * Menampilkan berita satgas untuk slideshow
     */
    public function beranda()
    {
        $beritaSatgas = self::beritaSatgas();  // Menggunakan method static yang sudah ada

        return view('user.index', compact('beritaSatgas'));
    }
}

@extends('layout.user.app')

@section('title', 'Berita Satgas PPKPT')

@section('content')

<style>
/* ===== WRAPPER ===== */
.berita-wrapper {
    padding: 90px 4%;
}

/* ===== HEADER ===== */
.berita-header {
    text-align: center;
    margin-bottom: 50px;
}

.berita-header h2 {
    font-size: 34px;
    color: #0D3B66;
    margin-bottom: 10px;
}

.berita-header p {
    font-size: 15px;
    color: #475569;
}

/* ===== GRID ===== */
.berita-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
    gap: 40px;
}


/* ===== CARD ===== */
.berita-card {
    background: linear-gradient(145deg, #ffffff, #f1f5ff);
    border-radius: 24px;
    overflow: hidden;
    box-shadow:
        0 18px 40px rgba(0, 0, 0, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.85);
    transition: all 0.4s ease;
    position: relative;
    border: 1px solid rgba(13, 59, 102, 0.08);
}

.berita-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(
        circle at top left,
        rgba(255, 255, 255, 0.6),
        transparent 60%
    );
    opacity: 0;
    transition: opacity 0.4s ease;
    pointer-events: none;
}

.berita-card:hover::before {
    opacity: 1;
}

.berita-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 30px 65px rgba(0, 0, 0, 0.15);
}

/* ===== IMAGE ===== */
.berita-thumb {
    height: 190px;
    overflow: hidden;
}

.berita-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.45s ease;
}

.berita-card:hover img {
    transform: scale(1.07);
}

/* ===== CONTENT ===== */
.berita-content {
    padding: 22px 22px 26px;
}

.berita-badge {
    display: inline-block;
    padding: 5px 14px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 20px;
    background: #0D3B66;
    color: white;
    margin-bottom: 12px;
}

.berita-badge.umum {
    background: #64748b;
}

.berita-content h4 {
    font-size: 19px;
    color: #0D3B66;
    margin: 10px 0 12px;
    line-height: 1.4;
}

.berita-content p {
    font-size: 14px;
    color: #374151;
    line-height: 1.7;
}

/* ===== LINK ===== */
.berita-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 16px;
    color: #0D3B66;
    font-weight: 600;
    text-decoration: none;
    transition: gap 0.3s ease;
}

.berita-link:hover {
    gap: 12px;
}

/* ===== EMPTY ===== */
.berita-empty {
    grid-column: 1 / -1;
    text-align: center;
    color: #6b7280;
    font-style: italic;
}

/* ===== PAGINATION ===== */
.pagination {
    justify-content: center;
    margin-top: 45px;
}
</style>

<div class="berita-wrapper">

    <!-- HEADER -->
    <div class="berita-header">
        <h2>Berita & Informasi Satgas PPKPT</h2>
        <p>
            Informasi terkini mengenai kegiatan, kebijakan,
            dan edukasi pencegahan kekerasan.
        </p>
    </div>

    <!-- GRID -->
    <div class="berita-grid">
        @forelse($berita as $item)
            <div class="berita-card">

                <!-- THUMB -->
                <div class="berita-thumb">
                    @if($item->thumbnail)
                        <img src="{{ asset('storage/' . $item->thumbnail) }}"
                             alt="{{ $item->judul }}">
                    @else
                        <img src="{{ asset('assets/img/default-thumbnail.png') }}"
                             alt="Thumbnail Default">
                    @endif
                </div>

                <!-- CONTENT -->
                <div class="berita-content">

                    <span class="berita-badge {{ $item->kategori != 'satgas' ? 'umum' : '' }}">
                        {{ strtoupper($item->kategori) }}
                    </span>

                    <h4>{{ $item->judul }}</h4>

                    <p>
                        {{ Str::limit(strip_tags($item->isi), 100) }}
                    </p>

                    <a href="{{ route('berita.show', $item->slug) }}"
                       class="berita-link">
                        Baca Selengkapnya
                        <span>→</span>
                    </a>

                </div>
            </div>
        @empty
            <div class="berita-empty">
                Belum ada berita yang dipublikasikan.
            </div>
        @endforelse
    </div>

    <!-- PAGINATION -->
    <div>
        {{ $berita->links() }}
    </div>

</div>


    {{-- ================= PRE FOOTER ================= --}}
    <section class="pre-footer">

        <div class="pre-footer-grid">

            {{-- BRAND --}}
            <div>
                <h4>Satgas PPKPT</h4>
                <p>
                    Website Resmi Satgas Pencegahan dan Penanganan Kekerasan
                    di Universitas Methodist Indonesia.
                </p>

                <div class="footer-social">
                    <a href="#">
                        <div class="logo">
                            <img src="{{ asset('assets/img/fb.png') }}">
                        </div>
                    </a>
                    <a href="#">
                        <div class="logo">
                            <img src="{{ asset('assets/img/ig.png') }}">
                        </div>
                    </a>
                    <a href="#">
                        <div class="logo">
                            <img src="{{ asset('assets/img/yt.png') }}">
                        </div>
                    </a>
                </div>
            </div>

            {{-- TAUTAN TERKAIT --}}
            <div>
                <h4>Tautan Terkait</h4>
                <ul>
                    <li><a href="https://www.methodist.ac.id/home.do">Website Universitas</a></li>
                    <li><a href="https://kemendikdasmen.go.id/">Kemendikbudristek</a></li>
                    <li><a href="https://kemdiktisaintek.go.id/">Portal Sahabat</a></li>
                    <li><a href="https://www.lapor.go.id/">Layanan LAPOR!</a></li>
                </ul>
            </div>

            {{-- KEBIJAKAN --}}
            <div>
                <h4>Kebijakan</h4>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Disclaimer</a></li>
                    <li><a href="#">Terms & Conditions</a></li>

                    </li>
                </ul>
            </div>

            {{-- HUBUNGI KAMI --}}
            <div class="contact-box">
                <h4>Hubungi Kami</h4>

                <div class="contact-item">
                    📍 Universitas Methodist Indonesia<br>
                    Medan, Sumatera Utara
                </div>

                <div class="contact-item">
                    📞 (061) 123456
                </div>

                <div class="contact-item">
                    ✉️ satgasppkpt@methodist.ac.id
                </div>

                <div class="footer-cta">
                    @auth
                <a href="{{ route('pelapor.dashboard') }}" class="primary" >
                    ⚠️ Buat Laporan
                </a>
            @endauth
                    <a href="#" class="secondary">💬 Konsultasi</a>
                </div>
            </div>

        </div>

    </section>

    {{-- ================= FOOTER ================= --}}
    <footer>
        <p>
            &copy; 2026
            <span class="footer-bold">Satgas PPKPT - Universitas Methodist Indonesia</span>.
            <span class="footer-fade">All Rights Reserved. | Made By Saputra</span>
        </p>
    </footer>

@endsection

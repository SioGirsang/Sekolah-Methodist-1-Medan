@extends('layout.user.app')

@section('title', 'Dashboard Pelapor')

@section('content')


<!-- HERO -->
<section class="dashboard-hero">
    <h2>Dashboard Pelapor</h2>
    <p>
        Satgas PPKPT Universitas Methodist Indonesia menyediakan ruang aman bagi
        sivitas akademika dan masyarakat kampus untuk melaporkan dugaan kekerasan.
        Setiap laporan ditangani secara rahasia, profesional, dan berkeadilan.
    </p>
</section>

<!-- ACTION -->
<section class="dashboard-actions">
    <div class="action-grid">

        <div class="action-card">
            <div class="action-icon">
                <i class="fa-solid fa-file-pen"></i>
            </div>
            <h3>Form Aduan</h3>
            <p>
                Sampaikan laporan Anda dengan aman dan terstruktur.
                Identitas dan isi laporan akan dijaga kerahasiaannya.
            </p>
            <a href="{{ route('pelapor.form') }}" class="action-btn">
                Buat Laporan
            </a>
        </div>

        <div class="action-card">
            <div class="action-icon">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <h3>Riwayat Pengaduan</h3>
            <p>
                Pantau status laporan yang telah Anda kirim dan
                ikuti proses penanganannya secara transparan.
            </p>
            <a href="{{ route('pelapor.riwayat') }}" class="action-btn">
                Lihat Riwayat
            </a>
        </div>

    </div>
</section>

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

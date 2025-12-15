@extends('layout.user.app')

@section('title', 'Detail Pengaduan')

@section('content')


<div class="detail-wrapper">

    <!-- HEADER -->
    <div class="detail-header">
        <h2>Detail Pengaduan #{{ $data->id_pengaduan }}</h2>

        <div class="status-badges">
            <div class="status">Status Admin: {{ $data->status_admin }}</div>
            <div class="status">Status Satgas: {{ $data->status_satgas }}</div>
        </div>
    </div>

    <!-- GRID -->
    <div class="detail-grid">

        <!-- IDENTITAS PELAPOR -->
        <div class="detail-card">
            <h3>Identitas Pelapor</h3>

            <div class="detail-item">
                <span>Nama</span>
                <strong>{{ $data->nama_pelapor }}</strong>
            </div>

            <div class="detail-item">
                <span>Kategori</span>
                <strong>{{ $data->kategori_pelapor }}</strong>
            </div>

            <div class="detail-item">
                <span>Status</span>
                <strong>{{ $data->status_pelapor }}</strong>
            </div>

            <div class="detail-item">
                <span>Jenis Identitas</span>
                <strong>{{ $data->jenis_identitas }}</strong>
            </div>

            <div class="detail-item">
                <span>No Identitas</span>
                <strong>{{ $data->nomor_identitas }}</strong>
            </div>

            <div class="detail-item">
                <span>No HP</span>
                <strong>{{ $data->no_hp }}</strong>
            </div>

            <div class="detail-item">
                <span>Email</span>
                <strong>{{ $data->email }}</strong>
            </div>
        </div>

        <!-- IDENTITAS TERLAPOR -->
        <div class="detail-card">
            <h3>Identitas Terlapor</h3>

            <div class="detail-item">
                <span>Status</span>
                <strong>{{ $data->status_terlapor }}</strong>
            </div>

            <div class="detail-item">
                <span>Nama</span>
                <strong>{{ $data->nama_terlapor }}</strong>
            </div>

            <div class="detail-item">
                <span>Ciri</span>
                <strong>{{ $data->ciri_terlapor }}</strong>
            </div>
        </div>

        <!-- PERISTIWA -->
        <div class="detail-card">
            <h3>Peristiwa</h3>

            <div class="detail-item">
                <span>Periode</span>
                <strong>{{ $data->periode_kejadian }}</strong>
            </div>

            <div class="detail-item">
                <span>Lokasi</span>
                <strong>{{ $data->lokasi_kejadian }}</strong>
            </div>

            <p class="detail-text">
                {{ $data->deskripsi_kejadian }}
            </p>

            @if($data->bukti)
                <a href="{{ asset('storage/' . $data->bukti) }}" target="_blank" class="bukti-link">
                    Lihat Bukti
                </a>
            @endif
        </div>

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

@extends('layout.user.app')

@section('title', 'Laporan Berhasil Dikirim')

@section('content')
<div style="
    max-width: 600px;
    margin: auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    text-align: center;
">

    <div style="margin-bottom: 20px;">
        <img src="{{ asset('assets/img/LOGO UMI.png') }}"
             width="120"
             alt="Success"
             style="margin-bottom: 15px;">
    </div>

    <h2 style="color: #28a745;">Laporan Berhasil Dikirim!</h2>

    <p style="margin-top: 10px; font-size: 16px; color: #555;">
        Terima kasih telah melaporkan kejadian ini.
        Tim Satgas PPKPT akan segera meninjau laporan Anda.
    </p>

    <p style="font-size: 15px; margin-top: 15px; color:#444;">
        Nomor Laporan Anda:
        <br>
        <strong style="font-size: 22px; color:#000;">
            #{{ $id_pengaduan }}
        </strong>
    </p>

    <div style="margin-top: 30px; display:flex; justify-content:center; gap:10px;">

        <a href="{{ route('pelapor.dashboard') }}"
           style="
             padding: 10px 20px;
             background: #007bff;
             color: white;
             text-decoration: none;
             border-radius: 6px;">
           Kembali ke Dashboard
        </a>

        <a href="{{ route('pelapor.riwayat') }}"
           style="
             padding: 10px 20px;
             background: #17a2b8;
             color: white;
             text-decoration: none;
             border-radius: 6px;">
           Lihat Riwayat
        </a>

        <a href="{{ route('pelapor.form') }}"
           style="
             padding: 10px 20px;
             background: #28a745;
             color: white;
             text-decoration: none;
             border-radius: 6px;">
           Buat Pengaduan Baru
        </a>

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

@extends('layout.user.app')

@section('title', 'Satgas PPKPT - Universitas Methodist Indonesia')

@section('content')

    {{-- ================= SLIDESHOW BERITA ================= --}}
    @if ($beritaSatgas->count())
        <section class="fade-up" style="height:92vh;position:relative;overflow:hidden;">
            @foreach ($beritaSatgas as $i => $berita)
                <a href="{{ route('berita.show', $berita->slug) }}" class="slide"
                    style="display:{{ $i == 0 ? 'block' : 'none' }};
              position:absolute;inset:0;">

                    <img src="{{ asset('storage/' . $berita->thumbnail) }}" style="width:100%;height:100%;object-fit:cover;">

                    <div
                        style="position:absolute;inset:0;
            background:linear-gradient(to top,
            rgba(13,59,102,.85),
            rgba(13,59,102,.25));">
                    </div>

                    <div style="position:absolute;bottom:70px;left:70px;max-width:750px;color:white;">
                        <span
                            style="
                display:inline-block;
                background:#B3C7E6;
                color:#0D3B66;
                padding:6px 18px;
                border-radius:999px;
                font-size:13px;
                font-weight:600;
                margin-bottom:14px;">
                            Berita Satgas
                        </span>

                        <h2 style="font-size:42px;line-height:1.2;">
                            {{ $berita->judul }}
                        </h2>

                        <p style="margin-top:14px;opacity:.95;">
                            {{ Str::limit(strip_tags($berita->isi), 120) }}
                        </p>
                    </div>
                </a>
            @endforeach

            {{-- NAV --}}
            <button onclick="prevSlide()" class="slide-btn left">❮</button>
            <button onclick="nextSlide()" class="slide-btn right">❯</button>
        </section>
    @endif

    {{-- ================= HERO ================= --}}
    <section class="fade-up"
        style="
height:100vh;
display:flex;
align-items:center;
justify-content:center;
text-align:center;
background:
linear-gradient(rgba(13,59,102,.85),rgba(13,59,102,.9)),
url('{{ asset('assets/img/pkkmb.png') }}') center/cover no-repeat;">

        <div style="max-width:850px;color:white;">
            <h1 style="font-size:46px;line-height:1.2;">
                Satgas PPKPT <br>
                Universitas Methodist Indonesia
            </h1>

            <p style="margin-top:22px;font-size:18px;opacity:.95;">
                Mewujudkan lingkungan kampus yang aman, bermartabat,
                dan bebas dari kekerasan.
            </p>

            @auth
                <a href="{{ route('pelapor.dashboard') }}" class="btn-primary" style="margin-top:36px;">
                    Laporkan Sekarang
                </a>
            @endauth
        </div>
    </section>

    {{-- ================= INFO ================= --}}
    <section class="fade-up glass-section" style="padding:120px 20px;">

        <div class="glass-card">

            <h3 style="font-size:30px;color:#0D3B66;">
                Pentingnya Edukasi Pencegahan Kekerasan
            </h3>

            <div class="glass-accent"></div>

            <p style="color:#555;line-height:1.8;font-size:16px;">
                Edukasi pencegahan kekerasan, khususnya kekerasan seksual, merupakan langkah strategis dan
                fundamental dalam membangun lingkungan pendidikan yang aman, inklusif, dan bermartabat bagi
                seluruh civitas akademika. Edukasi yang berkelanjutan membantu individu memahami batasan,
                mengenali bentuk kekerasan, serta mengetahui hak dan mekanisme perlindungan yang tersedia.
            </p>

        </div>

    </section>


    {{-- ================= LOGO ================= --}}
    <section class="fade-up" style="padding:120px 20px;position:relative;">

        <div class="satgas-glow"></div>

        <div class="satgas-card" style="text-align:center;position:relative;z-index:1;">

            <img src="{{ asset('assets/img/LOGO UMI.png') }}" class="satgas-logo">

            <h3 style="margin-top:20px;color:#0D3B66;">
                Satgas PPKPT
            </h3>

            <div class="glass-accent"></div>

            <p style="max-width:650px;margin:auto;color:#555;line-height:1.8;">
                Satgas PPKPT merupakan wujud komitmen Universitas Methodist Indonesia dalam pencegahan dan
                penanganan kekerasan di lingkungan kampus. Satgas berperan sebagai garda terdepan melalui
                edukasi, pendampingan korban, dan sistem pelaporan yang aman, responsif, dan berkeadilan.
            </p>

        </div>

    </section>


    {{-- ================= VIDEO ================= --}}

    <section id="video-edukatif" class="fade-up" style="padding:100px 20px;background:#ffffff;">
        <div style="text-align:center;margin-bottom:60px;">
            <span class="badge">EDUKASI & SOSIALISASI</span>
            <h2 style="margin-top:14px;color:#0D3B66;">
                Video Edukatif
            </h2>
            <p style="max-width:820px;margin:auto;color:#555;line-height:1.7;">
                Materi resmi pencegahan dan penanganan kekerasan
                di lingkungan Universitas Methodist Indonesia.
            </p>
        </div>

        <div
            style="
        max-width:1300px;
        margin:auto;
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
        gap:36px;
    ">

            @php
                $videos = [
                    ['id' => 'N-u4H-vUy0M', 'title' => 'Poin Perubahan Utama Permendikbudristek PPKPT'],
                    ['id' => '5CH5iEFQBec', 'title' => 'Ketentuan Umum PPKPT'],
                    ['id' => 'WBxryCPR0bM', 'title' => 'Bentuk Kekerasan'],
                    ['id' => 'JmhYP9O3eB0', 'title' => 'Strategi Pencegahan & Penanganan'],
                ];
            @endphp

            @foreach ($videos as $video)
                <div class="video-card">

                    <div class="video-wrapper">
                        <iframe src="https://www.youtube.com/embed/{{ $video['id'] }}" allowfullscreen>
                        </iframe>


                    </div>

                    <div style="padding:22px;">
                        <h4 style="margin:0;color:#0D3B66;font-size:16px;line-height:1.4;">
                            {{ $video['title'] }}
                        </h4>
                    </div>

                </div>
            @endforeach

        </div>
    </section>


    {{-- ================= BERITA TERBARU SATGAS ================= --}}
    <section style="padding:90px 20px;background:#f8fafc;">

        <div style="text-align:center;margin-bottom:60px;">
            <span class="badge">BERITA & KEGIATAN</span>

            <h2 style="font-size:34px;color:#0D3B66;margin:18px 0 10px;">
                Berita Terbaru Satgas PPKPT
            </h2>

            <p style="max-width:760px;margin:auto;color:#555;line-height:1.7;">
                Informasi dan dokumentasi kegiatan terbaru Satgas PPKPT
                Universitas Methodist Indonesia
            </p>
        </div>

        @if ($beritaSatgas->count())
            <div
                style="
            max-width:1200px;
            margin:auto;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:36px;
        ">

                @foreach ($beritaSatgas->take(3) as $berita)
                    <a href="{{ route('berita.show', $berita->slug) }}" class="news-card">

                        {{-- Thumbnail --}}
                        <div class="news-thumb">
                            <img src="{{ asset('storage/' . $berita->thumbnail) }}">
                            <span class="news-badge">Kegiatan</span>
                        </div>

                        {{-- Content --}}
                        <div class="news-content">

                            <div class="news-meta">
                                📅 {{ $berita->created_at->format('d M Y') }}
                            </div>

                            <h4>{{ $berita->judul }}</h4>

                            <p class="news-excerpt">
                                {{ Str::limit(strip_tags($berita->isi), 120) }}
                            </p>

                            <span class="news-link">
                                Baca Selengkapnya →
                            </span>

                        </div>
                    </a>
                @endforeach

            </div>

            {{-- BUTTON --}}
            <div style="text-align:center;margin-top:60px;">
                <a href="{{ route('berita.index') }}" class="btn-primary">
                    Lihat Semua Berita
                </a>
            </div>
        @else
            <p style="text-align:center;color:#777;">Belum ada berita tersedia.</p>
        @endif

    </section>

   <section class="sponsor-section">
    <h2>Ayo Ciptakan Lingkungan Kampus yang Nyaman dan Bebas Kekerasan</h2>

    <div class="sponsor-grid">
        <img src="{{ asset('assets/img/kemdikbud.png') }}" alt="Sponsor 1" class="sponsor-logo">
        <img src="{{ asset('assets/img/LOGO UMI.png') }}" alt="Sponsor 2" class="sponsor-logo">
        <img src="{{ asset('assets/img/belmawa.png') }}" alt="Sponsor 3" class="sponsor-logo">
        <img src="{{ asset('assets/img/ppkpt.png') }}" alt="Sponsor 4" class="sponsor-logo">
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

    {{-- ================= SCRIPT SLIDE ================= --}}
    <style>
        .slide-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, .25);
            border: none;
            font-size: 34px;
            color: white;
            padding: 10px 16px;
            cursor: pointer;
            border-radius: 50%;
            transition: .3s;
        }

        .slide-btn:hover {
            background: #B3C7E6;
            color: #0D3B66;
        }

        .slide-btn.left {
            left: 30px;
        }

        .slide-btn.right {
            right: 30px;
        }
    </style>

    <script>
        let slideIndex = 0;
        const slides = document.querySelectorAll('.slide');

        function showSlide(i) {
            slides.forEach(s => s.style.display = 'none');
            slides[i].style.display = 'block';
        }

        function nextSlide() {
            slideIndex = (slideIndex + 1) % slides.length;
            showSlide(slideIndex);
        }

        function prevSlide() {
            slideIndex = (slideIndex - 1 + slides.length) % slides.length;
            showSlide(slideIndex);
        }
        setInterval(nextSlide, 6000);


    </script>

@endsection

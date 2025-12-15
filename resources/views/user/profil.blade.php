@extends('layout.user.app')

@section('title', 'Profil Satgas PPKPT - Universitas Methodist Indonesia')

@section('content')

<section class="profil-hero">
    <div class="profil-overlay"></div>

    <div class="profil-content">
        <h1>Profil Satgas PPKPT</h1>
        <p>
           Struktur Organisasi Satgas PPKPT Universitas Methodist Indonesia
        </p>
    </div>
</section>

    <section id="profil" class="profil-section">

        <!-- KETUA SATGAS -->
        <div class="ketua-wrapper">
            <div class="ketua-card">
                <img src="{{ asset('assets/img/profil/womanexample.png') }}" alt="Ketua Satgas">
                <h3>Ketua Satgas</h3>
                <span>Venny Martini, S.Kom., M.Kom</span>
            </div>
        </div>

        <!-- STRUKTUR ANGGOTA -->
        <div class="anggota-grid">

            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/womanexample.png') }}">
                <h4>Sekretaris</h4>
                <p>Emma Yulaiza, S.Kom</p>
            </div>

            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/womanexample.png') }}">
                <h4>Anggota</h4>
                <p>Dr. Siti, S.Kom., M.Kom</p>
            </div>

            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/womanexample.png') }}">
                <h4>Anggota</h4>
                <p>Lumiarti, S.T., M.Kom</p>
            </div>

            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/womanexample.png') }}">
                <h4>Anggota</h4>
                <p>Dr. Puji Yulia, S.Kom., M.Kom</p>
            </div>

            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/manexample.png') }}">
                <h4>Anggota</h4>
                <p>drg. Arif Paria Musta, M.H Kes</p>
            </div>

            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/manexample.png') }}">
                <h4>Anggota</h4>
                <p>Dian Wahyoni Dewi Fitria, S.T., M.T</p>
            </div>


            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/manexample.png') }}">
                <h4>Anggota</h4>
                <p>Wahyu Fauzan Syahputra, S.Pd</p>
            </div>

            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/manexample.png') }}">
                <h4>Anggota</h4>
                <p>Sultan Darmawan</p>
            </div>

            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/manexample.png') }}">
                <h4>Anggota</h4>
                <p>Azizi</p>
            </div>


            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/womanexample.png') }}">
                <h4>Anggota</h4>
                <p>Melsi Syofiyani</p>
            </div>

            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/manexample.png') }}">
                <h4>Anggota</h4>
                <p>Rivodhul Akfal</p>
            </div>

            <div class="anggota-card">
                <img src="{{ asset('assets/img/profil/womanexample.png') }}">
                <h4>Anggota</h4>
                <p>Prada Putri Katarina Nainggolan</p>
            </div>

        </div>
    </section>
    <section class="ruang-lingkup">
        <h2>Ruang Lingkup Satgas</h2>
        <p>
            Individu atau sekelompok orang yang termasuk dalam ruang lingkup pengaturan
            Permendikbudristek PPKPT adalah:
        </p>

        <div class="lingkup-grid">
            <div class="lingkup-card">
                <div class="icon">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <h3>Mahasiswa</h3>
            </div>

            <div class="lingkup-card">
                <div class="icon">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <h3>Tenaga Pendidik</h3>
            </div>

            <div class="lingkup-card">
                <div class="icon">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <h3>Tenaga Kependidikan</h3>
            </div>

            <div class="lingkup-card">
                <div class="icon">
                    <i class="fa-solid fa-people-group"></i>
                </div>
                <h3>Warga Kampus</h3>
            </div>

            <div class="lingkup-card">
                <div class="icon">
                    <i class="fa-solid fa-handshake-angle"></i>
                </div>
                <h3>Masyarakat Umum</h3>
                <p>
                    Yang berhubungan langsung dengan mahasiswa, dosen, dan tenaga kependidikan
                </p>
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

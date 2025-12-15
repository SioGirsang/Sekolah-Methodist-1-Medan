@extends('layout.user.app')

@section('title', 'Form Aduan - Step 1')

@section('content')

<style>
    .form-container {
        max-width: 750px;
        margin: 40px auto;
        background: #ffffff;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        border-top: 6px solid #003D9C; /* Biru Methodist */
    }

    .form-title {
        font-size: 24px;
        font-weight: 700;
        color: #003D9C;
        margin-bottom: 25px;
        text-align: center;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        font-weight: 600;
        margin-bottom: 6px;
        display: block;
        color: #333;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccd3e0;
        border-radius: 8px;
        font-size: 15px;
        background: #f8f9fc;
        transition: 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #003D9C;
        background: #fff;
        box-shadow: 0 0 4px rgba(0,61,156,0.3);
        outline: none;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #003D9C;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        margin-top: 20px;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-submit:hover {
        background: #002B6E;
    }

    .required {
        color: red;
    }
</style>

<div class="form-container">
    <h2 class="form-title">Tahap 1 — Identitas Pelapor</h2>

    <form action="{{ route('pelapor.form.step1.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap Pelapor <span class="required">*</span></label>
            <input type="text" name="nama_pelapor" required>
        </div>

        <div class="form-group">
            <label>Kategori Pelapor <span class="required">*</span></label>
            <select name="kategori_pelapor" required>
                <option value="">-- Pilih --</option>
                <option value="Korban">Korban</option>
                <option value="Saksi">Saksi</option>
            </select>
        </div>

        <div class="form-group">
            <label>Status Pelapor <span class="required">*</span></label>
            <select name="status_pelapor" required>
                <option value="">-- Pilih --</option>
                <option value="Mahasiswa">Mahasiswa</option>
                <option value="Dosen">Dosen</option>
                <option value="Tenaga Pendidikan">Tenaga Pendidikan</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jenis Identitas <span class="required">*</span></label>
            <select name="jenis_identitas" required>
                <option value="">-- Pilih --</option>
                <option value="NIM">NIM</option>
                <option value="NIP">NIP</option>
                <option value="Nomor Induk Dosen">Nomor Induk Dosen</option>
            </select>
        </div>

        <div class="form-group">
            <label>Nomor Identitas <span class="required">*</span></label>
            <input type="text" name="nomor_identitas" required>
        </div>

        <div class="form-group">
            <label>No HP <span class="required">*</span></label>
            <input type="text" name="no_hp" required>
        </div>

        <div class="form-group">
    <label>Email <span class="required">*</span></label>
    <input type="email" name="email" value="{{ auth()->user()->email }}" readonly required>
</div>

        <button type="submit" class="btn-submit">Selanjutnya →</button>

    </form>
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

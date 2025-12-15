@extends('layout.user.app')

@section('title', 'Form Aduan - Step 3')

@section('content')

<style>
    .form-container {
        max-width: 750px;
        margin: 40px auto;
        background: #ffffff;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        border-top: 6px solid #003D9C;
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
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccd3e0;
        border-radius: 8px;
        font-size: 15px;
        background: #f8f9fc;
        transition: 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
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

    .file-preview {
        margin-top: 10px;
        display: none;
    }

    .file-preview img,
    .file-preview iframe {
        width: 100%;
        max-height: 300px;
        border-radius: 6px;
        margin-top: 10px;
    }
</style>

<div class="form-container">
    <h2 class="form-title">Tahap 3 — Peristiwa Kejadian</h2>

    <form action="{{ route('pelapor.form.step3.post') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Periode Peristiwa -->
        <div class="form-group">
            <label>Periode Peristiwa <span class="required">*</span></label>
            <select name="periode" required>
                <option value="">-- Pilih --</option>
                <option>Dalam 72 Jam Terakhir</option>
                <option>1 Minggu Terakhir</option>
                <option>1 Bulan Terakhir</option>
                <option>3 Bulan Terakhir</option>
                <option>6 Bulan Terakhir</option>
                <option>1 Tahun Terakhir</option>
                <option>2 Tahun Terakhir</option>
                <option>3 Tahun Terakhir</option>
                <option>5 Tahun Terakhir</option>
                <option>Lebih dari 5 Tahun</option>
            </select>
        </div>

        <!-- Lokasi -->
        <div class="form-group">
            <label>Lokasi Peristiwa <span class="required">*</span></label>
            <input type="text" name="lokasi" required>
        </div>

        <!-- Kronologi -->
        <div class="form-group">
            <label>Kronologi Peristiwa <span class="required">*</span></label>
            <textarea name="kronologi" rows="5" required></textarea>
        </div>

        <!-- Upload Bukti -->
        <div class="form-group">
            <label>Upload Bukti (Opsional)</label>
            <input type="file" name="bukti" accept="image/*,application/pdf" onchange="previewFile(event)">
        </div>

        <!-- Preview File -->
        <div class="file-preview" id="filePreview"></div>

        <button type="submit" class="btn-submit">Kirim Pengaduan</button>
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

<script>
function previewFile(event) {
    const preview = document.getElementById('filePreview');
    preview.innerHTML = '';
    preview.style.display = 'block';

    const file = event.target.files[0];
    if (!file) return;

    if (file.type.includes('image')) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        preview.appendChild(img);
    } else if (file.type === 'application/pdf') {
        const pdf = document.createElement('iframe');
        pdf.src = URL.createObjectURL(file);
        preview.appendChild(pdf);
    } else {
        preview.innerHTML = "<p>File tidak dapat dipreview.</p>";
    }
}
</script>

@endsection

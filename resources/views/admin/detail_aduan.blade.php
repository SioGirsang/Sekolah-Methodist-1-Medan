@extends('layout.admin.app')

@section('title', 'Detail Pengaduan')

@section('content')

<style>
    .section-title {
        font-weight: 700;
        font-size: 20px;
        border-left: 5px solid #007bff;
        padding-left: 12px;
        margin-bottom: 15px;
        color: #2c3e50;
    }

    .data-label {
        font-weight: 600;
        color: #555;
    }

    .card-modern {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        padding: 20px;
        margin-bottom: 25px;
    }

    .value-box {
        background: #f8f9fa;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid #e1e1e1;
        margin-bottom: 10px;
    }

    .kronologi-box {
        background: #f1f3f4;
        padding: 15px;
        border-radius: 10px;
        font-size: 15px;
        line-height: 1.55;
        border-left: 4px solid #007bff;
    }

    .badge-status {
        padding: 8px 12px;
        font-size: 14px;
        border-radius: 8px;
    }

    .preview-img {
        max-width: 300px;
        border-radius: 10px;
        margin-top: 10px;
        border: 1px solid #ddd;
    }

    .action-buttons {
        display: flex;
        justify-content: flex-start;
        gap: 12px;
        margin-top: 20px;
    }

    .btn-center-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 25px;
    }

    .btn-back-center {
        padding: 12px 24px;
        border-radius: 8px;
        background: #6c757d;
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .2s ease;
    }

    .btn-back-center:hover {
        background: #5b6268;
        color: #fff;
    }

</style>

<div class="container mt-4 mb-5">

    <h2 class="mb-4" style="font-weight:700;">
        <i class="fas fa-folder-open text-primary"></i>
        Detail Pengaduan #{{ $data->id_pengaduan }}
    </h2>
<!-- ====================== STATUS LEMPAR KE BAWAH =========================== -->
    <div class="card-modern">
        <div class="section-title"><i class="fas fa-info-circle"></i> Status Laporan</div>

        <p><span class="data-label">Status Admin:</span><br>
            <span class="badge-status bg-primary text-white">{{ $data->status_admin }}</span>
        </p>

        <p><span class="data-label">Status Satgas:</span><br>
            <span class="badge-status bg-warning text-dark">{{ $data->status_satgas }}</span>
        </p>

        <p>
            <span class="data-label">Tanggal Lapor:</span>
            <div class="value-box">{{ $data->tanggal_lapor }}</div>
        </p>

        @if($data->tanggal_penindakan)
        <p>
            <span class="data-label">Tanggal Penindakan:</span>
            <div class="value-box">{{ $data->tanggal_penindakan }}</div>
        </p>
        @endif
    </div>
    <!-- ====================== IDENTITAS PELAPOR =========================== -->
    <div class="card-modern">
        <div class="section-title"><i class="fas fa-user"></i> 1. Identitas Pelapor</div>

        <div class="value-box"><span class="data-label">Nama:</span> {{ $data->nama_pelapor }}</div>
        <div class="value-box"><span class="data-label">Kategori Pelapor:</span> {{ $data->kategori_pelapor }}</div>
        <div class="value-box"><span class="data-label">Status Pelapor:</span> {{ $data->status_pelapor }}</div>
        <div class="value-box"><span class="data-label">Jenis Identitas:</span> {{ $data->jenis_identitas }}</div>
        <div class="value-box"><span class="data-label">Nomor Identitas:</span> {{ $data->nomor_identitas }}</div>
        <div class="value-box"><span class="data-label">No HP:</span> {{ $data->no_hp }}</div>
        <div class="value-box"><span class="data-label">Email:</span> {{ $data->email }}</div>
    </div>

    <!-- ====================== IDENTITAS TERLAPOR =========================== -->
    <div class="card-modern">
        <div class="section-title"><i class="fas fa-user-secret"></i> 2. Identitas Terlapor</div>

        <div class="value-box"><span class="data-label">Status Terlapor:</span> {{ $data->status_terlapor }}</div>
        <div class="value-box"><span class="data-label">Nama Terlapor:</span> {{ $data->nama_terlapor }}</div>

        <div class="value-box">
            <span class="data-label">Ciri-ciri Terlapor:</span><br>
            {{ $data->ciri_terlapor }}
        </div>

        <div class="value-box"><span class="data-label">Jenis Kekerasan:</span> {{ $data->jenis_kekerasan }}</div>
    </div>

    <!-- ====================== PERISTIWA KEJADIAN =========================== -->
    <div class="card-modern">
        <div class="section-title"><i class="fas fa-exclamation-triangle"></i> 3. Peristiwa Kejadian</div>

        <div class="value-box"><span class="data-label">Periode Kejadian:</span> {{ $data->periode_kejadian }}</div>
        <div class="value-box"><span class="data-label">Lokasi Kejadian:</span> {{ $data->lokasi_kejadian }}</div>

        <p class="data-label mt-3">Kronologi:</p>
        <div class="kronologi-box">
            {{ $data->deskripsi_kejadian }}
        </div>

        <hr>

        @if($data->bukti)
            <div class="action-buttons">
                <a href="{{ asset('storage/' . $data->bukti) }}" target="_blank" class="btn-modern btn-view">
                    <i class="fas fa-eye"></i> Lihat Bukti
                </a>
            </div>

            @if(Str::endsWith($data->bukti, ['jpg','jpeg','png']))
                <img src="{{ asset('storage/' . $data->bukti) }}" class="preview-img">
            @endif
        @else
            <p class="text-muted">Tidak ada bukti yang diunggah.</p>
        @endif

        <!-- Tombol Kembali -->
        <div class="btn-center-wrapper">
            <a href="{{ route('admin.aduan') }}" class="btn-back-center">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Aduan
            </a>
        </div>

    </div>



</div>
@if($data->status_admin == 'Pending')
<a href="{{ route('admin.aduan.pilihSatgas', $data->id_pengaduan) }}"
   class="btn-modern btn-view">
   Pilih Satgas & Setujui
</a>
@endif


@endsection

@extends('layout.user.app')

@section('title','Dashboard Pelapor - Satgas PPKPT')

@section('content')

{{-- ================= HERO DASHBOARD ================= --}}
<section class="fade-up" style="
height:85vh;
display:flex;
align-items:center;
justify-content:center;
text-align:center;
background:
linear-gradient(rgba(13,59,102,.88),rgba(13,59,102,.92)),
url('{{ asset('assets/img/pkkmb.png') }}') center/cover no-repeat;
">

<div style="max-width:850px;color:white;">
    <span style="
        display:inline-block;
        background:#B3C7E6;
        color:#0D3B66;
        padding:6px 18px;
        border-radius:999px;
        font-size:13px;
        font-weight:600;
        margin-bottom:18px;">
        Dashboard Pelapor
    </span>

    <h1 style="font-size:44px;line-height:1.2;">
        Selamat Datang, <br>
        {{ Auth::user()->name }}
    </h1>

    <p style="margin-top:20px;font-size:18px;opacity:.95;">
        Laporkan dan bantu ciptakan lingkungan kampus
        yang aman, bermartabat, dan bebas dari kekerasan.
    </p>

    <a href="{{ route('pelapor.dashboard') }}"
       class="btn-primary"
       style="margin-top:36px;">
       Buat Laporan Sekarang
    </a>
</div>
</section>

{{-- ================= QUICK ACTION ================= --}}
<section class="fade-up" style="padding:90px 20px;background:#ffffff;">
    <div style="
        max-width:1100px;
        margin:auto;
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
        gap:36px;
    ">

        <div class="card" style="padding:30px;text-align:center;">
            <h3>Buat Laporan</h3>
            <p style="margin:14px 0;color:#555;">
                Laporkan dugaan kekerasan secara aman dan rahasia.
            </p>
            <a href="{{ route('pelapor.dashboard') }}" class="btn-primary">
                Laporkan
            </a>
        </div>

        <div class="card" style="padding:30px;text-align:center;">
            <h3>Edukasi & Informasi</h3>
            <p style="margin:14px 0;color:#555;">
                Pelajari bentuk, pencegahan, dan penanganan kekerasan.
            </p>
            <a href="#video-edukatif" class="btn-primary">
                Lihat Edukasi
            </a>
        </div>

        <div class="card" style="padding:30px;text-align:center;">
            <h3>Berita Satgas</h3>
            <p style="margin:14px 0;color:#555;">
                Ikuti kegiatan dan informasi terbaru Satgas PPKPT.
            </p>
            <a href="{{ route('berita.index') }}" class="btn-primary">
                Baca Berita
            </a>
        </div>

    </div>
</section>

{{-- ================= VIDEO SESSION ================= --}}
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

    <div style="
        max-width:1300px;
        margin:auto;
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
        gap:36px;
    ">

@php
$videos = [
    ['id'=>'N-u4H-vUy0M','title'=>'Poin Perubahan Utama Permendikbudristek PPKPT'],
    ['id'=>'5CH5iEFQBec','title'=>'Ketentuan Umum PPKPT'],
    ['id'=>'WBxryCPR0bM','title'=>'Bentuk Kekerasan'],
    ['id'=>'JmhYP9O3eB0','title'=>'Strategi Pencegahan & Penanganan'],
];
@endphp

@foreach($videos as $video)
<div class="video-card">

    <div class="video-wrapper">
        <iframe
            src="https://www.youtube.com/embed/{{ $video['id'] }}"
            allowfullscreen>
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

{{-- ================= BERITA RINGKAS ================= --}}
<section class="fade-up" style="padding:90px 20px;background:#f8fafc;">
    <div style="text-align:center;margin-bottom:50px;">
        <h2>Berita Satgas</h2>
        <p style="color:#666;">Informasi dan kegiatan terbaru</p>
    </div>

    <div style="
        max-width:1200px;
        margin:auto;
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
        gap:32px;
    ">
        @foreach($beritaSatgas->take(3) as $berita)
        <div class="card">
            <div class="news-thumb">
                <img src="{{ asset('storage/'.$berita->thumbnail) }}"
                     style="width:100%;height:200px;object-fit:cover;">
            </div>
            <div style="padding:20px;">
                <h4>{{ $berita->judul }}</h4>
                <p style="color:#555;">
                    {{ Str::limit(strip_tags($berita->isi),100) }}
                </p>
                <a href="{{ route('berita.show',$berita->slug) }}"
                   style="color:#2563eb;font-weight:600;text-decoration:none;">
                    Baca Selengkapnya →
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>

@endsection

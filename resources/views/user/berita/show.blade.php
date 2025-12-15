@extends('layout.user.app')

@section('title', $berita->judul)

@section('content')

<section style="padding: 60px 20px; max-width: 900px; margin:auto;">

    <!-- Thumbnail -->
    @if($berita->thumbnail)
        <img src="{{ asset('storage/' . $berita->thumbnail) }}"
             alt="{{ $berita->judul }}"
             style="
               width:100%;
               max-height:420px;
               object-fit:cover;
               border-radius:12px;
               margin-bottom:30px;
             ">
    @else
        <img src="{{ asset('assets/img/default-thumbnail.png') }}"  {{-- Ganti dengan path gambar default --}}
             alt="Thumbnail Default"
             style="
               width:100%;
               max-height:420px;
               object-fit:cover;
               border-radius:12px;
               margin-bottom:30px;
             ">
    @endif

    <!-- Meta -->
    <div style="margin-bottom:15px;">
        <span style="
            padding:6px 14px;
            border-radius:20px;
            background:#0D3B66;
            color:white;
            font-size:13px;
        ">
            {{ strtoupper($berita->kategori) }}
        </span>

        <span style="margin-left:15px; color:#777; font-size:14px;">
            {{ $berita->created_at->format('d M Y') }}
        </span>
    </div>

    <h1 style="color:#0D3B66; margin-bottom:25px;">
        {{ $berita->judul }}
    </h1>

    <!-- Konten -->
    <div style="
        font-size:16px;
        line-height:1.8;
        color:#333;
    ">
        {!! $berita->isi !!}  {{-- Diperbaiki: isi, bukan konten --}}
    </div>

    <!-- Tombol Kembali -->
    <div style="margin-top:40px;">
        <a href="{{ route('berita.index') }}"  {{-- Diperbaiki: route name tanpa 'user.' --}}
           style="
             background:#0D3B66;
             color:white;
             padding:10px 22px;
             border-radius:20px;
             text-decoration:none;
             font-weight:600;
           ">
           ← Kembali ke Berita
        </a>
    </div>

</section>

@endsection

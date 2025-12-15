@extends('layouts.main')


@section('title', 'Satgas PPKPT - Universitas Methodist Indonesia')

@section('content')

    <!-- HERO SECTION -->
    <section class="hero" id="beranda"
        style="
      position: relative;
      height: 100vh;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 0 20px;
      background-image: linear-gradient(rgba(13, 59, 102, 0.75), rgba(13, 59, 102, 0.75)),
        url('{{ asset('assets/img/Universitas-Methodist-Indonesia-678x381.jpg') }}');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;">
        <h2>Satgas PPKPT Universitas Methodist Indonesia</h2>
        <p>Bersama kita wujudkan kampus yang aman...</p>
    </section>

    <!-- INFO -->
    <section class="info" id="profil">
        <h3>Pentingnya Edukasi Pencegahan Kekerasan</h3>
        <p>Pencegahan kekerasan seksual ...</p>
    </section>

    <!-- LOGO SECTION -->
    <section class="logo-section">
        <img src="{{ asset('assets/img/LOGO UMI.png') }}" alt="Logo Satgas PPKPT">
        <h3>Satgas PPKPT</h3>
        <p>Komitmen Universitas Methodist Indonesia...</p>
    </section>

    <!-- VIDEO SECTION -->
    <section class="video-section" id="berita">
        <h3>Video Edukatif Pencegahan Kekerasan</h3>
        <video width="80%" controls poster="{{ asset('assets/img/image.png') }}">
            <source src="{{ asset('assets/video/Stop Kekerasan Seksual.mp4') }}" type="video/mp4">
        </video>
    </section>

    <!-- ANTI VIOLENCE SECTION -->
    <section class="anti-violence" id="about">
        <h3>Tidak Ada Toleransi terhadap Kekerasan</h3>
        <p>Universitas Methodist Indonesia berkomitmen...</p>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2025 Satgas PPKPT - Universitas Methodist Indonesia | Semua Hak Dilindungi</p>
    </footer>

@endsection

@extends('sekolah.layout.app')

@section('title', 'Program — SMA Methodist-1 Medan')

@section('content')

@php
    $jenjangList = ['tk', 'sd', 'smp', 'sma'];
    $jenjangLabel = ['tk' => 'TK', 'sd' => 'SD', 'smp' => 'SMP', 'sma' => 'SMA'];

    $periodeList = ['2025-2026', '2024-2025', '2023-2024'];
    $periodeLabel = ['2025-2026' => '2025/2026', '2024-2025' => '2024/2025', '2023-2024' => '2023/2024'];

    if (!in_array($jenjang, $jenjangList)) {
        $jenjang = 'sma';
    }

    if (!in_array($periode, $periodeList)) {
        $periode = '2025-2026';
    }

    $dummy = [
        ['judul' => 'Lomba Cerdas Cermat Nasional', 'deskripsi' => 'Siswa berpartisipasi dalam lomba cerdas cermat tingkat nasional bidang sains dan matematika yang diselenggarakan di Medan.', 'thumbnail' => 'https://picsum.photos/seed/post1/800/500', 'jenjang' => 'sma', 'periode' => '2025-2026', 'kategori' => 'Akademik', 'tanggal' => '15 Mar 2026'],
        ['judul' => 'Kegiatan Bakti Sosial Panti Asuhan', 'deskripsi' => 'Kegiatan bakti sosial di panti asuhan sebagai wujud kepedulian siswa terhadap sesama dan pengembangan karakter Kristiani.', 'thumbnail' => 'https://picsum.photos/seed/post2/800/500', 'jenjang' => 'sma', 'periode' => '2025-2026', 'kategori' => 'Sosial', 'tanggal' => '10 Mar 2026'],
        ['judul' => 'Pentas Seni & Budaya Tahunan', 'deskripsi' => 'Pementasan seni dan budaya oleh siswa-siswi SMA Methodist-1 Medan menampilkan tarian, musik, dan drama.', 'thumbnail' => 'https://picsum.photos/seed/post3/800/500', 'jenjang' => 'sma', 'periode' => '2025-2026', 'kategori' => 'Seni', 'tanggal' => '5 Mar 2026'],
        ['judul' => 'Workshop Robotik & Pemrograman', 'deskripsi' => 'Workshop pengenalan robotik dan pemrograman dasar bagi siswa dalam rangka pengembangan teknologi.', 'thumbnail' => 'https://picsum.photos/seed/post4/800/500', 'jenjang' => 'sma', 'periode' => '2025-2026', 'kategori' => 'Teknologi', 'tanggal' => '20 Feb 2026'],
        ['judul' => 'Olimpiade Olahraga Antar Kelas', 'deskripsi' => 'Kompetisi olahraga antar kelas dalam rangka memperingati hari olahraga nasional dengan berbagai cabang.', 'thumbnail' => 'https://picsum.photos/seed/post5/800/500', 'jenjang' => 'smp', 'periode' => '2024-2025', 'kategori' => 'Olahraga', 'tanggal' => '12 Feb 2025'],
        ['judul' => 'Pekan Kreativitas & Kewirausahaan', 'deskripsi' => 'Pameran karya seni dan produk kewirausahaan siswa dalam berbagai bidang kreatif.', 'thumbnail' => 'https://picsum.photos/seed/post6/800/500', 'jenjang' => 'smp', 'periode' => '2024-2025', 'kategori' => 'Kewirausahaan', 'tanggal' => '28 Jan 2025'],
        ['judul' => 'Belajar Sains Lewat Percobaan', 'deskripsi' => 'Kegiatan praktikum sains sederhana yang menyenangkan untuk menumbuhkan rasa ingin tahu siswa.', 'thumbnail' => 'https://picsum.photos/seed/post7/800/500', 'jenjang' => 'sd', 'periode' => '2024-2025', 'kategori' => 'Akademik', 'tanggal' => '15 Jan 2025'],
        ['judul' => 'Fun Day & Outbound Siswa', 'deskripsi' => 'Hari bermain dan belajar di luar ruangan penuh keceriaan untuk mengembangkan kerjasama tim.', 'thumbnail' => 'https://picsum.photos/seed/post8/800/500', 'jenjang' => 'sd', 'periode' => '2024-2025', 'kategori' => 'Kegiatan', 'tanggal' => '10 Jan 2025'],
        ['judul' => 'Gerakan Literasi & Numerasi', 'deskripsi' => 'Program membaca dan berhitung bersama setiap pagi untuk menumbuhkan minat belajar siswa.', 'thumbnail' => 'https://picsum.photos/seed/post9/800/500', 'jenjang' => 'tk', 'periode' => '2024-2025', 'kategori' => 'Akademik', 'tanggal' => '8 Jan 2025'],
        ['judul' => 'Kunjungan Edukasi ke Museum', 'deskripsi' => 'Kunjungan belajar ke museum negeri sebagai bagian dari pembelajaran sejarah dan budaya.', 'thumbnail' => 'https://picsum.photos/seed/post10/800/500', 'jenjang' => 'smp', 'periode' => '2023-2024', 'kategori' => 'Edukasi', 'tanggal' => '22 Des 2024'],
        ['judul' => 'Lomba Menggambar & Mewarnai', 'deskripsi' => 'Lomba menggambar dan mewarnai untuk mengembangkan kreativitas dan imajinasi siswa.', 'thumbnail' => 'https://picsum.photos/seed/post11/800/500', 'jenjang' => 'tk', 'periode' => '2023-2024', 'kategori' => 'Seni', 'tanggal' => '18 Des 2024'],
        ['judul' => 'Peringatan Hari Guru Nasional', 'deskripsi' => 'Upacara dan pentas seni dalam rangka memperingati hari guru nasional yang penuh haru.', 'thumbnail' => 'https://picsum.photos/seed/post12/800/500', 'jenjang' => 'sma', 'periode' => '2023-2024', 'kategori' => 'Kegiatan', 'tanggal' => '25 Nov 2024'],
    ];

    $filtered = array_filter($dummy, function($item) use ($jenjang, $periode) {
        return $item['jenjang'] === $jenjang && $item['periode'] === $periode;
    });
@endphp

<style>
    .program-wrapper { padding: 80px 20px 60px; max-width: 1100px; margin: 0 auto; }

    .program-hero {
        border-radius: 20px; padding: 52px 48px; margin-bottom: 40px;
        background: var(--surface);
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
        text-align: center;
    }

    .program-hero h1 { font-size: clamp(1.5rem, 3vw, 2.2rem); color: var(--text); margin-bottom: 12px; font-weight: 700; }
    .program-hero p { font-size: 1rem; line-height: 1.8; color: var(--text-muted); max-width: 600px; margin: 0 auto; }

    .program-filter {
        display: flex; gap: 10px; justify-content: center;
        margin-bottom: 40px; flex-wrap: wrap;
    }

    .program-filter a {
        padding: 10px 32px; border-radius: 999px; text-decoration: none;
        font-weight: 600; font-size: 0.9rem; transition: all .25s;
        background: var(--surface); color: var(--text);
        box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
    }

    .program-filter a:hover { color: var(--primary); }

    .program-filter a.active {
        background: var(--primary); color: white;
        box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark),
                    0 4px 14px rgba(37,99,235,0.25);
    }

    .program-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }

    .program-card {
        background: var(--surface); border-radius: 20px; overflow: hidden;
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
        transition: all .35s;
    }

    .program-card:hover {
        box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark);
        transform: translateY(-4px);
    }

    .program-card-thumb {
        position: relative; padding-top: 62%; overflow: hidden; background: var(--bg-soft);
    }

    .program-card-thumb img {
        position: absolute; top: 0; left: 0;
        width: 100%; height: 100%; object-fit: cover;
        transition: transform .5s;
    }

    .program-card:hover .program-card-thumb img { transform: scale(1.08); }

    .program-card-badge {
        position: absolute; top: 16px; left: 16px;
        padding: 5px 16px; border-radius: 999px;
        background: var(--primary); color: white;
        font-size: 12px; font-weight: 600;
    }

    .program-card-body { padding: 28px 30px 32px; }

    .program-card-date {
        font-size: 13px; color: var(--text-muted); margin-bottom: 10px;
        display: flex; align-items: center; gap: 6px;
    }

    .program-card-body h3 {
        font-size: 20px; font-weight: 700; color: var(--text);
        margin-bottom: 12px; line-height: 1.4;
    }

    .program-card-body p {
        font-size: 15px; color: var(--text-muted); line-height: 1.7;
    }

    .program-empty {
        text-align: center; padding: 80px 20px; color: var(--text-muted);
        font-style: italic; font-size: 1rem;
    }

    @media (max-width: 768px) {
        .program-wrapper { padding: 60px 16px 40px; }
        .program-hero { padding: 32px 24px; }
        .program-filter a { padding: 8px 24px; font-size: 0.85rem; }
        .program-grid { grid-template-columns: 1fr; gap: 24px; }
    }

    @media (max-width: 480px) {
        .program-wrapper { padding: 40px 12px 30px; }
        .program-hero { padding: 24px 18px; }
        .program-hero h1 { font-size: 1.3rem !important; }
        .program-hero p { font-size: 0.9rem !important; }
        .program-grid { gap: 18px; }
        .program-card-body { padding: 20px 22px 24px; }
        .program-card-body h3 { font-size: 17px; }
        .program-card-body p { font-size: 14px; }
    }
</style>

<div class="program-wrapper">
    <div class="program-hero">
        <span class="badge" style="margin-bottom:16px;">PROGRAM SEKOLAH</span>
        <h1>Program & Kegiatan {{ $jenjangLabel[$jenjang] ?? 'SMA' }} Methodist-1 Medan</h1>
        <p>Berbagai kegiatan dan program unggulan yang mendukung pengembangan akademik, karakter, dan bakat siswa.</p>
    </div>

    <div class="program-filter">
        @foreach ($periodeList as $p)
            <a href="{{ route('sekolah.program', ['jenjang' => $jenjang, 'periode' => $p]) }}" class="{{ $p === $periode ? 'active' : '' }}">
                {{ $periodeLabel[$p] }}
            </a>
        @endforeach
    </div>

    @if (count($filtered))
        <div class="program-grid">
            @foreach ($filtered as $item)
                <div class="program-card">
                    <div class="program-card-thumb">
                        <img src="{{ $item['thumbnail'] }}" alt="{{ $item['judul'] }}" loading="lazy">
                        <span class="program-card-badge">{{ $item['kategori'] }}</span>
                    </div>
                    <div class="program-card-body">
                        <div class="program-card-date">
                            <i class="fa-regular fa-calendar"></i> {{ $item['tanggal'] }}
                        </div>
                        <h3>{{ $item['judul'] }}</h3>
                        <p>{{ $item['deskripsi'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="program-empty">Belum ada kegiatan untuk periode ini.</div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    gsap.registerPlugin(ScrollTrigger);

    gsap.set('.program-hero > *', { autoAlpha: 0, y: 30 });
    gsap.to('.program-hero > *', { autoAlpha: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'power3.out' });

    gsap.set('.program-filter a', { autoAlpha: 0, y: 20 });
    gsap.to('.program-filter a', { autoAlpha: 1, y: 0, duration: 0.4, stagger: 0.08, delay: 0.2, ease: 'power2.out' });

    var cards = gsap.utils.toArray('.program-card');
    if (cards.length) {
        gsap.set(cards, { autoAlpha: 0, y: 40 });
        ScrollTrigger.batch(cards, {
            interval: 0.1, batchMax: 3,
            onEnter: function(batch) {
                gsap.to(batch, { autoAlpha: 1, y: 0, duration: 0.6, stagger: 0.1, ease: 'power3.out', overwrite: true });
            },
            start: 'top 88%', once: true
        });
    }
});
</script>
@endsection

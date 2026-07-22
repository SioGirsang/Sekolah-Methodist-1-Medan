@extends('layout.user.app')

@section('title', 'Satgas PPK — SMA Methodist-1 Medan')

@section('content')

    {{-- ================= SLIDESHOW BERITA ================= --}}
    @if ($beritaSatgas->count())
        <section class="hero-slideshow" style="margin-top:-90px;padding-top:90px;">
            @foreach ($beritaSatgas as $i => $berita)
                <a href="{{ route('berita.show', $berita->slug) }}" class="slide"
                    style="display:{{ $i == 0 ? 'block' : 'none' }};
              position:absolute;inset:0;">

                    <img src="{{ asset('storage/' . $berita->thumbnail) }}" style="width:100%;height:100%;object-fit:cover;">

                    <div
                        style="position:absolute;inset:0;
            background:linear-gradient(to top,
            rgba(13,59,102,.85) 0%,
            rgba(13,59,102,.4) 50%,
            rgba(13,59,102,.15) 100%);">
                    </div>

                    <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;">
                        <div style="text-align:center;max-width:850px;padding:0 40px;color:white;">
                            <span class="badge" style="background:var(--primary-light);color:var(--primary-dark);margin-bottom:20px;display:inline-block;">
                                Berita Satgas
                            </span>

                            <h2 style="font-size:48px;line-height:1.2;font-weight:800;">
                                {{ $berita->judul }}
                            </h2>

                            <p style="margin-top:16px;font-size:18px;opacity:.9;line-height:1.7;">
                                {{ Str::limit(strip_tags($berita->isi), 150) }}
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach

            {{-- NAV --}}
            <button onclick="prevSlide()" class="slide-btn left"><i class="fa-solid fa-chevron-left"></i></button>
            <button onclick="nextSlide()" class="slide-btn right"><i class="fa-solid fa-chevron-right"></i></button>
        </section>
    @endif

    {{-- ================= HERO ================= --}}
    <section class="hero-main" id="heroMain" style="background:var(--bg);padding:100px 40px;">
        <div class="hero-inner" style="display:grid;grid-template-columns:1.3fr 1fr;gap:60px;align-items:center;">

            {{-- Left: Text Content --}}
            <div class="hero-left">
                <span class="badge" style="background:var(--primary-light);color:var(--primary-dark);">SATGAS PPK</span>
                <h1 style="font-size:42px;line-height:1.2;margin:20px 0 16px;color:var(--text);font-weight:800;">Satgas PPK <span style="color:var(--primary);">SMA Methodist-1</span> Medan</h1>
                <p style="font-size:17px;color:var(--text-muted);line-height:1.8;margin-bottom:28px;max-width:600px;">Sistem pelaporan digital yang menggantikan laporan manual ke BP/OSIS &mdash; memberikan kemudahan akses, menjamin anonimitas pelapor, dan memastikan keamanan data.</p>

                <div class="hero-actions" style="display:flex;gap:14px;flex-wrap:wrap;">
                    @auth
                        <a href="{{ route('pelapor.dashboard') }}" class="btn-primary-neumorph" style="padding:14px 32px;font-size:0.95rem;">
                            Laporkan Sekarang
                            <i class="fa-solid fa-arrow-right" style="margin-left:8px;"></i>
                        </a>
                    @endauth
                    <a href="{{ route('about') }}" class="btn-neumorph" style="padding:14px 32px;font-size:0.95rem;">
                        Pelajari Lebih Lanjut
                    </a>
                </div>

                {{-- Trust badges --}}
                <div class="hero-trust" style="display:flex;gap:14px;margin-top:30px;flex-wrap:wrap;">
                    <span style="display:flex;align-items:center;gap:6px;font-size:14px;color:var(--text-muted);font-weight:500;"><i class="fa-solid fa-shield-halved" style="color:var(--primary);"></i> Aman</span>
                    <span style="display:flex;align-items:center;gap:6px;font-size:14px;color:var(--text-muted);font-weight:500;"><i class="fa-solid fa-user-secret" style="color:var(--primary);"></i> Anonim</span>
                    <span style="display:flex;align-items:center;gap:6px;font-size:14px;color:var(--text-muted);font-weight:500;"><i class="fa-solid fa-bolt" style="color:var(--primary);"></i> Cepat</span>
                    <span style="display:flex;align-items:center;gap:6px;font-size:14px;color:var(--text-muted);font-weight:500;"><i class="fa-solid fa-lock" style="color:var(--primary);"></i> Terpercaya</span>
                </div>
            </div>

            {{-- Right: Stat Cards --}}
            <div class="hero-right" style="display:flex;flex-direction:column;gap:20px;">
                <div class="neumorph-card" style="padding:28px;display:flex;align-items:center;gap:20px;">
                    <div style="width:52px;height:52px;border-radius:14px;background:var(--bg);box-shadow:inset -2px -2px 5px var(--inset-light),inset 2px 2px 5px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:22px;flex-shrink:0;">
                        <i class="fa-solid fa-file-pen"></i>
                    </div>
                    <div>
                        <span class="hero-stat-number" data-target="150" style="font-size:32px;font-weight:800;color:var(--text);display:block;line-height:1.2;">0</span>
                        <span style="font-size:14px;color:var(--text-muted);font-weight:500;">Laporan Ditangani</span>
                    </div>
                </div>
                <div class="neumorph-card" style="padding:28px;display:flex;align-items:center;gap:20px;">
                    <div style="width:52px;height:52px;border-radius:14px;background:var(--bg);box-shadow:inset -2px -2px 5px var(--inset-light),inset 2px 2px 5px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:#16a34a;font-size:22px;flex-shrink:0;">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <span class="hero-stat-number" data-target="500" style="font-size:32px;font-weight:800;color:var(--text);display:block;line-height:1.2;">0</span>
                        <span style="font-size:14px;color:var(--text-muted);font-weight:500;">Siswa Terlindungi</span>
                    </div>
                </div>
                <div class="neumorph-card" style="padding:28px;display:flex;align-items:center;gap:20px;">
                    <div style="width:52px;height:52px;border-radius:14px;background:var(--bg);box-shadow:inset -2px -2px 5px var(--inset-light),inset 2px 2px 5px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:#f59e0b;font-size:22px;flex-shrink:0;">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <span class="hero-stat-number" data-target="24" style="font-size:32px;font-weight:800;color:var(--text);display:block;line-height:1.2;">0</span>
                        <span style="font-size:14px;color:var(--text-muted);font-weight:500;">Jam Respons Cepat</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= INFO SECTION ================= --}}
    <section class="glass-section" id="infoSection" style="padding:100px 40px;">
        <div class="info-container" style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;">

            {{-- Left: Content --}}
            <div class="info-left">
                <span class="badge" style="background:var(--primary-light);color:var(--primary-dark);">PENTING UNTUK DIKETAHUI</span>
                <h2 style="font-size:36px;font-weight:800;color:var(--text);line-height:1.3;margin:20px 0 16px;">Pentingnya Edukasi Pencegahan <span style="color:var(--primary);">Kekerasan &amp; Bullying</span></h2>
                <p style="font-size:16px;color:var(--text-muted);line-height:1.8;margin-bottom:24px;">Edukasi pencegahan kekerasan dan bullying adalah langkah strategis membangun lingkungan sekolah yang aman, inklusif, dan bermartabat. Berikut manfaatnya:</p>

                <div class="info-benefits" style="display:flex;flex-direction:column;gap:14px;margin-bottom:28px;">
                    <div style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="width:36px;height:36px;border-radius:10px;background:var(--bg);box-shadow:inset -2px -2px 4px var(--inset-light),inset 2px 2px 4px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:16px;flex-shrink:0;">
                            <i class="fa-solid fa-brain"></i>
                        </div>
                        <div>
                            <strong style="font-size:15px;color:var(--text);display:block;">Memahami Batas Perilaku</strong>
                            <span style="font-size:14px;color:var(--text-muted);line-height:1.6;">Membantu siswa mengenali dan memahami batas-batas perilaku yang pantas dan tidak pantas.</span>
                        </div>
                    </div>
                    <div style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="width:36px;height:36px;border-radius:10px;background:var(--bg);box-shadow:inset -2px -2px 4px var(--inset-light),inset 2px 2px 4px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:#16a34a;font-size:16px;flex-shrink:0;">
                            <i class="fa-solid fa-eye"></i>
                        </div>
                        <div>
                            <strong style="font-size:15px;color:var(--text);display:block;">Mengenali Bentuk Kekerasan</strong>
                            <span style="font-size:14px;color:var(--text-muted);line-height:1.6;">Mengidentifikasi berbagai bentuk kekerasan fisik, psikis, dan perundungan (bullying).</span>
                        </div>
                    </div>
                    <div style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="width:36px;height:36px;border-radius:10px;background:var(--bg);box-shadow:inset -2px -2px 4px var(--inset-light),inset 2px 2px 4px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:#f59e0b;font-size:16px;flex-shrink:0;">
                            <i class="fa-solid fa-gavel"></i>
                        </div>
                        <div>
                            <strong style="font-size:15px;color:var(--text);display:block;">Mengetahui Hak &amp; Perlindungan</strong>
                            <span style="font-size:14px;color:var(--text-muted);line-height:1.6;">Memahami hak, mekanisme perlindungan, dan sistem pelaporan digital yang tersedia.</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('about') }}" class="btn-primary-neumorph" style="padding:14px 32px;font-size:0.95rem;display:inline-flex;align-items:center;gap:8px;">
                    Pelajari Lebih Lanjut
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            {{-- Right: Stat Cards --}}
            <div class="info-right" style="display:flex;flex-direction:column;gap:20px;">
                <div class="neumorph-card" style="padding:28px;display:flex;align-items:center;gap:20px;">
                    <div style="width:52px;height:52px;border-radius:14px;background:var(--bg);box-shadow:inset -2px -2px 5px var(--inset-light),inset 2px 2px 5px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:22px;flex-shrink:0;">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <span class="info-stat-number" data-target="100" style="font-size:32px;font-weight:800;color:var(--text);display:block;line-height:1.2;">0</span>
                        <span style="font-size:14px;color:var(--text-muted);font-weight:500;">Keamanan Data Terjamin</span>
                    </div>
                </div>
                <div class="neumorph-card" style="padding:28px;display:flex;align-items:center;gap:20px;">
                    <div style="width:52px;height:52px;border-radius:14px;background:var(--bg);box-shadow:inset -2px -2px 5px var(--inset-light),inset 2px 2px 5px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:#16a34a;font-size:22px;flex-shrink:0;">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div>
                        <span class="info-stat-number" data-target="100" style="font-size:32px;font-weight:800;color:var(--text);display:block;line-height:1.2;">0</span>
                        <span style="font-size:14px;color:var(--text-muted);font-weight:500;">Anonimitas Pelapor</span>
                    </div>
                </div>
                <div class="neumorph-card" style="padding:28px;display:flex;align-items:center;gap:20px;">
                    <div style="width:52px;height:52px;border-radius:14px;background:var(--bg);box-shadow:inset -2px -2px 5px var(--inset-light),inset 2px 2px 5px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:#f59e0b;font-size:22px;flex-shrink:0;">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <div>
                        <span class="info-stat-number" data-target="24" style="font-size:32px;font-weight:800;color:var(--text);display:block;line-height:1.2;">0</span>
                        <span style="font-size:14px;color:var(--text-muted);font-weight:500;">Akses Pelaporan Digital</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FEATURES SECTION ================= --}}
    <section class="features-section" id="featuresSection" style="padding:100px 40px;background:var(--bg);text-align:center;">
        <div class="features-container">
            <span class="badge" style="background:var(--primary-light);color:var(--primary-dark);">TENTANG KAMI</span>
            <h2 style="font-size:36px;font-weight:800;color:var(--text);margin:20px 0 30px;">Satgas PPK <span style="color:var(--primary);">SMA Methodist-1 Medan</span></h2>

            <div class="features-logo" style="margin-bottom:30px;">
                <img src="{{ asset('assets/img/LOGO UMI.png') }}" alt="Logo SMA Methodist-1 Medan" style="width:120px;height:auto;border-radius:16px;box-shadow:-4px -4px 10px var(--shadow-light),4px 4px 10px var(--shadow-dark);">
            </div>

            <div class="features-quote" style="max-width:800px;margin:0 auto 50px;padding:24px 32px;background:var(--surface);border-radius:var(--radius);box-shadow:-6px -6px 14px var(--shadow-light),6px 6px 14px var(--shadow-dark);border-left:4px solid var(--primary);text-align:left;">
                <p style="font-size:15px;color:var(--text-muted);line-height:1.8;font-style:italic;margin:0;">
                    <i class="fa-solid fa-quote-left" style="color:var(--primary-light);margin-right:8px;"></i>
                    Satgas PPK adalah wujud komitmen SMA Methodist-1 Medan dalam mencegah dan menangani kekerasan serta bullying. Sistem pelaporan digital menggantikan pelaporan manual ke BP/OSIS &mdash; mudah diakses, anonim, dan aman.
                </p>
            </div>

            <div class="features-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:30px;">
                <div class="neumorph-card" style="padding:40px 30px;text-align:center;">
                    <div style="width:60px;height:60px;border-radius:16px;background:var(--bg);box-shadow:inset -2px -2px 5px var(--inset-light),inset 2px 2px 5px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:26px;margin:0 auto 20px;">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 style="font-size:20px;font-weight:700;color:var(--text);margin-bottom:10px;">Aman &amp; Terpercaya</h3>
                    <p style="font-size:14px;color:var(--text-muted);line-height:1.7;">Data laporan Anda dienkripsi dan dijaga kerahasiaannya oleh sistem keamanan terpadu Satgas PPK.</p>
                </div>
                <div class="neumorph-card" style="padding:40px 30px;text-align:center;">
                    <div style="width:60px;height:60px;border-radius:16px;background:var(--bg);box-shadow:inset -2px -2px 5px var(--inset-light),inset 2px 2px 5px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:#16a34a;font-size:26px;margin:0 auto 20px;">
                        <i class="fa-solid fa-user-secret"></i>
                    </div>
                    <h3 style="font-size:20px;font-weight:700;color:var(--text);margin-bottom:10px;">Anonim &amp; Privasi</h3>
                    <p style="font-size:14px;color:var(--text-muted);line-height:1.7;">Identitas pelapor dilindungi sepenuhnya. Anda dapat melapor tanpa khawatir identitas diketahui.</p>
                </div>
                <div class="neumorph-card" style="padding:40px 30px;text-align:center;">
                    <div style="width:60px;height:60px;border-radius:16px;background:var(--bg);box-shadow:inset -2px -2px 5px var(--inset-light),inset 2px 2px 5px var(--inset-dark);display:flex;align-items:center;justify-content:center;color:#f59e0b;font-size:26px;margin:0 auto 20px;">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h3 style="font-size:20px;font-weight:700;color:var(--text);margin-bottom:10px;">Cepat &amp; Mudah</h3>
                    <p style="font-size:14px;color:var(--text-muted);line-height:1.7;">Proses pelaporan digital yang cepat dan mudah, cukup beberapa langkah saja dari perangkat Anda.</p>
                </div>
            </div>
        </div>
    </section>


    {{-- ================= VIDEO EDUKATIF ================= --}}
    <section class="video-section" id="videoSection" style="padding:100px 20px 80px;background:var(--bg);">

        <div class="video-header" style="text-align:center;margin-bottom:60px;">
            <span class="badge" style="background:var(--primary-light);color:var(--primary-dark);">EDUKASI & SOSIALISASI</span>
            <h2 style="font-size:36px;font-weight:800;color:var(--text);margin:18px 0 10px;">Tonton <span style="color:var(--primary);">Video Edukatif</span></h2>
            <p style="max-width:620px;margin:0 auto;color:var(--text-muted);line-height:1.7;font-size:16px;">Materi edukasi pencegahan dan penanganan kekerasan serta bullying untuk seluruh warga SMA Methodist-1 Medan</p>
        </div>

        @php
            $videos = [
                ['id' => 'N-u4H-vUy0M', 'title' => 'Pencegahan Kekerasan & Bullying di Sekolah', 'cat' => 'pencegahan', 'dur' => '8:42', 'populer' => true],
                ['id' => '5CH5iEFQBec', 'title' => 'Memahami Bentuk-Bentuk Bullying di Sekolah', 'cat' => 'edukasi', 'dur' => '6:15', 'populer' => true],
                ['id' => 'WBxryCPR0bM', 'title' => 'Bentuk Kekerasan', 'cat' => 'kekerasan', 'dur' => '5:30', 'populer' => false],
                ['id' => 'JmhYP9O3eB0', 'title' => 'Strategi Pencegahan & Penanganan', 'cat' => 'pencegahan', 'dur' => '7:20', 'populer' => false],
            ];
        @endphp

        <div class="video-grid">
            @foreach ($videos as $video)
            <div class="video-card">
                <a href="https://www.youtube.com/watch?v={{ $video['id'] }}" target="_blank" rel="noopener" style="text-decoration:none;color:inherit;display:block;">
                    <div class="video-card-thumb">
                        <img src="https://img.youtube.com/vi/{{ $video['id'] }}/maxresdefault.jpg" alt="{{ $video['title'] }}" loading="lazy">
                        <div class="video-card-play"><i class="fa-solid fa-play"></i></div>
                        @if ($video['populer'])
                            <span class="video-card-badge">Populer</span>
                        @endif
                    </div>
                    <div class="video-card-body">
                        <div class="video-card-meta">
                            <span class="video-card-cat" style="background:var(--primary-light);color:var(--primary-dark);">{{ ucfirst($video['cat']) }}</span>
                            <span class="video-card-dur"><i class="fa-regular fa-clock"></i> {{ $video['dur'] }}</span>
                        </div>
                        <h3 class="video-card-title">{{ $video['title'] }}</h3>
                        <span class="video-card-cta">Tonton Video <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

    </section>


    {{-- ================= BERITA TERBARU SATGAS (Horizontal Scroll) ================= --}}
    <section class="berita-horizontal-section" id="beritaHorizontal" style="padding:100px 0;background:var(--bg);position:relative;overflow:hidden;">

        <div class="berita-horizontal-header" style="text-align:center;margin-bottom:60px;padding:0 20px;position:relative;z-index:2;">
            <span class="badge" style="background:var(--primary-light);color:var(--primary-dark);">BERITA & KEGIATAN</span>
            <h2 style="font-size:36px;font-weight:800;color:var(--text);margin:18px 0 10px;">Berita Terbaru Satgas PPK</h2>
            <p style="max-width:620px;margin:auto;color:var(--text-muted);line-height:1.7;font-size:15px;">Informasi dan dokumentasi kegiatan terbaru Satgas PPK SMA Methodist-1 Medan</p>
        </div>

        @if ($beritaSatgas->count())
            <div class="berita-track-wrapper" style="position:relative;overflow:hidden;padding:20px 0;">
                <div class="berita-track" id="beritaTrack" style="display:flex;gap:30px;padding:0 60px;will-change:transform;">
                    @foreach ($beritaSatgas->take(5) as $berita)
                        <a href="{{ route('berita.show', $berita->slug) }}" class="berita-h-card" style="flex:0 0 380px;background:var(--surface);border-radius:24px;overflow:hidden;box-shadow:-6px -6px 14px var(--shadow-light),6px 6px 14px var(--shadow-dark);transition:all .35s;cursor:pointer;text-decoration:none;display:block;position:relative;">
                            <div class="berita-h-thumb" style="position:relative;overflow:hidden;height:210px;">
                                <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt="{{ $berita->judul }}" style="width:100%;height:100%;object-fit:cover;transition:transform .6s ease;">
                                <span class="berita-h-badge" style="position:absolute;top:16px;left:16px;background:var(--primary);color:white;padding:5px 14px;font-size:11px;border-radius:999px;font-weight:600;">Kegiatan</span>
                            </div>
                            <div class="berita-h-content" style="padding:24px 24px 28px;">
                                <div class="berita-h-meta" style="font-size:13px;color:var(--text-muted);margin-bottom:10px;display:flex;align-items:center;gap:6px;">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $berita->created_at->format('d M Y') }}
                                </div>
                                <h3 style="font-size:18px;color:var(--text);line-height:1.4;margin:0 0 12px;font-weight:700;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $berita->judul }}</h3>
                                <p style="font-size:14px;color:var(--text-muted);line-height:1.7;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ Str::limit(strip_tags($berita->isi), 100) }}</p>
                                <span class="berita-h-link" style="display:inline-flex;align-items:center;gap:6px;margin-top:18px;color:var(--primary);font-weight:600;font-size:14px;text-decoration:none;">Baca Selengkapnya <span>→</span></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="berita-h-progress-wrapper" style="max-width:500px;margin:50px auto 0;padding:0 20px;position:relative;z-index:2;">
                <div class="berita-h-progress-bar" id="beritaProgress" style="height:4px;background:#D0D9E6;border-radius:999px;overflow:hidden;position:relative;"></div>
            </div>

            <div class="berita-h-hint" id="beritaHint" style="text-align:center;margin-top:20px;color:var(--text-muted);font-size:13px;display:flex;align-items:center;justify-content:center;gap:10px;position:relative;z-index:2;">
                <span>Geser untuk lihat lebih banyak</span>
                <i class="fa-solid fa-arrow-right" style="animation:hintBounce 2s ease-in-out infinite;"></i>
            </div>

            <div class="berita-h-cta" style="text-align:center;margin-top:40px;position:relative;z-index:2;">
                <a href="{{ route('berita.index') }}" class="btn-primary-neumorph" style="padding:14px 34px;font-size:0.95rem;">Lihat Semua Berita</a>
            </div>
        @else
            <p class="berita-h-empty" style="text-align:center;color:var(--text-muted);padding:40px;font-style:italic;">Belum ada berita tersedia.</p>
        @endif

    </section>

   {{-- ================= PARTNER MARQUEE ================= --}}
   <section class="partner-marquee-section" id="partnerMarquee" style="padding:100px 0;background:var(--bg-soft);position:relative;overflow:hidden;text-align:center;">

    <div class="partner-marquee-content" style="position:relative;z-index:2;padding:0 20px;margin-bottom:55px;">
        <span class="badge" style="background:var(--primary-light);color:var(--primary-dark);">MITRA & DUKUNGAN</span>
        <h2 style="font-size:36px;font-weight:800;color:var(--text);margin:18px auto 10px;max-width:800px;line-height:1.3;">Ayo Ciptakan Lingkungan Sekolah yang <span style="color:var(--primary);">Nyaman</span> dan <span style="color:var(--primary);">Bebas Kekerasan</span></h2>
        <p style="max-width:680px;margin:0 auto;color:var(--text-muted);line-height:1.7;font-size:15px;">Didukung oleh institusi pendidikan dan pemerintah dalam mewujudkan lingkungan sekolah yang aman, inklusif, dan bermartabat</p>
    </div>

    <div class="partner-marquee-wrapper" style="position:relative;max-width:1100px;margin:0 auto;padding:0 20px;overflow:hidden;">
        <div class="partner-fade-left" style="position:absolute;top:0;left:0;width:100px;height:100%;z-index:5;pointer-events:none;background:linear-gradient(to right, var(--bg-soft), transparent);"></div>
        <div class="partner-fade-right" style="position:absolute;top:0;right:0;width:100px;height:100%;z-index:5;pointer-events:none;background:linear-gradient(to left, var(--bg-soft), transparent);"></div>

        <div class="partner-marquee-track" id="partnerTrack" style="display:flex;gap:40px;padding:40px 20px;will-change:transform;">
            @foreach (range(1, 4) as $batch)
                <div class="partner-logo-card" style="flex:0 0 auto;display:flex;flex-direction:column;align-items:center;gap:14px;padding:28px 40px;background:var(--surface);border-radius:20px;box-shadow:-6px -6px 14px var(--shadow-light),6px 6px 14px var(--shadow-dark);transition:all .35s;cursor:pointer;min-width:200px;">
                    <div class="partner-logo-img" style="height:90px;display:flex;align-items:center;justify-content:center;">
                        <img src="{{ asset('assets/img/kemdikbud.png') }}" alt="Kemendikdasmen" style="height:100%;width:auto;object-fit:contain;transition:all .4s;">
                    </div>
                    <span class="partner-logo-name" style="font-size:14px;font-weight:600;color:var(--text);letter-spacing:0.3px;white-space:nowrap;">Kemendikdasmen</span>
                </div>
                <div class="partner-logo-card" style="flex:0 0 auto;display:flex;flex-direction:column;align-items:center;gap:14px;padding:28px 40px;background:var(--surface);border-radius:20px;box-shadow:-6px -6px 14px var(--shadow-light),6px 6px 14px var(--shadow-dark);transition:all .35s;cursor:pointer;min-width:200px;">
                    <div class="partner-logo-img" style="height:90px;display:flex;align-items:center;justify-content:center;">
                        <img src="{{ asset('assets/img/LOGO UMI.png') }}" alt="SMA Methodist-1 Medan" style="height:100%;width:auto;object-fit:contain;transition:all .4s;">
                    </div>
                    <span class="partner-logo-name" style="font-size:14px;font-weight:600;color:var(--text);letter-spacing:0.3px;white-space:nowrap;">SMA Methodist-1 Medan</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Person sponsors --}}
    <div style="max-width:900px;margin:60px auto 0;padding:0 20px;text-align:center;">
        <div style="font-size:13px;color:var(--primary);font-weight:600;letter-spacing:1px;text-transform:uppercase;margin-bottom:20px;">Didukung Oleh</div>
        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:12px 28px;">
            <span style="font-size:15px;font-weight:600;color:var(--text);">Dr. J. Siregar, M.Pd.</span>
            <span style="font-size:15px;font-weight:600;color:var(--text);">R. Simanjuntak, S.Pd.</span>
            <span style="font-size:15px;font-weight:600;color:var(--text);">Dra. T. Situmorang</span>
            <span style="font-size:15px;font-weight:600;color:var(--text);">Ir. L. Nainggolan</span>
        </div>
    </div>

</section>

    {{-- ================= SLIDESHOW SCRIPT ================= --}}
    <style>
        .slide-btn {
            position: absolute; top: 50%; transform: translateY(-50%);
            width: 48px; height: 48px; border-radius: 50%;
            background: var(--surface); border: none; cursor: pointer; font-size: 20px;
            color: var(--text); z-index: 10;
            box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
            transition: all .25s;
            display: flex; align-items: center; justify-content: center;
        }
        .slide-btn:hover { color: var(--primary); }
        .slide-btn:active { box-shadow: inset -2px -2px 5px var(--inset-light), inset 2px 2px 5px var(--inset-dark); }
        .slide-btn.left { left: 30px; }
        .slide-btn.right { right: 30px; }

        /* ===== VIDEO GRID ===== */
        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .video-card {
            background: var(--surface);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
            transition: all .35s;
        }
        .video-card:hover {
            box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark);
            transform: translateY(-4px);
        }
        .video-card-thumb {
            position: relative;
            padding-top: 56.25%;
            overflow: hidden;
            background: var(--bg-soft);
        }
        .video-card-thumb img {
            position: absolute; top: 0; left: 0;
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform .4s;
        }
        .video-card:hover .video-card-thumb img { transform: scale(1.08); }
        .video-card-play {
            position: absolute; inset: 0;
            display: flex; align-items: center; justify-content: center;
            background: rgba(0,0,0,0.2);
            transition: all .3s;
        }
        .video-card-play i {
            width: 56px; height: 56px; border-radius: 50%;
            background: rgba(255,255,255,0.9);
            display: flex; align-items: center; justify-content: center;
            color: var(--primary); font-size: 22px;
            box-shadow: 0 4px 20px rgba(0,0,0,.15);
            transition: all .3s;
        }
        .video-card:hover .video-card-play i {
            background: var(--primary);
            color: white;
            transform: scale(1.1);
        }
        .video-card-badge {
            position: absolute; top: 12px; right: 12px;
            padding: 4px 12px; border-radius: 999px;
            background: #DC2626; color: white;
            font-size: 11px; font-weight: 600; z-index: 2;
        }
        .video-card-body {
            padding: 20px 22px 24px;
        }
        .video-card-meta {
            display: flex; align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .video-card-cat {
            padding: 3px 12px; border-radius: 999px;
            font-size: 11px; font-weight: 600; text-transform: capitalize;
        }
        .video-card-dur {
            font-size: 12px; color: var(--text-muted);
        }
        .video-card-title {
            font-size: 16px; font-weight: 700; color: var(--text);
            line-height: 1.4; margin-bottom: 12px;
        }
        .video-card-cta {
            font-size: 13px; font-weight: 600; color: var(--primary);
            display: inline-flex; align-items: center; gap: 6px;
            transition: all .3s;
        }
        .video-card:hover .video-card-cta { gap: 10px; }
        .berita-h-card:hover {
            box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark) !important;
            transform: translateY(-4px) !important;
        }
        .berita-h-card:hover .berita-h-thumb img { transform: scale(1.12); }
        .berita-h-card:hover .berita-h-link { gap: 12px; }

        .partner-logo-card:hover {
            box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark) !important;
            transform: translateY(-4px);
        }

        @keyframes hintBounce {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(8px); }
        }

        @media(max-width: 768px) {
            .hero-slideshow { height: 60vh !important; min-height: 400px !important; max-height: 500px !important; }
            .hero-slideshow h2 { font-size: 28px !important; }
            .hero-slideshow p { font-size: 15px !important; }
            .hero-inner { grid-template-columns: 1fr !important; gap: 24px !important; }
            .hero-left h1 { font-size: 30px !important; }
            .hero-left p { max-width: 100% !important; }
            .info-container { grid-template-columns: 1fr !important; gap: 24px !important; }
            .video-grid { grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; }
            .berita-track-wrapper { overflow: visible !important; padding: 0 !important; }
            .berita-track { display: grid !important; grid-template-columns: 1fr !important; gap: 28px !important; padding: 0 20px !important; }
            .berita-h-card { flex: none !important; }
            .berita-h-progress-wrapper, .berita-h-hint { display: none !important; }
            .slide-btn { width: 40px; height: 40px; font-size: 16px; }
            .slide-btn.left { left: 16px; }
            .slide-btn.right { right: 16px; }
            .partner-marquee-wrapper { overflow: visible !important; }
            .partner-marquee-track { display: grid !important; grid-template-columns: 1fr 1fr !important; gap: 16px !important; padding: 0 16px !important; }
            .partner-logo-card { min-width: auto !important; padding: 16px !important; }
            .partner-fade-left, .partner-fade-right { display: none !important; }
            .features-grid { grid-template-columns: 1fr !important; }
            .features-section { padding: 60px 20px !important; }
            .video-section { padding: 60px 16px 50px !important; }
            .berita-horizontal-section { padding: 60px 0 !important; }
            .partner-marquee-section { padding: 60px 0 !important; }
            .hero-right .neumorph-card { padding: 20px !important; }
            .info-right .neumorph-card { padding: 20px !important; }
            .hero-stat-number, .info-stat-number { font-size: 26px !important; }
        }

        @media(max-width: 480px) {
            .hero-slideshow { height: 50vh !important; min-height: 300px !important; max-height: 400px !important; }
            .hero-slideshow h2 { font-size: 22px !important; }
            .hero-slideshow p { font-size: 13px !important; }
            .hero-left h1 { font-size: 24px !important; }
            .hero-left p { font-size: 15px !important; }
            .video-grid { grid-template-columns: 1fr !important; }
            .berita-track { gap: 20px !important; }
            .berita-h-card .berita-h-thumb { height: 170px !important; }
            .berita-h-content { padding: 18px !important; }
            .partner-marquee-track { grid-template-columns: 1fr !important; }
            .features-grid .neumorph-card { padding: 28px 20px !important; }
            .partner-marquee-content h2 { font-size: 26px !important; }
            .partner-marquee-content p { font-size: 14px !important; }
            .hero-actions .btn-primary-neumorph,
            .hero-actions .btn-neumorph { padding: 12px 24px !important; font-size: 0.85rem !important; }
        }
    </style>

    <script>
    (function() {
        var slides = document.querySelectorAll('.slide');
        if (!slides.length) return;
        var si = 0;

        function goTo(i) {
            if (i === si) return;
            var outEl = slides[si];
            var inEl = slides[i];
            si = i;
            gsap.set(inEl, { display: 'block', autoAlpha: 0 });
            gsap.to(outEl, { autoAlpha: 0, duration: 0.4, ease: 'power2.out', onComplete: function() { gsap.set(outEl, { display: 'none' }); } });
            gsap.to(inEl, { autoAlpha: 1, duration: 0.5, ease: 'power2.in' });
        }

        window.nextSlide = function() { goTo((si + 1) % slides.length); };
        window.prevSlide = function() { goTo((si - 1 + slides.length) % slides.length); };
        setInterval(window.nextSlide, 6000);
    })();
    </script>

    {{-- ====== GSAP — Counter Animation ====== --}}
    <script>
    (function() {
        var els = gsap.utils.toArray('.hero-stat-number, .info-stat-number');
        if (!els.length) return;

        els.forEach(function(el) {
            var target = parseInt(el.getAttribute('data-target'));
            if (!target) return;
            var obj = { val: 0 };
            ScrollTrigger.create({
                trigger: el, start: 'top 95%', once: true,
                onEnter: function() {
                    gsap.to(obj, {
                        val: target, duration: 1.2, ease: 'power2.out',
                        onUpdate: function() { el.textContent = Math.round(obj.val); }
                    });
                }
            });
        });
    })();
    </script>



    {{-- ====== GSAP — Horizontal Scroll Berita ====== --}}
    <script>
    (function () {
        'use strict';

        gsap.registerPlugin(ScrollTrigger);

        var track = document.getElementById('beritaTrack');
        var wrapper = document.querySelector('.berita-track-wrapper');
        var progressBar = document.getElementById('beritaProgress');
        var hint = document.getElementById('beritaHint');

        if (!track) return;

        /* ---- Desktop: pin + scrub horizontal ---- */
        gsap.matchMedia().add('(min-width: 769px)', function () {

            var cards = track.querySelectorAll('.berita-h-card');
            var totalWidth = track.scrollWidth;
            var viewportW = window.innerWidth;
            var paddingX = 60;
            var gapTotal = (cards.length - 1) * 30;
            var contentW = 0;
            cards.forEach(function (c) { contentW += c.offsetWidth; });
            var maxScroll = -(totalWidth - viewportW + paddingX);

            // If cards fit in viewport, no scroll needed
            if (contentW <= viewportW - paddingX * 2) return;

            // Entrance: set initial state
            gsap.set(cards, { autoAlpha: 0, y: 60, scale: 0.9 });

            var endScroll = Math.abs(maxScroll) + 600;

            var tl = gsap.timeline({
                scrollTrigger: {
                    trigger: '#beritaHorizontal',
                    start: 'top top',
                    end: '+=' + endScroll,
                    pin: true,
                    scrub: 1.2,
                    anticipatePin: 1,
                    invalidateOnRefresh: true
                },
                defaults: { ease: 'none' }
            });

            // 1) Cards stagger in
            tl.to(cards, {
                autoAlpha: 1,
                y: 0,
                scale: 1,
                duration: 0.55,
                stagger: 0.1,
                ease: 'power3.out'
            }, 0);

            // 2) Track slides horizontally
            tl.to(track, {
                x: maxScroll,
                duration: 1
            }, '>-=0.15');

            // Progress bar
            ScrollTrigger.create({
                trigger: '#beritaHorizontal',
                start: 'top top',
                end: '+=' + endScroll,
                onUpdate: function (self) {
                    if (progressBar) {
                        progressBar.style.setProperty('width', (self.progress * 100) + '%');
                    }
                }
            });

            // Hide hint after entering section
            if (hint) {
                ScrollTrigger.create({
                    trigger: '#beritaHorizontal',
                    start: 'top top',
                    end: '+=300',
                    onEnter: function () {
                        gsap.to(hint, { autoAlpha: 0, y: -10, duration: 0.5, ease: 'power2.out' });
                    },
                    once: true
                });
            }

            ScrollTrigger.refresh();
        });

        /* ---- Mobile: simple fade-in-up via batch ---- */
        gsap.matchMedia().add('(max-width: 768px)', function () {
            var cards = document.querySelectorAll('.berita-h-card');
            if (!cards.length) return;

            gsap.set(cards, { autoAlpha: 0, y: 40 });

            ScrollTrigger.batch(cards, {
                interval: 0.1,
                batchMax: 3,
                onEnter: function (batch) {
                    gsap.to(batch, {
                        autoAlpha: 1,
                        y: 0,
                        duration: 0.7,
                        stagger: 0.15,
                        ease: 'power2.out',
                        overwrite: true
                    });
                },
                start: 'top 90%',
                once: true
            });
        });

    })();
    </script>

    {{-- ====== GSAP — Partner Marquee Infinite Scroll ====== --}}
    <script>
    (function () {
        'use strict';

        gsap.registerPlugin(ScrollTrigger);

        var track = document.getElementById('partnerTrack');
        if (!track) return;

        gsap.matchMedia().add('(min-width: 769px)', function () {

            var cards = track.querySelectorAll('.partner-logo-card');
            if (!cards.length) return;

            // Calculate width of one complete set (half the track)
            var cardWidths = Array.from(cards).map(function (c) { return c.offsetWidth + 40; });
            var setCount = 4; // number of batches
            var setWidth = 0;
            for (var i = 0; i < cards.length / setCount; i++) {
                setWidth += cardWidths[i] || 0;
            }
            var totalWidth = setWidth * setCount;

            // Entrance: fade in
            gsap.set(cards, { autoAlpha: 0 });
            gsap.to(cards, {
                autoAlpha: 1,
                duration: 0.6,
                stagger: 0.08,
                ease: 'power2.out',
                delay: 0.3
            });

            // Infinite marquee
            var duration = Math.max(20, totalWidth / 40); // ~40px per second
            var marquee = gsap.to(track, {
                xPercent: -50,
                duration: duration,
                ease: 'none',
                repeat: -1
            });

            // Pause on hover
            var wrapper = track.closest('.partner-marquee-wrapper');
            if (wrapper) {
                wrapper.addEventListener('mouseenter', function () { marquee.pause(); });
                wrapper.addEventListener('mouseleave', function () { marquee.resume(); });
            }

            // ScrollTrigger entrance for the whole section
            ScrollTrigger.create({
                trigger: '#partnerMarquee',
                start: 'top 85%',
                once: true,
                onEnter: function () {
                    gsap.to('.partner-marquee-content > *', {
                        autoAlpha: 1,
                        y: 0,
                        duration: 0.6,
                        stagger: 0.12,
                        ease: 'power2.out'
                    });
                }
            });

            // Set initial state for content
            gsap.set('.partner-marquee-content > *', { autoAlpha: 0, y: 24 });

        });

        /* ---- Mobile: simple fade-in ---- */
        gsap.matchMedia().add('(max-width: 768px)', function () {
            var cards = document.querySelectorAll('.partner-logo-card');
            if (!cards.length) return;

            gsap.set(cards, { autoAlpha: 0, y: 30 });
            ScrollTrigger.batch(cards, {
                interval: 0.1,
                batchMax: 2,
                onEnter: function (batch) {
                    gsap.to(batch, {
                        autoAlpha: 1,
                        y: 0,
                        duration: 0.6,
                        stagger: 0.1,
                        ease: 'power2.out',
                        overwrite: true
                    });
                },
                start: 'top 90%',
                once: true
            });
        });

    })();
    </script>

@endsection

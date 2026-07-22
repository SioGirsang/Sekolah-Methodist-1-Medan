@extends('sekolah.layout.app')

@section('title', 'SMA Methodist-1 Medan — Sekolah Unggul & Berkarakter')

@section('content')

<style>
    .hero-sekolah {
        display: flex; align-items: center; justify-content: center; text-align: center;
        min-height: 85vh; padding: 120px 20px 80px; position: relative;
    }

    .hero-badge {
        display: inline-block; padding: 8px 24px; border-radius: 999px;
        background: var(--bg); color: var(--primary); font-weight: 600;
        font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase;
        box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
        margin-bottom: 28px;
    }

    .hero-sekolah h1 {
        font-size: clamp(2rem, 5vw, 3.2rem); font-weight: 800;
        color: var(--text); line-height: 1.15; margin-bottom: 20px;
    }

    .hero-sekolah .highlight { color: var(--primary); }

    .hero-sekolah p {
        font-size: 1.05rem; color: var(--text-muted);
        max-width: 600px; margin: 0 auto 32px; line-height: 1.8;
    }

    .hero-cta {
        display: inline-block; padding: 14px 36px; border-radius: 999px;
        background: var(--primary); color: white; text-decoration: none;
        font-weight: 600; font-size: 0.95rem;
        box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark),
                    0 4px 14px rgba(37,99,235,0.25);
        transition: all .3s;
    }

    .hero-cta:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark), 0 6px 20px rgba(37,99,235,0.3); }
    .hero-cta:active { transform: scale(0.97); }

    .sambutan-section { padding: 80px 20px; }
    .sambutan-container { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }

    .sambutan-card {
        padding: 48px; border-radius: 20px;
        background: var(--surface);
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
    }

    .sambutan-card h2 { font-size: clamp(1.3rem, 2.5vw, 1.8rem); color: var(--text); margin-bottom: 20px; font-weight: 700; }
    .sambutan-card p { font-size: 0.95rem; line-height: 1.8; color: var(--text-muted); margin-bottom: 14px; }

    .sambutan-logo {
        text-align: center; padding: 40px;
        border-radius: 20px; background: var(--surface);
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
    }

    .sambutan-logo img { max-width: 220px; }

    .stat-section { padding: 80px 20px; }
    .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; max-width: 1000px; margin: 0 auto; }

    .stat-card {
        text-align: center; padding: 36px 20px; border-radius: 20px;
        background: var(--surface);
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
        transition: all .35s;
    }

    .stat-card:hover { transform: translateY(-4px); box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark); }

    .stat-card h3 { font-size: 2.2rem; font-weight: 800; color: var(--primary); margin-bottom: 6px; }
    .stat-card p { font-size: 0.9rem; color: var(--text-muted); }

    .btn-outline-neumorph {
        display: inline-block; padding: 10px 28px; border-radius: 999px;
        background: var(--bg); color: var(--primary); text-decoration: none;
        font-weight: 600; font-size: 0.85rem;
        box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
        transition: all .25s;
    }

    .btn-outline-neumorph:hover { color: var(--primary-dark); box-shadow: -2px -2px 5px var(--shadow-light), 2px 2px 5px var(--shadow-dark); }
    .btn-outline-neumorph:active { box-shadow: inset -2px -2px 5px var(--inset-light), inset 2px 2px 5px var(--inset-dark); }

    .badge {
        display: inline-block;
        background: var(--primary-light); color: var(--primary-dark);
        padding: 6px 18px; border-radius: 999px; font-size: 13px; font-weight: 600;
    }

    /* ===== SLIDESHOW ===== */
    .hero-slideshow {
        position: relative; width: 100%; height: 100vh;
        min-height: 600px; overflow: hidden;
    }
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

    /* ===== PARTNER MARQUEE ===== */
    .partner-logo-card:hover {
        box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark) !important;
        transform: translateY(-4px);
    }

    @media (max-width: 768px) {
        .hero-sekolah { min-height: 70vh; padding: 100px 20px 60px; }
        .sambutan-container { grid-template-columns: 1fr; gap: 30px; }
        .sambutan-card { padding: 32px 24px; }
        .sambutan-logo { padding: 28px; }
        .stat-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .stat-card { padding: 24px 16px; }
        .stat-card h3 { font-size: 1.8rem; }
        .hero-sekolah h1 { font-size: 2rem !important; }
        .hero-sekolah p { font-size: 0.95rem !important; }
        .partner-marquee-track { display: grid !important; grid-template-columns: 1fr 1fr !important; gap: 16px !important; }
        .partner-logo-card { min-width: auto !important; padding: 16px !important; }
        .partner-fade-left, .partner-fade-right { display: none !important; }
        .partner-marquee-wrapper { overflow: visible !important; }
        .partner-marquee-section { padding: 60px 0 !important; }
        .hero-slideshow { height: 60vh !important; min-height: 400px !important; max-height: 500px !important; }
        .hero-slideshow h2 { font-size: 28px !important; }
        .hero-slideshow p { font-size: 15px !important; }
        .slide-btn { width: 40px; height: 40px; font-size: 16px; }
        .slide-btn.left { left: 16px; }
        .slide-btn.right { right: 16px; }
    }

    @media (max-width: 480px) {
        .hero-sekolah { min-height: 60vh; padding: 80px 16px 40px; }
        .hero-sekolah h1 { font-size: 1.6rem !important; }
        .hero-sekolah p { font-size: 0.9rem !important; }
        .sambutan-card { padding: 24px 16px; }
        .sambutan-card h2 { font-size: 1.2rem !important; }
        .sambutan-card p { font-size: 0.85rem !important; }
        .stat-card { padding: 18px 12px; }
        .stat-card h3 { font-size: 1.5rem; }
        .stat-card p { font-size: 0.8rem; }
        .hero-slideshow { height: 50vh !important; min-height: 300px !important; max-height: 400px !important; }
        .hero-slideshow h2 { font-size: 22px !important; }
        .hero-slideshow p { font-size: 13px !important; }
    }
</style>

{{-- ================= SLIDESHOW ================= --}}
@php
    $slides = [
        [
            'judul' => 'Selamat Datang di Methodist-1 Medan',
            'isi' => 'Methodist-1 Medan — institusi pendidikan swasta terbaik di Sumatera Utara, berkomitmen mencetak generasi unggul, berintegritas, dan berkarakter sejak 1958.',
            'thumbnail' => 'https://picsum.photos/seed/school1/1920/1080',
        ],
        [
            'judul' => 'Unggul dalam Prestasi, Berkarakter Kristiani',
            'isi' => 'Dengan visi menjadi sekolah unggul dan berkarakter Kristiani, kami terus berinovasi dalam pembelajaran, pengembangan bakat, dan pembentukan karakter siswa.',
            'thumbnail' => 'https://picsum.photos/seed/school2/1920/1080',
        ],
        [
            'judul' => 'Lingkungan Belajar yang Aman dan Nyaman',
            'isi' => 'Kami menciptakan lingkungan belajar yang aman, inklusif, dan bermartabat bagi seluruh warga sekolah.',
            'thumbnail' => 'https://picsum.photos/seed/school3/1920/1080',
        ],
        [
            'judul' => 'Berprestasi di Berbagai Bidang',
            'isi' => 'Siswa Methodist-1 Medan terus meraih prestasi di bidang akademik, olahraga, seni, dan teknologi baik di tingkat nasional maupun internasional.',
            'thumbnail' => 'https://picsum.photos/seed/school4/1920/1080',
        ],
        [
            'judul' => 'Didukung Tenaga Pendidik Profesional',
            'isi' => 'Tenaga pendidik yang kompeten dan berpengalaman siap membimbing siswa mencapai potensi terbaik mereka dalam setiap proses pembelajaran.',
            'thumbnail' => 'https://picsum.photos/seed/school5/1920/1080',
        ],
    ];
@endphp

<section class="hero-slideshow" style="margin-top:-90px;padding-top:90px;">
    @foreach ($slides as $i => $slide)
        <a href="{{ route('sekolah.tentang') }}" class="slide"
            style="display:{{ $i == 0 ? 'block' : 'none' }};position:absolute;inset:0;">
            <img src="{{ $slide['thumbnail'] }}" alt="{{ $slide['judul'] }}"
                style="width:100%;height:100%;object-fit:cover;">
            <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(13,59,102,.85) 0%,rgba(13,59,102,.4) 50%,rgba(13,59,102,.15) 100%);"></div>
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;">
                <div style="text-align:center;max-width:850px;padding:0 40px;color:white;">
                    <span class="badge" style="background:var(--primary-light);color:var(--primary-dark);margin-bottom:20px;display:inline-block;">
                        Methodist-1 Medan
                    </span>
                    <h2 style="font-size:48px;line-height:1.2;font-weight:800;">{{ $slide['judul'] }}</h2>
                    <p style="margin-top:16px;font-size:18px;opacity:.9;line-height:1.7;">{{ $slide['isi'] }}</p>
                </div>
            </div>
        </a>
    @endforeach
    <button onclick="prevSlide()" class="slide-btn left"><i class="fa-solid fa-chevron-left"></i></button>
    <button onclick="nextSlide()" class="slide-btn right"><i class="fa-solid fa-chevron-right"></i></button>
</section>

<section class="sambutan-section">
    <div class="sambutan-container">
        <div class="sambutan-card">
            <h2>Selamat Datang di Methodist-1 Medan</h2>
            <p>
                Methodist-1 Medan merupakan salah satu institusi pendidikan swasta terbaik
                dan tertua di Sumatera Utara. Berlokasi di Jl. Hang Tuah No. 4 Medan, sekolah ini
                telah berdiri sejak 11 September 1958 dan telah melahirkan ribuan alumni yang
                berkiprah di berbagai bidang.
            </p>
            <p>
                Dengan visi menjadi sekolah unggul dan berkarakter Kristiani, kami terus
                berinovasi dalam pembelajaran, pengembangan bakat, dan pembentukan karakter
                siswa melalui berbagai program akademik dan non-akademik.
            </p>
            <a href="{{ route('sekolah.tentang') }}" class="btn-outline-neumorph">Tentang Kami</a>
        </div>
        <div class="sambutan-logo">
            <img src="{{ asset('assets/img/LOGO UMI.png') }}" alt="Logo Methodist-1 Medan">
        </div>
    </div>
</section>

<section class="stat-section">
    <div class="stat-grid">
        <div class="stat-card">
            <h3>1958</h3>
            <p>Berdiri Sejak</p>
        </div>
        <div class="stat-card">
            <h3>60+</h3>
            <p>Tahun Pengabdian</p>
        </div>
        <div class="stat-card">
            <h3>1000+</h3>
            <p>Siswa Aktif</p>
        </div>
        <div class="stat-card">
            <h3>100%</h3>
            <p>Berkarakter Kristiani</p>
        </div>
    </div>
</section>

{{-- ================= PARTNER MARQUEE ================= --}}
<section class="partner-marquee-section" id="partnerMarquee" style="padding:100px 0;background:var(--bg-soft);position:relative;overflow:hidden;text-align:center;">

    <div class="partner-marquee-content" style="position:relative;z-index:2;padding:0 20px;margin-bottom:55px;">
        <span class="badge" style="background:var(--primary-light);color:var(--primary-dark);">MITRA & DUKUNGAN</span>
        <h2 style="font-size:36px;font-weight:800;color:var(--text);margin:18px auto 10px;max-width:800px;line-height:1.3;">Bersama Ciptakan Pendidikan <span style="color:var(--primary);">Berkualitas</span> dan <span style="color:var(--primary);">Berkarakter</span></h2>
        <p style="max-width:680px;margin:0 auto;color:var(--text-muted);line-height:1.7;font-size:15px;">Didukung oleh institusi pendidikan dan pemerintah dalam mewujudkan generasi unggul, berintegritas, dan berkarakter Kristiani</p>
    </div>

    <div class="partner-marquee-wrapper" style="position:relative;max-width:1100px;margin:0 auto;padding:0 20px;overflow:hidden;">
        <div class="partner-fade-left" style="position:absolute;top:0;left:0;width:100px;height:100%;z-index:5;pointer-events:none;background:linear-gradient(to right, var(--bg-soft), transparent);"></div>
        <div class="partner-fade-right" style="position:absolute;top:0;right:0;width:100px;height:100%;z-index:5;pointer-events:none;background:linear-gradient(to left, var(--bg-soft), transparent);"></div>

        <div class="partner-marquee-track" id="partnerTrack" style="display:flex;gap:40px;padding:40px 20px;will-change:transform;">
            @php $batch = range(1, 4); @endphp
            @foreach ($batch as $batchN)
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    gsap.registerPlugin(ScrollTrigger);

    gsap.set('.sambutan-card', { autoAlpha: 0, x: -60 });
    gsap.set('.sambutan-logo', { autoAlpha: 0, x: 60 });
    ScrollTrigger.create({
        trigger: '.sambutan-container', start: 'top 85%', once: true,
        onEnter: function() {
            gsap.to('.sambutan-card', { autoAlpha: 1, x: 0, duration: 0.7, ease: 'power3.out' });
            gsap.to('.sambutan-logo', { autoAlpha: 1, x: 0, duration: 0.7, delay: 0.2, ease: 'power3.out' });
        }
    });

    var statCards = gsap.utils.toArray('.stat-card');
    if (statCards.length) {
        gsap.set(statCards, { autoAlpha: 0, y: 50 });
        ScrollTrigger.batch(statCards, {
            interval: 0.08, batchMax: 2,
            onEnter: function(batch) {
                gsap.to(batch, { autoAlpha: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'back.out(1.1)', overwrite: true });
                batch.forEach(function(el) {
                    var h3 = el.querySelector('h3');
                    if (!h3) return;
                    var text = h3.textContent;
                    var num = parseInt(text);
                    if (isNaN(num) || text.indexOf('+') > -1 || text.indexOf('%') > -1 || text.indexOf('-') > -1) return;
                    var obj = { val: 0 };
                    gsap.to(obj, {
                        val: num, duration: 1, ease: 'power2.out',
                        onUpdate: function() { h3.textContent = Math.round(obj.val); }
                    });
                });
            },
            start: 'top 88%', once: true
        });
    }
});
</script>

{{-- ====== SLIDESHOW CROSSFADE ====== --}}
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

{{-- ====== PARTNER MARQUEE INFINITE SCROLL ====== --}}
<script>
(function () {
    'use strict';

    gsap.registerPlugin(ScrollTrigger);

    var track = document.getElementById('partnerTrack');
    if (!track) return;

    gsap.matchMedia().add('(min-width: 769px)', function () {

        var cards = track.querySelectorAll('.partner-logo-card');
        if (!cards.length) return;

        var cardWidths = Array.from(cards).map(function (c) { return c.offsetWidth + 40; });
        var setCount = 4;
        var setWidth = 0;
        for (var i = 0; i < cards.length / setCount; i++) {
            setWidth += cardWidths[i] || 0;
        }
        var totalWidth = setWidth * setCount;

        gsap.set(cards, { autoAlpha: 0 });
        gsap.to(cards, {
            autoAlpha: 1,
            duration: 0.6,
            stagger: 0.08,
            ease: 'power2.out',
            delay: 0.3
        });

        var duration = Math.max(20, totalWidth / 40);
        var marquee = gsap.to(track, {
            xPercent: -50,
            duration: duration,
            ease: 'none',
            repeat: -1
        });

        var wrapper = track.closest('.partner-marquee-wrapper');
        if (wrapper) {
            wrapper.addEventListener('mouseenter', function () { marquee.pause(); });
            wrapper.addEventListener('mouseleave', function () { marquee.resume(); });
        }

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

        gsap.set('.partner-marquee-content > *', { autoAlpha: 0, y: 24 });

    });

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

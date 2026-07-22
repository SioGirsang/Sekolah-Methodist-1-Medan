@extends('sekolah.layout.app')

@section('title', 'Tentang — SMA Methodist-1 Medan')

@section('content')

<style>
    .tentang-wrapper { padding: 80px 20px 60px; max-width: 1100px; margin: 0 auto; }

    .tentang-hero {
        border-radius: 20px; padding: 52px 48px; margin-bottom: 40px;
        background: var(--surface);
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
    }

    .tentang-hero h1 { font-size: clamp(1.5rem, 3vw, 2.2rem); color: var(--text); margin-bottom: 16px; font-weight: 700; }
    .tentang-hero p { font-size: 1rem; line-height: 1.8; color: var(--text-muted); max-width: 800px; }

    .tentang-card {
        border-radius: 20px; padding: 48px; margin-bottom: 36px;
        background: var(--surface);
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
    }

    .tentang-card h2 {
        font-size: 1.4rem; color: var(--text); margin-bottom: 20px;
        font-weight: 700; padding-left: 16px; border-left: 4px solid var(--primary);
    }

    .tentang-card p { font-size: 0.95rem; line-height: 1.8; color: var(--text-muted); margin-bottom: 14px; }

    .visi-misi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 24px;
    }

    .vm-card {
        border-radius: 20px; padding: 36px;
        background: var(--surface);
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
        transition: all .35s;
    }

    .vm-card:hover { transform: translateY(-3px); box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark); }

    .vm-card h3 { font-size: 1.2rem; color: var(--primary); margin-bottom: 16px; font-weight: 700; }
    .vm-card p { font-size: 0.95rem; line-height: 1.8; color: var(--text-muted); }
    .vm-card ul { padding-left: 18px; }
    .vm-card li { margin-bottom: 10px; font-size: 0.95rem; line-height: 1.7; color: var(--text-muted); }

    @media (max-width: 768px) {
        .tentang-wrapper { padding: 60px 16px 40px; }
        .tentang-hero { padding: 32px 24px; }
        .tentang-card { padding: 32px 24px; }
        .visi-misi-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 480px) {
        .tentang-wrapper { padding: 40px 12px 30px; }
        .tentang-hero { padding: 24px 18px; }
        .tentang-hero h1 { font-size: 1.3rem !important; }
        .tentang-hero p { font-size: 0.9rem !important; }
        .tentang-card { padding: 24px 18px; }
        .tentang-card h2 { font-size: 1.2rem !important; }
        .tentang-card p { font-size: 0.85rem !important; }
        .vm-card { padding: 24px 20px; }
    }
</style>

<div class="tentang-wrapper">
    <div class="tentang-hero">
        <h1>Tentang Methodist-1 Medan</h1>
        <p>
            Methodist-1 Medan adalah institusi pendidikan swasta yang berlokasi di
            Jl. Hang Tuah No. 4 Medan, Sumatera Utara. Berdiri sejak 11 September 1958,
            sekolah ini telah menjadi salah satu institusi pendidikan terbaik dan tertua
            di Sumatera Utara.
        </p>
    </div>

    <div class="tentang-card">
        <h2>Sejarah</h2>
        <p style="margin-bottom:28px;">Perjalanan Methodist-1 Medan sejak didirikan hingga menjadi salah satu institusi pendidikan terbaik di Sumatera Utara.</p>

        <div class="sejarah-timeline" style="position:relative;padding-left:36px;">
            <div style="position:absolute;left:14px;top:0;bottom:0;width:2px;background:var(--primary-light);border-radius:999px;"></div>

            <div style="position:relative;margin-bottom:28px;padding-left:28px;">
                <div style="position:absolute;left:-24px;top:2px;width:16px;height:16px;border-radius:50%;background:var(--primary);border:3px solid var(--surface);box-shadow:-2px -2px 6px var(--shadow-light),2px 2px 6px var(--shadow-dark);z-index:2;"></div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;flex-wrap:wrap;">
                    <span style="background:var(--primary-light);color:var(--primary-dark);padding:2px 12px;border-radius:999px;font-size:11px;font-weight:700;">11 Sep 1958</span>
                    <strong style="font-size:16px;color:var(--text);">Pendirian Sekolah</strong>
                </div>
                <p style="font-size:14px;color:var(--text-muted);line-height:1.7;margin:0;">Methodist-1 Medan didirikan di Jl. Hang Tuah No. 4 Medan di bawah naungan Yayasan Pendidikan Methodist Indonesia, dengan moto "Unggul dalam Prestasi, Berkarakter Kristiani".</p>
            </div>

            <div style="position:relative;margin-bottom:28px;padding-left:28px;">
                <div style="position:absolute;left:-24px;top:2px;width:16px;height:16px;border-radius:50%;background:var(--primary);border:3px solid var(--surface);box-shadow:-2px -2px 6px var(--shadow-light),2px 2px 6px var(--shadow-dark);z-index:2;"></div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;flex-wrap:wrap;">
                    <span style="background:var(--primary-light);color:var(--primary-dark);padding:2px 12px;border-radius:999px;font-size:11px;font-weight:700;">6+ Dekade</span>
                    <strong style="font-size:16px;color:var(--text);">Perjalanan &amp; Prestasi</strong>
                </div>
                <p style="font-size:14px;color:var(--text-muted);line-height:1.7;margin:0;">Selama lebih dari enam dekade, sekolah ini telah mendidik ribuan alumni yang berkiprah di berbagai bidang, dengan landasan nilai-nilai kristiani, integritas, dan keunggulan akademik.</p>
            </div>

            <div style="position:relative;padding-left:28px;">
                <div style="position:absolute;left:-24px;top:2px;width:16px;height:16px;border-radius:50%;background:var(--primary);border:3px solid var(--surface);box-shadow:-2px -2px 6px var(--shadow-light),2px 2px 6px var(--shadow-dark);z-index:2;"></div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;flex-wrap:wrap;">
                    <span style="background:var(--primary-light);color:var(--primary-dark);padding:2px 12px;border-radius:999px;font-size:11px;font-weight:700;">Sekarang</span>
                    <strong style="font-size:16px;color:var(--text);">Sekolah Unggul &amp; Berkarakter</strong>
                </div>
                <p style="font-size:14px;color:var(--text-muted);line-height:1.7;margin:0;">Terus berkomitmen memberikan pendidikan berkualitas yang membentuk siswa menjadi pribadi cerdas, beriman, dan berakhlak mulia melalui program akademik dan non-akademik yang inovatif.</p>
            </div>
        </div>
    </div>

    <div class="visi-misi-grid">
        <div class="vm-card">
            <h3>Visi</h3>
            <p>Terwujudnya Methodist-1 Medan yang unggul dalam prestasi dan berkarakter Kristiani.</p>
        </div>
        <div class="vm-card">
            <h3>Misi</h3>
            <ul>
                <li>Melaksanakan pembelajaran yang efektif, kreatif, dan inovatif.</li>
                <li>Mengembangkan potensi peserta didik secara optimal.</li>
                <li>Membentuk karakter Kristiani yang beriman, berakhlak mulia, dan bertanggung jawab.</li>
                <li>Menciptakan lingkungan sekolah yang aman, nyaman, dan inklusif.</li>
                <li>Menjalin kerjasama dengan orang tua, masyarakat, dan institusi terkait.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    gsap.registerPlugin(ScrollTrigger);

    gsap.set('.tentang-hero > *', { autoAlpha: 0, y: 30 });
    gsap.to('.tentang-hero > *', { autoAlpha: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'power3.out' });

    gsap.set('.tentang-card', { autoAlpha: 0, y: 50 });
    ScrollTrigger.create({
        trigger: '.tentang-card', start: 'top 85%', once: true,
        onEnter: function() { gsap.to('.tentang-card', { autoAlpha: 1, y: 0, duration: 0.7, ease: 'power3.out' }); }
    });

    var sejarahItems = document.querySelectorAll('.sejarah-timeline > div');
    if (sejarahItems.length) {
        gsap.set(sejarahItems, { autoAlpha: 0, x: -20 });
        ScrollTrigger.create({
            trigger: '.sejarah-timeline', start: 'top 85%', once: true,
            onEnter: function() {
                gsap.to(sejarahItems, { autoAlpha: 1, x: 0, duration: 0.5, stagger: 0.15, ease: 'power3.out' });
            }
        });
    }

    var vmCards = gsap.utils.toArray('.vm-card');
    if (vmCards.length) {
        gsap.set(vmCards, { autoAlpha: 0 });
        gsap.set(vmCards[0], { x: -50 });
        if (vmCards[1]) gsap.set(vmCards[1], { x: 50 });
        ScrollTrigger.create({
            trigger: '.visi-misi-grid', start: 'top 85%', once: true,
            onEnter: function() {
                gsap.to(vmCards, { autoAlpha: 1, x: 0, duration: 0.6, stagger: 0.15, ease: 'power3.out' });
            }
        });
    }
});
</script>
@endsection

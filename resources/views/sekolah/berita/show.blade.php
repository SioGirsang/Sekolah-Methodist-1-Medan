@extends('sekolah.layout.app')

@section('title', $berita->judul)

@section('content')

{{-- Reader Progress Bar --}}
<div id="readerProgress" style="position:fixed;top:0;left:0;width:0%;height:3px;background:linear-gradient(90deg,var(--primary),var(--primary-light));z-index:9999;transition:width .1s linear;"></div>

<style>
    .berita-detail-wrapper { padding: 80px 20px 60px; max-width: 800px; margin: 0 auto; }

    .berita-detail-thumb {
        width: 100%; max-height: 420px; object-fit: cover;
        border-radius: 20px; margin-bottom: 32px;
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
    }

    .berita-detail-meta { margin-bottom: 16px; display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }

    .berita-detail-badge {
        display: inline-block; padding: 5px 16px; border-radius: 999px; font-size: 0.75rem; font-weight: 600;
        background: var(--bg); color: var(--primary); text-transform: uppercase; letter-spacing: 0.5px;
        box-shadow: inset -2px -2px 4px var(--inset-light), inset 2px 2px 4px var(--inset-dark);
    }

    .berita-detail-date { font-size: 0.85rem; color: var(--text-muted); }

    .berita-detail-title {
        font-size: clamp(1.5rem, 3vw, 2rem); color: var(--text);
        margin-bottom: 28px; font-weight: 700; line-height: 1.3;
    }

    .berita-detail-body {
        font-size: 1rem; line-height: 1.9; color: var(--text);
        padding: 40px; border-radius: 20px;
        background: var(--surface);
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
    }

    .berita-detail-body img { max-width: 100%; border-radius: var(--radius); margin: 24px 0; }

    .berita-detail-back {
        display: inline-flex; align-items: center; gap: 8px; margin-top: 36px;
        padding: 10px 28px; border-radius: 999px;
        background: var(--bg); color: var(--primary); text-decoration: none;
        font-weight: 600; font-size: 0.85rem;
        box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
        transition: all .25s;
    }

    .berita-detail-back:hover { color: var(--primary-dark); box-shadow: -2px -2px 5px var(--shadow-light), 2px 2px 5px var(--shadow-dark); }
    .berita-detail-back:active { box-shadow: inset -2px -2px 5px var(--inset-light), inset 2px 2px 5px var(--inset-dark); }

    @media (max-width: 768px) {
        .berita-detail-wrapper { padding: 60px 16px 40px; }
        .berita-detail-body { padding: 24px 20px; }
    }

    @media (max-width: 480px) {
        .berita-detail-wrapper { padding: 40px 12px; }
        .berita-detail-body { padding: 20px 16px; }
        .berita-detail-title { font-size: 1.3rem !important; }
    }
</style>

<div class="berita-detail-wrapper">
    @if($berita->thumbnail)
        <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt="{{ $berita->judul }}" class="berita-detail-thumb">
    @else
        <img src="{{ asset('assets/img/default-thumbnail.png') }}" alt="Thumbnail Default" class="berita-detail-thumb">
    @endif

    <div class="berita-detail-meta">
        <span class="berita-detail-badge">{{ strtoupper($berita->kategori) }}</span>
        <span class="berita-detail-date">{{ $berita->created_at->format('d M Y') }}</span>
    </div>

    <h1 class="berita-detail-title">{{ $berita->judul }}</h1>

    <div class="berita-detail-body">
        {!! $berita->isi !!}
    </div>

    <a href="{{ route('sekolah.berita.index') }}" class="berita-detail-back">← Kembali ke Berita</a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    gsap.registerPlugin(ScrollTrigger);

    var progressBar = document.getElementById('readerProgress');
    if (progressBar) {
        window.addEventListener('scroll', function() {
            var scrollTop = window.scrollY;
            var docHeight = document.documentElement.scrollHeight - window.innerHeight;
            var progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
            progressBar.style.width = Math.min(progress, 100) + '%';
        }, {passive: true});
    }

    var thumb = document.querySelector('.berita-detail-thumb');
    if (thumb) {
        gsap.from(thumb, { autoAlpha: 0, scale: 1.1, duration: 0.7, ease: 'power3.out' });
    }

    gsap.set('.berita-detail-meta > *', { autoAlpha: 0, y: -15 });
    gsap.to('.berita-detail-meta > *', { autoAlpha: 1, y: 0, duration: 0.4, stagger: 0.08, delay: 0.3, ease: 'power2.out' });

    gsap.set('.berita-detail-title', { autoAlpha: 0, y: 20 });
    gsap.to('.berita-detail-title', { autoAlpha: 1, y: 0, duration: 0.5, delay: 0.5, ease: 'power2.out' });

    gsap.set('.berita-detail-body', { autoAlpha: 0, y: 40 });
    ScrollTrigger.create({
        trigger: '.berita-detail-body', start: 'top 85%', once: true,
        onEnter: function() { gsap.to('.berita-detail-body', { autoAlpha: 1, y: 0, duration: 0.7, ease: 'power3.out' }); }
    });

    gsap.set('.berita-detail-back', { autoAlpha: 0, y: 20 });
    ScrollTrigger.create({
        trigger: '.berita-detail-back', start: 'top 95%', once: true,
        onEnter: function() { gsap.to('.berita-detail-back', { autoAlpha: 1, y: 0, duration: 0.5, delay: 0.3, ease: 'power2.out' }); }
    });
});
</script>
@endsection

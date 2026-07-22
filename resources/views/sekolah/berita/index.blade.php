@extends('sekolah.layout.app')

@section('title', 'Berita & Informasi — SMA Methodist-1 Medan')

@section('content')

<style>
    .berita-wrapper { padding: 80px 20px 60px; max-width: 1200px; margin: 0 auto; }

    .berita-header {
        text-align: center; margin-bottom: 48px;
        padding: 40px 20px; border-radius: 20px;
        background: var(--surface);
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
    }

    .berita-header h2 { font-size: clamp(1.5rem, 3vw, 2rem); color: var(--text); margin-bottom: 10px; font-weight: 700; }
    .berita-header p { font-size: 1rem; color: var(--text-muted); max-width: 500px; margin: 0 auto; }

    .berita-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 28px; }

    .berita-card {
        background: var(--surface); border-radius: 20px; overflow: hidden;
        box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
        transition: all .35s;
    }

    .berita-card:hover { transform: translateY(-4px); box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark); }

    .berita-thumb { height: 200px; overflow: hidden; }
    .berita-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
    .berita-card:hover .berita-thumb img { transform: scale(1.05); }

    .berita-content { padding: 24px; }

    .berita-badge {
        display: inline-block; padding: 5px 14px; border-radius: 999px; font-size: 0.7rem; font-weight: 600;
        background: var(--bg); color: var(--primary); text-transform: uppercase; letter-spacing: 0.5px;
        box-shadow: inset -2px -2px 4px var(--inset-light), inset 2px 2px 4px var(--inset-dark);
        margin-bottom: 12px;
    }

    .berita-content h4 { font-size: 1.05rem; color: var(--text); margin: 0 0 10px; line-height: 1.4; font-weight: 600; }
    .berita-content p { font-size: 0.9rem; color: var(--text-muted); line-height: 1.7; }

    .berita-link {
        display: inline-flex; align-items: center; gap: 6px; margin-top: 14px;
        color: var(--primary); font-weight: 600; font-size: 0.85rem; text-decoration: none; transition: gap .3s;
    }

    .berita-link:hover { gap: 10px; }

    .berita-empty { grid-column: 1 / -1; text-align: center; padding: 60px 0; color: var(--text-muted); }
    .pagination { justify-content: center; margin-top: 44px; }

    @media (max-width: 768px) {
        .berita-wrapper { padding: 60px 16px 40px; }
        .berita-grid { grid-template-columns: 1fr; gap: 20px; }
        .berita-header { padding: 28px 16px; }
    }

    @media (max-width: 480px) {
        .berita-wrapper { padding: 40px 12px 30px; }
        .berita-grid { gap: 16px; }
        .berita-header h2 { font-size: 1.3rem; }
        .berita-thumb { height: 160px; }
        .berita-content { padding: 18px; }
        .berita-content h4 { font-size: 1rem; }
    }
</style>

<div class="berita-wrapper">
    <div class="berita-header">
        <h2>Berita &amp; Informasi Sekolah</h2>
        <p>Kabar terbaru seputar kegiatan dan prestasi SMA Methodist-1 Medan.</p>
    </div>

    <div class="berita-grid">
        @forelse($berita as $item)
            <div class="berita-card">
                <div class="berita-thumb">
                    @if($item->thumbnail)
                        <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->judul }}" loading="lazy">
                    @else
                        <img src="{{ asset('assets/img/default-thumbnail.png') }}" alt="Thumbnail Default" loading="lazy">
                    @endif
                </div>
                <div class="berita-content">
                    <span class="berita-badge">{{ strtoupper($item->kategori) }}</span>
                    <h4>{{ $item->judul }}</h4>
                    <p>{{ Str::limit(strip_tags($item->isi), 120) }}</p>
                    <a href="{{ route('sekolah.berita.show', $item->slug) }}" class="berita-link">
                        Baca Selengkapnya <span>→</span>
                    </a>
                </div>
            </div>
        @empty
            <div class="berita-empty">Belum ada berita yang dipublikasikan.</div>
        @endforelse
    </div>

    <div class="pagination">{{ $berita->links() }}</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    gsap.registerPlugin(ScrollTrigger);

    gsap.from('.berita-header > *', { y: -20, autoAlpha: 0, duration: 0.5, stagger: 0.1, ease: 'power3.out' });

    var cards = gsap.utils.toArray('.berita-card');
    if (cards.length) {
        gsap.set(cards, { autoAlpha: 0, y: 50 });
        ScrollTrigger.batch(cards, {
            interval: 0.1, batchMax: 3,
            onEnter: function(batch) {
                gsap.to(batch, { autoAlpha: 1, y: 0, duration: 0.6, stagger: { each: 0.1, from: 'start' }, ease: 'power2.out', overwrite: true });
            },
            start: 'top 88%', once: true
        });
    }
});
</script>
@endsection

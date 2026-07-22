<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link rel="icon" href="{{ asset('assets/img/LOGO UMI.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/LOGO UMI.png') }}">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js"></script>
    <style>
        :root {
            --bg: #E4EBF5;
            --bg-soft: #EAF1F9;
            --surface: #FFFFFF;
            --primary: #2563EB;
            --primary-light: #93C5FD;
            --primary-dark: #1D4ED8;
            --text: #1E293B;
            --text-muted: #64748B;
            --shadow-light: rgba(255,255,255,0.9);
            --shadow-dark: rgba(163,177,194,0.55);
            --inset-light: rgba(255,255,255,0.7);
            --inset-dark: rgba(163,177,194,0.35);
            --radius: 16px;
            --radius-pill: 999px;
            --radius-sm: 12px;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #2B303A;
                --bg-soft: #323743;
                --surface: #383D4A;
                --primary: #60A5FA;
                --primary-light: #93C5FD;
                --primary-dark: #3B82F6;
                --text: #E2E8F0;
                --text-muted: #94A3B8;
                --shadow-light: rgba(255,255,255,0.04);
                --shadow-dark: rgba(0,0,0,0.55);
                --inset-light: rgba(255,255,255,0.03);
                --inset-dark: rgba(0,0,0,0.35);
            }
        }

        [data-theme="light"] {
            --bg: #E4EBF5;
            --bg-soft: #EAF1F9;
            --surface: #FFFFFF;
            --primary: #2563EB;
            --primary-light: #93C5FD;
            --primary-dark: #1D4ED8;
            --text: #1E293B;
            --text-muted: #64748B;
            --shadow-light: rgba(255,255,255,0.9);
            --shadow-dark: rgba(163,177,194,0.55);
            --inset-light: rgba(255,255,255,0.7);
            --inset-dark: rgba(163,177,194,0.35);
            --radius: 16px;
            --radius-pill: 999px;
            --radius-sm: 12px;
        }

        [data-theme="dark"] {
            --bg: #2B303A;
            --bg-soft: #323743;
            --surface: #383D4A;
            --primary: #60A5FA;
            --primary-light: #93C5FD;
            --primary-dark: #3B82F6;
            --text: #E2E8F0;
            --text-muted: #94A3B8;
            --shadow-light: rgba(255,255,255,0.04);
            --shadow-dark: rgba(0,0,0,0.55);
            --inset-light: rgba(255,255,255,0.03);
            --inset-dark: rgba(0,0,0,0.35);
            --radius: 16px;
            --radius-pill: 999px;
            --radius-sm: 12px;
        }

        html, body { max-width: 100%; overflow-x: hidden; }
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        img, video, iframe { max-width: 100%; height: auto; vertical-align: middle; }

        table { overflow-x: auto; display: block; }

        button:disabled,
        input:disabled,
        select:disabled,
        textarea:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        body {
            font-family: 'Nunito', 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.7;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', 'Nunito', sans-serif;
        }

        header {
            position: fixed; top: 0; width: 100%;
            background: transparent;
            z-index: 999;
            padding: 16px 0 0;
            padding-top: max(16px, env(safe-area-inset-top, 0px));
        }

        header,
        header * {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Helvetica Neue', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .header-inner {
            max-width: 1300px; margin: 0 auto; padding: 0 20px;
            display: flex; align-items: center; justify-content: space-between;
        }

        .logo { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .logo img { width: 42px; height: 42px; border-radius: 10px; }
        .logo-text { font-weight: 700; font-size: 0.85rem; color: var(--text); line-height: 1.2; }
        .logo-text span { font-weight: 500; color: var(--text-muted); font-size: 0.7rem; }

        .nav-capsule {
            display: flex; align-items: center; gap: 2px;
            background: var(--surface);
            padding: 4px 5px;
            border-radius: var(--radius-pill);
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
            position: absolute; left: 50%; transform: translateX(-50%);
            isolation: isolate;
        }

        .nav-indicator {
            position: absolute; top: 4px; bottom: 4px;
            border-radius: var(--radius-pill);
            background: var(--primary);
            z-index: 0;
            transition: left .35s cubic-bezier(.22,1,.36,1), width .35s cubic-bezier(.22,1,.36,1);
            pointer-events: none;
        }

        .nav-hover-indicator {
            position: absolute; top: 4px; bottom: 4px;
            border-radius: var(--radius-pill);
            background: var(--primary);
            z-index: 0;
            opacity: 0;
            transition: opacity .2s, left .2s ease, width .2s ease;
            pointer-events: none;
        }

        .nav-hover-indicator.visible { opacity: 0.12; }

        .nav-capsule > a,
        .nav-capsule .nav-lapor {
            text-decoration: none; color: var(--text); font-weight: 500;
            font-size: 0.85rem; padding: 8px 18px; border-radius: var(--radius-pill);
            white-space: nowrap; position: relative; z-index: 1;
        }

        .nav-capsule > a.active {
            color: white; font-weight: 600;
        }

        .nav-capsule .nav-lapor {
            color: #DC2626 !important; font-weight: 600 !important;
            padding: 8px 20px !important;
        }

        .nav-capsule .nav-lapor.active {
            color: white !important;
        }

        .nav-capsule .nav-lapor i { margin-right: 6px; }

        .header-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }

        .btn-neumorph {
            display: inline-block; padding: 8px 20px; border-radius: var(--radius-pill);
            background: var(--bg); color: var(--text); text-decoration: none;
            font-weight: 500; font-size: 0.8rem;
            box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
            transition: all .25s; border: none; cursor: pointer;
        }

        .btn-neumorph:hover {
            box-shadow: -2px -2px 5px var(--shadow-light), 2px 2px 5px var(--shadow-dark);
            color: var(--primary);
        }

        .btn-neumorph:active {
            box-shadow: inset -2px -2px 5px var(--inset-light), inset 2px 2px 5px var(--inset-dark);
        }

        .btn-primary-neumorph {
            display: inline-block; padding: 8px 20px; border-radius: var(--radius-pill);
            background: var(--primary); color: white; text-decoration: none;
            font-weight: 600; font-size: 0.8rem;
            box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
            transition: all .25s; border: none; cursor: pointer;
        }

        .btn-primary-neumorph:hover {
            background: var(--primary-dark); transform: translateY(-1px);
        }

        .btn-primary-neumorph:active {
            transform: scale(0.97);
        }

        .btn-apple {
            display: inline-block; padding: 8px 20px; border-radius: var(--radius-pill);
            background: var(--surface); color: var(--text); text-decoration: none;
            font-weight: 500; font-size: 0.8rem; border: none; cursor: pointer;
            transition: all .2s;
        }
        .btn-apple:hover { background: var(--bg-soft); }

        .theme-toggle {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--surface); border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted); font-size: 16px;
            transition: all .2s; flex-shrink: 0;
            position: relative; z-index: 1001;
        }
        .theme-toggle:hover { background: var(--bg-soft); color: var(--text); }

        .btn-apple-primary {
            display: inline-block; padding: 8px 20px; border-radius: var(--radius-pill);
            background: var(--primary); color: white; text-decoration: none;
            font-weight: 600; font-size: 0.8rem; border: none; cursor: pointer;
            transition: all .2s;
        }
        .btn-apple-primary:hover { background: var(--primary-dark); }

        .user-name { font-size: 0.8rem; color: var(--text-muted); font-weight: 500; }

        .hamburger {
            display: none; width: 42px; height: 42px; border-radius: var(--radius-sm);
            background: var(--bg); border: none; cursor: pointer;
            flex-direction: column; justify-content: center; align-items: center; gap: 5px;
            box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
            transition: all .25s;
        }
        .hamburger:active { box-shadow: inset -2px -2px 5px var(--inset-light), inset 2px 2px 5px var(--inset-dark); }

        .hamburger span {
            display: block; width: 18px; height: 2px; background: var(--text); border-radius: 2px;
            transition: all .3s;
        }

        .content-wrapper { margin-top: 90px; }

        .mobile-menu {
            position: fixed; top: 80px; right: 16px; width: 280px;
            background: var(--bg); border-radius: 20px;
            box-shadow: -8px -8px 20px var(--shadow-light), 8px 8px 20px var(--shadow-dark);
            display: none; flex-direction: column; padding: 16px; z-index: 1000;
            animation: menuPop .3s ease;
        }

        .mobile-menu.active { display: flex; }
        .mobile-menu ul { list-style: none; padding: 0; }
        .mobile-menu li { margin-bottom: 6px; }

        .mobile-menu a {
            color: var(--text); font-weight: 500; text-decoration: none; font-size: 0.9rem;
            display: block; padding: 10px 14px; border-radius: var(--radius-sm);
            transition: all .2s;
        }

        .mobile-menu a:hover { background: var(--bg-soft); }

        .mobile-menu .mobile-auth { margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--text-muted); display: flex; flex-direction: column; gap: 8px; opacity: 0.5; }

        @media (prefers-reduced-motion: no-preference) {
            @keyframes menuPop {
                from { opacity: 0; transform: translateY(-10px) scale(.96); }
                to { opacity: 1; transform: translateY(0) scale(1); }
            }
        }

        .neumorph {
            box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
        }

        .neumorph-inset {
            box-shadow: inset -4px -4px 8px var(--inset-light), inset 4px 4px 8px var(--inset-dark);
        }

        .neumorph-card {
            background: var(--surface); border-radius: var(--radius);
            box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
            transition: all .35s;
        }

        .neumorph-card:hover {
            box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark);
            transform: translateY(-2px);
        }

        .pre-footer {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
            padding: 60px 40px 40px;
            max-width: 1300px;
            margin: 0 auto 20px;
            position: relative;
        }

        .pre-footer-inner {
            max-width: 1300px; margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 40px;
        }

        .pre-footer-brand .pre-footer-logo { margin-bottom: 16px; }
        .pre-footer-brand .pre-footer-logo img { width: 120px; height: auto; }

        .pre-footer h4 {
            font-size: 17px; margin-bottom: 18px; color: var(--text);
            display: flex; align-items: center; gap: 8px;
        }

        .pre-footer h4 i { font-size: 14px; opacity: 0.7; }

        .pre-footer p { font-size: 14px; line-height: 1.7; color: var(--text-muted); }

        .pre-footer ul { list-style: none; padding: 0; }

        .pre-footer ul li { margin-bottom: 10px; }

        .pre-footer ul li a {
            color: var(--text-muted); text-decoration: none; font-size: 14px;
            transition: all .3s ease; display: flex; align-items: center; gap: 8px;
        }

        .pre-footer ul li a::before {
            content: '›'; font-size: 16px; color: var(--primary-light);
            opacity: 0.5; transition: opacity 0.3s ease;
        }

        .pre-footer ul li a:hover { color: var(--primary); padding-left: 6px; }

        .pre-footer ul li a:hover::before { opacity: 1; }

        .footer-social {
            display: flex; gap: 12px; margin-top: 18px;
        }

        .social-link {
            width: 40px; height: 40px; border-radius: 12px;
            background: var(--bg); text-decoration: none;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted); font-size: 18px;
            box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
            transition: all .25s;
        }

        .social-link:hover {
            color: var(--primary);
            box-shadow: -2px -2px 5px var(--shadow-light), 2px 2px 5px var(--shadow-dark);
        }

        .contact-item {
            display: flex; gap: 12px; font-size: 14px; margin-bottom: 12px;
            line-height: 1.6; color: var(--text-muted);
        }

        .contact-item i { color: var(--primary); margin-top: 3px; width: 16px; flex-shrink: 0; }

        .pre-footer-cta { margin-top: 20px; display: flex; flex-direction: column; gap: 10px; }

        .pre-footer-cta a {
            text-align: center; padding: 12px; border-radius: 12px;
            font-weight: 600; text-decoration: none; font-size: 14px;
        }

        .pre-footer-cta .primary {
            background: var(--primary); color: white;
            box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
        }

        .pre-footer-cta .primary:hover { background: var(--primary-dark); transform: translateY(-1px); }

        .pre-footer-cta .secondary {
            border: 1.5px solid var(--text-muted);
            color: var(--text-muted); background: var(--bg);
            opacity: 0.6;
        }

        .pre-footer-cta .secondary:hover { color: var(--primary); border-color: var(--primary-light); opacity: 1; }

        footer {
            text-align: center; padding: 24px 20px;
            font-size: 14px; color: var(--text-muted);
        }
        .footer-inner { max-width: 1300px; margin: auto; }
        .footer-bold { font-weight: bold; color: var(--text); }
        .footer-fade { opacity: 0.6; }

        .glass-section {
            background: var(--bg-soft); position: relative; overflow: hidden;
        }

        .glass-card {
            max-width: 1000px; margin: auto; padding: 60px 50px;
            background: var(--surface); border-radius: 28px;
            box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
            transition: all .35s;
        }

        .glass-card:hover {
            box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark);
            transform: translateY(-2px);
        }

        .glass-accent {
            width: 80px; height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            border-radius: 999px; margin: 20px auto 30px;
        }

        .satgas-card {
            max-width: 900px; margin: auto; padding: 55px 40px;
            background: var(--surface); border-radius: 30px;
            box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
            transition: all .35s;
        }

        .satgas-card:hover {
            box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark);
            transform: translateY(-2px);
        }

        .satgas-logo { width: 140px; transition: all .35s; }
        .satgas-card:hover .satgas-logo { transform: scale(1.08) rotate(-2deg); }
        .satgas-glow { display: none; }

        .profil-section { padding: 100px 40px; }
        .profil-header { text-align: center; margin-bottom: 70px; }
        .profil-header h1 { font-size: 38px; font-weight: 700; color: var(--text); }
        .profil-header p { font-size: 18px; color: var(--text-muted); margin-top: 12px; }

        .ketua-wrapper { display: flex; justify-content: center; margin-bottom: 70px; }

        .ketua-card {
            background: var(--surface); color: var(--text); padding: 45px 35px;
            border-radius: 26px; text-align: center; width: 420px;
            box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
        }

        .ketua-card img {
            width: 150px; height: 150px; border-radius: 50%; object-fit: cover;
            margin-bottom: 20px; border: 4px solid var(--surface);
            box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
        }

        .ketua-card h3 { font-size: 22px; font-weight: 700; margin-bottom: 6px; color: var(--text); }
        .ketua-card .jabatan { color: var(--primary); font-weight: 600; font-size: 15px; margin-bottom: 10px; }

        .anggota-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 30px; max-width: 1100px; margin: auto;
        }

        .anggota-card {
            background: var(--surface); border-radius: 20px; padding: 30px 20px; text-align: center;
            box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
            transition: all .35s;
        }

        .anggota-card:hover {
            box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark);
            transform: translateY(-4px);
        }

        .anggota-card img {
            width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 14px;
            box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
        }

        .anggota-card h4 { font-size: 16px; font-weight: 600; color: var(--text); margin-bottom: 4px; }
        .anggota-card .jabatan { font-size: 13px; color: var(--primary); font-weight: 500; }
        .anggota-card .ket { font-size: 12px; color: var(--text-muted); margin-top: 6px; }

        .hero-main {
            padding: 100px 40px; display: flex; align-items: center; justify-content: center;
            text-align: center;
        }

        .hero-slideshow {
            position: relative; width: 100%; height: 100vh; min-height: 600px;
            overflow: hidden;
        }

        .hero-slideshow .slide-btn {
            position: absolute; top: 50%; transform: translateY(-50%);
            z-index: 10; width: 48px; height: 48px; border-radius: 50%;
            background: var(--surface); border: none; cursor: pointer; font-size: 18px;
            color: var(--text);
            box-shadow: -3px -3px 8px var(--shadow-light), 3px 3px 8px var(--shadow-dark);
            transition: all .25s; display: flex; align-items: center; justify-content: center;
        }

        .hero-slideshow .slide-btn:hover { color: var(--primary); }
        .hero-slideshow .slide-btn:active { box-shadow: inset -2px -2px 5px var(--inset-light), inset 2px 2px 5px var(--inset-dark); }
        .hero-slideshow .slide-btn.left { left: 30px; }
        .hero-slideshow .slide-btn.right { right: 30px; }

        .dashboard-hero {
            padding: 80px 40px; text-align: center;
        }

        .dashboard-hero h2 { font-size: 44px; line-height: 1.2; color: var(--text); }
        .dashboard-hero p { margin-top: 20px; font-size: 18px; color: var(--text-muted); }

        .about-hero {
            padding: 80px 40px; text-align: center; max-width: 900px; margin: 0 auto;
        }

        .about-hero h1 { font-size: 38px; margin-bottom: 20px; color: var(--text); }
        .about-hero p { font-size: 18px; color: var(--text-muted); max-width: 750px; margin: 0 auto 20px; }

        .action-card {
            background: var(--surface); border-radius: var(--radius); padding: 30px; text-align: center;
            box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
            transition: all .35s;
        }

        .action-card:hover {
            box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark);
            transform: translateY(-4px);
        }

        .action-card i { font-size: 40px; color: var(--primary); margin-bottom: 16px; }
        .action-card h3 { font-size: 18px; font-weight: 600; color: var(--text); margin-bottom: 8px; }
        .action-card p { font-size: 14px; color: var(--text-muted); line-height: 1.6; }
        .action-card a { display: inline-block; margin-top: 16px; }

        .badge {
            display: inline-block;
            background: var(--primary-light); color: var(--primary-dark);
            padding: 6px 18px; border-radius: 999px; font-size: 13px; font-weight: 600;
        }

        .section-title { font-size: 34px; font-weight: 700; color: var(--text); text-align: center; margin-bottom: 16px; }
        .section-subtitle { font-size: 16px; color: var(--text-muted); text-align: center; max-width: 620px; margin: 0 auto 50px; }

        .wewenang-card, .tugas-card, .lingkup-card {
            background: var(--surface); border-radius: var(--radius); padding: 30px;
            box-shadow: -6px -6px 14px var(--shadow-light), 6px 6px 14px var(--shadow-dark);
            transition: all .35s;
        }

        .wewenang-card:hover, .tugas-card:hover, .lingkup-card:hover {
            box-shadow: -4px -4px 10px var(--shadow-light), 4px 4px 10px var(--shadow-dark);
            transform: translateY(-4px);
        }

        .wewenang-card h3, .tugas-card h3, .lingkup-card h3 {
            font-size: 18px; font-weight: 700; color: var(--text); margin-bottom: 10px;
            display: flex; align-items: center; gap: 10px;
        }

        .wewenang-card ul, .tugas-card ul, .lingkup-card ul { list-style: none; padding: 0; }
        .wewenang-card li, .tugas-card li, .lingkup-card li {
            padding: 8px 0; font-size: 14px; color: var(--text-muted);
            display: flex; gap: 10px; align-items: flex-start;
        }

        .wewenang-card li i, .tugas-card li i, .lingkup-card li i {
            color: var(--primary); margin-top: 4px; flex-shrink: 0;
        }

        @media(max-width: 900px) {
            .nav-capsule { display: none !important; }
            .header-actions.desktop { display: none !important; }
            .hamburger { display: flex !important; }
            .logo img { width: 36px; height: 36px; }
            .logo-text { font-size: 0.8rem; }
        }

        @media(max-width: 768px) {
            .header-inner { padding: 0 16px; }
            header { padding: 10px 0 0; }
            .content-wrapper { margin-top: 72px; }
            .mobile-menu { top: 66px; right: 12px; width: 260px; }
            .hero-main { padding: 60px 20px; }
            .dashboard-hero { padding: 60px 20px; }
            .dashboard-hero h2 { font-size: 30px; }
            .about-hero { padding: 60px 20px; }
            .about-hero h1 { font-size: 28px; }
            .profil-section { padding: 60px 20px; }
            .profil-header h1 { font-size: 28px; }
            .ketua-card { width: 100%; max-width: 380px; }
            .anggota-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
            .glass-card { padding: 40px 24px; }
            .satgas-card { padding: 40px 24px; }
            .hero-slideshow .slide-btn { width: 40px; height: 40px; font-size: 14px; }
            .hero-slideshow .slide-btn.left { left: 16px; }
            .hero-slideshow .slide-btn.right { right: 16px; }
            .pre-footer { padding: 40px 20px; }
            .section-title { font-size: 26px; }
            .pre-footer-inner { grid-template-columns: 1fr !important; gap: 30px; }
        }

        @media(max-width: 480px) {
            .logo img { width: 30px; height: 30px; }
            .logo-text { font-size: 0.7rem; }
            header { padding: 8px 0 0; }
            .content-wrapper { margin-top: 60px; }
            .mobile-menu { top: 56px; right: 8px; width: calc(100% - 16px); }
            .mobile-menu .mobile-auth .btn-apple,
            .mobile-menu .mobile-auth .btn-apple-primary { font-size: 0.8rem; padding: 10px 16px; }
            .hero-main { padding: 40px 16px; }
            .section-title { font-size: 22px; }
            .section-subtitle { font-size: 14px; }
            .pre-footer { padding: 30px 16px; border-radius: var(--radius-sm); }
            footer { padding: 16px; font-size: 12px; }
            .hero-slideshow { height: 50vh !important; min-height: 320px !important; }
            .hero-slideshow .slide-btn { width: 34px; height: 34px; font-size: 12px; }
            .hero-slideshow .slide-btn.left { left: 10px; }
            .hero-slideshow .slide-btn.right { right: 10px; }
        }
    </style>
</head>

<body>

    <header>
        <div class="header-inner">
            <div class="logo">
                <img src="{{ asset('assets/img/LOGO UMI.png') }}" alt="Logo SMA Methodist-1 Medan">
                <div class="logo-text">
                    Satgas PPK<br><span>SMA Methodist-1 Medan</span>
                </div>
            </div>

            <div class="nav-capsule" id="navCapsule">
                <div class="nav-indicator" id="navIndicator"></div>
                <div class="nav-hover-indicator" id="navHoverIndicator"></div>
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('satgas-ppk.beranda') }}" class="{{ request()->routeIs('satgas-ppk.beranda') ? 'active' : '' }}">Satgas PPK</a>
                <a href="{{ route('berita.index') }}" class="{{ request()->routeIs('berita.*') ? 'active' : '' }}">Berita</a>
                <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'active' : '' }}">Profil</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ auth()->check() ? route('pelapor.dashboard') : route('login') }}" class="nav-lapor"><i class="fa-solid fa-triangle-exclamation"></i> Lapor</a>
            </div>

            <div class="header-actions desktop">
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
                    <i class="fa-solid fa-moon"></i>
                </button>
                @guest
                    <a href="{{ route('login') }}" class="btn-apple">Sign In</a>
                    <a href="{{ route('register') }}" class="btn-apple-primary">Sign Up</a>
                @endguest
                @auth
                    <span class="user-name">Halo, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button class="btn-apple" style="border:none;cursor:pointer;">Logout</button>
                    </form>
                @endauth
            </div>

            <button class="hamburger" id="hamburger" onclick="toggleMenu()">
                <span></span><span></span><span></span>
            </button>
        </div>

        <div class="mobile-menu" id="mobileMenu">
            <ul>
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li><a href="{{ route('satgas-ppk.beranda') }}">Satgas PPK</a></li>
                <li><a href="{{ route('berita.index') }}">Berita</a></li>
                <li><a href="{{ route('profil') }}">Profil</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ auth()->check() ? route('pelapor.dashboard') : route('login') }}"><i class="fa-solid fa-triangle-exclamation"></i> Lapor</a></li>
            </ul>
            <div class="mobile-auth">
                <button class="theme-toggle" id="themeToggleMobile" aria-label="Toggle dark mode" style="width:100%;justify-content:center;padding:10px;border-radius:var(--radius-sm);background:var(--bg);color:var(--text);font-size:14px;font-weight:500;gap:8px;">
                    <i class="fa-solid fa-moon"></i> <span id="mobileThemeLabel">Mode Gelap</span>
                </button>
                @guest
                    <a href="{{ route('login') }}" class="btn-apple" style="text-align:center;">Sign In</a>
                    <a href="{{ route('register') }}" class="btn-apple-primary" style="text-align:center;">Sign Up</a>
                @endguest
                @auth
                    <span class="user-name" style="text-align:center;">Halo, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-apple" style="width:100%;border:none;cursor:pointer;">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <div class="content-wrapper">
        @yield('content')
    </div>

    {{-- ================= PRE FOOTER ================= --}}
    <section class="pre-footer">
        <div class="pre-footer-inner">
            {{-- BRAND --}}
            <div class="pre-footer-brand">
                <div class="pre-footer-logo">
                    <img src="{{ asset('assets/img/LOGO UMI.png') }}" alt="Satgas PPK">
                </div>
                <h4>Satgas PPK</h4>
                <p>Website Resmi Satgas Pencegahan dan Penanganan Kekerasan SMA Methodist-1 Medan.</p>
                <div class="footer-social">
                    <a href="#" class="social-link" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="YouTube">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                </div>
            </div>

            {{-- TAUTAN TERKAIT --}}
            <div>
                <h4><i class="fa-solid fa-link"></i> Tautan Terkait</h4>
                <ul>
                    <li><a href="https://methodist.sch.id/">Website Sekolah</a></li>
                    <li><a href="https://kemendikdasmen.go.id/">Kemendikdasmen</a></li>
                    <li><a href="https://www.lapor.go.id/">Layanan LAPOR!</a></li>
                    <li><a href="#">Pusat Konseling BP</a></li>
                </ul>
            </div>

            {{-- KEBIJAKAN --}}
            <div>
                <h4><i class="fa-solid fa-scale-balanced"></i> Kebijakan</h4>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Disclaimer</a></li>
                    <li><a href="#">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('satgas.register') }}">Buat Akun Satgas</a></li>
                </ul>
            </div>

            {{-- HUBUNGI KAMI --}}
            <div class="contact-box">
                <h4><i class="fa-solid fa-headset"></i> Hubungi Kami</h4>

                <div class="contact-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <span>SMA Methodist-1 Medan, Jl. Hang Tuah No. 4, Medan</span>
                </div>

                <div class="contact-item">
                    <i class="fa-solid fa-phone"></i>
                    <span>(061) 4158839</span>
                </div>

                <div class="contact-item">
                    <i class="fa-solid fa-envelope"></i>
                    <span>satgasppk@sma-methodist1.sch.id</span>
                </div>

                <div class="pre-footer-cta">
                    @auth
                        <a href="{{ route('pelapor.dashboard') }}" class="primary">
                            <i class="fa-solid fa-triangle-exclamation"></i> Buat Laporan
                        </a>
                    @endauth
                    <a href="/login" class="secondary">
                        <i class="fa-solid fa-message"></i> Konsultasi
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FOOTER ================= --}}
    <footer>
        <div class="footer-inner">
            <p>&copy; 2026 <span class="footer-bold">Satgas PPK &mdash; SMA Methodist-1 Medan</span>. <span class="footer-fade">All Rights Reserved. | Sistem Pelaporan Digital</span></p>
        </div>
    </footer>

    <script>
        function toggleMenu() { document.getElementById('mobileMenu').classList.toggle('active'); }
        document.querySelectorAll('.mobile-menu a').forEach(function(link) {
            link.addEventListener('click', function() { document.getElementById('mobileMenu').classList.remove('active'); });
        });
    </script>

    {{-- Dark Mode Toggle --}}
    <script>
    (function() {
        var html = document.documentElement;
        var stored = localStorage.getItem('theme');
        var prefers = window.matchMedia('(prefers-color-scheme: dark)').matches;
        var theme = stored || (prefers ? 'dark' : 'light');
        html.setAttribute('data-theme', theme);

        var desktopBtn = document.getElementById('themeToggle');
        var mobileBtn = document.getElementById('themeToggleMobile');

        function updateUI(isDark) {
            var ic = isDark ? 'fa-sun' : 'fa-moon';
            if (desktopBtn) desktopBtn.innerHTML = '<i class="fa-solid ' + ic + '"></i>';
            if (mobileBtn) {
                var sp = mobileBtn.querySelector('span');
                if (sp) sp.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
                var ii = mobileBtn.querySelector('i');
                if (ii) ii.className = 'fa-solid ' + ic;
            }
        }
        updateUI(theme === 'dark');

        function toggle() {
            var cur = html.getAttribute('data-theme');
            var next = cur === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            updateUI(next === 'dark');
        }

        if (desktopBtn) desktopBtn.onclick = toggle;
        if (mobileBtn) mobileBtn.onclick = toggle;
    })();
    </script>

    {{-- GSAP Smooth Scroll (lerp via ticker), skip if reduced motion --}}
    <script>
    (function() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var smooth = { current: window.scrollY, target: window.scrollY };
        var maxY = 0;
        var needsUpdate = false;

        function getMaxY() { maxY = document.documentElement.scrollHeight - window.innerHeight; }
        function clamp(v) { return Math.max(0, Math.min(v, maxY)); }

        gsap.ticker.add(function() {
            if (!needsUpdate && Math.abs(smooth.current - smooth.target) < 1) return;
            smooth.current += (smooth.target - smooth.current) * 0.10;
            if (Math.abs(smooth.target - smooth.current) < 1) {
                smooth.current = smooth.target;
                needsUpdate = false;
            }
            window.scrollTo(0, Math.round(smooth.current));
            ScrollTrigger.update();
        });

        window.addEventListener('wheel', function(e) {
            e.preventDefault();
            getMaxY();
            smooth.target = clamp(smooth.target + e.deltaY * 1.2);
            needsUpdate = true;
        }, {passive: false});

        var touchData = null;
        window.addEventListener('touchstart', function(e) {
            touchData = { start: e.touches[0].clientY, base: smooth.target };
        }, {passive: true});
        window.addEventListener('touchmove', function(e) {
            if (!touchData) return;
            getMaxY();
            smooth.target = clamp(touchData.base + (touchData.start - e.touches[0].clientY) * 1.2);
            needsUpdate = true;
        }, {passive: true});
        window.addEventListener('touchend', function() { touchData = null; }, {passive: true});

        getMaxY();
        window.addEventListener('resize', getMaxY);
    })();
    </script>

    {{-- Nav indicator + hover sliding --}}
    <script>
    (function() {
        var capsule = document.getElementById('navCapsule');
        var indicator = document.getElementById('navIndicator');
        var hoverInd = document.getElementById('navHoverIndicator');
        if (!capsule || !indicator || !hoverInd) return;

        var activeClass = 'active';

        function getNavItems() {
            return capsule.querySelectorAll(':scope > a');
        }

        function getActiveItem() {
            var items = getNavItems();
            for (var i = 0; i < items.length; i++) {
                if (items[i].classList.contains(activeClass)) return items[i];
            }
            return null;
        }

        function pos(el, target) {
            if (!el) return;
            if (!target) { el.style.width = '0'; return; }
            var cRect = capsule.getBoundingClientRect();
            var eRect = target.getBoundingClientRect();
            el.style.left = (eRect.left - cRect.left) + 'px';
            el.style.width = eRect.width + 'px';
        }

        pos(indicator, getActiveItem());

        var items = getNavItems();
        for (var i = 0; i < items.length; i++) {
            items[i].addEventListener('mouseenter', function() {
                hoverInd.classList.add('visible');
                pos(hoverInd, this);
            });
        }

        capsule.addEventListener('mouseleave', function() {
            hoverInd.classList.remove('visible');
        });

        var resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() { pos(indicator, getActiveItem()); }, 100);
        });
    })();
    </script>

</body>
</html>

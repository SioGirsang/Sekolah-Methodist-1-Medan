<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        /* =============================
ROOT VARIABLES (KARAKTER KAMPUS)
============================= */
        :root {
            --navy: #0D3B66;
            --navy-dark: #0b3157;
            --light-blue: #B3C7E6;
            --soft-blue: #E6F0FF;
            --text-dark: #0D3B66;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
        }

        /* =============================
RESET & BASE
============================= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', system-ui, sans-serif;
            background: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.7;
            scroll-behavior: smooth;
        }

        /* =============================
NAVBAR
============================= */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999;
            background: rgba(13, 59, 102, .95);
            backdrop-filter: blur(10px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, .12);
        }

        .nav-container {
            max-width: 1300px;
            margin: auto;
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* LOGO */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo img {
            width: 44px;
        }

        .logo h1 {
            font-size: 1rem;
            font-weight: 600;
            color: white;
            line-height: 1.2;
        }

        /* NAV */
        nav ul {
            list-style: none;
            display: flex;
            gap: 26px;
        }

        nav a {
            text-decoration: none;
            color: rgba(255, 255, 255, .85);
            font-weight: 500;
            position: relative;
            padding: 6px 0;
            transition: .3s;
        }

        nav a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0;
            height: 2px;
            background: var(--light-blue);
            transition: .3s;
        }

        nav a:hover,
        nav a.active {
            color: white;
        }

        nav a:hover::after,
        nav a.active::after {
            width: 100%;
        }

        /* AUTH */
        .auth {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-outline {
            padding: 8px 18px;
            border-radius: 999px;
            border: 1.5px solid white;
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: .3s;
        }

        .btn-outline:hover {
            background: white;
            color: var(--navy);
        }

        .btn-fill {
            padding: 8px 18px;
            border-radius: 999px;
            background: var(--light-blue);
            color: var(--navy);
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-fill:hover {
            background: white;
        }

        /* USER */
        .user-name {
            color: white;
            font-weight: 500;
        }

        /* =============================
CONTENT OFFSET
============================= */
        .content-wrapper {
            margin-top: 90px;
        }

        /* =============================
GLOBAL SECTIONS
============================= */
        section {
            position: relative;
        }

        /* =============================
ANIMATION
============================= */
        .fade-up {
            animation: fadeUp .8s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =============================
BUTTON GLOBAL
============================= */
        .btn-primary {
            display: inline-block;
            padding: 14px 34px;
            background: var(--navy-dark);
            color: white;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 600;
            transition: .35s;
        }

        .btn-primary:hover {
            background: var(--light-blue);
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .18);
        }

        /* =============================
FOOTER
============================= */
        footer {
            background: var(--navy);
            color: white;
            text-align: center;
            padding: 28px 20px;
        }

        /* =============================
RESPONSIVE
============================= */
        @media(max-width:768px) {
            nav ul {
                display: none;
            }
        }

        .video-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 14px 35px rgba(0, 0, 0, .08);
            transition: all .35s ease;
        }

        .video-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 28px 60px rgba(0, 0, 0, .14);
        }

        .video-wrapper {
            position: relative;
            width: 100%;
            padding-top: 56.25%;
            background: #000;
        }

        .video-wrapper iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        /* =========================
   NEWS CARD (GLOSSY)
========================= */
        .news-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(0, 0, 0, .08);
            transition: all .4s cubic-bezier(.4, 0, .2, 1);
            cursor: pointer;
            position: relative;
        }

        .news-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to top right,
                    rgba(179, 199, 230, .25),
                    transparent 60%);
            opacity: 0;
            transition: opacity .4s ease;
        }

        .news-card:hover::after {
            opacity: 1;
        }

        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 65px rgba(13, 59, 102, .18);
        }

        /* Thumbnail */
        .news-thumb {
            position: relative;
            overflow: hidden;
        }

        .news-thumb img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform .6s ease;
        }

        .news-card:hover .news-thumb img {
            transform: scale(1.12);
        }

        /* Badge */
        .news-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #0D3B66;
            color: white;
            padding: 6px 14px;
            font-size: 12px;
            border-radius: 999px;
            font-weight: 600;
        }

        /* Content */
        .news-content {
            padding: 22px;
        }

        .news-content h4 {
            font-size: 18px;
            line-height: 1.4;
            margin: 10px 0;
            color: #0D3B66;
            transition: color .3s ease;
        }

        .news-card:hover h4 {
            color: #2563EB;
        }

        .news-meta {
            font-size: 13px;
            color: #777;
            margin-bottom: 8px;
        }

        .news-excerpt {
            font-size: 14.5px;
            color: #555;
            line-height: 1.7;
        }

        /* Read more */
        .news-link {
            margin-top: 18px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #2563EB;
            font-weight: 600;
            text-decoration: none;
            transition: gap .3s ease;
        }

        .news-card:hover .news-link {
            gap: 12px;
        }

        /* =========================
   PRE FOOTER
========================= */
        .pre-footer {
            background: linear-gradient(135deg, #0D3B66, #123f7a);
            color: #ffffff;
            padding: 90px 40px;
        }

        .pre-footer-grid {
            max-width: 1300px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 50px;
        }

        .pre-footer h4 {
            font-size: 18px;
            margin-bottom: 18px;
            color: #B3C7E6;
        }

        .pre-footer p {
            font-size: 14.5px;
            line-height: 1.7;
            color: #e0e6f1;
        }

        .pre-footer ul {
            list-style: none;
            padding: 0;
        }

        .pre-footer ul li {
            margin-bottom: 10px;
        }

        .pre-footer ul li a {
            color: #e0e6f1;
            text-decoration: none;
            font-size: 14.5px;
            transition: all .3s ease;
        }

        .pre-footer ul li a:hover {
            color: #B3C7E6;
            padding-left: 6px;
        }

        /* SOCIAL */
        .footer-social {
            display: flex;
            gap: 14px;
            margin-top: 15px;
        }

        .footer-social a {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all .3s ease;
            text-decoration: none;
        }

        .footer-social a:hover {
            background: #B3C7E6;
            color: #0D3B66;
        }

        /* CONTACT BOX */
        .contact-box {
            background: rgba(255, 255, 255, .08);
            border-radius: 20px;
            padding: 25px;
        }

        .contact-item {
            display: flex;
            gap: 12px;
            font-size: 14.5px;
            margin-bottom: 12px;
            line-height: 1.6;
        }

        /* CTA */
        .footer-cta {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-cta a {
            text-align: center;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all .3s ease;
        }

        .footer-cta .primary {
            background: #FFC107;
            color: #0D3B66;
        }

        .footer-cta .primary:hover {
            background: #ffd54f;
        }

        .footer-cta .secondary {
            border: 1.5px solid #B3C7E6;
            color: #ffffff;
        }

        .footer-cta .secondary:hover {
            background: #B3C7E6;
            color: #0D3B66;
        }

        /* =========================
   GLASS INFO SECTION
========================= */
        .glass-section {
            background: linear-gradient(180deg, #ffffff, #f4f8ff);
            position: relative;
            overflow: hidden;
        }

        .glass-card {
            max-width: 1000px;
            margin: auto;
            padding: 60px 50px;
            background: rgba(255, 255, 255, .75);
            backdrop-filter: blur(10px);
            border-radius: 28px;
            box-shadow:
                0 30px 60px rgba(13, 59, 102, .12),
                inset 0 0 0 1px rgba(179, 199, 230, .4);
            transition: all .5s ease;
        }

        .glass-card:hover {
            transform: translateY(-8px);
            box-shadow:
                0 45px 90px rgba(13, 59, 102, .18),
                inset 0 0 0 1px rgba(179, 199, 230, .6);
        }

        /* Accent line */
        .glass-accent {
            width: 80px;
            height: 5px;
            background: linear-gradient(90deg, #0D3B66, #B3C7E6);
            border-radius: 999px;
            margin: 20px auto 30px;
        }

        /* =========================
   LOGO SATGAS CARD
========================= */
        .satgas-card {
            max-width: 900px;
            margin: auto;
            padding: 55px 40px;
            background: linear-gradient(145deg,
                    rgba(13, 59, 102, .05),
                    rgba(179, 199, 230, .25));
            border-radius: 30px;
            box-shadow: 0 35px 70px rgba(13, 59, 102, .15);
            transition: all .5s ease;
        }

        .satgas-card:hover {
            transform: translateY(-10px) scale(1.01);
            box-shadow: 0 55px 110px rgba(13, 59, 102, .25);
        }

        /* Logo animation */
        .satgas-logo {
            width: 140px;
            transition: all .5s ease;
        }

        .satgas-card:hover .satgas-logo {
            transform: scale(1.08) rotate(-2deg);
        }

        /* Soft glow circle */
        .satgas-glow {
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(179, 199, 230, .4), transparent 70%);
            top: -80px;
            right: -80px;
            z-index: 0;
        }

        footer {
            text-align: center;
            padding: 15px 0;
            font-size: 14px;
        }

        .footer-bold {
            font-weight: bold;
        }

        .footer-fade {
            opacity: 0.6;
        }

        .sponsor-section {
            padding: 110px 0;
            background: linear-gradient(135deg, #eef2f7, #e5eaf0);
        }

        .sponsor-section h2 {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 45px;
            color: #0f172a;
        }

        .sponsor-marquee {
            position: relative;
            width: 100%;
            height: 200px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(14px);
            border-radius: 24px;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.12);
        }

        /* FADE MASK */
        .fade-mask::before,
        .fade-mask::after {
            content: "";
            position: absolute;
            top: 0;
            width: 120px;
            height: 100%;
            z-index: 5;
            pointer-events: none;
        }

        .fade-mask::before {
            left: 0;
            background: linear-gradient(to right,
                    rgba(255, 255, 255, 1),
                    rgba(255, 255, 255, 0));
        }

        .fade-mask::after {
            right: 0;
            background: linear-gradient(to left,
                    rgba(255, 255, 255, 1),
                    rgba(255, 255, 255, 0));
        }

        .sponsor-track {
            display: flex;
            align-items: center;
            height: 100%;
            width: 200%;
            animation: marquee 40s linear infinite;
            will-change: transform;
        }

        .sponsor-track img {
            height: 90px;
            margin: 0 70px;
            filter: grayscale(100%);
            opacity: 0.85;
            transition: all 0.3s ease;
        }

        .sponsor-track img:hover {
            filter: grayscale(0%);
            opacity: 1;
            transform: scale(1.12);
        }

        @keyframes marquee {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        .sponsor-section {
            padding: 120px 0;
            background: linear-gradient(135deg, #eef2f7, #e5eaf0);
            text-align: center;
        }

        .sponsor-section h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 60px;
            color: #0f172a;
        }

        .sponsor-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 35px;
            max-width: 1300px;
            margin: 0 auto;

            justify-items: center;
            align-content: center;
        }

        /* LOGO */
        .sponsor-logo {
            height: 160px;
            object-fit: contain;
            cursor: pointer;

            padding: 24px;
            border-radius: 26px;

            background: transparent;
            box-shadow: none;
            filter: none;

            transition:
                background 0.35s ease,
                box-shadow 0.35s ease,
                transform 0.35s ease,
                filter 0.35s ease,
                opacity 0.35s ease;
        }

        /* HOVER: frame muncul + logo monokrom */
        .sponsor-logo:hover {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(12px);
            box-shadow: 0 22px 48px rgba(0, 0, 0, 0.16);
            transform: translateY(-6px) scale(1.04);

            filter: grayscale(100%) contrast(1.1);
            opacity: 0.95;
        }

        /* PROFIL SATGAS */
        .profil-section {
            padding: 120px 40px;
            background: #f8fafc;
        }

        /* HEADER */
        .profil-header {
            text-align: center;
            margin-bottom: 90px;
        }

        .profil-header h1 {
            font-size: 38px;
            font-weight: 700;
            color: #1e3a8a;
        }

        .profil-header p {
            font-size: 18px;
            color: #475569;
            margin-top: 12px;
        }

        /* KETUA */
        .ketua-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 90px;
        }

        .ketua-card {
            background: #0D3B66;
            color: white;
            padding: 45px 35px;
            border-radius: 26px;
            text-align: center;
            width: 420px;
            box-shadow: 0 25px 55px rgba(0, 0, 0, 0.2);
        }

        .ketua-card img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            margin-bottom: 20px;
        }

        .ketua-card h3 {
            font-size: 22px;
            margin-bottom: 6px;
        }

        .ketua-card span {
            font-size: 18px;
        }

        /* GRID ANGGOTA */
        .anggota-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 40px;
            max-width: 1300px;
            margin: 0 auto;
        }

        .anggota-card {
            background: white;
            padding: 35px 25px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .anggota-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.12);
        }

        .anggota-card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 18px;
            border: 4px solid #e5e7eb;
        }

        .anggota-card h4 {
            font-size: 18px;
            color: #2563eb;
            margin-bottom: 6px;
        }

        .anggota-card p {
            font-size: 16px;
            color: #334155;
        }

        .ruang-lingkup {
            padding: 80px 5%;
            text-align: center;
        }

        .ruang-lingkup h2 {
            font-size: 32px;
            color: #1f3c88;
            margin-bottom: 10px;
        }

        .ruang-lingkup p {
            color: #6b7280;
            max-width: 700px;
            margin: 0 auto 50px;
            line-height: 1.6;
        }

        .lingkup-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .lingkup-card {
            background: linear-gradient(145deg,
                    #ffffff,
                    #f1f5ff);
            border-radius: 18px;
            padding: 35px 25px;
            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.6);
            transition: all 0.35s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .lingkup-card::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at top left,
                    rgba(255, 255, 255, 0.7),
                    transparent 60%);
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .lingkup-card:hover::before {
            opacity: 1;
        }

        .lingkup-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow:
                0 20px 45px rgba(0, 0, 0, 0.15);
        }

        .lingkup-card .icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .lingkup-card h3 {
            font-size: 18px;
            color: #1e40af;
            margin-bottom: 10px;
        }

        .lingkup-card p {
            font-size: 14px;
            color: #4b5563;
            margin: 0;
        }

        .profil-hero {
            position: relative;
            min-height: 280px;
            background: linear-gradient(135deg,
                    #0b3157,
                    #0D3B66,
                    #37466b);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }

        /* Glow halus */
        .profil-hero::before {
            content: "";
            position: absolute;
            top: -40%;
            left: -20%;
            width: 140%;
            height: 140%;
            background: radial-gradient(circle at top right,
                    rgba(255, 255, 255, 0.18),
                    transparent 60%);
        }

        /* Glass overlay */
        .profil-overlay {
            position: absolute;
            inset: 0;
            backdrop-filter: blur(2px);
            background: rgba(255, 255, 255, 0.03);
        }

        .profil-content {
            position: relative;
            z-index: 2;
            padding: 50px 20px;
            max-width: 900px;
        }

        .profil-content h1 {
            font-size: 42px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 15px;
            text-shadow:
                0 4px 15px rgba(0, 0, 0, 0.35);
        }

        .profil-content p {
            font-size: 18px;
            color: #e5edff;
            line-height: 1.7;
            max-width: 750px;
            margin: 0 auto;
            opacity: 0.95;
        }

        /* === HERO DASHBOARD === */
        .dashboard-hero {
            background: linear-gradient(135deg, #0D3B66, #0b3157);
            padding: 70px 6%;
            border-radius: 20px;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 50px;
        }

        .dashboard-hero::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -30%;
            width: 150%;
            height: 150%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.15), transparent 60%);
        }

        .dashboard-hero h2 {
            font-size: 36px;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }

        .dashboard-hero p {
            max-width: 650px;
            line-height: 1.7;
            font-size: 17px;
            color: #e0e7ff;
            position: relative;
            z-index: 1;
        }

        /* === SECTION CARD === */
        .dashboard-actions {
            padding: 0 6% 60px;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        /* === CARD === */
        .action-card {
            background: linear-gradient(145deg, #ffffff, #f1f5ff);
            border-radius: 22px;
            padding: 35px 28px;
            text-align: center;
            box-shadow:
                0 15px 35px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .action-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top left,
                    rgba(255, 255, 255, 0.7),
                    transparent 60%);
            opacity: 0;
            transition: opacity 0.35s ease;
            pointer-events: none;
        }


        .action-card:hover::before {
            opacity: 1;
        }

        .action-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 55px rgba(0, 0, 0, 0.15);
        }

        /* === ICON === */
        .action-icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.4);
        }

        /* === TEXT === */
        .action-card h3 {
            font-size: 20px;
            color: #1e3a8a;
            margin-bottom: 12px;
        }

        .action-card p {
            font-size: 15px;
            color: #4b5563;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        /* === BUTTON === */
        .action-btn {
            display: inline-block;
            padding: 12px 26px;
            border-radius: 30px;
            border: 2px solid #1e40af;
            color: #1e40af;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: #1e40af;
            color: white;
        }

        /* ===== PAGE WRAPPER ===== */
        .detail-wrapper {
            padding: 60px 6%;
        }

        /* ===== HEADER ===== */
        .detail-header {
            background: linear-gradient(135deg, #0D3B66, #0b3157);
            border-radius: 20px;
            padding: 35px 30px;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 40px;
        }

        .detail-header::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right,
                    rgba(255, 255, 255, 0.15),
                    transparent 60%);
            pointer-events: none;
        }

        .detail-header h2 {
            font-size: 28px;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .status-badges {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .status {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(4px);
        }

        /* ===== GRID ===== */
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        /* ===== CARD ===== */
        .detail-card {
            background: linear-gradient(145deg, #ffffff, #f1f5ff);
            border-radius: 22px;
            padding: 30px 26px;
            box-shadow:
                0 18px 40px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.85);
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .detail-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top left,
                    rgba(255, 255, 255, 0.6),
                    transparent 60%);
            opacity: 0;
            transition: opacity 0.35s ease;
            pointer-events: none;
        }

        .detail-card:hover::before {
            opacity: 1;
        }

        .detail-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 28px 60px rgba(0, 0, 0, 0.15);
        }

        /* ===== CARD CONTENT ===== */
        .detail-card h3 {
            font-size: 20px;
            color: #1e3a8a;
            margin-bottom: 20px;
            border-left: 5px solid #1e40af;
            padding-left: 12px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .detail-item span {
            color: #6b7280;
        }

        .detail-item strong {
            color: #1f2937;
            text-align: right;
        }

        /* ===== KRONOLOGI ===== */
        .detail-text {
            font-size: 14px;
            line-height: 1.7;
            color: #374151;
        }

        /* ===== BUKTI ===== */
        .bukti-link {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 22px;
            border-radius: 30px;
            border: 2px solid #1e40af;
            color: #1e40af;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .bukti-link:hover {
            background: #1e40af;
            color: white;
        }

        /* ===== WRAPPER ===== */
        .riwayat-wrapper {
            padding: 60px 6%;
        }

        /* ===== HEADER ===== */
        .riwayat-header {
            background: linear-gradient(135deg, #0D3B66, #0b3157);
            border-radius: 22px;
            padding: 35px 30px;
            color: white;
            margin-bottom: 35px;
            position: relative;
            overflow: hidden;
        }

        .riwayat-header::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right,
                    rgba(255, 255, 255, 0.15),
                    transparent 60%);
            pointer-events: none;
        }

        .riwayat-header h2 {
            font-size: 30px;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .riwayat-header p {
            color: #e0e7ff;
            font-size: 15px;
            position: relative;
            z-index: 1;
        }

        /* ===== TABLE CONTAINER ===== */
        .table-card {
            background: linear-gradient(145deg, #ffffff, #f1f5ff);
            border-radius: 22px;
            padding: 25px;
            box-shadow:
                0 18px 40px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.85);
            overflow-x: auto;
        }

        /* ===== TABLE ===== */
        .riwayat-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        .riwayat-table thead {
            background: #0D3B66;
        }

        .riwayat-table th {
            color: #ffffff;
            padding: 14px;
            text-align: left;
            font-size: 14px;
        }

        .riwayat-table td {
            padding: 14px;
            font-size: 14px;
            color: #1f2937;
            border-bottom: 1px solid #e5e7eb;
        }

        /* ===== ROW HOVER ===== */
        .riwayat-table tbody tr {
            transition: background 0.3s ease, transform 0.25s ease;
        }

        .riwayat-table tbody tr:hover {
            background: #f1f5ff;
            transform: scale(1.01);
        }

        /* ===== STATUS ===== */
        .status-admin {
            font-weight: 600;
        }

        .status-satgas.disetujui {
            color: #16a34a;
            font-weight: 700;
        }

        .status-satgas.ditolak {
            color: #dc2626;
            font-weight: 700;
        }

        .status-satgas.pending {
            color: #374151;
            font-weight: 600;
        }

        /* ===== TANGGAL ===== */
        .jadwal {
            font-size: 12px;
            color: #475569;
        }

        /* ===== BUTTON ===== */
        .btn-detail {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 20px;
            border: 2px solid #0D3B66;
            color: #0D3B66;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-detail:hover {
            background: #0D3B66;
            color: white;
        }

        /* ===== EMPTY ===== */
        .empty-data {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-style: italic;
        }
          /* ===== WRAPPER ===== */
        .about-wrapper {
            padding: 60px 6%;
        }

        /* ===== HERO ===== */
        .about-hero {
            background: linear-gradient(135deg, #0D3B66, #0b3157);
            border-radius: 26px;
            padding: 55px 45px;
            color: white;
            margin-bottom: 55px;
            position: relative;
            overflow: hidden;

        }

  .about-hero2 {
            background: linear-gradient(135deg, #0D3B66, #0b3157);
            border-radius: 26px;
            padding: 55px 45px;
            color: white;
            margin-bottom: 55px;
            position: relative;
            overflow: hidden;
 border-radius: 0;
        }
        .about-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right,
                    rgba(255, 255, 255, 0.18),
                    transparent 60%);
            pointer-events: none;
        }

        .about-hero h1 {
            font-size: 38px;
            margin-bottom: 16px;
            position: relative;
            z-index: 1;
        }

        .about-hero p {
            max-width: 900px;
            font-size: 16px;
            line-height: 1.9;
            color: #e5edff;
            position: relative;
            z-index: 1;

        }

        /* ===== SECTION LONG TEXT ===== */
        .long-section {
            background: linear-gradient(145deg, #ffffff, #f1f5ff);
            border-radius: 26px;
            padding: 45px 40px;
            margin-bottom: 55px;
            box-shadow:
                0 18px 40px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }

        .long-section h2 {
            font-size: 28px;
            color: #0D3B66;
            margin-bottom: 22px;
            border-left: 6px solid #0D3B66;
            padding-left: 14px;
        }

        .long-section p {
            font-size: 15.5px;
            line-height: 1.9;
            color: #374151;
            margin-bottom: 16px;
            text-align: justify;
        }

        /* ===== GRID ===== */
        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 35px;
            margin-bottom: 55px;
        }

        /* ===== CARD ===== */
        .about-card {
            background: linear-gradient(145deg, #ffffff, #f1f5ff);
            border-radius: 24px;
            padding: 34px 30px;
            box-shadow:
                0 18px 40px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.85);
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .about-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top left,
                    rgba(255, 255, 255, 0.6),
                    transparent 60%);
            opacity: 0;
            transition: opacity 0.35s ease;
            pointer-events: none;
        }

        .about-card:hover::before {
            opacity: 1;
        }

        .about-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 65px rgba(0, 0, 0, 0.15);
        }

        .about-card h3 {
            font-size: 22px;
            color: #0D3B66;
            margin-bottom: 18px;
            border-left: 5px solid #0D3B66;
            padding-left: 12px;
        }

        .about-card ul {
            padding-left: 18px;
        }

        .about-card li {
            margin-bottom: 12px;
            font-size: 15px;
            line-height: 1.8;
            color: #374151;
        }

        /* ===== FULL LIST ===== */
        .about-full {
            background: linear-gradient(145deg, #ffffff, #f1f5ff);
            border-radius: 26px;
            padding: 45px 40px;
            box-shadow:
                0 18px 40px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }

        .about-full h2 {
            font-size: 28px;
            color: #0D3B66;
            margin-bottom: 24px;
            border-left: 6px solid #0D3B66;
            padding-left: 14px;
        }

        .about-full ul {
            padding-left: 20px;
        }

        .about-full li {
            margin-bottom: 14px;
            font-size: 15.5px;
            line-height: 1.85;
            color: #374151;
        }

        /* ===== TUGAS & FUNGSI MODERN ===== */
        .tugas-section {
            margin-bottom: 70px;
        }

        .tugas-header {
            text-align: center;
            margin-bottom: 45px;
        }

        .tugas-header h2 {
            font-size: 32px;
            color: #0D3B66;
            margin-bottom: 10px;
        }

        .tugas-header p {
            font-size: 15.5px;
            color: #6b7280;
            max-width: 700px;
            margin: auto;
            line-height: 1.8;
        }

        .tugas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
        }

        .tugas-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 36px 30px;
            text-align: center;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.08);
            transition: all 0.35s ease;
        }

        .tugas-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 28px 65px rgba(0, 0, 0, 0.12);
        }

        .tugas-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #ffffff;
        }

        /* Warna icon */
        .bg-blue {
            background: #2563eb;
        }

        .bg-green {
            background: #16a34a;
        }

        .bg-cyan {
            background: #06b6d4;
        }

        .bg-yellow {
            background: #facc15;
            color: #78350f;
        }

        .tugas-card h3 {
            font-size: 20px;
            color: #0D3B66;
            margin-bottom: 14px;
        }

        .tugas-card p {
            font-size: 15px;
            color: #374151;
            line-height: 1.8;
        }

        /* ===== WEWENANG SATGAS ===== */
        .wewenang-section {
            margin-top: 70px;
            margin-bottom: 70px;
        }

        .wewenang-header {
            text-align: center;
            margin-bottom: 45px;
        }

        .wewenang-header h2 {
            font-size: 32px;
            color: #0D3B66;
            margin-bottom: 10px;
        }

        .wewenang-header p {
            font-size: 15.5px;
            color: #6b7280;
            max-width: 720px;
            margin: auto;
            line-height: 1.8;
        }

        .wewenang-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 28px;
        }

        .wewenang-card {
            background: linear-gradient(145deg, #ffffff, #f3f6ff);
            border-radius: 24px;
            padding: 28px 30px;
            display: flex;
            gap: 18px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
            transition: all 0.35s ease;
        }

        .wewenang-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 26px 60px rgba(0, 0, 0, 0.12);
        }

        .wewenang-icon {
            min-width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #0D3B66;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .wewenang-card p {
            font-size: 15.5px;
            line-height: 1.85;
            color: #374151;
        }
    </style>
</head>

<body>

    <header>
        <div class="nav-container">
            <div class="logo">
                <img src="{{ asset('assets/img/LOGO UMI.png') }}">
                <h1>Satgas PPKPT<br>Universitas Methodist Indonesia</h1>
            </div>

            <nav>
                <ul>
                    <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a></li>
                    <li> <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'active' : '' }}">
                            Profil
                        </a></li>
                    <li><a href="{{ route('berita.index') }}"
                            class="{{ request()->routeIs('berita.*') ? 'active' : '' }}">Berita</a></li>
                    <li><a href="{{ auth()->check() ? route('pelapor.dashboard') : route('login') }}">Lapor</a></li>
                    <li>
                        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">
                            About
                        </a>
                    </li>

                </ul>
            </nav>

            <div class="auth">
                @guest
                    <a href="{{ route('login') }}" class="btn-outline">Sign In</a>
                    <a href="{{ route('register') }}" class="btn-fill">Sign Up</a>
                @endguest

                @auth
                    <span class="user-name">Halo, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-fill" style="border:none;cursor:pointer;">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <div class="content-wrapper">
        @yield('content')
    </div>

</body>

</html>

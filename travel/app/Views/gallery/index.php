<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> | JELAJAHI Wisata</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #1a1a2e;
            --accent:       #10b981;
            --card-bg:      #16213e;
            --text-muted-custom: #a0aec0;
        }

        body {
            background-color: #0f0f1a;
            color: #e2e8f0;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ---- Navbar ---- */
        .navbar-brand-custom {
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .navbar-brand-custom span { color: var(--accent); }

        /* ---- Hero Banner ---- */
        .hero-section {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 70px 0 50px;
            border-bottom: 1px solid rgba(233, 69, 96, 0.3);
        }
        .hero-section h1 {
            font-size: 2.8rem;
            font-weight: 800;
        }
        .hero-section h1 span { color: var(--accent); }
        .hero-section p { color: var(--text-muted-custom); font-size: 1.1rem; }

        /* ---- Counter Badge ---- */
        .counter-badge {
            background: rgba(233, 69, 96, 0.15);
            border: 1px solid rgba(233, 69, 96, 0.4);
            color: var(--accent);
            border-radius: 50px;
            padding: 4px 16px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        /* ---- Gallery Card ---- */
        .gallery-card {
            background-color: var(--card-bg);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .gallery-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(233, 69, 96, 0.25);
        }

        /* ---- Gambar Card ---- */
        .card-img-wrapper {
            height: 220px;
            overflow: hidden;
            background: linear-gradient(135deg, #0f3460, #1a1a2e);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .gallery-card:hover .card-img-wrapper img {
            transform: scale(1.08);
        }
        .img-placeholder {
            color: rgba(255,255,255,0.2);
            font-size: 3.5rem;
        }

        /* ---- Badge Kategori ---- */
        .badge-kategori {
            background: rgba(233, 69, 96, 0.2);
            color: var(--accent);
            border: 1px solid rgba(233, 69, 96, 0.4);
            font-size: 0.75rem;
            padding: 3px 10px;
            border-radius: 50px;
        }

        /* ---- Card Footer ---- */
        .card-footer-custom {
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 12px 16px;
            display: flex;
            gap: 8px;
        }

        /* ---- Buttons ---- */
        .btn-edit {
            background: rgba(52, 152, 219, 0.15);
            color: #3498db;
            border: 1px solid rgba(52, 152, 219, 0.35);
            border-radius: 8px;
            font-size: 0.82rem;
            padding: 5px 12px;
            transition: all 0.2s;
        }
        .btn-edit:hover {
            background: #3498db;
            color: #fff;
        }
        .btn-delete {
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.35);
            border-radius: 8px;
            font-size: 0.82rem;
            padding: 5px 12px;
            transition: all 0.2s;
        }
        .btn-delete:hover {
            background: #e74c3c;
            color: #fff;
        }
        .btn-add-main {
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 28px;
            font-weight: 600;
            font-size: 1rem;
            transition: background 0.2s, transform 0.2s;
        }
        .btn-add-main:hover {
            background: #059669;
            color: #fff;
            transform: scale(1.03);
        }

        /* ---- Alert / Flash Messages ---- */
        .alert-flash {
            border-radius: 12px;
            font-weight: 500;
        }

        /* ---- Footer ---- */
        footer {
            border-top: 1px solid rgba(255,255,255,0.07);
            padding: 24px 0;
            color: var(--text-muted-custom);
            font-size: 0.9rem;
        }

        /* ---- Empty State ---- */
        .empty-state {
            padding: 80px 20px;
            text-align: center;
        }
        .empty-state i { font-size: 5rem; color: rgba(16,185,129,0.3); }
        .empty-state h4 { color: var(--text-muted-custom); margin-top: 16px; }

        /* ---- Fotografer Info ---- */
        .fotografer-info {
            font-size: 0.82rem;
            color: var(--text-muted-custom);
        }
        .card-title-custom {
            font-size: 1rem;
            font-weight: 700;
            color: #e2e8f0;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .card-desc {
            font-size: 0.83rem;
            color: var(--text-muted-custom);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 36px;
        }

        /* ---- 3D Effects ---- */
        body { overflow-x: hidden; }

        /* Particle Canvas */
        #particle-canvas {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* Glassmorphism Navbar Depth */
        .navbar {
            background: rgba(26,26,46,0.75) !important;
            backdrop-filter: blur(16px) saturate(1.2);
            -webkit-backdrop-filter: blur(16px) saturate(1.2);
            border-bottom: 1px solid rgba(16,185,129,0.25);
            box-shadow: 0 8px 32px rgba(0,0,0,0.35);
            transform: translateZ(20px);
        }

        /* Hero 3D Depth */
        .hero-section {
            position: relative;
            z-index: 1;
            transform-style: preserve-3d;
            perspective: 1000px;
        }
        .hero-section h1 {
            transform: translateZ(40px);
            text-shadow: 0 10px 30px rgba(0,0,0,0.4);
            animation: heroFloat 6s ease-in-out infinite;
        }
        .hero-section p {
            transform: translateZ(20px);
            text-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        .counter-badge {
            transform: translateZ(30px);
            box-shadow: 0 8px 24px rgba(16,185,129,0.15);
        }
        @keyframes heroFloat {
            0%, 100% { transform: translateZ(40px) translateY(0); }
            50% { transform: translateZ(40px) translateY(-8px); }
        }

        /* 3D Gallery Card Tilt */
        .gallery-grid-3d {
            perspective: 1200px;
        }
        .gallery-card {
            transform-style: preserve-3d;
            transition: transform 0.15s ease-out, box-shadow 0.3s ease;
            will-change: transform;
        }
        .gallery-card .card-img-wrapper {
            transform: translateZ(20px);
        }
        .gallery-card .card-body-3d {
            transform: translateZ(30px);
        }
        .gallery-card .card-footer-custom {
            transform: translateZ(25px);
        }

        /* Floating glow behind cards on hover */
        .col { position: relative; }
        .col::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(135deg, rgba(16,185,129,0.25), rgba(52,152,219,0.15));
            border-radius: 18px;
            opacity: 0;
            transition: opacity 0.4s ease;
            filter: blur(12px);
            z-index: -1;
        }
        .col:hover::before { opacity: 1; }

        /* 3D Button Press */
        .btn-add-main, .btn-edit, .btn-delete {
            transition: transform 0.15s ease, box-shadow 0.2s ease, background 0.2s;
            transform-style: preserve-3d;
        }
        .btn-add-main:active, .btn-edit:active, .btn-delete:active {
            transform: scale(0.96) translateZ(-4px);
        }

        /* Empty State 3D */
        .empty-state i {
            transform: translateZ(20px);
            filter: drop-shadow(0 8px 16px rgba(16,185,129,0.25));
            animation: emptyFloat 4s ease-in-out infinite;
        }
        @keyframes emptyFloat {
            0%, 100% { transform: translateZ(20px) translateY(0); }
            50% { transform: translateZ(20px) translateY(-10px); }
        }

        /* Section header accent line 3D */
        .section-header-3d {
            position: relative;
        }
        .section-header-3d::after {
            content: '';
            position: absolute;
            bottom: -8px; left: 0;
            width: 60px; height: 3px;
            background: var(--accent);
            border-radius: 2px;
            box-shadow: 0 4px 12px rgba(16,185,129,0.4);
            transform: translateZ(10px);
        }

        /* Main content depth */
        main.container {
            position: relative;
            z-index: 1;
        }

        /* Footer depth */
        footer {
            position: relative;
            z-index: 1;
            background: rgba(15,15,26,0.85);
            backdrop-filter: blur(8px);
        }

        /* ---- Smooth Scroll & Custom Scrollbar ---- */
        html { scroll-behavior: smooth; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f0f1a; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #10b981, #0f3460); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: linear-gradient(180deg, #34d399, #1a5fa8); }

        /* ---- Page Loader ---- */
        .page-loader {
            position: fixed;
            inset: 0;
            background: #0f0f1a;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }
        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .loader-spinner {
            width: 56px; height: 56px;
            border: 3px solid rgba(16,185,129,0.2);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: loaderSpin 1s linear infinite;
        }
        .loader-logo {
            margin-top: 16px;
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--accent);
            animation: loaderPulse 1.5s ease-in-out infinite;
        }
        @keyframes loaderSpin { to { transform: rotate(360deg); } }
        @keyframes loaderPulse { 0%,100% { opacity: 0.5; } 50% { opacity: 1; } }

        /* ---- 3D Lightbox ---- */
        .lightbox-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.94);
            backdrop-filter: blur(20px) saturate(0.8);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.5s cubic-bezier(0.23,1,0.32,1), visibility 0.5s;
            cursor: zoom-out;
            perspective: 1200px;
        }
        .lightbox-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .lightbox-img {
            max-width: 90vw;
            max-height: 85vh;
            border-radius: 16px;
            box-shadow: 0 32px 100px rgba(0,0,0,0.8), 0 0 60px rgba(16,185,129,0.15);
            transform: perspective(1000px) rotateY(35deg) rotateX(15deg) scale(0.3) translateZ(-400px);
            opacity: 0;
            transition: transform 0.7s cubic-bezier(0.23,1,0.32,1), opacity 0.5s ease;
            cursor: default;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .lightbox-overlay.active .lightbox-img {
            transform: perspective(1000px) rotateY(0) rotateX(0) scale(1) translateZ(0);
            opacity: 1;
        }
        .lightbox-caption {
            position: absolute;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(30px);
            background: rgba(26,26,46,0.9);
            backdrop-filter: blur(12px);
            padding: 12px 28px;
            border-radius: 50px;
            font-size: 1rem;
            color: #e2e8f0;
            border: 1px solid rgba(16,185,129,0.4);
            opacity: 0;
            transition: opacity 0.4s ease 0.3s, transform 0.4s ease 0.3s;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        }
        .lightbox-overlay.active .lightbox-caption {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
        .lightbox-close {
            position: absolute;
            top: 20px; right: 28px;
            width: 48px; height: 48px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.3s, transform 0.4s cubic-bezier(0.34,1.56,0.64,1);
            z-index: 10001;
        }
        .lightbox-close:hover {
            background: rgba(16,185,129,0.5);
            transform: rotate(135deg) scale(1.15);
            border-color: rgba(16,185,129,0.6);
        }
        .lightbox-nav {
            position: absolute;
            top: 50%;
            width: 56px; height: 56px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.15);
            color: #fff;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            transform: translateY(-50%) scale(0.9);
            z-index: 10001;
        }
        .lightbox-nav:hover {
            background: rgba(16,185,129,0.4);
            transform: translateY(-50%) scale(1.05);
            border-color: rgba(16,185,129,0.5);
        }
        .lightbox-prev { left: 24px; }
        .lightbox-next { right: 24px; }

        /* ---- Typewriter Effect ---- */
        .typewriter-container {
            display: inline-block;
        }
        .typewriter-text {
            overflow: hidden;
            border-right: 3px solid var(--accent);
            white-space: nowrap;
            animation: typing 2s steps(22, end), blinkCaret 0.75s step-end infinite;
            display: inline-block;
            max-width: 0;
        }
        @keyframes typing { from { max-width: 0; } to { max-width: 100%; } }
        @keyframes blinkCaret { 50% { border-color: transparent; } }

        /* ---- Scroll Reveal Animations ---- */
        .reveal {
            opacity: 0;
            transform: translateY(40px) scale(0.96);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }

        /* ---- Staggered Entrance on Load ---- */
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .stagger-entrance {
            opacity: 0;
            animation: slideUpFade 0.6s ease forwards;
        }

        /* ---- Mouse Spotlight ---- */
        #spotlight-overlay {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(16,185,129,0.06), transparent 40%);
            transition: background 0.15s ease;
        }

        /* ---- Ken Burns on Hover ---- */
        .card-img-wrapper img {
            transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .gallery-card:hover .card-img-wrapper img {
            transform: scale(1.15) translateX(-2%);
        }

        /* ---- Navbar Scroll Transform ---- */
        .navbar.scrolled {
            padding-top: 0.3rem !important;
            padding-bottom: 0.3rem !important;
            box-shadow: 0 12px 40px rgba(0,0,0,0.5) !important;
        }
        .navbar { transition: padding 0.3s ease, box-shadow 0.3s ease; }

        /* ---- Enhanced Flash Messages ---- */
        .alert-flash {
            animation: slideInAlert 0.5s ease;
        }
        @keyframes slideInAlert {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* ---- Image Click Ripple ---- */
        .ripple-effect {
            position: absolute;
            border-radius: 50%;
            background: rgba(16,185,129,0.35);
            transform: scale(0);
            animation: rippleAnim 0.6s linear;
            pointer-events: none;
        }
        @keyframes rippleAnim {
            to { transform: scale(4); opacity: 0; }
        }

        /* ---- Floating Action Button (scroll to top) ---- */
        .fab-scroll-top {
            position: fixed;
            bottom: 24px; right: 24px;
            width: 48px; height: 48px;
            border-radius: 50%;
            background: var(--accent);
            color: #fff;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            opacity: 0;
            transform: translateY(20px) scale(0.8);
            transition: opacity 0.3s, transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 6px 20px rgba(16,185,129,0.3);
            z-index: 100;
        }
        .fab-scroll-top.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .fab-scroll-top:hover {
            box-shadow: 0 8px 30px rgba(16,185,129,0.5);
            transform: translateY(-2px) scale(1.05);
        }

        /* ---- 3D Cylindrical Carousel ---- */
        .carousel-3d-section {
            position: relative;
            padding: 80px 0 100px;
            overflow: hidden;
            perspective: 1400px;
            z-index: 1;
        }
        .carousel-3d-container {
            position: relative;
            width: 100%;
            height: 420px;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1400px;
            transform-style: preserve-3d;
            cursor: grab;
        }
        .carousel-3d-container:active { cursor: grabbing; }
        .carousel-3d-track {
            position: relative;
            width: 300px;
            height: 380px;
            transform-style: preserve-3d;
            transition: transform 0.1s linear;
        }
        .carousel-3d-item {
            position: absolute;
            width: 300px;
            height: 380px;
            border-radius: 16px;
            overflow: hidden;
            backface-visibility: hidden;
            transform-style: preserve-3d;
            box-shadow: 0 20px 60px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.05);
            transition: box-shadow 0.3s ease, filter 0.3s ease;
        }
        .carousel-3d-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            pointer-events: none;
        }
        .carousel-3d-item.active-item {
            box-shadow: 0 30px 80px rgba(16,185,129,0.25), 0 0 0 2px rgba(16,185,129,0.3);
            filter: brightness(1.1);
        }
        .carousel-3d-reflection {
            position: absolute;
            width: 300px;
            height: 380px;
            border-radius: 16px;
            overflow: hidden;
            backface-visibility: hidden;
            transform-style: preserve-3d;
            opacity: 0.15;
            filter: blur(3px);
            pointer-events: none;
        }
        .carousel-3d-reflection img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleY(-1);
        }
        .carousel-3d-controls {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            z-index: 10;
        }
        .carousel-3d-btn {
            width: 44px; height: 44px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.15);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(8px);
        }
        .carousel-3d-btn:hover {
            background: rgba(16,185,129,0.4);
            border-color: rgba(16,185,129,0.5);
            transform: scale(1.1);
        }
        .carousel-3d-title {
            text-align: center;
            margin-bottom: 24px;
            font-size: 1.1rem;
            color: var(--text-muted-custom);
            letter-spacing: 3px;
            text-transform: uppercase;
        }
        .carousel-3d-title span {
            color: var(--accent);
            font-weight: 700;
        }

        /* ---- 3D Scroll Entrance Gallery ---- */
        .gallery-grid-3d {
            perspective: 1500px;
            transform-style: preserve-3d;
        }
        .gallery-grid-3d .col {
            transform-style: preserve-3d;
        }
        .gallery-card-3d {
            transform-style: preserve-3d;
            transition: transform 0.15s ease-out, box-shadow 0.3s ease, opacity 0.8s cubic-bezier(0.23,1,0.32,1);
            will-change: transform, opacity;
        }
        .gallery-card-3d.enter-from-depth {
            opacity: 0;
            transform: perspective(1000px) rotateX(55deg) rotateY(-10deg) translateZ(-600px) scale(0.7);
        }
        .gallery-card-3d.enter-from-depth.in-view {
            opacity: 1;
            transform: perspective(1000px) rotateX(0) rotateY(0) translateZ(0) scale(1);
        }
        .gallery-card-3d .card-img-wrapper {
            transform: translateZ(30px);
            backface-visibility: hidden;
        }
        .gallery-card-3d .card-body-3d {
            transform: translateZ(40px);
        }
        .gallery-card-3d .card-footer-custom {
            transform: translateZ(35px);
        }
        .gallery-card-3d .badge-kategori {
            transform: translateZ(50px);
        }

        /* ---- Custom Cursor ---- */
        .custom-cursor {
            position: fixed;
            width: 20px; height: 20px;
            border: 2px solid var(--accent);
            border-radius: 50%;
            pointer-events: none;
            z-index: 99999;
            transition: width 0.2s, height 0.2s, border-color 0.2s, background 0.2s, transform 0.08s ease-out;
            transform: translate(-50%, -50%);
            mix-blend-mode: difference;
        }
        .custom-cursor.hover {
            width: 50px; height: 50px;
            background: rgba(16,185,129,0.15);
            border-color: rgba(16,185,129,0.6);
        }
        .custom-cursor-trail {
            position: fixed;
            width: 8px; height: 8px;
            background: var(--accent);
            border-radius: 50%;
            pointer-events: none;
            z-index: 99998;
            opacity: 0.4;
            transform: translate(-50%, -50%);
            transition: transform 0.15s ease-out, opacity 0.3s;
        }
        @media (pointer: coarse) {
            .custom-cursor, .custom-cursor-trail { display: none !important; }
        }

        /* ---- Scroll Velocity Skew ---- */
        .velocity-skew-wrapper {
            transition: transform 0.15s ease-out;
            transform-style: preserve-3d;
        }

        /* ---- Film Grain Texture ---- */
        .grain-overlay {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 9998;
            opacity: 0.035;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
            background-repeat: repeat;
            background-size: 256px 256px;
        }

        /* ---- Enhanced Hero Depth ---- */
        .hero-3d-layer {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            opacity: 0.4;
            will-change: transform;
        }
        .hero-layer-1 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(16,185,129,0.3), transparent 70%);
            top: -10%; left: -5%;
        }
        .hero-layer-2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(15,52,96,0.5), transparent 70%);
            bottom: -15%; right: -5%;
        }
        .hero-layer-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(16,185,129,0.15), transparent 70%);
            top: 40%; left: 50%;
        }

        /* ---- Scroll Progress Bar ---- */
        .scroll-progress {
            position: fixed;
            top: 0; left: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), #3498db);
            z-index: 99999;
            width: 0%;
            transition: width 0.1s linear;
            box-shadow: 0 0 12px rgba(16,185,129,0.5);
        }

        /* ---- Magnetic Buttons ---- */
        .btn-magnetic {
            transition: transform 0.25s cubic-bezier(0.23,1,0.32,1), box-shadow 0.3s ease;
        }

        /* ---- Enhanced 3D Card Hover Glow ---- */
        .gallery-card-3d::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: 17px;
            background: linear-gradient(135deg, rgba(16,185,129,0.2), rgba(52,152,219,0.1));
            opacity: 0;
            transition: opacity 0.4s ease;
            filter: blur(8px);
            z-index: -1;
            pointer-events: none;
        }
        .gallery-card-3d:hover::before { opacity: 1; }
    </style>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-spinner"></div>
    <div class="loader-logo">JELAJAHI</div>
</div>

<!-- Mouse Spotlight Overlay -->
<div id="spotlight-overlay"></div>

<!-- Particle Background Canvas -->
<canvas id="particle-canvas"></canvas>

<!-- Custom Cursor -->
<div class="custom-cursor" id="customCursor"></div>
<div class="custom-cursor-trail" id="cursorTrail"></div>

<!-- Film Grain Overlay -->
<div class="grain-overlay"></div>

<!-- Scroll Progress Bar -->
<div class="scroll-progress" id="scrollProgress"></div>

<!-- ====================== NAVBAR ====================== -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: rgba(26,26,46,0.95); border-bottom: 1px solid rgba(16,185,129,0.2); backdrop-filter: blur(10px);">
    <div class="container">
        <a class="navbar-brand navbar-brand-custom" href="/gallery">
            <i class="bi bi-camera2"></i> JE<span>LAJAHI</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link active" href="/gallery"><i class="bi bi-grid-3x3-gap-fill me-1"></i>Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-add-main btn-sm" href="/gallery/create">
                        <i class="bi bi-plus-circle-fill me-1"></i>Tambah Foto
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ====================== HERO SECTION ====================== -->
<section class="hero-section" id="heroSection">
    <div class="hero-3d-layer hero-layer-1" data-depth="0.15"></div>
    <div class="hero-3d-layer hero-layer-2" data-depth="0.25"></div>
    <div class="hero-3d-layer hero-layer-3" data-depth="0.1"></div>
    <div class="container text-center">
        <h1 class="typewriter-container"><span class="typewriter-text">Katalog <span style="color:var(--accent)">Wisata</span> Indonesia</span></h1>
        <p class="mt-2 mb-3">Jelajahi keindahan destinasi wisata Nusantara</p>
        <span class="counter-badge">
            <i class="bi bi-map me-1"></i>
            <?= count($galleries) ?> Destinasi dalam Katalog
        </span>
    </div>
</section>

<!-- ====================== KARYA UNGGULAN ====================== -->
<?php if (!empty($galleries)): ?>
<?php $featured = array_slice($galleries, 0, 3); ?>
<section class="container py-5" style="position:relative;z-index:1;">
    <div class="text-center mb-4 reveal">
        <h3 class="fw-bold"><i class="bi bi-star-fill me-2" style="color: #f59e0b;"></i>Karya Unggulan</h3>
        <p class="text-muted">Destinasi wisata pilihan yang wajib dikunjungi</p>
    </div>
    <div class="row g-4">
        <?php foreach ($featured as $i => $ft): ?>
        <div class="col-md-4 reveal stagger-entrance" style="animation-delay: <?= ($i+1)*0.15 ?>s">
            <a href="/gallery/show/<?= $ft['id'] ?>" class="text-decoration-none">
                <div style="position:relative;border-radius:20px;overflow:hidden;height:280px;border:1px solid rgba(16,185,129,0.2);transition:transform 0.3s,box-shadow 0.3s;" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 20px 40px rgba(16,185,129,0.25)';" onmouseout="this.style.transform='';this.style.boxShadow='';">
                    <?php
                        $ftImg = '';
                        if (!empty($ft['gambar'])) {
                            if (str_starts_with($ft['gambar'], 'http')) {
                                $ftImg = $ft['gambar'];
                            } elseif (file_exists(FCPATH . 'uploads/' . $ft['gambar'])) {
                                $ftImg = base_url('uploads/' . $ft['gambar']);
                            }
                        }
                    ?>
                    <?php if ($ftImg): ?>
                        <img src="<?= esc($ftImg) ?>" alt="<?= esc($ft['judul']) ?>" style="width:100%;height:100%;object-fit:cover;">
                    <?php else: ?>
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,#0f3460,#1a1a2e);display:flex;align-items:center;justify-content:center;"><i class="bi bi-image" style="font-size:3rem;color:rgba(16,185,129,0.3);"></i></div>
                    <?php endif; ?>
                    <div style="position:absolute;bottom:0;left:0;right:0;padding:20px 18px;background:linear-gradient(to top,rgba(0,0,0,0.85),transparent);">
                        <span style="background:rgba(16,185,129,0.3);color:#10b981;font-size:0.72rem;padding:3px 10px;border-radius:20px;"><?= esc($ft['kategori']) ?></span>
                        <h5 class="text-white fw-bold mt-2 mb-1" style="font-size:1.1rem;"><?= esc($ft['judul']) ?></h5>
                        <small class="text-white-50"><i class="bi bi-geo-alt-fill me-1"></i><?= esc($ft['fotografer']) ?></small>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>


<!-- ====================== MAIN CONTENT ====================== -->
<main class="container py-5">

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible alert-flash fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible alert-flash fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Section Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 reveal">
        <div class="section-header-3d">
            <h4 class="fw-bold mb-0">Semua Destinasi Wisata</h4>
            <small class="text-muted">Kelola dan tampilkan destinasi wisata terbaik Anda</small>
        </div>
        <a href="/gallery/create" class="btn btn-add-main">
            <i class="bi bi-plus-lg me-1"></i>Tambah Destinasi
        </a>
    </div>

    <!-- Gallery Grid -->
    <?php if (empty($galleries)): ?>
        <!-- Empty State -->
        <div class="empty-state reveal">
            <i class="bi bi-map"></i>
            <h4>Belum Ada Destinasi</h4>
            <p class="text-muted">Mulai tambahkan destinasi wisata pertama Anda ke katalog ini.</p>
            <a href="/gallery/create" class="btn btn-add-main mt-2">
                <i class="bi bi-plus-circle-fill me-1"></i>Tambah Destinasi Pertama
            </a>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-4 gallery-grid-3d velocity-skew-wrapper" id="galleryGrid">
            <?php $idx = 0; foreach ($galleries as $item): $idx++; ?>
                <div class="col">
                    <div class="gallery-card gallery-card-3d enter-from-depth h-100 d-flex flex-column" data-tilt data-index="<?= $idx - 1 ?>" style="transition-delay: <?= $idx * 0.1 ?>s">

                        <!-- Gambar (Clickable to Detail) -->
                        <?php
                            $cardImg = '';
                            if (!empty($item['gambar'])) {
                                if (str_starts_with($item['gambar'], 'http')) {
                                    $cardImg = $item['gambar'];
                                } elseif (file_exists(FCPATH . 'uploads/' . $item['gambar'])) {
                                    $cardImg = base_url('uploads/' . $item['gambar']);
                                }
                            }
                        ?>
                        <a href="/gallery/show/<?= $item['id'] ?>" class="text-decoration-none">
                        <div class="card-img-wrapper" style="cursor: pointer; position: relative; overflow: hidden;">
                            <?php if ($cardImg): ?>
                                <img src="<?= esc($cardImg) ?>"
                                     alt="<?= esc($item['judul']) ?>"
                                     loading="lazy">
                                <div class="img-hover-overlay" style="position: absolute; inset: 0; background: rgba(0,0,0,0); display: flex; align-items: center; justify-content: center; transition: background 0.3s ease;">
                                    <i class="bi bi-eye-fill" style="color: #fff; font-size: 1.8rem; opacity: 0; transform: scale(0.6); transition: all 0.3s ease;"></i>
                                </div>
                            <?php else: ?>
                                <i class="bi bi-image img-placeholder"></i>
                            <?php endif; ?>
                        </div>
                        </a>

                        <!-- Body -->
                        <div class="p-3 flex-grow-1 card-body-3d">
                            <span class="badge-kategori mb-2 d-inline-block">
                                <?= esc($item['kategori']) ?>
                            </span>
                            <a href="/gallery/show/<?= $item['id'] ?>" class="text-decoration-none">
                            <div class="card-title-custom" title="<?= esc($item['judul']) ?>">
                                <?= esc($item['judul']) ?>
                            </div>
                            </a>
                            <div style="display:none;"><!-- replaced closing div -->
                            </div>
                            <p class="card-desc mt-1">
                                <?= !empty($item['deskripsi']) ? esc($item['deskripsi']) : '<em>Tidak ada deskripsi.</em>' ?>
                            </p>
                            <div class="fotografer-info mt-2">
                                <i class="bi bi-person-fill me-1"></i>
                                <?= esc($item['fotografer']) ?>
                            </div>
                        </div>

                        <!-- Footer Aksi -->
                        <div class="card-footer-custom">
                            <a href="/gallery/edit/<?= $item['id'] ?>" class="btn btn-edit w-50">
                                <i class="bi bi-pencil-fill me-1"></i>Edit
                            </a>
                            <a href="/gallery/delete/<?= $item['id'] ?>"
                               class="btn btn-delete w-50"
                               onclick="return confirmDelete('<?= esc($item['judul']) ?>')">
                                <i class="bi bi-trash3-fill me-1"></i>Hapus
                            </a>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</main>

<!-- Lightbox Modal -->
<div class="lightbox-overlay" id="lightbox" onclick="closeLightbox(event)">
    <div class="lightbox-close" onclick="closeLightbox(event); event.stopPropagation();">
        <i class="bi bi-x-lg"></i>
    </div>
    <div class="lightbox-nav lightbox-prev" onclick="navigateLightbox(-1); event.stopPropagation();">
        <i class="bi bi-chevron-left"></i>
    </div>
    <div class="lightbox-nav lightbox-next" onclick="navigateLightbox(1); event.stopPropagation();">
        <i class="bi bi-chevron-right"></i>
    </div>
    <img class="lightbox-img" id="lightboxImg" src="" alt="">
    <div class="lightbox-caption" id="lightboxCaption"></div>
</div>

<!-- Gallery Data for Lightbox Navigation -->
<script>
    window.galleryData = [
        <?php $first = true; foreach ($galleries as $gitem): ?>
        <?php if (!empty($gitem['gambar']) && file_exists(FCPATH . 'uploads/' . $gitem['gambar'])): ?>
        <?= $first ? '' : ',' ?>{
            src: '<?= base_url('uploads/' . esc($gitem['gambar'])) ?>',
            caption: '<?= esc($gitem['judul']) ?>'
        }
        <?php $first = false; endif; ?>
        <?php endforeach; ?>
    ];
</script>

<!-- Scroll to Top FAB -->
<button class="fab-scroll-top" id="fabScrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="bi bi-arrow-up"></i>
</button>

<!-- ====================== FOOTER ====================== -->
<footer class="text-center">
    <div class="container">
        <p class="mb-0">
            &copy; <?= date('Y') ?> <strong>JELAJAHI</strong> &mdash;
            Katalog Wisata Indonesia &bull; Ujian Praktikum SISMUL
        </p>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Konfirmasi Hapus -->
<script>
    function confirmDelete(judul) {
        return confirm(`⚠️ Konfirmasi Hapus\n\nAnda yakin ingin menghapus foto:\n"${judul}"?\n\nTindakan ini tidak dapat dibatalkan dan file gambar akan ikut terhapus.`);
    }
</script>

<!-- 3D Particle Background & Card Tilt Engine -->
<script>
    (function() {
        /* ---------- Particle Background ---------- */
        const canvas = document.getElementById('particle-canvas');
        const ctx = canvas.getContext('2d');
        let width, height;
        let particles = [];
        const PARTICLE_COUNT = 70;
        const CONNECTION_DIST = 120;
        const MAX_CONNECTIONS = 3;

        function resize() {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();

        class Particle {
            constructor() {
                this.reset();
            }
            reset() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.z = Math.random() * 2 + 0.5; // depth factor
                this.vx = (Math.random() - 0.5) * 0.3 * this.z;
                this.vy = (Math.random() - 0.5) * 0.3 * this.z;
                this.size = Math.random() * 1.5 + 0.5;
                this.alpha = Math.random() * 0.4 + 0.15;
            }
            update() {
                this.x += this.vx;
                this.y += this.vy;
                if (this.x < -10 || this.x > width + 10 || this.y < -10 || this.y > height + 10) {
                    this.reset();
                }
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size * this.z, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(233, 69, 96, ${this.alpha * this.z})`;
                ctx.fill();
            }
        }

        for (let i = 0; i < PARTICLE_COUNT; i++) particles.push(new Particle());

        function drawConnections() {
            for (let i = 0; i < particles.length; i++) {
                let connections = 0;
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx*dx + dy*dy);
                    if (dist < CONNECTION_DIST && connections < MAX_CONNECTIONS) {
                        const alpha = (1 - dist / CONNECTION_DIST) * 0.12 * Math.min(particles[i].z, particles[j].z);
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = `rgba(233, 69, 96, ${alpha})`;
                        ctx.lineWidth = 0.6;
                        ctx.stroke();
                        connections++;
                    }
                }
            }
        }

        function animateParticles() {
            ctx.clearRect(0, 0, width, height);
            particles.forEach(p => { p.update(); p.draw(); });
            drawConnections();
            requestAnimationFrame(animateParticles);
        }
        animateParticles();

        /* ---------- 3D Card Tilt Engine ---------- */
        const cards = document.querySelectorAll('[data-tilt]');
        cards.forEach(card => {
            card.addEventListener('mousemove', e => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const cx = rect.width / 2;
                const cy = rect.height / 2;
                const rotateX = ((y - cy) / cy) * -10; // max -10 to 10 deg
                const rotateY = ((x - cx) / cx) * 10;
                const shadowX = ((x - cx) / cx) * -15;
                const shadowY = ((y - cy) / cy) * -15;

                card.style.transform = `perspective(800px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-6px) scale(1.02)`;
                card.style.boxShadow = `${shadowX}px ${shadowY + 20}px 40px rgba(16,185,129,0.25), 0 0 0 1px rgba(255,255,255,0.05)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
                card.style.boxShadow = '';
            });
        });

        /* ---------- Hero Parallax on Mouse Move ---------- */
        const hero = document.querySelector('.hero-section');
        if (hero) {
            hero.addEventListener('mousemove', e => {
                const x = (e.clientX / window.innerWidth - 0.5) * 2;
                const y = (e.clientY / window.innerHeight - 0.5) * 2;
                const h1 = hero.querySelector('h1');
                const p = hero.querySelector('p');
                const badge = hero.querySelector('.counter-badge');
                if (h1) h1.style.transform = `translateZ(40px) translate(${x * 4}px, ${y * 4}px)`;
                if (p) p.style.transform = `translateZ(20px) translate(${x * 2}px, ${y * 2}px)`;
                if (badge) badge.style.transform = `translateZ(30px) translate(${x * 3}px, ${y * 3}px)`;
            });
            hero.addEventListener('mouseleave', () => {
                const h1 = hero.querySelector('h1');
                const p = hero.querySelector('p');
                const badge = hero.querySelector('.counter-badge');
                if (h1) h1.style.transform = '';
                if (p) p.style.transform = '';
                if (badge) badge.style.transform = '';
            });
        }
    })();
</script>

<!-- Enhanced Interactions Engine -->
<script>
    (function() {
        /* ---------- Page Loader ---------- */
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('pageLoader').classList.add('hidden');
            }, 600);
        });

        /* ---------- Lightbox ---------- */
        window.openLightbox = function(src, caption, event) {
            if (event) event.stopPropagation();
            const lb = document.getElementById('lightbox');
            const img = document.getElementById('lightboxImg');
            const cap = document.getElementById('lightboxCaption');
            img.src = src;
            cap.textContent = caption;
            lb.classList.add('active');
            document.body.style.overflow = 'hidden';
        };
        window.closeLightbox = function(event) {
            if (event && event.target !== event.currentTarget && !event.target.closest('.lightbox-close')) return;
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = '';
        };
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') window.closeLightbox();
        });

        /* ---------- Scroll Reveal (IntersectionObserver) ---------- */
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        /* ---------- Navbar Scroll Transform ---------- */
        const navbar = document.querySelector('.navbar');
        let lastScroll = 0;
        window.addEventListener('scroll', () => {
            const currentScroll = window.scrollY;
            if (currentScroll > 60) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            lastScroll = currentScroll;
        });

        /* ---------- Scroll to Top FAB ---------- */
        const fab = document.getElementById('fabScrollTop');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) fab.classList.add('visible');
            else fab.classList.remove('visible');
        });

        /* ---------- Mouse Spotlight ---------- */
        const spotlight = document.getElementById('spotlight-overlay');
        document.addEventListener('mousemove', e => {
            spotlight.style.setProperty('--x', e.clientX + 'px');
            spotlight.style.setProperty('--y', e.clientY + 'px');
        });

        /* ---------- Image Hover Overlay Icon Show ---------- */
        document.querySelectorAll('.card-img-wrapper').forEach(wrapper => {
            const overlay = wrapper.querySelector('.img-hover-overlay');
            const icon = wrapper.querySelector('.bi-arrows-fullscreen');
            if (!overlay || !icon) return;
            wrapper.addEventListener('mouseenter', () => {
                overlay.style.background = 'rgba(0,0,0,0.35)';
                icon.style.opacity = '1';
                icon.style.transform = 'scale(1)';
            });
            wrapper.addEventListener('mouseleave', () => {
                overlay.style.background = 'rgba(0,0,0,0)';
                icon.style.opacity = '0';
                icon.style.transform = 'scale(0.6)';
            });
        });

        /* ---------- Ripple Click Effect on Cards ---------- */
        document.querySelectorAll('.gallery-card').forEach(card => {
            card.addEventListener('click', function(e) {
                const rect = card.getBoundingClientRect();
                const ripple = document.createElement('span');
                ripple.className = 'ripple-effect';
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size/2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size/2) + 'px';
                card.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });

        /* ---------- Typewriter Restart on View ---------- */
        const typewriterText = document.querySelector('.typewriter-text');
        if (typewriterText) {
            const heroObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        typewriterText.style.animation = 'none';
                        typewriterText.offsetHeight; // trigger reflow
                        typewriterText.style.animation = 'typing 2s steps(22, end), blinkCaret 0.75s step-end infinite';
                    }
                });
            }, { threshold: 0.5 });
            heroObserver.observe(document.querySelector('.hero-section'));
        }
    })();
</script>

<!-- Ultimate 3D Experience Engine -->
<script>
(function() {
    'use strict';

    /* ---------- 3D Cylindrical Carousel ---------- */
    const carouselTrack = document.getElementById('carouselTrack');
    const carouselContainer = document.getElementById('carousel3d');
    let carouselRotation = 0;
    let isDragging = false;
    let startX = 0;
    let currentX = 0;
    let autoRotateInterval = null;

    function initCarousel() {
        if (!carouselTrack) return;
        const items = carouselTrack.querySelectorAll('.carousel-3d-item');
        const count = items.length;
        if (count < 2) return;
        const radius = Math.round(300 / (2 * Math.tan(Math.PI / count))) + 40;
        items.forEach((item, i) => {
            const angle = (360 / count) * i;
            item.style.transform = `rotateY(${angle}deg) translateZ(${radius}px)`;
        });
        carouselTrack.style.transform = `rotateY(${carouselRotation}deg)`;
        updateActiveItem();
        startAutoRotate();
    }

    function updateActiveItem() {
        if (!carouselTrack) return;
        const items = carouselTrack.querySelectorAll('.carousel-3d-item');
        const count = items.length;
        if (count === 0) return;
        const normalized = ((carouselRotation % 360) + 360) % 360;
        const step = 360 / count;
        let activeIdx = Math.round(normalized / step) % count;
        items.forEach((item, i) => {
            item.classList.toggle('active-item', i === activeIdx);
        });
    }

    window.rotateCarousel = function(dir) {
        if (!carouselTrack) return;
        stopAutoRotate();
        const items = carouselTrack.querySelectorAll('.carousel-3d-item');
        const count = items.length;
        const step = 360 / count;
        carouselRotation += dir * step;
        carouselTrack.style.transition = 'transform 0.6s cubic-bezier(0.23,1,0.32,1)';
        carouselTrack.style.transform = `rotateY(${carouselRotation}deg)`;
        updateActiveItem();
        setTimeout(() => {
            carouselTrack.style.transition = 'transform 0.1s linear';
            startAutoRotate();
        }, 600);
    };

    function startAutoRotate() {
        if (autoRotateInterval) clearInterval(autoRotateInterval);
        autoRotateInterval = setInterval(() => {
            if (!isDragging && carouselTrack) {
                carouselRotation -= 0.15;
                carouselTrack.style.transform = `rotateY(${carouselRotation}deg)`;
                updateActiveItem();
            }
        }, 16);
    }
    function stopAutoRotate() {
        if (autoRotateInterval) clearInterval(autoRotateInterval);
    }

    if (carouselContainer) {
        carouselContainer.addEventListener('mousedown', e => {
            isDragging = true;
            startX = e.clientX;
            stopAutoRotate();
        });
        carouselContainer.addEventListener('mousemove', e => {
            if (!isDragging || !carouselTrack) return;
            currentX = e.clientX;
            const delta = (currentX - startX) * 0.3;
            carouselTrack.style.transform = `rotateY(${carouselRotation + delta}deg)`;
        });
        carouselContainer.addEventListener('mouseup', e => {
            if (!isDragging) return;
            const delta = (e.clientX - startX) * 0.3;
            carouselRotation += delta;
            isDragging = false;
            carouselTrack.style.transition = 'transform 0.5s cubic-bezier(0.23,1,0.32,1)';
            carouselTrack.style.transform = `rotateY(${carouselRotation}deg)`;
            setTimeout(() => {
                carouselTrack.style.transition = 'transform 0.1s linear';
                updateActiveItem();
                startAutoRotate();
            }, 500);
        });
        carouselContainer.addEventListener('mouseleave', () => {
            if (isDragging) {
                isDragging = false;
                startAutoRotate();
            }
        });
        carouselContainer.addEventListener('wheel', e => {
            e.preventDefault();
            stopAutoRotate();
            carouselRotation += e.deltaY * 0.15;
            carouselTrack.style.transform = `rotateY(${carouselRotation}deg)`;
            updateActiveItem();
            clearTimeout(carouselContainer._wheelTimer);
            carouselContainer._wheelTimer = setTimeout(startAutoRotate, 800);
        }, { passive: false });

        // Touch support
        carouselContainer.addEventListener('touchstart', e => {
            isDragging = true;
            startX = e.touches[0].clientX;
            stopAutoRotate();
        }, { passive: true });
        carouselContainer.addEventListener('touchmove', e => {
            if (!isDragging || !carouselTrack) return;
            const delta = (e.touches[0].clientX - startX) * 0.3;
            carouselTrack.style.transform = `rotateY(${carouselRotation + delta}deg)`;
        }, { passive: true });
        carouselContainer.addEventListener('touchend', e => {
            if (!isDragging) return;
            const delta = (e.changedTouches[0].clientX - startX) * 0.3;
            carouselRotation += delta;
            isDragging = false;
            carouselTrack.style.transition = 'transform 0.5s cubic-bezier(0.23,1,0.32,1)';
            carouselTrack.style.transform = `rotateY(${carouselRotation}deg)`;
            setTimeout(() => {
                carouselTrack.style.transition = 'transform 0.1s linear';
                updateActiveItem();
                startAutoRotate();
            }, 500);
        });
    }

    /* ---------- 3D Scroll Entrance for Gallery Cards ---------- */
    const entranceObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                entranceObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    document.querySelectorAll('.gallery-card-3d.enter-from-depth').forEach(el => entranceObserver.observe(el));

    /* ---------- Scroll Velocity Skew ---------- */
    const velocityWrapper = document.getElementById('galleryGrid');
    let lastScrollY = window.scrollY;
    let rafId = null;
    function updateVelocitySkew() {
        const currentScrollY = window.scrollY;
        const velocity = currentScrollY - lastScrollY;
        lastScrollY = currentScrollY;
        const skew = Math.max(-4, Math.min(4, velocity * 0.08));
        if (velocityWrapper) {
            velocityWrapper.style.transform = `skewY(${skew}deg)`;
        }
        const progress = (currentScrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
        const progressBar = document.getElementById('scrollProgress');
        if (progressBar) progressBar.style.width = progress + '%';
        rafId = requestAnimationFrame(() => {
            if (velocityWrapper) velocityWrapper.style.transform = `skewY(${skew * 0.7}deg)`;
            setTimeout(() => {
                if (velocityWrapper) velocityWrapper.style.transform = 'skewY(0deg)';
            }, 80);
        });
    }
    window.addEventListener('scroll', updateVelocitySkew, { passive: true });

    /* ---------- Custom Cursor ---------- */
    const cursor = document.getElementById('customCursor');
    const trail = document.getElementById('cursorTrail');
    if (cursor && trail && window.matchMedia('(pointer: fine)').matches) {
        let cx = 0, cy = 0, tx = 0, ty = 0, trx = 0, try_ = 0;
        document.addEventListener('mousemove', e => {
            tx = e.clientX;
            ty = e.clientY;
        });
        function animateCursor() {
            cx += (tx - cx) * 0.2;
            cy += (ty - cy) * 0.2;
            trx += (tx - trx) * 0.1;
            try_ += (ty - try_) * 0.1;
            cursor.style.left = cx + 'px';
            cursor.style.top = cy + 'px';
            trail.style.left = trx + 'px';
            trail.style.top = try_ + 'px';
            requestAnimationFrame(animateCursor);
        }
        animateCursor();
        document.querySelectorAll('.card-img-wrapper, .carousel-3d-item, .btn-add-main, .btn-edit, .btn-delete, .carousel-3d-btn, .lightbox-nav, .fab-scroll-top').forEach(el => {
            el.addEventListener('mouseenter', () => cursor.classList.add('hover'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('hover'));
        });
    }

    /* ---------- Hero 3D Parallax Layers ---------- */
    const hero = document.getElementById('heroSection');
    if (hero) {
        hero.addEventListener('mousemove', e => {
            const x = (e.clientX / window.innerWidth - 0.5) * 2;
            const y = (e.clientY / window.innerHeight - 0.5) * 2;
            hero.querySelectorAll('.hero-3d-layer').forEach(layer => {
                const depth = parseFloat(layer.dataset.depth) || 0.1;
                layer.style.transform = `translate(${x * depth * 80}px, ${y * depth * 80}px) scale(${1 + depth * 0.2})`;
            });
        });
        hero.addEventListener('mouseleave', () => {
            hero.querySelectorAll('.hero-3d-layer').forEach(layer => {
                layer.style.transform = '';
            });
        });
    }

    /* ---------- Lightbox Navigation ---------- */
    let currentLightboxIndex = -1;
    const originalOpenLightbox = window.openLightbox;
    window.openLightbox = function(src, caption, event) {
        if (event) event.stopPropagation();
        isDragging = false; // reset drag state
        const lb = document.getElementById('lightbox');
        const img = document.getElementById('lightboxImg');
        const cap = document.getElementById('lightboxCaption');
        img.src = src;
        cap.textContent = caption;
        lb.classList.add('active');
        document.body.style.overflow = 'hidden';
        if (window.galleryData) {
            currentLightboxIndex = window.galleryData.findIndex(g => g.src === src);
        }
    };
    window.navigateLightbox = function(dir) {
        if (!window.galleryData || window.galleryData.length === 0 || currentLightboxIndex < 0) return;
        const img = document.getElementById('lightboxImg');
        const cap = document.getElementById('lightboxCaption');
        img.style.transition = 'none';
        img.style.transform = 'perspective(1000px) rotateY(' + (dir > 0 ? '-45deg' : '45deg') + ') scale(0.5) translateZ(-300px)';
        img.style.opacity = '0';
        setTimeout(() => {
            currentLightboxIndex = (currentLightboxIndex + dir + window.galleryData.length) % window.galleryData.length;
            const item = window.galleryData[currentLightboxIndex];
            img.src = item.src;
            cap.textContent = item.caption;
            img.offsetHeight; // reflow
            img.style.transition = 'transform 0.6s cubic-bezier(0.23,1,0.32,1), opacity 0.4s ease';
            img.style.transform = 'perspective(1000px) rotateY(0) scale(1) translateZ(0)';
            img.style.opacity = '1';
        }, 50);
    };
    document.addEventListener('keydown', e => {
        if (!document.getElementById('lightbox').classList.contains('active')) return;
        if (e.key === 'ArrowLeft') window.navigateLightbox(-1);
        if (e.key === 'ArrowRight') window.navigateLightbox(1);
    });

    /* ---------- Magnetic Buttons ---------- */
    document.querySelectorAll('.btn-add-main, .btn-edit, .btn-delete').forEach(btn => {
        btn.classList.add('btn-magnetic');
        btn.addEventListener('mousemove', e => {
            const rect = btn.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            btn.style.transform = `translate(${x * 0.3}px, ${y * 0.3}px)`;
        });
        btn.addEventListener('mouseleave', () => {
            btn.style.transform = '';
        });
    });

    /* ---------- Init Carousel ---------- */
    initCarousel();
})();
</script>

</body>
</html>

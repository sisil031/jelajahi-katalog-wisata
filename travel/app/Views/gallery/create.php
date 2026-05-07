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
        }
        body {
            background-color: #0f0f1a;
            color: #e2e8f0;
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar-brand-custom { font-size: 1.4rem; font-weight: 700; letter-spacing: 1px; }
        .navbar-brand-custom span { color: var(--accent); }

        .form-card {
            background-color: var(--card-bg);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 40px;
            max-width: 720px;
            margin: 0 auto;
        }
        .form-title {
            font-size: 1.8rem;
            font-weight: 800;
        }
        .form-title span { color: var(--accent); }

        /* Custom Form Controls (Dark) */
        .form-control-dark,
        .form-select-dark {
            background-color: #0f0f1a;
            border: 1px solid rgba(255,255,255,0.12);
            color: #e2e8f0;
            border-radius: 10px;
            padding: 10px 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control-dark:focus,
        .form-select-dark:focus {
            background-color: #0f0f1a;
            border-color: var(--accent);
            color: #e2e8f0;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
            outline: none;
        }
        .form-control-dark::placeholder { color: rgba(255,255,255,0.3); }
        .form-select-dark option { background-color: #16213e; color: #e2e8f0; }

        .form-label-custom {
            font-size: 0.88rem;
            font-weight: 600;
            color: #a0aec0;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        /* Upload Area */
        .upload-area {
            border: 2px dashed rgba(16, 185, 129, 0.4);
            border-radius: 14px;
            padding: 36px 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.3s, background 0.3s;
            background: rgba(16, 185, 129, 0.04);
            position: relative;
        }
        .upload-area:hover {
            border-color: var(--accent);
            background: rgba(16, 185, 129, 0.08);
        }
        .upload-area input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .upload-icon { font-size: 2.5rem; color: rgba(16, 185, 129, 0.6); }
        .upload-text { font-size: 0.9rem; color: #a0aec0; margin-top: 8px; }
        .upload-hint { font-size: 0.78rem; color: rgba(255,255,255,0.25); margin-top: 4px; }

        /* Preview Gambar */
        #previewContainer {
            margin-top: 14px;
            display: none;
            text-align: center;
        }
        #imagePreview {
            max-width: 100%;
            max-height: 260px;
            border-radius: 12px;
            border: 2px solid rgba(16, 185, 129, 0.4);
            object-fit: cover;
        }

        /* Buttons */
        .btn-submit {
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 32px;
            font-size: 1rem;
            font-weight: 700;
            transition: background 0.2s, transform 0.2s;
        }
        .btn-submit:hover { background: #c73652; color: #fff; transform: scale(1.02); }
        .btn-cancel {
            background: rgba(255,255,255,0.07);
            color: #a0aec0;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 12px 28px;
            font-size: 1rem;
            transition: background 0.2s;
        }
        .btn-cancel:hover { background: rgba(255,255,255,0.12); color: #e2e8f0; }

        /* Validation Error */
        .invalid-feedback { font-size: 0.82rem; }

        /* Divider */
        .section-divider {
            border-color: rgba(255,255,255,0.07);
            margin: 28px 0;
        }

        footer { border-top: 1px solid rgba(255,255,255,0.07); padding: 20px 0; color: #a0aec0; font-size: 0.88rem; }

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
        }

        /* Form Card 3D */
        .form-card {
            transform-style: preserve-3d;
            transition: transform 0.15s ease-out, box-shadow 0.3s ease;
            will-change: transform;
            position: relative;
            z-index: 1;
        }
        .form-card::before {
            content: '';
            position: absolute;
            inset: -3px;
            background: linear-gradient(135deg, rgba(16,185,129,0.2), rgba(52,152,219,0.1));
            border-radius: 22px;
            opacity: 0;
            transition: opacity 0.4s ease;
            filter: blur(16px);
            z-index: -1;
        }
        .form-card:hover::before { opacity: 1; }

        .form-title {
            transform: translateZ(30px);
            text-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        /* 3D Input Focus */
        .form-control-dark:focus,
        .form-select-dark:focus {
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2), 0 8px 24px rgba(16,185,129,0.1);
            transform: translateZ(4px);
        }

        /* Upload Area 3D */
        .upload-area {
            transform-style: preserve-3d;
            transition: transform 0.2s ease, border-color 0.3s, background 0.3s, box-shadow 0.3s;
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }
        .upload-area:hover {
            transform: translateY(-4px) translateZ(10px);
            box-shadow: 0 12px 32px rgba(16,185,129,0.12);
        }
        .upload-area:active {
            transform: translateY(0) translateZ(-2px);
        }

        /* Preview 3D */
        #imagePreview {
            transform: translateZ(20px);
            box-shadow: 0 12px 32px rgba(16,185,129,0.15);
        }

        /* Buttons 3D */
        .btn-submit, .btn-cancel {
            transition: transform 0.15s ease, box-shadow 0.2s ease;
            transform-style: preserve-3d;
        }
        .btn-submit:hover { transform: scale(1.03) translateZ(6px); }
        .btn-cancel:hover { transform: scale(1.03) translateZ(6px); }
        .btn-submit:active, .btn-cancel:active {
            transform: scale(0.97) translateZ(-4px);
        }

        /* Breadcrumb 3D */
        .breadcrumb {
            transform: translateZ(10px);
        }

        main.container {
            position: relative;
            z-index: 1;
        }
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
        ::-webkit-scrollbar-thumb:hover { background: linear-gradient(180deg, #ff6b81, #1a5fa8); }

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

        /* ---- Navbar Scroll Transform ---- */
        .navbar.scrolled {
            padding-top: 0.3rem !important;
            padding-bottom: 0.3rem !important;
            box-shadow: 0 12px 40px rgba(0,0,0,0.5) !important;
        }
        .navbar { transition: padding 0.3s ease, box-shadow 0.3s ease; }

        /* ---- Floating Label Input ---- */
        .floating-input-group {
            position: relative;
        }
        .floating-input-group input:focus ~ .floating-label,
        .floating-input-group input:not(:placeholder-shown) ~ .floating-label,
        .floating-input-group textarea:focus ~ .floating-label,
        .floating-input-group textarea:not(:placeholder-shown) ~ .floating-label {
            top: -9px;
            left: 10px;
            font-size: 0.72rem;
            background: #16213e;
            padding: 0 6px;
            color: var(--accent);
        }
        .floating-label {
            position: absolute;
            top: 10px;
            left: 14px;
            font-size: 0.88rem;
            color: #a0aec0;
            pointer-events: none;
            transition: all 0.2s ease;
            border-radius: 4px;
        }

        /* ---- Form Submit Loading Overlay ---- */
        .submit-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15,15,26,0.92);
            backdrop-filter: blur(10px);
            z-index: 10000;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .submit-overlay.active {
            display: flex;
            opacity: 1;
        }
        .submit-overlay .loader-ring {
            width: 64px; height: 64px;
            border: 4px solid rgba(16,185,129,0.15);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: loaderSpin 0.8s linear infinite;
        }
        .submit-overlay p {
            margin-top: 20px;
            color: #e2e8f0;
            font-size: 1rem;
            animation: loaderPulse 1.5s ease-in-out infinite;
        }

        /* ---- Drag Drop Active State ---- */
        .upload-area.dragover {
            border-color: var(--accent) !important;
            background: rgba(16,185,129,0.12) !important;
            transform: translateY(-4px) translateZ(10px) scale(1.02);
            box-shadow: 0 16px 40px rgba(16,185,129,0.2);
        }
        .upload-area.dragover .upload-icon {
            animation: bounceIcon 0.6s ease infinite;
        }
        @keyframes bounceIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        /* ---- Enhanced Input Focus Glow ---- */
        .form-control-dark:focus,
        .form-select-dark:focus {
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25), 0 0 20px rgba(16,185,129,0.08);
        }

        /* ---- Ripple Effect ---- */
        .ripple-effect {
            position: absolute;
            border-radius: 50%;
            background: rgba(16,185,129,0.3);
            transform: scale(0);
            animation: rippleAnim 0.6s linear;
            pointer-events: none;
        }
        @keyframes rippleAnim {
            to { transform: scale(4); opacity: 0; }
        }

        /* ---- Scroll Reveal ---- */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ---- FAB Scroll to Top ---- */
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

        /* ---- Form card entrance ---- */
        .form-card {
            animation: cardEntrance 0.7s ease-out;
        }
        @keyframes cardEntrance {
            from { opacity: 0; transform: translateY(40px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ---- Breadcrumb slide in ---- */
        .breadcrumb {
            animation: breadcrumbSlide 0.5s ease;
        }
        @keyframes breadcrumbSlide {
            from { opacity: 0; transform: translateX(-15px); }
            to { opacity: 1; transform: translateX(0); }
        }
    </style>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-spinner"></div>
    <div class="loader-logo">JELAJAHI</div>
</div>

<!-- Form Submit Loading Overlay -->
<div class="submit-overlay" id="submitOverlay">
    <div class="loader-ring"></div>
    <p>Menyimpan foto...</p>
</div>

<!-- Particle Background Canvas -->
<canvas id="particle-canvas"></canvas>

<!-- Scroll to Top FAB -->
<button class="fab-scroll-top" id="fabScrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="bi bi-arrow-up"></i>
</button>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: rgba(26,26,46,0.97); border-bottom: 1px solid rgba(16,185,129,0.2);">
    <div class="container">
        <a class="navbar-brand navbar-brand-custom" href="/gallery">
            <i class="bi bi-globe-americas"></i> JELA<span>JAHI</span>
        </a>
        <div class="ms-auto">
            <a class="btn btn-outline-secondary btn-sm" href="/gallery">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
            </a>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main class="container py-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4 reveal">
        <ol class="breadcrumb" style="background:transparent; padding:0;">
            <li class="breadcrumb-item"><a href="/gallery" class="text-decoration-none" style="color:var(--accent);">Katalog</a></li>
            <li class="breadcrumb-item active text-muted" aria-current="page">Tambah Destinasi Baru</li>
        </ol>
    </nav>

    <div class="form-card" data-tilt>
        <!-- Header Form -->
        <div class="mb-4">
            <h2 class="form-title"><i class="bi bi-plus-circle-fill me-2" style="color:var(--accent);"></i>Tambah <span>Destinasi Baru</span></h2>
            <p class="text-muted mb-0" style="font-size:0.9rem;">Isi informasi destinasi wisata dan unggah foto destinasi.</p>
        </div>

        <!-- Alert Error Upload Gambar -->
        <?php if (isset($error_img)): ?>
            <div class="alert alert-danger d-flex align-items-center mb-4" style="border-radius:10px;">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                <?= esc($error_img) ?>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <form action="/gallery/store" method="POST" enctype="multipart/form-data" novalidate id="createForm">
            <?= csrf_field() ?>

            <!-- Judul -->
            <div class="mb-4">
                <label class="form-label-custom">
                    <i class="bi bi-type me-1"></i>NAMA DESTINASI <span class="text-danger">*</span>
                </label>
                <input type="text"
                       name="judul"
                       class="form-control form-control-dark <?= ($validation->hasError('judul')) ? 'is-invalid' : '' ?>"
                       placeholder="Contoh: Raja Ampat"
                       value="<?= old('judul') ?>"
                       required>
                <?php if ($validation->hasError('judul')): ?>
                    <div class="invalid-feedback"><?= $validation->getError('judul') ?></div>
                <?php endif; ?>
            </div>

            <!-- Fotografer & Kategori (2 kolom) -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label-custom">
                        <i class="bi bi-geo-alt-fill me-1"></i>LOKASI / PROVINSI <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="fotografer"
                           class="form-control form-control-dark <?= ($validation->hasError('fotografer')) ? 'is-invalid' : '' ?>"
                           placeholder="Contoh: Papua Barat"
                           value="<?= old('fotografer') ?>"
                           required>
                    <?php if ($validation->hasError('fotografer')): ?>
                        <div class="invalid-feedback"><?= $validation->getError('fotografer') ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">
                        <i class="bi bi-tag-fill me-1"></i>KATEGORI WISATA <span class="text-danger">*</span>
                    </label>
                    <select name="kategori"
                            class="form-select form-select-dark <?= ($validation->hasError('kategori')) ? 'is-invalid' : '' ?>"
                            required>
                        <option value="" disabled <?= old('kategori') ? '' : 'selected' ?>>-- Pilih Kategori --</option>
                        <?php
                        $kategoriList = ['Pantai','Gunung','Candi','Danau','Air Terjun','Pulau','Kota','Taman Nasional','Desa Wisata','Gua'];
                        foreach ($kategoriList as $kat): ?>
                            <option value="<?= $kat ?>" <?= old('kategori') === $kat ? 'selected' : '' ?>>
                                <?= $kat ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($validation->hasError('kategori')): ?>
                        <div class="invalid-feedback"><?= $validation->getError('kategori') ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="mb-4">
                <label class="form-label-custom">
                    <i class="bi bi-card-text me-1"></i>DESKRIPSI
                </label>
                <textarea name="deskripsi"
                          class="form-control form-control-dark"
                          rows="3"
                          placeholder="Ceritakan daya tarik dan keunikan destinasi wisata ini..."><?= old('deskripsi') ?></textarea>
            </div>

            <hr class="section-divider">

            <!-- Upload Gambar -->
            <div class="mb-4">
                <label class="form-label-custom">
                    <i class="bi bi-image me-1"></i>UPLOAD FOTO DESTINASI
                </label>
                <div class="upload-area" id="uploadArea">
                    <input type="file"
                           name="gambar"
                           id="inputGambar"
                           accept="image/jpeg,image/png,image/gif,image/webp"
                           onchange="previewImage(event)">
                    <i class="bi bi-cloud-arrow-up upload-icon"></i>
                    <div class="upload-text" id="uploadText">Klik atau seret gambar ke sini</div>
                    <div class="upload-hint">JPG, PNG, GIF, WEBP &bull; Maks. 2 MB</div>
                </div>
                <!-- Preview -->
                <div id="previewContainer">
                    <img id="imagePreview" src="#" alt="Preview Gambar">
                    <div class="mt-2">
                        <small class="text-muted" id="previewFileName"></small>
                        <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="clearImage()">
                            <i class="bi bi-x-circle me-1"></i>Hapus Pilihan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-3 justify-content-end mt-4">
                <a href="/gallery" class="btn btn-cancel">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </a>
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-check-circle-fill me-1"></i>Simpan Destinasi
                </button>
            </div>

        </form>
    </div>
</main>

<!-- FOOTER -->
<footer class="text-center">
    <div class="container">
        <p class="mb-0">&copy; <?= date('Y') ?> JELAJAHI &mdash; Katalog Wisata Indonesia &bull; Ujian Praktikum SISMUL</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script Preview Gambar -->
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (!file) return;

        const maxSize = 2 * 1024 * 1024; // 2 MB
        if (file.size > maxSize) {
            alert('⚠️ Ukuran file terlalu besar!\nMaksimum upload adalah 2 MB.');
            clearImage();
            return;
        }

        const allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowed.includes(file.type)) {
            alert('⚠️ Format file tidak valid!\nHanya JPG, PNG, GIF, dan WEBP yang diizinkan.');
            clearImage();
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('previewContainer').style.display = 'block';
            document.getElementById('previewFileName').textContent = `📁 ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
            document.getElementById('uploadText').textContent = '✅ Foto destinasi dipilih';
        };
        reader.readAsDataURL(file);
    }

    function clearImage() {
        document.getElementById('inputGambar').value = '';
        document.getElementById('imagePreview').src = '#';
        document.getElementById('previewContainer').style.display = 'none';
        document.getElementById('uploadText').textContent = 'Klik atau seret gambar ke sini';
    }
</script>

<!-- 3D Particle Background & Form Tilt Engine -->
<script>
    (function() {
        /* ---------- Particle Background ---------- */
        const canvas = document.getElementById('particle-canvas');
        const ctx = canvas.getContext('2d');
        let width, height;
        let particles = [];
        const PARTICLE_COUNT = 60;
        const CONNECTION_DIST = 120;
        const MAX_CONNECTIONS = 3;

        function resize() {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();

        class Particle {
            constructor() { this.reset(); }
            reset() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.z = Math.random() * 2 + 0.5;
                this.vx = (Math.random() - 0.5) * 0.25 * this.z;
                this.vy = (Math.random() - 0.5) * 0.25 * this.z;
                this.size = Math.random() * 1.5 + 0.5;
                this.alpha = Math.random() * 0.4 + 0.15;
            }
            update() {
                this.x += this.vx;
                this.y += this.vy;
                if (this.x < -10 || this.x > width + 10 || this.y < -10 || this.y > height + 10) this.reset();
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size * this.z, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(16, 185, 129, ${this.alpha * this.z})`;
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
                        ctx.strokeStyle = `rgba(16, 185, 129, ${alpha})`;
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

        /* ---------- 3D Form Card Tilt ---------- */
        const card = document.querySelector('[data-tilt]');
        if (card) {
            card.addEventListener('mousemove', e => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const cx = rect.width / 2;
                const cy = rect.height / 2;
                const rotateX = ((y - cy) / cy) * -6;
                const rotateY = ((x - cx) / cx) * 6;
                const shadowX = ((x - cx) / cx) * -12;
                const shadowY = ((y - cy) / cy) * -12;

                card.style.transform = `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.01)`;
                card.style.boxShadow = `${shadowX}px ${shadowY + 16}px 48px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,255,255,0.06)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
                card.style.boxShadow = '';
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
            }, 500);
        });

        /* ---------- Navbar Scroll Transform ---------- */
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 60) navbar.classList.add('scrolled');
            else navbar.classList.remove('scrolled');
        });

        /* ---------- Scroll to Top FAB ---------- */
        const fab = document.getElementById('fabScrollTop');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) fab.classList.add('visible');
            else fab.classList.remove('visible');
        });

        /* ---------- Form Submit Loading ---------- */
        const form = document.getElementById('createForm');
        const overlay = document.getElementById('submitOverlay');
        if (form && overlay) {
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) return;
                overlay.style.display = 'flex';
                requestAnimationFrame(() => overlay.classList.add('active'));
            });
        }

        /* ---------- Drag & Drop Visual Feedback ---------- */
        const uploadArea = document.getElementById('uploadArea');
        if (uploadArea) {
            ['dragenter','dragover'].forEach(evt => {
                uploadArea.addEventListener(evt, e => {
                    e.preventDefault();
                    uploadArea.classList.add('dragover');
                });
            });
            ['dragleave','drop'].forEach(evt => {
                uploadArea.addEventListener(evt, e => {
                    e.preventDefault();
                    uploadArea.classList.remove('dragover');
                });
            });
            uploadArea.addEventListener('drop', e => {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files.length) {
                    document.getElementById('inputGambar').files = files;
                    const ev = { target: { files: files } };
                    previewImage(ev);
                }
            });
        }

        /* ---------- Ripple on Buttons ---------- */
        document.querySelectorAll('.btn-submit, .btn-cancel').forEach(btn => {
            btn.style.position = 'relative';
            btn.style.overflow = 'hidden';
            btn.addEventListener('click', function(e) {
                const rect = btn.getBoundingClientRect();
                const ripple = document.createElement('span');
                ripple.className = 'ripple-effect';
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size/2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size/2) + 'px';
                btn.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });

        /* ---------- Scroll Reveal ---------- */
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        /* ---------- Enhanced Focus Glow Trail ---------- */
        document.querySelectorAll('.form-control-dark, .form-select-dark').forEach(input => {
            input.addEventListener('focus', () => {
                input.style.transition = 'box-shadow 0.3s ease, transform 0.2s ease';
            });
        });
    })();
</script>

</body>
</html>

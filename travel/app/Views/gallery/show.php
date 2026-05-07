<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> | JELAJAHI Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --accent: #10b981; --card-bg: #16213e; }
        body { background: #0f0f1a; color: #e2e8f0; font-family: 'Inter', 'Segoe UI', sans-serif; }
        .navbar { background: rgba(26,26,46,0.85) !important; backdrop-filter: blur(16px); border-bottom: 1px solid rgba(16,185,129,0.25); }
        .navbar-brand-custom { font-size: 1.4rem; font-weight: 700; letter-spacing: 1px; }
        .navbar-brand-custom span { color: var(--accent); }

        .hero-img { width: 100%; height: 420px; object-fit: cover; border-radius: 20px; border: 2px solid rgba(16,185,129,0.3); }
        .hero-img-placeholder { width: 100%; height: 420px; border-radius: 20px; background: linear-gradient(135deg, #0f3460, #1a1a2e); display: flex; align-items: center; justify-content: center; }
        .hero-img-placeholder i { font-size: 5rem; color: rgba(16,185,129,0.3); }

        .detail-card { background: var(--card-bg); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px; padding: 36px; }
        .badge-kat { background: rgba(16,185,129,0.2); color: var(--accent); border: 1px solid rgba(16,185,129,0.4); padding: 6px 16px; border-radius: 50px; font-size: 0.85rem; font-weight: 600; }
        .info-item { display: flex; align-items: center; gap: 10px; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .info-item:last-child { border-bottom: none; }
        .info-icon { width: 40px; height: 40px; border-radius: 10px; background: rgba(16,185,129,0.1); display: flex; align-items: center; justify-content: center; color: var(--accent); }
        .info-label { font-size: 0.78rem; color: #a0aec0; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-value { font-weight: 600; font-size: 0.95rem; }

        .desc-text { font-size: 1.05rem; line-height: 1.8; color: #cbd5e1; }

        .related-card { background: var(--card-bg); border: 1px solid rgba(255,255,255,0.07); border-radius: 16px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; }
        .related-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(16,185,129,0.2); }
        .related-card img { width: 100%; height: 160px; object-fit: cover; }
        .related-card .card-body { padding: 14px; }
        .related-card .card-title { font-weight: 700; font-size: 0.95rem; margin-bottom: 4px; }
        .related-badge { background: rgba(16,185,129,0.15); color: var(--accent); font-size: 0.72rem; padding: 2px 8px; border-radius: 20px; }

        .btn-back { background: rgba(255,255,255,0.07); color: #a0aec0; border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 10px 24px; transition: all 0.2s; }
        .btn-back:hover { background: rgba(255,255,255,0.12); color: #e2e8f0; }
        .btn-edit-detail { background: var(--accent); color: #fff; border: none; border-radius: 10px; padding: 10px 24px; font-weight: 600; transition: all 0.2s; }
        .btn-edit-detail:hover { background: #059669; color: #fff; transform: scale(1.03); }

        footer { border-top: 1px solid rgba(255,255,255,0.07); padding: 24px 0; color: #a0aec0; font-size: 0.9rem; position: relative; z-index: 1; background: rgba(15,15,26,0.85); }

        #particle-canvas { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; pointer-events: none; }
        main { position: relative; z-index: 1; }

        html { scroll-behavior: smooth; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f0f1a; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #10b981, #0f3460); border-radius: 4px; }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp 0.7s ease forwards; }
        .fade-up-d1 { animation-delay: 0.1s; opacity: 0; }
        .fade-up-d2 { animation-delay: 0.2s; opacity: 0; }
        .fade-up-d3 { animation-delay: 0.3s; opacity: 0; }
    </style>
</head>
<body>

<canvas id="particle-canvas"></canvas>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand navbar-brand-custom" href="/gallery">
            <i class="bi bi-globe-americas"></i> JELA<span>JAHI</span>
        </a>
        <div class="ms-auto d-flex gap-2">
            <a class="btn btn-back btn-sm" href="/gallery"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            <a class="btn btn-edit-detail btn-sm" href="/gallery/edit/<?= $gallery['id'] ?>"><i class="bi bi-pencil-fill me-1"></i>Edit</a>
        </div>
    </div>
</nav>

<main class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4 fade-up">
        <ol class="breadcrumb" style="background:transparent; padding:0;">
            <li class="breadcrumb-item"><a href="/gallery" class="text-decoration-none" style="color:var(--accent);">Katalog</a></li>
            <li class="breadcrumb-item active text-muted"><?= esc($gallery['judul']) ?></li>
        </ol>
    </nav>

    <!-- Hero Image -->
    <div class="mb-4 fade-up">
        <?php
            $imgSrc = '';
            if (!empty($gallery['gambar'])) {
                if (str_starts_with($gallery['gambar'], 'http')) {
                    $imgSrc = $gallery['gambar'];
                } elseif (file_exists(FCPATH . 'uploads/' . $gallery['gambar'])) {
                    $imgSrc = base_url('uploads/' . $gallery['gambar']);
                }
            }
        ?>
        <?php if ($imgSrc): ?>
            <img src="<?= esc($imgSrc) ?>" alt="<?= esc($gallery['judul']) ?>" class="hero-img">
        <?php else: ?>
            <div class="hero-img-placeholder"><i class="bi bi-image"></i></div>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <!-- Left: Description -->
        <div class="col-lg-8 fade-up fade-up-d1">
            <div class="detail-card">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="badge-kat"><i class="bi bi-tag-fill me-1"></i><?= esc($gallery['kategori']) ?></span>
                    <small class="text-muted"><i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($gallery['created_at'])) ?></small>
                </div>
                <h1 class="fw-bold mb-3" style="font-size: 2rem;"><?= esc($gallery['judul']) ?></h1>
                <p class="desc-text">
                    <?= !empty($gallery['deskripsi']) ? nl2br(esc($gallery['deskripsi'])) : '<em class="text-muted">Belum ada deskripsi untuk destinasi ini.</em>' ?>
                </p>
            </div>
        </div>

        <!-- Right: Info Sidebar -->
        <div class="col-lg-4 fade-up fade-up-d2">
            <div class="detail-card">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle-fill me-2" style="color:var(--accent);"></i>Informasi</h5>
                <div class="info-item">
                    <div class="info-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <div>
                        <div class="info-label">Lokasi / Provinsi</div>
                        <div class="info-value"><?= esc($gallery['fotografer']) ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="bi bi-compass-fill"></i></div>
                    <div>
                        <div class="info-label">Kategori Wisata</div>
                        <div class="info-value"><?= esc($gallery['kategori']) ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="bi bi-calendar-check-fill"></i></div>
                    <div>
                        <div class="info-label">Ditambahkan</div>
                        <div class="info-value"><?= date('d F Y', strtotime($gallery['created_at'])) ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="bi bi-clock-fill"></i></div>
                    <div>
                        <div class="info-label">Terakhir Diperbarui</div>
                        <div class="info-value"><?= date('d F Y', strtotime($gallery['updated_at'])) ?></div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="detail-card mt-3">
                <div class="d-grid gap-2">
                    <a href="/gallery/edit/<?= $gallery['id'] ?>" class="btn btn-edit-detail"><i class="bi bi-pencil-fill me-1"></i>Edit Destinasi</a>
                    <a href="/gallery" class="btn btn-back"><i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Destinations -->
    <?php if (!empty($related)): ?>
    <div class="mt-5 fade-up fade-up-d3">
        <h4 class="fw-bold mb-4"><i class="bi bi-compass me-2" style="color:var(--accent);"></i>Destinasi Serupa</h4>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($related as $rel): ?>
            <div class="col">
                <a href="/gallery/show/<?= $rel['id'] ?>" class="text-decoration-none">
                    <div class="related-card">
                        <?php
                            $relImg = '';
                            if (!empty($rel['gambar'])) {
                                if (str_starts_with($rel['gambar'], 'http')) {
                                    $relImg = $rel['gambar'];
                                } elseif (file_exists(FCPATH . 'uploads/' . $rel['gambar'])) {
                                    $relImg = base_url('uploads/' . $rel['gambar']);
                                }
                            }
                        ?>
                        <?php if ($relImg): ?>
                            <img src="<?= esc($relImg) ?>" alt="<?= esc($rel['judul']) ?>">
                        <?php else: ?>
                            <div style="height:160px;background:linear-gradient(135deg,#0f3460,#1a1a2e);display:flex;align-items:center;justify-content:center;"><i class="bi bi-image" style="font-size:2rem;color:rgba(16,185,129,0.3);"></i></div>
                        <?php endif; ?>
                        <div class="card-body">
                            <span class="related-badge"><?= esc($rel['kategori']) ?></span>
                            <div class="card-title mt-2 text-white"><?= esc($rel['judul']) ?></div>
                            <small class="text-muted"><i class="bi bi-geo-alt-fill me-1"></i><?= esc($rel['fotografer']) ?></small>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</main>

<footer class="text-center">
    <div class="container">
        <p class="mb-0">&copy; <?= date('Y') ?> <strong>JELAJAHI</strong> &mdash; Katalog Wisata Indonesia &bull; Ujian Praktikum SISMUL</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    const canvas = document.getElementById('particle-canvas');
    const ctx = canvas.getContext('2d');
    let w, h, particles = [];
    function resize() { w = canvas.width = innerWidth; h = canvas.height = innerHeight; }
    addEventListener('resize', resize); resize();
    class P {
        constructor() { this.reset(); }
        reset() { this.x = Math.random()*w; this.y = Math.random()*h; this.z = Math.random()*2+0.5; this.vx = (Math.random()-0.5)*0.25*this.z; this.vy = (Math.random()-0.5)*0.25*this.z; this.s = Math.random()*1.5+0.5; this.a = Math.random()*0.4+0.15; }
        update() { this.x += this.vx; this.y += this.vy; if (this.x<-10||this.x>w+10||this.y<-10||this.y>h+10) this.reset(); }
        draw() { ctx.beginPath(); ctx.arc(this.x,this.y,this.s*this.z,0,Math.PI*2); ctx.fillStyle=`rgba(16,185,129,${this.a*this.z})`; ctx.fill(); }
    }
    for (let i=0;i<50;i++) particles.push(new P());
    (function loop(){ ctx.clearRect(0,0,w,h); particles.forEach(p=>{p.update();p.draw();}); requestAnimationFrame(loop); })();
})();
</script>
</body>
</html>

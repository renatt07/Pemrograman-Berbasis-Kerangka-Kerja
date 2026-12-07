<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<?php
$spotlight = $featuredEvents[0] ?? ($popularEvents[0] ?? null);
?>

<!-- Asymmetrical Editorial Box-Office Hero -->
<section class="tk-hero-editorial py-5">
    <div class="container position-relative py-lg-4">
        <div class="row align-items-center g-5">
            <div class="<?= $spotlight ? 'col-lg-7' : 'col-lg-9' ?>">
                <div class="tk-kicker mb-3">
                    <span>//</span> BOX OFFICE INDONESIA &bull; E-TICKET RESMI
                </div>
                <h1 class="display-4 fw-bold mb-3" style="line-height: 1.08;">
                    Tiket acara terbaik,<br>
                    tanpa antre <span style="color:#F59E0B;">&amp; tanpa ragu.</span>
                </h1>
                <p class="mb-4" style="color: rgba(248, 247, 242, 0.74); max-width: 560px; font-size: 1.02rem; line-height: 1.65;">
                    Kurasi seminar, konser, pameran seni, kegiatan kampus, hingga komunitas di lima kota besar. Kuota terkunci atomik saat checkout, E-Ticket PDF &amp; QR terbit instan.
                </p>

                <!-- Docked Architectural Search Console -->
                <form action="<?= site_url('events') ?>" method="GET" class="tk-search-bar text-start mt-4">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="d-flex align-items-center px-2">
                                <i class="bi bi-search text-muted me-2"></i>
                                <input type="text" name="q" class="form-control" placeholder="Cari judul acara atau venue...">
                            </div>
                        </div>
                        <div class="col-md-3 border-start-md">
                            <select name="category" class="form-select">
                                <option value="">Semua Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= esc($cat['slug']) ?>"><?= esc($cat['category_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 border-start-md">
                            <select name="city" class="form-select">
                                <option value="">Kota</option>
                                <?php foreach ($cities as $c): ?>
                                    <option value="<?= esc($c) ?>"><?= esc($c) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-tk-accent w-100 py-2 text-nowrap">
                                Cari <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Editorial Monospace Ticker Stats -->
                <div class="d-flex flex-wrap gap-4 mt-4 pt-2 font-mono-tk" style="font-size:0.78rem; color:rgba(248,247,242,0.72);">
                    <div><span class="text-warning fw-bold"><?= (int) $stats['events'] ?>+</span> ACARA AKTIF</div>
                    <div><span class="text-warning fw-bold"><?= (int) $stats['categories'] ?></span> KATEGORI TIKET</div>
                    <div><span class="text-warning fw-bold"><?= number_format((int) $stats['tickets'], 0, ',', '.') ?>+</span> TIKET TERJUAL</div>
                    <div><i class="bi bi-qr-code-scan text-warning me-1"></i>CHECK-IN ANTI-DUPLIKASI</div>
                </div>
            </div>

            <?php if ($spotlight): ?>
                <?php $spTs = strtotime($spotlight['event_date']); ?>
                <div class="col-lg-5">
                    <div class="tk-hero-pass">
                        <div class="position-relative" style="aspect-ratio: 16/9; background:#0C1E38;">
                            <img src="<?= esc(poster_url($spotlight['poster'])) ?>" alt="<?= esc($spotlight['event_name']) ?>" class="w-100 h-100 object-fit-cover d-block">
                            <span class="tk-featured-ribbon"><i class="bi bi-star-fill me-1"></i>PILIHAN EDITOR</span>
                            <div class="tk-date-chip">
                                <span class="day"><?= date('d', $spTs) ?></span>
                                <span class="month"><?= date('M', $spTs) ?></span>
                            </div>
                        </div>
                        <div class="p-3 px-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="font-mono-tk text-uppercase fw-bold" style="font-size:0.68rem; color:var(--tk-secondary);"><?= esc($spotlight['category_name']) ?></span>
                                <span class="font-mono-tk text-muted" style="font-size:0.72rem;"><?= esc($spotlight['city']) ?></span>
                            </div>
                            <h5 class="fw-bold mb-1">
                                <a href="<?= site_url('events/' . $spotlight['slug']) ?>" class="text-dark text-decoration-none stretched-link">
                                    <?= esc($spotlight['event_name']) ?>
                                </a>
                            </h5>
                            <div class="small text-muted">
                                <i class="bi bi-geo-alt me-1"></i><?= esc($spotlight['venue']) ?> &bull; <?= format_time_wib($spotlight['start_time']) ?>
                            </div>
                        </div>
                        <div class="tk-hero-pass-tear px-4 py-3 bg-light d-flex justify-content-between align-items-center">
                            <div>
                                <div class="font-mono-tk text-muted" style="font-size:0.66rem; letter-spacing:0.08em;">MULAI DARI</div>
                                <div class="font-mono-tk fw-bold fs-5" style="color:var(--tk-ink);">
                                    <?= $spotlight['min_price'] !== null ? format_rupiah($spotlight['min_price']) : 'Segera Hadir' ?>
                                </div>
                            </div>
                            <span class="btn btn-tk-primary btn-sm px-3">Pesan Tiket <i class="bi bi-arrow-up-right ms-1"></i></span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Indexed 5-Category Directory -->
<section class="py-5 border-bottom" style="border-color: var(--tk-border) !important;">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <div class="tk-kicker-dark mb-1">DIREKTORI KATEGORI</div>
                <h3 class="fw-bold mb-0">5 Jenis Tiket Utama</h3>
            </div>
            <a href="<?= site_url('events') ?>" class="btn btn-tk-outline btn-sm px-3">
                Semua Katalog <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-5">
            <?php foreach ($categories as $idx => $cat): ?>
                <div class="col">
                    <a href="<?= site_url('events?category=' . urlencode($cat['slug'])) ?>" class="tk-cat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="tk-cat-num"><?= sprintf('%02d', $idx + 1) ?></span>
                            <span class="tk-cat-icon"><i class="bi <?= esc($cat['icon'] ?: 'bi-calendar-event') ?>"></i></span>
                        </div>
                        <div>
                            <div class="fw-bold mb-1" style="font-size:0.95rem; line-height:1.25;"><?= esc($cat['category_name']) ?></div>
                            <div class="font-mono-tk tk-cat-count text-muted" style="font-size:0.72rem;">
                                <?= (int) $cat['event_count'] ?> acara aktif &rarr;
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Curated Popular Events Grid -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <div class="tk-kicker-dark mb-1">KURASI BOX OFFICE</div>
                <h3 class="fw-bold mb-0">Acara Paling Diminati</h3>
            </div>
            <a href="<?= site_url('events?sort=popular') ?>" class="text-decoration-none fw-bold small" style="color:var(--tk-ink);">
                Lihat Semua Populer <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($popularEvents as $ev): ?>
                <?php
                $ts    = strtotime($ev['event_date']);
                $avail = (int) ($ev['total_available'] ?? 0);
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="tk-event-card">
                        <div class="tk-event-poster">
                            <img src="<?= esc(poster_url($ev['poster'])) ?>" alt="<?= esc($ev['event_name']) ?>">
                            <?php if (! empty($ev['is_featured'])): ?>
                                <span class="tk-featured-ribbon"><i class="bi bi-star-fill me-1"></i>UNGGULAN</span>
                            <?php endif; ?>
                            <div class="tk-date-chip">
                                <span class="day"><?= date('d', $ts) ?></span>
                                <span class="month"><?= date('M', $ts) ?></span>
                            </div>
                        </div>
                        <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge-soft badge-soft-primary"><?= esc($ev['category_name']) ?></span>
                                <span class="font-mono-tk text-muted" style="font-size:0.74rem;"><i class="bi bi-geo-alt me-1"></i><?= esc($ev['city']) ?></span>
                            </div>
                            <h5 class="fw-bold mb-2" style="font-size:1.05rem; line-height:1.3;">
                                <a href="<?= site_url('events/' . $ev['slug']) ?>" class="text-dark text-decoration-none stretched-link">
                                    <?= esc($ev['event_name']) ?>
                                </a>
                            </h5>
                            <div class="small text-muted mb-3">
                                <div class="text-truncate"><i class="bi bi-building me-1"></i><?= esc($ev['venue']) ?></div>
                                <div><i class="bi bi-clock me-1"></i><?= format_time_wib($ev['start_time']) ?> – <?= format_time_wib($ev['end_time']) ?></div>
                            </div>

                            <div class="tk-stub-footer d-flex justify-content-between align-items-end">
                                <div>
                                    <div class="font-mono-tk text-muted" style="font-size:0.66rem; letter-spacing:0.06em;">MULAI DARI</div>
                                    <div class="font-mono-tk fw-bold fs-6" style="color:var(--tk-ink);">
                                        <?= $ev['min_price'] !== null ? format_rupiah($ev['min_price']) : 'Segera Hadir' ?>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="badge-soft <?= $avail > 0 ? 'badge-soft-success' : 'badge-soft-danger' ?>">
                                        <?= $avail > 0 ? $avail . ' kursi' : 'Habis' ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Editorial Chronological Schedule (Agenda Mendatang) -->
<section class="py-5 border-top" style="border-color: var(--tk-border) !important; background: var(--tk-paper-alt);">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <div class="tk-kicker-dark mb-1">JADWAL TERDEKAT</div>
                <h3 class="fw-bold mb-3">Agenda Mendatang</h3>
                <p class="small text-muted mb-4" style="line-height: 1.7;">
                    Setiap pemesanan mengunci kuota secara atomik selama 15 menit. Setelah pembayaran terverifikasi, E-Ticket ber-QR Code langsung tersedia untuk check-in cepat di lokasi.
                </p>
                <div class="p-3 rounded-3 bg-white border mb-3">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="font-mono-tk fw-bold text-primary">01</span>
                        <span class="small fw-semibold">Stok real-time bebas overselling</span>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="font-mono-tk fw-bold text-primary">02</span>
                        <span class="small fw-semibold">QRIS, Virtual Account, E-Wallet, &amp; Manual</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="font-mono-tk fw-bold text-primary">03</span>
                        <span class="small fw-semibold">E-Ticket PDF &amp; validasi QR &lt; 3 detik</span>
                    </div>
                </div>
                <a href="<?= site_url('events?sort=date_asc') ?>" class="btn btn-tk-primary btn-sm px-4">
                    Buka Kalender Lengkap <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="col-lg-8">
                <div class="d-grid gap-3">
                    <?php foreach (array_slice($latestEvents, 0, 5) as $ev): ?>
                        <?php $ts = strtotime($ev['event_date']); ?>
                        <div class="tk-agenda-row">
                            <div class="row align-items-center gy-2">
                                <div class="col-auto">
                                    <div class="text-center px-3 py-2 rounded-2" style="background:var(--tk-ink); color:#fff; min-width:68px;">
                                        <div class="font-mono-tk fw-bold fs-5 lh-1"><?= date('d', $ts) ?></div>
                                        <div class="font-mono-tk text-warning text-uppercase mt-1" style="font-size:0.64rem;"><?= date('M Y', $ts) ?></div>
                                    </div>
                                </div>
                                <div class="col min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="badge-soft badge-soft-info"><?= esc($ev['category_name']) ?></span>
                                        <span class="font-mono-tk text-muted" style="font-size:0.72rem;"><?= esc($ev['city']) ?></span>
                                    </div>
                                    <h6 class="fw-bold mb-0 text-truncate">
                                        <a href="<?= site_url('events/' . $ev['slug']) ?>" class="text-dark text-decoration-none stretched-link">
                                            <?= esc($ev['event_name']) ?>
                                        </a>
                                    </h6>
                                    <div class="small text-muted text-truncate"><?= esc($ev['venue']) ?> &bull; <?= format_time_wib($ev['start_time']) ?></div>
                                </div>
                                <div class="col-sm-auto text-sm-end">
                                    <div class="font-mono-tk fw-bold" style="color:var(--tk-ink);">
                                        <?= $ev['min_price'] !== null ? format_rupiah($ev['min_price']) : 'Segera' ?>
                                    </div>
                                    <div class="font-mono-tk text-primary" style="font-size:0.72rem;">Pesan &rarr;</div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

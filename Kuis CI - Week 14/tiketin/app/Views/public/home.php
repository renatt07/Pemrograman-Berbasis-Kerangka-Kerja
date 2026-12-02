<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- Atmospheric Hero Section -->
<section class="tk-hero py-5">
    <div class="container position-relative py-lg-4">
        <div class="row align-items-center gy-4">
            <div class="col-lg-8 mx-auto text-center">
                <span class="tk-hero-pill mb-3">
                    <i class="bi bi-sparkles"></i> Platform E-Ticketing Modern &bull; QR Code Anti-Duplikasi
                </span>
                <h1 class="display-5 fw-bold mb-3" style="line-height: 1.18;">
                    Temukan Acara Terbaik, Pesan Tiket <span style="color:#F59E0B;">Sekejap</span>
                </h1>
                <p class="lead text-white-50 mb-4 mx-auto" style="max-width: 660px; font-size: 1.05rem;">
                    Jelajahi seminar, konser, kegiatan pendidikan, festival, hingga meetup komunitas di seluruh Indonesia. Pembayaran aman, stok akurat 100%, E-Ticket PDF instan.
                </p>

                <!-- Floating Search Pill -->
                <form action="<?= site_url('events') ?>" method="GET" class="tk-search-bar mt-4 text-start">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center px-2">
                                <i class="bi bi-search text-primary me-2"></i>
                                <input type="text" name="q" class="form-control" placeholder="Cari seminar, konser, atau venue...">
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
                        <div class="col-md-3 border-start-md">
                            <select name="city" class="form-select">
                                <option value="">Semua Kota</option>
                                <?php foreach ($cities as $c): ?>
                                    <option value="<?= esc($c) ?>"><?= esc($c) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-tk-primary w-100 py-2 text-nowrap">
                                Cari Acara
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Quick Trust Metrics -->
                <div class="d-flex flex-wrap justify-content-center gap-4 mt-4 pt-2 small text-white-50">
                    <div><strong class="text-white fs-6"><?= (int) $stats['events'] ?>+</strong> Acara Aktif</div>
                    <div><strong class="text-white fs-6"><?= (int) $stats['categories'] ?></strong> Jenis Tiket Utama</div>
                    <div><strong class="text-white fs-6"><?= number_format((int) $stats['tickets'], 0, ',', '.') ?>+</strong> Tiket Terjual</div>
                    <div><i class="bi bi-patch-check-fill text-warning me-1"></i>Validasi QR &lt; 3 Detik</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5 Event Categories -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <span class="text-uppercase fw-bold small text-primary" style="letter-spacing: 0.08em;">Kategori Pilihan</span>
                <h3 class="fw-bold mb-0 mt-1">Jelajahi Berdasarkan Jenis Tiket</h3>
            </div>
            <a href="<?= site_url('events') ?>" class="btn btn-tk-outline btn-sm px-3">
                Lihat Semua Acara <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-5">
            <?php foreach ($categories as $cat): ?>
                <div class="col">
                    <a href="<?= site_url('events?category=' . urlencode($cat['slug'])) ?>" class="tk-cat-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="tk-cat-icon"><i class="bi <?= esc($cat['icon'] ?: 'bi-calendar-event') ?>"></i></span>
                            <span class="badge-soft badge-soft-primary"><?= (int) $cat['event_count'] ?> acara</span>
                        </div>
                        <div>
                            <div class="fw-bold small mb-1"><?= esc($cat['category_name']) ?></div>
                            <div class="text-muted" style="font-size:0.76rem; line-height:1.45;">
                                <?= esc(mb_strimwidth((string) $cat['description'], 0, 62, '...')) ?>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Popular / Featured Events -->
<section class="py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <span class="text-uppercase fw-bold small text-warning" style="letter-spacing: 0.08em;"><i class="bi bi-fire me-1"></i>Trending Sekarang</span>
                <h3 class="fw-bold mb-0 mt-1">Event Populer Pilihan</h3>
            </div>
            <a href="<?= site_url('events?sort=popular') ?>" class="text-decoration-none fw-semibold small">
                Semua Event Populer <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($popularEvents as $ev): ?>
                <?php
                $ts      = strtotime($ev['event_date']);
                $avail   = (int) ($ev['total_available'] ?? 0);
                $quota   = max(1, (int) ($ev['total_quota'] ?? 1));
                $soldPct = min(100, (int) round(((int) ($ev['total_sold'] ?? 0) / $quota) * 100));
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="tk-event-card">
                        <div class="tk-event-poster">
                            <img src="<?= esc(poster_url($ev['poster'])) ?>" alt="<?= esc($ev['event_name']) ?>">
                            <?php if (! empty($ev['is_featured'])): ?>
                                <span class="tk-featured-ribbon"><i class="bi bi-star-fill me-1"></i>Unggulan</span>
                            <?php endif; ?>
                            <div class="tk-date-chip">
                                <span class="day"><?= date('d', $ts) ?></span>
                                <span class="month"><?= date('M', $ts) ?></span>
                            </div>
                        </div>
                        <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge-soft badge-soft-info"><?= esc($ev['category_name']) ?></span>
                                <span class="small text-muted"><i class="bi bi-geo-alt me-1 text-primary"></i><?= esc($ev['city']) ?></span>
                            </div>
                            <h6 class="fw-bold mb-2">
                                <a href="<?= site_url('events/' . $ev['slug']) ?>" class="text-dark text-decoration-none stretched-link">
                                    <?= esc($ev['event_name']) ?>
                                </a>
                            </h6>
                            <div class="small text-muted mb-3">
                                <div class="mb-1"><i class="bi bi-clock me-1"></i><?= format_time_wib($ev['start_time']) ?> – <?= format_time_wib($ev['end_time']) ?></div>
                                <div class="text-truncate"><i class="bi bi-building me-1"></i><?= esc($ev['venue']) ?></div>
                            </div>

                            <div class="mt-auto pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:0.75rem;">
                                    <span class="text-muted">Ketersediaan Kuota</span>
                                    <span class="fw-semibold <?= $avail > 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $avail > 0 ? $avail . ' tersisa' : 'Habis' ?>
                                    </span>
                                </div>
                                <div class="progress mb-3" style="height:5px;">
                                    <div class="progress-bar bg-primary" style="width: <?= $soldPct ?>%"></div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted" style="font-size:0.72rem;">Mulai dari</div>
                                        <div class="fw-bold text-primary fs-6"><?= $ev['min_price'] !== null ? format_rupiah($ev['min_price']) : 'Segera Hadir' ?></div>
                                    </div>
                                    <span class="btn btn-tk-primary btn-sm px-3">Pesan Tiket</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How It Works / Value Banner -->
<section class="py-5 mt-3">
    <div class="container">
        <div class="tk-card p-4 p-lg-5" style="background: linear-gradient(135deg, #FFFFFF 0%, #EFF6FF 100%);">
            <div class="row align-items-center gy-4">
                <div class="col-lg-4">
                    <span class="badge-soft badge-soft-warning mb-2">Alur Cepat & Transparan</span>
                    <h3 class="fw-bold mb-2">4 Langkah Mudah Hadir di Acara Favorit</h3>
                    <p class="small text-muted mb-0">Sistem reservasi stok atomik menjamin tiket Anda aman selama proses pembayaran berlangsung.</p>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-sm-6 col-md-3">
                            <div class="bg-white rounded-4 p-3 border h-100">
                                <div class="fw-bold text-primary fs-4 mb-1">01</div>
                                <div class="fw-semibold small mb-1">Pilih Acara</div>
                                <div class="text-muted" style="font-size:0.78rem;">Filter berdasarkan kategori, kota, atau harga tiket.</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="bg-white rounded-4 p-3 border h-100">
                                <div class="fw-bold text-primary fs-4 mb-1">02</div>
                                <div class="fw-semibold small mb-1">Reservasi Kuota</div>
                                <div class="text-muted" style="font-size:0.78rem;">Stok otomatis dikunci 15 menit saat checkout.</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="bg-white rounded-4 p-3 border h-100">
                                <div class="fw-bold text-primary fs-4 mb-1">03</div>
                                <div class="fw-semibold small mb-1">Bayar Instan</div>
                                <div class="text-muted" style="font-size:0.78rem;">QRIS, Virtual Account, E-Wallet, atau konfirmasi manual.</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="bg-white rounded-4 p-3 border h-100">
                                <div class="fw-bold text-warning fs-4 mb-1">04</div>
                                <div class="fw-semibold small mb-1">Scan & Check-in</div>
                                <div class="text-muted" style="font-size:0.78rem;">Unduh E-Ticket PDF dan pindai QR di pintu masuk.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Events -->
<section class="py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <span class="text-uppercase fw-bold small text-primary" style="letter-spacing: 0.08em;">Baru Rilis</span>
                <h3 class="fw-bold mb-0 mt-1">Acara Terbaru</h3>
            </div>
            <a href="<?= site_url('events?sort=newest') ?>" class="text-decoration-none fw-semibold small">
                Lihat Semua <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        <div class="row g-3">
            <?php foreach (array_slice($latestEvents, 0, 4) as $ev): ?>
                <div class="col-md-6">
                    <div class="tk-card p-3 d-flex gap-3 align-items-center position-relative h-100">
                        <img src="<?= esc(poster_url($ev['poster'])) ?>" alt="<?= esc($ev['event_name']) ?>" class="rounded-3 object-fit-cover flex-shrink-0" style="width:124px;height:86px;">
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge-soft badge-soft-primary" style="font-size:0.68rem;"><?= esc($ev['category_name']) ?></span>
                                <span class="text-muted" style="font-size:0.74rem;"><?= format_date_id($ev['event_date']) ?></span>
                            </div>
                            <h6 class="fw-bold text-truncate mb-1">
                                <a href="<?= site_url('events/' . $ev['slug']) ?>" class="text-dark text-decoration-none stretched-link"><?= esc($ev['event_name']) ?></a>
                            </h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted text-truncate"><i class="bi bi-geo-alt me-1"></i><?= esc($ev['venue']) ?>, <?= esc($ev['city']) ?></span>
                                <span class="fw-bold text-primary small flex-shrink-0 ms-2"><?= $ev['min_price'] !== null ? format_rupiah($ev['min_price']) : 'Segera Hadir' ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

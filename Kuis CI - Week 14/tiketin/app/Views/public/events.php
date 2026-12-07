<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="tk-hero-editorial py-4">
    <div class="container position-relative py-2">
        <div class="tk-kicker mb-1">// KATALOG BOX OFFICE</div>
        <h2 class="fw-bold mb-1">Jelajahi Semua Acara</h2>
        <p class="small mb-3" style="color:rgba(248,247,242,0.72);">Temukan seminar, konser, kegiatan pendidikan, festival, dan event komunitas sesuai minat Anda.</p>

        <form action="<?= site_url('events') ?>" method="GET" class="tk-search-bar">
            <div class="row g-2 align-items-center">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center px-2">
                        <i class="bi bi-search text-muted me-2"></i>
                        <input type="text" name="q" class="form-control" placeholder="Cari judul acara, lokasi..." value="<?= esc($filters['q']) ?>">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 border-start-md">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= esc($cat['slug']) ?>" <?= $filters['category'] === $cat['slug'] ? 'selected' : '' ?>>
                                <?= esc($cat['category_name']) ?> (<?= (int) $cat['event_count'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-2 col-md-5 border-start-md">
                    <select name="city" class="form-select">
                        <option value="">Semua Kota</option>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?= esc($c) ?>" <?= $filters['city'] === $c ? 'selected' : '' ?>><?= esc($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-2 col-md-5 border-start-md">
                    <select name="sort" class="form-select">
                        <option value="date_asc" <?= $filters['sort'] === 'date_asc' ? 'selected' : '' ?>>Tanggal Terdekat</option>
                        <option value="popular" <?= $filters['sort'] === 'popular' ? 'selected' : '' ?>>Paling Populer</option>
                        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                        <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                    </select>
                </div>
                <div class="col-lg-1 col-md-2">
                    <button type="submit" class="btn btn-tk-accent w-100" title="Terapkan Filter"><i class="bi bi-funnel-fill"></i></button>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div class="font-mono-tk small text-muted">
                MENAMPILKAN <strong class="text-dark"><?= count($events) ?></strong> ACARA
                <?php if ($filters['q'] !== '' || $filters['category'] !== '' || $filters['city'] !== ''): ?>
                    &bull; <a href="<?= site_url('events') ?>" class="text-decoration-none fw-bold">Reset Filter</a>
                <?php endif; ?>
            </div>
            <div class="d-flex flex-wrap gap-1">
                <?php
                $basePillParams = array_filter([
                    'q'    => $filters['q'] !== '' ? $filters['q'] : null,
                    'city' => $filters['city'] !== '' ? $filters['city'] : null,
                    'sort' => ($filters['sort'] !== '' && $filters['sort'] !== 'date_asc') ? $filters['sort'] : null,
                ]);
                $allUrl = site_url('events' . (! empty($basePillParams) ? '?' . http_build_query($basePillParams) : ''));
                ?>
                <a href="<?= $allUrl ?>" class="btn btn-sm <?= $filters['category'] === '' ? 'btn-tk-primary' : 'btn-tk-outline' ?>">Semua</a>
                <?php foreach ($categories as $cat): ?>
                    <?php $catUrl = site_url('events?' . http_build_query(array_merge($basePillParams, ['category' => $cat['slug']]))); ?>
                    <a href="<?= $catUrl ?>" class="btn btn-sm <?= $filters['category'] === $cat['slug'] ? 'btn-tk-primary' : 'btn-tk-outline' ?>">
                        <?= esc($cat['category_name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (empty($events)): ?>
            <div class="tk-card p-5 text-center">
                <i class="bi bi-calendar-x display-4 text-muted mb-3 d-block"></i>
                <h5 class="fw-bold">Acara Tidak Ditemukan</h5>
                <p class="small text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="<?= site_url('events') ?>" class="btn btn-tk-primary btn-sm px-4">Tampilkan Semua Acara</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($events as $ev): ?>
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
                                    <div class="mb-1"><i class="bi bi-calendar3 me-1"></i><?= format_date_id($ev['event_date'], true) ?></div>
                                    <div class="text-truncate"><i class="bi bi-building me-1"></i><?= esc($ev['venue']) ?></div>
                                </div>
                                <div class="tk-stub-footer d-flex justify-content-between align-items-end">
                                    <div>
                                        <div class="font-mono-tk text-muted" style="font-size:0.66rem; letter-spacing:0.06em;">MULAI DARI</div>
                                        <div class="font-mono-tk fw-bold fs-6" style="color:var(--tk-ink);">
                                            <?= $ev['min_price'] !== null ? format_rupiah($ev['min_price']) : 'Segera Hadir' ?>
                                        </div>
                                    </div>
                                    <?php if ($avail > 0): ?>
                                        <span class="badge-soft badge-soft-success"><?= $avail ?> kursi</span>
                                    <?php else: ?>
                                        <span class="badge-soft badge-soft-danger">Sold Out</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>

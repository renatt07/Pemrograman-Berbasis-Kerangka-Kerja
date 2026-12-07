<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- KPI Summary Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="tk-stat-card">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div class="min-w-0">
                    <div class="font-mono-tk text-muted" style="font-size:0.68rem;">TOTAL PENDAPATAN</div>
                    <div class="fs-5 fw-bold font-mono-tk text-dark mt-1 text-nowrap"><?= format_rupiah($stats['total_revenue']) ?></div>
                </div>
                <span class="tk-stat-icon bg-primary bg-opacity-10 text-primary flex-shrink-0"><i class="bi bi-cash-coin"></i></span>
            </div>
            <div class="small text-muted"><span class="text-success fw-semibold"><?= (int) $stats['paid_bookings'] ?></span> lunas &bull; <?= (int) $stats['pending_bookings'] ?> pending</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="tk-stat-card" style="border-top-color: var(--tk-secondary);">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="font-mono-tk text-muted" style="font-size:0.68rem;">TIKET TERJUAL</div>
                    <div class="fs-4 fw-bold font-mono-tk text-dark mt-1"><?= number_format((int) $stats['total_sold'], 0, ',', '.') ?></div>
                </div>
                <span class="tk-stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-ticket-perforated-fill"></i></span>
            </div>
            <div class="small text-muted">Sisa <strong><?= number_format((int) $stats['total_available'], 0, ',', '.') ?></strong> / <?= number_format((int) $stats['total_quota'], 0, ',', '.') ?></div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="tk-stat-card" style="border-top-color: var(--tk-accent);">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="font-mono-tk text-muted" style="font-size:0.68rem;"><?= $isOrganizer ? 'ACARA DIKELOLA' : 'TOTAL ACARA' ?></div>
                    <div class="fs-4 fw-bold font-mono-tk text-dark mt-1"><?= (int) $stats['total_events'] ?></div>
                </div>
                <span class="tk-stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-calendar2-event-fill"></i></span>
            </div>
            <div class="small text-muted"><?= (int) $stats['published_events'] ?> publik<?= ! $isOrganizer ? ' &bull; ' . (int) $stats['total_users'] . ' user' : '' ?></div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="tk-stat-card" style="border-top-color: var(--tk-success);">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="font-mono-tk text-muted" style="font-size:0.68rem;">TINGKAT KEHADIRAN</div>
                    <div class="fs-4 fw-bold font-mono-tk text-dark mt-1"><?= number_format((float) $stats['attendance_rate'], 1) ?>%</div>
                </div>
                <span class="tk-stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-qr-code-scan"></i></span>
            </div>
            <div class="small text-muted"><?= (int) $stats['checked_in_count'] ?> / <?= (int) $stats['issued_tickets'] ?> E-Ticket hadir</div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="tk-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0">Grafik Pendapatan Harian (7 Hari Terakhir)</h6>
                    <div class="font-mono-tk text-muted" style="font-size:0.7rem;">TRANSAKSI LUNAS (IDR)</div>
                </div>
                <a href="<?= site_url($portalPrefix . '/reports') ?>" class="btn btn-tk-outline btn-sm">
                    <i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan
                </a>
            </div>
            <div style="height: 270px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="tk-card p-4 h-100">
            <h6 class="fw-bold mb-1">Distribusi per Jenis Tiket</h6>
            <div class="font-mono-tk text-muted mb-3" style="font-size:0.7rem;">5 KATEGORI UTAMA</div>
            <div style="height: 230px;" class="d-flex align-items-center justify-content-center">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tables Row -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="tk-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Transaksi Pemesanan Terbaru</h6>
                <a href="<?= site_url($portalPrefix . '/bookings') ?>" class="small text-decoration-none fw-semibold">Semua Booking &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table tk-table mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pemesan &amp; Acara</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stats['recent_bookings'])): ?>
                            <tr><td colspan="4" class="text-center text-muted small py-3">Belum ada transaksi.</td></tr>
                        <?php else: ?>
                            <?php foreach ($stats['recent_bookings'] as $b): ?>
                                <tr>
                                    <td>
                                        <a href="<?= site_url($portalPrefix . '/bookings/' . $b['booking_code']) ?>" class="fw-semibold text-decoration-none font-mono-tk small">
                                            <?= esc($b['booking_code']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold small"><?= esc($b['customer_name']) ?></div>
                                        <div class="text-muted text-truncate" style="font-size:0.74rem;max-width:210px;"><?= esc($b['event_name']) ?></div>
                                    </td>
                                    <td class="font-mono-tk fw-semibold small text-nowrap"><?= format_rupiah($b['total_amount']) ?></td>
                                    <td><span class="badge-soft <?= status_badge_class($b['status']) ?>"><?= status_label_id($b['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="tk-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Acara Terpopuler</h6>
                <a href="<?= site_url($portalPrefix . '/events') ?>" class="small text-decoration-none fw-semibold">Kelola &rarr;</a>
            </div>
            <div class="d-grid gap-3">
                <?php foreach ($stats['popular_events'] as $pe): ?>
                    <?php
                    $q   = max(1, (int) $pe['total_quota']);
                    $pct = min(100, (int) round(((int) $pe['total_sold'] / $q) * 100));
                    ?>
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold text-truncate pe-2"><?= esc($pe['event_name']) ?></span>
                            <span class="font-mono-tk fw-bold text-nowrap" style="color:var(--tk-ink);"><?= (int) $pe['total_sold'] ?>/<?= (int) $pe['total_quota'] ?></span>
                        </div>
                        <div class="progress rounded-1" style="height:6px; background:var(--tk-paper-alt);">
                            <div class="progress-bar" style="width:<?= $pct ?>%; background:var(--tk-ink);"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="tk-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Rekap Check-in Terbaru</h6>
                <a href="<?= site_url($portalPrefix . '/checkin') ?>" class="small text-decoration-none fw-semibold">Scanner &rarr;</a>
            </div>
            <?php if (empty($recentCheckIns)): ?>
                <div class="text-muted small text-center py-2">Belum ada riwayat check-in.</div>
            <?php else: ?>
                <div class="d-grid gap-2">
                    <?php foreach (array_slice($recentCheckIns, 0, 5) as $ci): ?>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-2 border small" style="background:var(--tk-paper);">
                            <div class="min-w-0">
                                <div class="fw-semibold text-truncate"><?= esc($ci['attendee_name'] ?: ($ci['ticket_code'] ?: 'Tidak dikenal')) ?></div>
                                <div class="text-muted text-truncate" style="font-size:0.72rem;"><?= esc($ci['event_name']) ?> &bull; <?= format_datetime_id($ci['checkin_time']) ?></div>
                            </div>
                            <span class="badge-soft <?= status_badge_class($ci['status']) ?> ms-2"><?= $ci['status'] === 'success' ? 'Valid' : 'Ditolak' ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(() => {
    const revCtx = document.getElementById('revenueChart');
    if (revCtx) {
        new Chart(revCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($stats['chart_labels']) ?>,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: <?= json_encode($stats['chart_revenue']) ?>,
                    backgroundColor: '#0C1E38',
                    hoverBackgroundColor: '#F59E0B',
                    borderRadius: 4,
                    maxBarThickness: 36
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#ECEAE2' },
                        ticks: { callback: v => 'Rp ' + Number(v).toLocaleString('id-ID') }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    const catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($stats['category_sales'], 'category_name')) ?>,
                datasets: [{
                    data: <?= json_encode(array_map('intval', array_column($stats['category_sales'], 'sold_tickets'))) ?>,
                    backgroundColor: ['#0C1E38', '#123B72', '#2563EB', '#F59E0B', '#0F766E'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } }
                }
            }
        });
    }
})();
</script>
<?= $this->endSection() ?>

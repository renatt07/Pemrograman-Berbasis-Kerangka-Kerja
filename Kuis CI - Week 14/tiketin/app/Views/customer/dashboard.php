<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-4">
    <div class="container">
        <div class="tk-auth-hero p-4 p-lg-5 mb-4">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8">
                    <span class="tk-hero-pill mb-2"><i class="bi bi-person-badge"></i>Customer Portal</span>
                    <h3 class="fw-bold mb-1">Halo, <?= esc(session()->get('name')) ?>!</h3>
                    <p class="text-white-50 small mb-0">Kelola pemesanan tiket, pantau status pembayaran, dan akses E-Ticket ber-QR Code Anda dengan cepat.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="<?= site_url('events') ?>" class="btn btn-tk-accent px-4"><i class="bi bi-search me-1"></i>Cari Acara Baru</a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Total Pemesanan</span>
                        <span class="tk-stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-receipt"></i></span>
                    </div>
                    <div class="fs-4 fw-bold"><?= (int) $stats['total_bookings'] ?></div>
                    <div class="small text-muted"><?= (int) $stats['pending_count'] ?> menunggu bayar</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">E-Ticket Aktif</span>
                        <span class="tk-stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-qr-code"></i></span>
                    </div>
                    <div class="fs-4 fw-bold"><?= (int) $stats['active_tickets'] ?></div>
                    <div class="small text-muted">Dari <?= (int) $stats['total_tickets'] ?> total tiket</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Transaksi Lunas</span>
                        <span class="tk-stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-patch-check"></i></span>
                    </div>
                    <div class="fs-4 fw-bold"><?= (int) $stats['paid_bookings'] ?></div>
                    <div class="small text-muted">Siap digunakan check-in</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Total Transaksi</span>
                        <span class="tk-stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-wallet2"></i></span>
                    </div>
                    <div class="fs-5 fw-bold"><?= format_rupiah($stats['total_spent']) ?></div>
                    <div class="small text-muted">Akumulasi pembayaran lunas</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="tk-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Riwayat Pemesanan Terbaru</h6>
                        <a href="<?= site_url('customer/bookings') ?>" class="small text-decoration-none fw-semibold">Lihat Semua</a>
                    </div>
                    <?php if (empty($bookings)): ?>
                        <div class="text-center py-4 text-muted small">Belum ada transaksi pemesanan.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table tk-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Kode Booking</th>
                                        <th>Acara</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($bookings as $b): ?>
                                        <tr>
                                            <td>
                                                <a href="<?= site_url('customer/bookings/' . $b['booking_code']) ?>" class="fw-semibold text-decoration-none">
                                                    <?= esc($b['booking_code']) ?>
                                                </a>
                                                <div class="text-muted" style="font-size:0.74rem;"><?= format_date_id($b['booking_date']) ?></div>
                                            </td>
                                            <td>
                                                <div class="fw-medium text-truncate" style="max-width:210px;"><?= esc($b['event_name']) ?></div>
                                                <div class="text-muted" style="font-size:0.74rem;"><?= (int) $b['total_tickets'] ?> tiket</div>
                                            </td>
                                            <td class="fw-semibold"><?= format_rupiah($b['total_amount']) ?></td>
                                            <td><span class="badge-soft <?= status_badge_class($b['status']) ?>"><?= status_label_id($b['status']) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="tk-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">E-Ticket Aktif Anda</h6>
                        <a href="<?= site_url('customer/tickets') ?>" class="small text-decoration-none fw-semibold">Semua E-Ticket</a>
                    </div>
                    <?php if (empty($activeTickets)): ?>
                        <div class="text-center py-4 text-muted small">Belum ada E-Ticket aktif.</div>
                    <?php else: ?>
                        <div class="d-grid gap-3">
                            <?php foreach ($activeTickets as $t): ?>
                                <div class="p-3 rounded-3 border bg-light d-flex justify-content-between align-items-center gap-2">
                                    <div class="min-w-0">
                                        <span class="badge-soft badge-soft-success mb-1" style="font-size:0.68rem;"><?= esc($t['ticket_name_snapshot']) ?></span>
                                        <div class="fw-bold small text-truncate"><?= esc($t['event_name']) ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;"><?= format_date_id($t['event_date']) ?> &bull; <?= esc($t['ticket_code']) ?></div>
                                    </div>
                                    <div class="d-flex gap-1 flex-shrink-0">
                                        <a href="<?= site_url('customer/tickets/' . $t['ticket_code']) ?>" class="btn btn-sm btn-tk-primary" title="Lihat QR"><i class="bi bi-qr-code"></i></a>
                                        <a href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-sm btn-tk-outline" title="Unduh PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

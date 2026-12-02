<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h3 class="fw-bold mb-1">E-Ticket Saya</h3>
                <p class="small text-muted mb-0">Tunjukkan QR Code atau unduh format PDF untuk validasi check-in di lokasi acara.</p>
            </div>
            <a href="<?= site_url('events') ?>" class="btn btn-tk-primary btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Pesan Acara Lain</a>
        </div>

        <?php if (empty($tickets)): ?>
            <div class="tk-card p-5 text-center">
                <i class="bi bi-ticket-perforated display-4 text-muted mb-3 d-block"></i>
                <h5 class="fw-bold">Belum Ada E-Ticket</h5>
                <p class="small text-muted mb-3">E-Ticket akan otomatis diterbitkan segera setelah pembayaran Anda terverifikasi.</p>
                <a href="<?= site_url('events') ?>" class="btn btn-tk-primary btn-sm px-4">Jelajahi Acara</a>
            </div>
        <?php else: ?>
            <div class="d-grid gap-4">
                <?php foreach ($tickets as $t): ?>
                    <div class="tk-ticket-stub">
                        <div class="ticket-accent-bar"></div>
                        <div class="row g-0">
                            <div class="col-md-8 p-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <div class="d-flex gap-2 align-items-center">
                                        <span class="badge-soft badge-soft-primary"><?= esc($t['category_name']) ?></span>
                                        <span class="badge-soft badge-soft-warning"><?= esc($t['ticket_name_snapshot']) ?></span>
                                    </div>
                                    <span class="badge-soft <?= status_badge_class($t['status']) ?>">
                                        <i class="bi <?= $t['status'] === 'valid' ? 'bi-patch-check-fill' : ($t['status'] === 'used' ? 'bi-check2-all' : 'bi-x-circle') ?>"></i>
                                        <?= status_label_id($t['status']) ?>
                                    </span>
                                </div>

                                <h4 class="fw-bold text-dark mb-3"><?= esc($t['event_name']) ?></h4>

                                <div class="row g-3 small mb-3">
                                    <div class="col-sm-6">
                                        <div class="text-muted">Peserta</div>
                                        <div class="fw-bold text-dark"><?= esc($t['attendee_name']) ?></div>
                                        <div class="text-muted" style="font-size:0.76rem;"><?= esc($t['attendee_email']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Jadwal Acara</div>
                                        <div class="fw-semibold text-dark"><?= format_date_id($t['event_date'], true) ?></div>
                                        <div class="text-muted" style="font-size:0.76rem;"><?= format_time_wib($t['start_time']) ?> – <?= format_time_wib($t['end_time']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Lokasi Venue</div>
                                        <div class="fw-semibold text-dark"><?= esc($t['venue']) ?></div>
                                        <div class="text-muted" style="font-size:0.76rem;"><?= esc($t['city']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Nomor Tiket & Booking</div>
                                        <div class="fw-bold font-monospace text-primary"><?= esc($t['ticket_code']) ?></div>
                                        <div class="text-muted font-monospace" style="font-size:0.75rem;">Ref: <?= esc($t['booking_code']) ?></div>
                                    </div>
                                </div>

                                <?php if (! empty($t['checked_in_at'])): ?>
                                    <div class="alert alert-info py-2 px-3 border-0 small mb-3">
                                        <i class="bi bi-check2-circle me-1"></i>Sudah check-in pada <strong><?= format_datetime_id($t['checked_in_at']) ?></strong>
                                    </div>
                                <?php endif; ?>

                                <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                                    <a href="<?= site_url('customer/tickets/' . $t['ticket_code']) ?>" class="btn btn-tk-primary btn-sm px-3">
                                        <i class="bi bi-arrows-fullscreen me-1"></i>Buka Pass Lengkap
                                    </a>
                                    <a href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-tk-outline btn-sm px-3">
                                        <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>Unduh E-Ticket PDF
                                    </a>
                                    <a href="<?= site_url('customer/bookings/' . $t['booking_code']) ?>" class="btn btn-link btn-sm text-decoration-none">
                                        Detail Transaksi
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-4 tk-ticket-qr-pane p-4 d-flex flex-column align-items-center justify-content-center text-center">
                                <div class="small fw-bold text-uppercase text-primary mb-2" style="letter-spacing:0.08em;">Scan saat Check-in</div>
                                <div class="tk-qr-box mb-2">
                                    <img src="<?= $t['qr_data_uri'] ?>" alt="QR <?= esc($t['ticket_code']) ?>">
                                </div>
                                <div class="font-monospace fw-bold small text-dark"><?= esc($t['ticket_code']) ?></div>
                                <div class="text-muted" style="font-size:0.7rem;">Berlaku untuk 1 peserta &bull; 1x check-in</div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>

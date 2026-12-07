<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
            <a href="<?= site_url('customer/tickets') ?>" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar E-Ticket</a>
            <div class="d-flex gap-2">
                <button type="button" onclick="window.print()" class="btn btn-tk-outline btn-sm px-3"><i class="bi bi-printer me-1"></i>Cetak</button>
                <a href="<?= site_url('customer/tickets/' . $ticket['ticket_code'] . '/pdf') ?>" class="btn btn-tk-primary btn-sm px-3">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Unduh PDF
                </a>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="tk-ticket-stub tk-ticket-has-banner">
                    <div class="ticket-accent-bar"></div>
                    <div class="p-4" style="background: var(--tk-ink); color:#FFFFFF;">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <div>
                                <div class="font-mono-tk text-warning fw-bold text-uppercase mb-1" style="font-size:0.72rem; letter-spacing:0.12em;">TIKETIN &bull; OFFICIAL E-TICKET</div>
                                <h3 class="fw-bold text-white mb-1"><?= esc($ticket['event_name']) ?></h3>
                                <div class="small" style="color: rgba(248, 247, 242, 0.8);"><?= esc($ticket['category_name']) ?> &bull; Diselenggarakan oleh <?= esc($ticket['organizer_name']) ?></div>
                            </div>
                            <span class="badge px-3 py-2 rounded-2 font-mono-tk fw-bold" style="background: #F59E0B; color: #0C1E38;">
                                <?= esc($ticket['ticket_name_snapshot']) ?>
                            </span>
                        </div>
                    </div>

                    <div class="row g-0">
                        <div class="col-md-7 p-4">
                            <div class="row g-3 small mb-4">
                                <div class="col-6">
                                    <div class="text-muted">Nama Peserta</div>
                                    <div class="fw-bold text-dark fs-6"><?= esc($ticket['attendee_name']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Status Tiket</div>
                                    <span class="badge-soft <?= status_badge_class($ticket['status']) ?> mt-1"><?= status_label_id($ticket['status']) ?></span>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Tanggal & Waktu</div>
                                    <div class="fw-semibold"><?= format_date_id($ticket['event_date'], true) ?></div>
                                    <div class="text-muted"><?= format_time_wib($ticket['start_time']) ?> – <?= format_time_wib($ticket['end_time']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Lokasi Venue</div>
                                    <div class="fw-semibold"><?= esc($ticket['venue']) ?></div>
                                    <div class="text-muted"><?= esc($ticket['address'] ?: $ticket['city']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Kode Tiket</div>
                                    <div class="fw-bold font-monospace text-primary"><?= esc($ticket['ticket_code']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Kode Booking</div>
                                    <div class="fw-semibold font-monospace"><?= esc($ticket['booking_code']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Harga Tiket</div>
                                    <div class="fw-semibold"><?= format_rupiah($ticket['unit_price']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Diterbitkan Pada</div>
                                    <div class="fw-semibold"><?= format_datetime_id($ticket['issued_at']) ?></div>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 bg-light border small text-muted">
                                <strong class="text-dark d-block mb-1">Ketentuan Check-in:</strong>
                                1. Satu E-Ticket berlaku untuk satu peserta dan satu kali validasi masuk.<br>
                                2. Jangan bagikan QR Code atau kode tiket Anda kepada pihak lain.<br>
                                3. Tunjukkan E-Ticket ini (digital atau cetak PDF) kepada Ticket Officer di pintu masuk.
                            </div>
                        </div>

                        <div class="col-md-5 tk-ticket-qr-pane p-4 d-flex flex-column align-items-center justify-content-center text-center">
                            <div class="fw-bold text-primary small text-uppercase mb-2" style="letter-spacing:0.08em;">Kode Validasi QR</div>
                            <div class="tk-qr-box mb-3">
                                <img src="<?= $qrDataUri ?>" alt="QR Code" style="width:190px;height:190px;">
                            </div>
                            <div class="font-monospace fw-bold text-dark mb-1"><?= esc($ticket['ticket_code']) ?></div>
                            <div class="font-monospace text-muted text-break px-2" style="font-size:0.65rem;"><?= esc($ticket['qr_token']) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="tk-stat-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">Acara Ditugaskan</span>
                <span class="tk-stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-calendar2-check"></i></span>
            </div>
            <div class="fs-3 fw-bold"><?= count($assignedEvents) ?></div>
            <div class="small text-muted">Acara dalam tanggung jawab Anda</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="tk-stat-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">Total E-Ticket Terbit</span>
                <span class="tk-stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-ticket-perforated"></i></span>
            </div>
            <div class="fs-3 fw-bold"><?= (int) $totalTickets ?></div>
            <div class="small text-muted">Siap divalidasi di gerbang acara</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="tk-stat-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">Sudah Check-in</span>
                <span class="tk-stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check2-circle"></i></span>
            </div>
            <div class="fs-3 fw-bold"><?= (int) $checkedInTotal ?></div>
            <div class="small text-muted">
                <?= $totalTickets > 0 ? round(($checkedInTotal / $totalTickets) * 100, 1) : 0 ?>% tingkat kehadiran
            </div>
        </div>
    </div>
</div>

<div class="tk-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Daftar Acara yang Ditugaskan</h6>
        <a href="<?= site_url('officer/checkin') ?>" class="btn btn-tk-primary btn-sm px-3">
            <i class="bi bi-qr-code-scan me-1"></i>Buka Pemindai QR
        </a>
    </div>

    <?php if (empty($assignedEvents)): ?>
        <div class="text-center text-muted small py-4">Belum ada acara yang ditugaskan kepada akun Anda.</div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($assignedEvents as $ev): ?>
                <?php
                $tot = max(1, (int) $ev['total_tickets']);
                $pct = min(100, (int) round(((int) $ev['checked_in_tickets'] / $tot) * 100));
                ?>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border bg-light h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge-soft badge-soft-info"><?= esc($ev['category_name']) ?></span>
                                <span class="small text-muted"><?= format_date_id($ev['event_date']) ?></span>
                            </div>
                            <h6 class="fw-bold mb-1"><?= esc($ev['event_name']) ?></h6>
                            <div class="small text-muted mb-3"><i class="bi bi-geo-alt me-1"></i><?= esc($ev['venue']) ?>, <?= esc($ev['city']) ?></div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Kehadiran</span>
                                <strong><?= (int) $ev['checked_in_tickets'] ?> / <?= (int) $ev['total_tickets'] ?></strong>
                            </div>
                            <div class="progress mb-3" style="height:6px;">
                                <div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div>
                            </div>
                            <a href="<?= site_url('officer/checkin?event_id=' . $ev['id']) ?>" class="btn btn-tk-primary btn-sm w-100">
                                <i class="bi bi-qr-code-scan me-1"></i>Mulai Scan Check-in Acara Ini
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="tk-card p-4">
    <h6 class="fw-bold mb-3">Riwayat Scan Terakhir</h6>
    <div class="table-responsive">
        <table class="table tk-table mb-0">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Kode Tiket</th>
                    <th>Peserta</th>
                    <th>Acara</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentCheckIns)): ?>
                    <tr><td colspan="5" class="text-center text-muted small py-3">Belum ada riwayat validasi.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentCheckIns as $ci): ?>
                        <tr>
                            <td class="small text-nowrap"><?= format_datetime_id($ci['checkin_time']) ?></td>
                            <td class="font-monospace small fw-semibold"><?= esc($ci['ticket_code'] ?: '-') ?></td>
                            <td class="small"><?= esc($ci['attendee_name'] ?: '-') ?></td>
                            <td class="small"><?= esc($ci['event_name']) ?></td>
                            <td><span class="badge-soft <?= status_badge_class($ci['status']) ?>"><?= status_label_id($ci['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

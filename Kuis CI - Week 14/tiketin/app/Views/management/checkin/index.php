<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <!-- Left: Event Selector + Camera Scanner + Manual Input -->
    <div class="col-lg-6">
        <div class="tk-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-qr-code-scan text-primary me-2"></i>Pemindai Validasi QR Check-in</h6>
                <span class="badge-soft badge-soft-info">Atomic Anti-Duplicate</span>
            </div>

            <form method="GET" class="mb-3">
                <label class="form-label small fw-semibold mb-1">Pilih Acara Aktif</label>
                <select name="event_id" class="form-select" onchange="this.form.submit()">
                    <?php if (empty($events)): ?>
                        <option value="0">Belum ada acara yang ditugaskan</option>
                    <?php else: ?>
                        <?php foreach ($events as $ev): ?>
                            <option value="<?= (int) $ev['id'] ?>" <?= (int) $selectedEventId === (int) $ev['id'] ? 'selected' : '' ?>>
                                <?= esc($ev['event_name']) ?> (<?= format_date_id($ev['event_date']) ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </form>

            <!-- Live Attendance Mini Counter -->
            <div class="row g-2 mb-4 text-center">
                <div class="col-4">
                    <div class="p-2 rounded-3 bg-light border">
                        <div class="text-muted" style="font-size:0.72rem;">Total Terbit</div>
                        <div class="fw-bold fs-5 text-dark"><?= (int) $eventStats['total'] ?></div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25">
                        <div class="text-success" style="font-size:0.72rem;">Sudah Hadir</div>
                        <div class="fw-bold fs-5 text-success" id="statUsed"><?= (int) $eventStats['used'] ?></div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 rounded-3 bg-primary bg-opacity-10 border border-primary border-opacity-25">
                        <div class="text-primary" style="font-size:0.72rem;">Belum Hadir</div>
                        <div class="fw-bold fs-5 text-primary" id="statRemaining"><?= (int) $eventStats['remaining'] ?></div>
                    </div>
                </div>
            </div>

            <!-- Camera QR Scanner Controls -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold">Kamera QR Scanner</span>
                    <div class="d-flex gap-2">
                        <button type="button" id="startCamBtn" class="btn btn-sm btn-tk-primary"><i class="bi bi-camera-video me-1"></i>Aktifkan Kamera</button>
                        <button type="button" id="stopCamBtn" class="btn btn-sm btn-outline-secondary d-none"><i class="bi bi-stop-circle me-1"></i>Matikan</button>
                    </div>
                </div>
                <div id="qr-reader" style="width:100%; min-height: 220px; color: rgba(248, 247, 242, 0.85);" class="d-flex align-items-center justify-content-center small p-3">
                    <span><i class="bi bi-camera me-1"></i>Klik "Aktifkan Kamera" untuk memindai QR Code E-Ticket, atau masukkan kode tiket di bawah.</span>
                </div>
            </div>

            <!-- Manual Ticket Code / QR Token Entry -->
            <form id="manualCheckinForm" action="<?= site_url($portalPrefix . '/checkin/verify') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="event_id" id="checkinEventId" value="<?= (int) $selectedEventId ?>">
                <label class="form-label small fw-semibold">Input Manual Nomor Tiket / QR Token</label>
                <div class="input-group">
                    <input type="text" name="qr_code" id="qrCodeInput" class="form-control font-monospace" placeholder="Tempel QR token atau kode ETK-..." required>
                    <button type="submit" class="btn btn-tk-accent px-4 fw-semibold">Validasi</button>
                </div>
            </form>

            <?php if (! empty($sampleTickets)): ?>
                <div class="mt-3 pt-3 border-top">
                    <div class="text-muted mb-2" style="font-size:0.74rem;"><i class="bi bi-lightning-charge text-warning me-1"></i>Quick Test — Klik kode tiket acara ini untuk menguji validasi (valid / duplikat):</div>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($sampleTickets as $st): ?>
                            <button type="button" class="btn btn-sm <?= $st['status'] === 'valid' ? 'btn-outline-success' : 'btn-outline-secondary' ?> font-monospace py-0 px-2" style="font-size:0.74rem;"
                                    onclick="document.getElementById('qrCodeInput').value='<?= esc($st['ticket_code']) ?>'">
                                <?= esc($st['ticket_code']) ?> (<?= esc($st['status']) ?>)
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right: Instant Validation Result + Check-in Log -->
    <div class="col-lg-6">
        <div id="scanResultBox" class="tk-card p-4 mb-4 d-none"></div>

        <?php if (session()->getFlashdata('last_scan')): ?>
            <?php $ls = session()->getFlashdata('last_scan'); ?>
            <div class="tk-card p-4 mb-4 border-2 <?= ! empty($ls['success']) ? 'border-success bg-success bg-opacity-10' : 'border-danger bg-danger bg-opacity-10' ?>">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi <?= ! empty($ls['success']) ? 'bi-check-circle-fill text-success' : 'bi-x-octagon-fill text-danger' ?> display-5"></i>
                    <div>
                        <h6 class="fw-bold mb-1 <?= ! empty($ls['success']) ? 'text-success' : 'text-danger' ?>">
                            <?= ! empty($ls['success']) ? 'VALID — CHECK-IN BERHASIL' : 'VALIDASI DITOLAK' ?>
                        </h6>
                        <div class="small text-dark mb-1"><?= esc($ls['message']) ?></div>
                        <?php if (! empty($ls['ticket'])): ?>
                            <div class="small text-muted">
                                Peserta: <strong><?= esc($ls['ticket']['attendee_name']) ?></strong> &bull;
                                Tiket: <span class="font-monospace"><?= esc($ls['ticket']['ticket_code']) ?></span> (<?= esc($ls['ticket']['ticket_name_snapshot']) ?>)
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="tk-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Check-in Acara</h6>
            <div class="table-responsive">
                <table class="table tk-table mb-0" id="checkinHistoryTable">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Peserta / Tiket</th>
                            <th>Petugas</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentCheckIns)): ?>
                            <tr><td colspan="4" class="text-center text-muted small py-3">Belum ada aktivitas scan pada acara ini.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentCheckIns as $ci): ?>
                                <tr>
                                    <td class="small text-nowrap text-muted"><?= format_datetime_id($ci['checkin_time']) ?></td>
                                    <td class="small">
                                        <div class="fw-semibold"><?= esc($ci['attendee_name'] ?: '-') ?></div>
                                        <div class="font-monospace text-muted" style="font-size:0.72rem;"><?= esc($ci['ticket_code'] ?: $ci['notes']) ?></div>
                                    </td>
                                    <td class="small"><?= esc($ci['officer_name']) ?></td>
                                    <td><span class="badge-soft <?= status_badge_class($ci['status']) ?>"><?= status_label_id($ci['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(() => {
    const verifyUrl = '<?= site_url($portalPrefix . '/checkin/verify') ?>';
    const csrfName  = '<?= csrf_token() ?>';
    let csrfHash    = '<?= csrf_hash() ?>';
    const form      = document.getElementById('manualCheckinForm');
    const resultBox = document.getElementById('scanResultBox');
    const codeInput = document.getElementById('qrCodeInput');
    const eventInp  = document.getElementById('checkinEventId');
    let html5Qr     = null;
    let scanningLock = false;

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function renderResult(data) {
        resultBox.classList.remove('d-none', 'border-success', 'border-danger', 'bg-success', 'bg-danger', 'bg-opacity-10');
        resultBox.classList.add('border-2', data.success ? 'border-success' : 'border-danger', data.success ? 'bg-success' : 'bg-danger', 'bg-opacity-10');
        const ticketHtml = data.ticket ? `
            <div class="small text-muted mt-1">
                Peserta: <strong>${escapeHtml(data.ticket.attendee_name || '-')}</strong> &bull;
                Kode: <span class="font-monospace">${escapeHtml(data.ticket.ticket_code || '-')}</span> (${escapeHtml(data.ticket.ticket_name_snapshot || '-')})
            </div>` : '';
        resultBox.innerHTML = `
            <div class="d-flex align-items-center gap-3">
                <i class="bi ${data.success ? 'bi-check-circle-fill text-success' : 'bi-x-octagon-fill text-danger'} display-5"></i>
                <div>
                    <h6 class="fw-bold mb-1 ${data.success ? 'text-success' : 'text-danger'}">${data.success ? 'VALID — CHECK-IN BERHASIL' : 'VALIDASI DITOLAK'}</h6>
                    <div class="small text-dark">${escapeHtml(data.message)}</div>
                    ${ticketHtml}
                </div>
            </div>`;

        if (data.success) {
            const u = document.getElementById('statUsed');
            const r = document.getElementById('statRemaining');
            if (u) u.textContent = parseInt(u.textContent || '0', 10) + 1;
            if (r) r.textContent = Math.max(0, parseInt(r.textContent || '0', 10) - 1);

            if (data.ticket && data.ticket.ticket_code) {
                document.querySelectorAll('button.font-monospace').forEach(btn => {
                    if (btn.textContent.includes(data.ticket.ticket_code)) {
                        btn.classList.remove('btn-outline-success');
                        btn.classList.add('btn-outline-secondary');
                        btn.textContent = data.ticket.ticket_code + ' (used)';
                    }
                });
            }
        }

        // Prepend live row into history table
        const tbody = document.querySelector('#checkinHistoryTable tbody');
        if (tbody) {
            const emptyRow = tbody.querySelector('td[colspan]');
            if (emptyRow) emptyRow.closest('tr').remove();
            const tr = document.createElement('tr');
            const badgeCls = data.success ? 'badge-soft-success' : 'badge-soft-danger';
            const statusLbl = data.status_label || (data.success ? 'Berhasil Check-in' : 'Ditolak');
            tr.innerHTML = `
                <td class="small text-nowrap text-muted">${escapeHtml(data.checked_at || 'Baru saja')}</td>
                <td class="small">
                    <div class="fw-semibold">${escapeHtml(data.ticket?.attendee_name || '-')}</div>
                    <div class="font-monospace text-muted" style="font-size:0.72rem;">${escapeHtml(data.ticket?.ticket_code || codeInput.value.trim())}</div>
                </td>
                <td class="small">${escapeHtml(data.officer_name || 'Anda')}</td>
                <td><span class="badge-soft ${badgeCls}">${escapeHtml(statusLbl)}</span></td>
            `;
            tbody.prepend(tr);
        }
    }

    async function submitCode(code) {
        if (!code || scanningLock) return;
        scanningLock = true;
        try {
            const fd = new FormData();
            fd.append(csrfName, csrfHash);
            fd.append('event_id', eventInp.value);
            fd.append('qr_code', code);

            const res = await fetch(verifyUrl, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            });
            const data = await res.json();
            if (data.csrf_hash) {
                csrfHash = data.csrf_hash;
                document.querySelectorAll(`input[name="${csrfName}"]`).forEach(inp => {
                    inp.value = csrfHash;
                });
            }
            renderResult(data);
        } catch (err) {
            renderResult({ success: false, message: 'Gagal menghubungi server validasi.' });
        } finally {
            setTimeout(() => { scanningLock = false; }, 1200);
        }
    }

    form.addEventListener('submit', e => {
        e.preventDefault();
        submitCode(codeInput.value.trim());
    });

    const startBtn = document.getElementById('startCamBtn');
    const stopBtn  = document.getElementById('stopCamBtn');

    startBtn?.addEventListener('click', async () => {
        if (typeof Html5Qrcode === 'undefined') {
            alert('Library kamera QR belum termuat. Gunakan input manual.');
            return;
        }
        document.getElementById('qr-reader').innerHTML = '';
        html5Qr = new Html5Qrcode('qr-reader');
        try {
            await html5Qr.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                decodedText => {
                    codeInput.value = decodedText;
                    submitCode(decodedText);
                }
            );
            startBtn.classList.add('d-none');
            stopBtn.classList.remove('d-none');
        } catch (err) {
            alert('Kamera tidak tersedia atau izin ditolak. Gunakan input manual kode tiket.');
        }
    });

    stopBtn?.addEventListener('click', async () => {
        if (html5Qr) {
            await html5Qr.stop();
            html5Qr.clear();
        }
        stopBtn.classList.add('d-none');
        startBtn.classList.remove('d-none');
    });
})();
</script>
<?= $this->endSection() ?>

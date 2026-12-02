<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <a href="<?= site_url('customer/bookings') ?>" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat Booking</a>
                <h3 class="fw-bold mt-1 mb-0">Booking #<?= esc($booking['booking_code']) ?></h3>
            </div>
            <span class="badge-soft <?= status_badge_class($booking['status']) ?> fs-6 px-3 py-2">
                <?= status_label_id($booking['status']) ?>
            </span>
        </div>

        <?php if ($booking['status'] === 'pending' && ! empty($booking['expired_at'])): ?>
            <div class="tk-countdown-box p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-hourglass-split fs-4"></i>
                    <div>
                        <div class="fw-bold small">Selesaikan Pembayaran Sebelum Reservasi Kedaluwarsa</div>
                        <div style="font-size:0.78rem;">Batas waktu: <?= format_datetime_id($booking['expired_at']) ?> — stok otomatis dilepaskan jika melewati batas waktu.</div>
                    </div>
                </div>
                <div class="fw-bold font-display fs-4 px-3 py-1 bg-white rounded-3 border" id="bookingCountdown" data-expires="<?= strtotime($booking['expired_at']) * 1000 ?>">--:--</div>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Left: Summary + Payment Flow -->
            <div class="col-lg-7">
                <!-- Event & Ticket Summary -->
                <div class="tk-card p-4 mb-4">
                    <div class="d-flex gap-3 align-items-center mb-3 pb-3 border-bottom">
                        <img src="<?= esc(poster_url($booking['poster'])) ?>" alt="<?= esc($booking['event_name']) ?>" class="rounded-3 object-fit-cover" style="width:108px;height:72px;">
                        <div>
                            <span class="badge-soft badge-soft-info mb-1"><?= esc($booking['category_name']) ?></span>
                            <h5 class="fw-bold mb-1"><?= esc($booking['event_name']) ?></h5>
                            <div class="small text-muted">
                                <i class="bi bi-calendar3 me-1"></i><?= format_date_id($booking['event_date'], true) ?> (<?= format_time_wib($booking['start_time']) ?>) &bull; <?= esc($booking['venue']) ?>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mb-3">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kategori Tiket</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td class="fw-medium"><?= esc($item['ticket_name_snapshot']) ?></td>
                                        <td class="text-center"><?= (int) $item['quantity'] ?></td>
                                        <td class="text-end"><?= format_rupiah($item['unit_price']) ?></td>
                                        <td class="text-end fw-semibold"><?= format_rupiah($item['subtotal']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="bg-light rounded-3 p-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Subtotal</span>
                            <span><?= format_rupiah($booking['subtotal']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Biaya Admin</span>
                            <span><?= format_rupiah($booking['admin_fee']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Diskon</span>
                            <span>-<?= format_rupiah($booking['discount']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 border-top fw-bold fs-6 text-primary">
                            <span>Total Tagihan</span>
                            <span><?= format_rupiah($booking['total_amount']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Payment Section if Pending -->
                <?php if ($booking['status'] === 'pending'): ?>
                    <?php if ($activePayment): ?>
                        <div class="tk-card p-4 mb-4 border-primary border-2">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0"><i class="bi bi-shield-check text-primary me-2"></i>Instruksi & Simulator Payment Gateway</h6>
                                <span class="badge-soft badge-soft-warning">Menunggu Konfirmasi</span>
                            </div>

                            <div class="p-3 rounded-3 bg-light border mb-3 small">
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <div class="text-muted">Referensi Pembayaran</div>
                                        <div class="fw-bold font-monospace"><?= esc($activePayment['payment_reference']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Metode / Channel</div>
                                        <div class="fw-bold"><?= payment_method_label($activePayment['payment_method']) ?> — <?= esc($activePayment['payment_channel']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Nominal Tagihan</div>
                                        <div class="fw-bold text-primary fs-6"><?= format_rupiah($activePayment['amount']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Nomor VA / QR Code Ref</div>
                                        <div class="fw-bold font-monospace">8808 <?= esc(substr(preg_replace('/\D/', '', md5($activePayment['payment_reference'])), 0, 12)) ?></div>
                                    </div>
                                </div>
                            </div>

                            <?php if ($activePayment['payment_method'] === 'manual_transfer'): ?>
                                <div class="alert alert-info border-0 small mb-0">
                                    <i class="bi bi-info-circle-fill me-1"></i>
                                    Konfirmasi manual Anda telah dikirim. Silakan tunggu verifikasi dari Admin atau Event Organizer (atau uji melalui portal Admin &rarr; Pembayaran).
                                </div>
                            <?php else: ?>
                                <div class="p-3 rounded-3 border bg-white mb-0">
                                    <div class="fw-bold small text-primary mb-1"><i class="bi bi-cpu me-1"></i>Payment Gateway Sandbox Webhook Simulator</div>
                                    <p class="text-muted mb-3" style="font-size:0.78rem;">
                                        Klik tombol di bawah untuk mengirim callback webhook terverifikasi HMAC-SHA256 secara otomatis (sama seperti notifikasi dari Midtrans/Xendit).
                                    </p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <form action="<?= site_url('customer/payments/' . $activePayment['id'] . '/simulate') ?>" method="POST" class="m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="outcome" value="paid">
                                            <button type="submit" class="btn btn-success btn-sm px-3 fw-semibold">
                                                <i class="bi bi-check-circle me-1"></i>Simulasikan Pembayaran Sukses (Paid)
                                            </button>
                                        </form>
                                        <form action="<?= site_url('customer/payments/' . $activePayment['id'] . '/simulate') ?>" method="POST" class="m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="outcome" value="failed">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Simulasikan Gagal</button>
                                        </form>
                                        <form action="<?= site_url('customer/payments/' . $activePayment['id'] . '/simulate') ?>" method="POST" class="m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="outcome" value="expired">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm">Simulasikan Expired</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Choose / Retry Payment Method Form -->
                    <div class="tk-card p-4 mb-4">
                        <h6 class="fw-bold mb-1"><?= $activePayment ? 'Atau Buat Percobaan Pembayaran Baru' : 'Pilih Metode Pembayaran' ?></h6>
                        <p class="text-muted small mb-3">Satu booking mendukung beberapa percobaan pembayaran; hanya satu pembayaran sukses yang menyelesaikan transaksi.</p>

                        <form action="<?= site_url('customer/payments') ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="booking_code" value="<?= esc($booking['booking_code']) ?>">
                            <input type="hidden" name="payment_channel" id="paymentChannelInput" value="QRIS Dynamic">

                            <div class="row g-2 mb-3">
                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pmQris" value="qris" data-channel="QRIS Dynamic" checked>
                                    <label class="tk-pay-option" for="pmQris">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-qr-code fs-4 text-primary"></i>
                                            <div>
                                                <div class="fw-bold small">QRIS Instan</div>
                                                <div class="text-muted" style="font-size:0.74rem;">Verifikasi otomatis sandbox</div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pmVa" value="virtual_account" data-channel="BCA Virtual Account">
                                    <label class="tk-pay-option" for="pmVa">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-bank fs-4 text-primary"></i>
                                            <div>
                                                <div class="fw-bold small">Virtual Account</div>
                                                <div class="text-muted" style="font-size:0.74rem;">BCA / Mandiri / BNI / BRI</div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pmWallet" value="e_wallet" data-channel="GoPay / OVO / DANA">
                                    <label class="tk-pay-option" for="pmWallet">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-wallet2 fs-4 text-primary"></i>
                                            <div>
                                                <div class="fw-bold small">E-Wallet</div>
                                                <div class="text-muted" style="font-size:0.74rem;">GoPay, OVO, DANA, ShopeePay</div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pmManual" value="manual_transfer" data-channel="Transfer Bank Manual">
                                    <label class="tk-pay-option" for="pmManual">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-upload fs-4 text-warning"></i>
                                            <div>
                                                <div class="fw-bold small">Konfirmasi Manual</div>
                                                <div class="text-muted" style="font-size:0.74rem;">Upload bukti transfer (Admin/Org)</div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div id="manualProofWrap" class="mb-3 d-none p-3 rounded-3 bg-light border">
                                <label class="form-label small fw-semibold">Upload Bukti Transfer (Wajib — JPG/PNG/PDF, maks 2 MB)</label>
                                <input type="file" name="proof_file" id="proofFileInput" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.pdf">
                                <div class="text-muted mt-1" style="font-size:0.74rem;">Transfer ke Bank BCA 123-456-7890 a.n. PT TIKETIN Nusantara.</div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-tk-primary px-4">
                                    <i class="bi bi-credit-card-fill me-1"></i>Buat Transaksi Pembayaran
                                </button>
                            </div>
                        </form>
                    </div>
                <?php elseif ($booking['status'] === 'paid' && ! empty($tickets)): ?>
                    <div class="tk-card p-4 mb-4 border-success">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-bold text-success mb-1"><i class="bi bi-patch-check-fill me-1"></i>Pembayaran Terverifikasi — E-Ticket Tersedia!</h6>
                                <p class="small text-muted mb-0">Tunjukkan QR Code di bawah atau unduh PDF saat check-in di lokasi acara.</p>
                            </div>
                            <a href="<?= site_url('customer/tickets') ?>" class="btn btn-sm btn-tk-primary">Semua E-Ticket</a>
                        </div>
                        <div class="d-grid gap-2">
                            <?php foreach ($tickets as $t): ?>
                                <div class="p-3 rounded-3 bg-light border d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div>
                                        <div class="fw-bold small"><?= esc($t['ticket_code']) ?> &bull; <?= esc($t['attendee_name']) ?></div>
                                        <span class="badge-soft <?= status_badge_class($t['status']) ?>"><?= status_label_id($t['status']) ?></span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="<?= site_url('customer/tickets/' . $t['ticket_code']) ?>" class="btn btn-sm btn-tk-primary">
                                            <i class="bi bi-qr-code me-1"></i>Lihat QR
                                        </a>
                                        <a href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-sm btn-tk-outline">
                                            <i class="bi bi-file-earmark-pdf me-1"></i>Unduh PDF
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right: Buyer Details & Payment History -->
            <div class="col-lg-5">
                <div class="tk-card p-4 mb-4">
                    <h6 class="fw-bold mb-3">Informasi Pemesan</h6>
                    <dl class="row small mb-0">
                        <dt class="col-5 text-muted fw-normal mb-2">Nama Pemesan</dt>
                        <dd class="col-7 fw-semibold mb-2"><?= esc($booking['customer_name']) ?></dd>
                        <dt class="col-5 text-muted fw-normal mb-2">Email</dt>
                        <dd class="col-7 mb-2"><?= esc($booking['customer_email']) ?></dd>
                        <dt class="col-5 text-muted fw-normal mb-2">No. HP / WA</dt>
                        <dd class="col-7 mb-2"><?= esc($booking['customer_phone'] ?: '-') ?></dd>
                        <dt class="col-5 text-muted fw-normal mb-0">Tanggal Pesan</dt>
                        <dd class="col-7 mb-0"><?= format_datetime_id($booking['booking_date']) ?></dd>
                    </dl>

                    <?php if ($booking['status'] === 'pending'): ?>
                        <hr class="my-3">
                        <form action="<?= site_url('customer/bookings/' . $booking['booking_code'] . '/cancel') ?>" method="POST" onsubmit="return confirm('Batalkan booking ini dan lepaskan kuota tiket?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-x-circle me-1"></i>Batalkan Booking
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

                <div class="tk-card p-4">
                    <h6 class="fw-bold mb-3">Histori Percobaan Pembayaran</h6>
                    <?php if (empty($payments)): ?>
                        <div class="small text-muted text-center py-3">Belum ada transaksi pembayaran dibuat.</div>
                    <?php else: ?>
                        <div class="d-grid gap-2">
                            <?php foreach ($payments as $p): ?>
                                <div class="p-3 rounded-3 border bg-light small">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold font-monospace"><?= esc($p['payment_reference']) ?></span>
                                        <span class="badge-soft <?= status_badge_class($p['payment_status']) ?>"><?= status_label_id($p['payment_status']) ?></span>
                                    </div>
                                    <div class="text-muted"><?= payment_method_label($p['payment_method']) ?> &bull; <?= format_rupiah($p['amount']) ?></div>
                                    <div class="text-muted" style="font-size:0.74rem;"><?= format_datetime_id($p['created_at']) ?></div>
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
<?= $this->section('scripts') ?>
<script>
(() => {
    // Payment method toggle for manual proof upload
    const radios = document.querySelectorAll('input[name="payment_method"]');
    const channelInp = document.getElementById('paymentChannelInput');
    const proofWrap = document.getElementById('manualProofWrap');
    const proofInput = document.getElementById('proofFileInput');
    radios.forEach(r => {
        r.addEventListener('change', () => {
            if (channelInp) channelInp.value = r.dataset.channel || '';
            const isManual = r.value === 'manual_transfer';
            if (proofWrap) proofWrap.classList.toggle('d-none', !isManual);
            if (proofInput) proofInput.required = isManual;
        });
    });

    // Live countdown timer with auto-refresh on expiry
    const cd = document.getElementById('bookingCountdown');
    if (cd) {
        const exp = parseInt(cd.dataset.expires, 10);
        let reloaded = false;
        const tick = () => {
            const diff = Math.max(0, Math.floor((exp - Date.now()) / 1000));
            const m = String(Math.floor(diff / 60)).padStart(2, '0');
            const s = String(diff % 60).padStart(2, '0');
            cd.textContent = `${m}:${s}`;
            if (diff <= 0) {
                cd.textContent = '00:00';
                cd.classList.add('text-danger');
                if (!reloaded) {
                    reloaded = true;
                    setTimeout(() => window.location.reload(), 1500);
                }
            }
        };
        tick();
        setInterval(tick, 1000);
    }
})();
</script>
<?= $this->endSection() ?>

<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-4">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('events') ?>" class="text-decoration-none">Acara</a></li>
                <li class="breadcrumb-item active"><?= esc($event['event_name']) ?></li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Left Column: Poster, Event Info, Description -->
            <div class="col-lg-7">
                <div class="tk-card overflow-hidden mb-4">
                    <div class="position-relative" style="aspect-ratio: 16/9; background:#0B2549;">
                        <img src="<?= esc(poster_url($event['poster'])) ?>" alt="<?= esc($event['event_name']) ?>" class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="p-4">
                        <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                            <span class="badge-soft badge-soft-info"><i class="bi <?= esc($event['category_icon'] ?: 'bi-tag') ?>"></i><?= esc($event['category_name']) ?></span>
                            <span class="badge-soft badge-soft-primary"><i class="bi bi-geo-alt"></i><?= esc($event['city']) ?></span>
                            <?php if (! empty($event['is_featured'])): ?>
                                <span class="badge-soft badge-soft-warning"><i class="bi bi-star-fill"></i>Event Unggulan</span>
                            <?php endif; ?>
                        </div>

                        <h2 class="fw-bold text-dark mb-3"><?= esc($event['event_name']) ?></h2>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-light border h-100 d-flex align-items-start gap-3">
                                    <span class="tk-cat-icon flex-shrink-0" style="width:42px;height:42px;font-size:1.1rem;"><i class="bi bi-calendar-event"></i></span>
                                    <div>
                                        <div class="text-muted small">Tanggal & Waktu</div>
                                        <div class="fw-semibold small"><?= format_date_id($event['event_date'], true) ?></div>
                                        <div class="text-muted" style="font-size:0.78rem;"><?= format_time_wib($event['start_time']) ?> – <?= format_time_wib($event['end_time']) ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-light border h-100 d-flex align-items-start gap-3">
                                    <span class="tk-cat-icon flex-shrink-0" style="width:42px;height:42px;font-size:1.1rem;"><i class="bi bi-geo-alt"></i></span>
                                    <div>
                                        <div class="text-muted small">Lokasi Venue</div>
                                        <div class="fw-semibold small"><?= esc($event['venue']) ?></div>
                                        <div class="text-muted" style="font-size:0.78rem;"><?= esc($event['address'] ?: $event['city']) ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 p-3 rounded-3 border mb-4">
                            <span class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center fw-bold" style="width:42px;height:42px;">
                                <i class="bi bi-building-check"></i>
                            </span>
                            <div>
                                <div class="text-muted" style="font-size:0.75rem;">Diselenggarakan oleh</div>
                                <div class="fw-bold small"><?= esc($event['organizer_name']) ?></div>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-2">Deskripsi Acara</h5>
                        <div class="text-secondary small" style="line-height: 1.8; white-space: pre-line;">
                            <?= esc($event['description']) ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Ticket Selection & Booking Form -->
            <div class="col-lg-5">
                <div class="tk-card p-4 position-sticky" style="top: 84px;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0"><i class="bi bi-ticket-perforated text-primary me-2"></i>Pilih Kategori Tiket</h5>
                        <span class="badge-soft badge-soft-warning"><i class="bi bi-clock"></i>Tahan 15 mnt</span>
                    </div>

                    <form action="<?= site_url('customer/bookings') ?>" method="POST" id="bookingForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">

                        <div class="d-grid gap-3 mb-4">
                            <?php if (empty($ticketCategories)): ?>
                                <div class="alert alert-light border text-center small mb-0">Belum ada kategori tiket untuk acara ini.</div>
                            <?php endif; ?>

                            <?php foreach ($ticketCategories as $tc): ?>
                                <?php
                                $avail       = (int) $tc['available_qty'];
                                $purchasable = (bool) $tc['is_purchasable'];
                                $maxAllowed  = min($avail, (int) $tc['max_per_order']);
                                ?>
                                <div class="p-3 rounded-3 border <?= $purchasable ? 'bg-white' : 'bg-light opacity-75' ?>">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div>
                                            <div class="fw-bold text-dark"><?= esc($tc['ticket_name']) ?></div>
                                            <?php if (! empty($tc['description'])): ?>
                                                <div class="text-muted" style="font-size:0.78rem;"><?= esc($tc['description']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($tc['status'] !== 'active'): ?>
                                            <span class="badge-soft badge-soft-secondary">Nonaktif</span>
                                        <?php elseif ($avail <= 0): ?>
                                            <span class="badge-soft badge-soft-danger">Habis</span>
                                        <?php elseif (! $tc['within_sale_period']): ?>
                                            <span class="badge-soft badge-soft-warning">Tutup</span>
                                        <?php else: ?>
                                            <span class="badge-soft badge-soft-success">Sisa <?= $avail ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                                        <div>
                                            <div class="fw-bold text-primary fs-6"><?= format_rupiah($tc['price']) ?></div>
                                            <div class="text-muted" style="font-size:0.72rem;">Maks. <?= (int) $tc['max_per_order'] ?>/transaksi</div>
                                        </div>

                                        <?php if ($purchasable): ?>
                                            <div class="input-group input-group-sm" style="width: 112px;">
                                                <button type="button" class="btn btn-outline-secondary js-qty-dec" data-target="qty-<?= (int) $tc['id'] ?>">−</button>
                                                <input type="number"
                                                       name="quantities[<?= (int) $tc['id'] ?>]"
                                                       id="qty-<?= (int) $tc['id'] ?>"
                                                       class="form-control text-center fw-bold js-ticket-qty"
                                                       value="0" min="0" max="<?= $maxAllowed ?>"
                                                       data-price="<?= (float) $tc['price'] ?>"
                                                       data-name="<?= esc($tc['ticket_name']) ?>">
                                                <button type="button" class="btn btn-outline-secondary js-qty-inc" data-target="qty-<?= (int) $tc['id'] ?>">+</button>
                                            </div>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-sm btn-secondary" disabled>Tidak Tersedia</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Attendee / Buyer Form -->
                        <div class="border-top pt-3 mb-3">
                            <h6 class="fw-bold small text-uppercase text-muted mb-3">Data Pemesan & Peserta</h6>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Nama Lengkap</label>
                                <input type="text" name="customer_name" class="form-control form-control-sm" value="<?= esc(old('customer_name', session()->get('name') ?? '')) ?>" required>
                            </div>
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <label class="form-label small fw-semibold mb-1">Email E-Ticket</label>
                                    <input type="email" name="customer_email" class="form-control form-control-sm" value="<?= esc(old('customer_email', session()->get('email') ?? '')) ?>" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label small fw-semibold mb-1">Nomor HP / WA</label>
                                    <input type="text" name="customer_phone" class="form-control form-control-sm" value="<?= esc(old('customer_phone', session()->get('phone') ?? '')) ?>" required>
                                </div>
                            </div>
                        </div>

                        <!-- Live Price Breakdown -->
                        <div class="p-3 rounded-3 bg-light border mb-3 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Subtotal (<span id="sumQty">0</span> tiket)</span>
                                <span class="fw-semibold" id="sumSubtotal">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Biaya Admin Platform</span>
                                <span class="fw-semibold" id="sumFee">Rp 0</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark">Total Pembayaran</span>
                                <span class="fw-bold text-primary fs-5" id="sumTotal">Rp 0</span>
                            </div>
                        </div>

                        <?php if (session()->get('isLoggedIn')): ?>
                            <button type="submit" id="submitBookingBtn" class="btn btn-tk-primary w-100 py-2" disabled>
                                <i class="bi bi-bag-check-fill me-1"></i>Lanjutkan ke Pembayaran
                            </button>
                        <?php else: ?>
                            <a href="<?= site_url('login?next=' . urlencode(current_url())) ?>" class="btn btn-tk-accent w-100 py-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login untuk Memesan Tiket
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <?php if (! empty($relatedEvents)): ?>
            <div class="mt-5">
                <h5 class="fw-bold mb-3">Acara Serupa Lainnya</h5>
                <div class="row g-3">
                    <?php foreach ($relatedEvents as $rel): ?>
                        <div class="col-md-4">
                            <div class="tk-event-card">
                                <div class="tk-event-poster">
                                    <img src="<?= esc(poster_url($rel['poster'])) ?>" alt="<?= esc($rel['event_name']) ?>">
                                </div>
                                <div class="p-3">
                                    <div class="small text-muted mb-1"><?= format_date_id($rel['event_date']) ?> &bull; <?= esc($rel['city']) ?></div>
                                    <h6 class="fw-bold mb-2">
                                        <a href="<?= site_url('events/' . $rel['slug']) ?>" class="text-dark text-decoration-none stretched-link"><?= esc($rel['event_name']) ?></a>
                                    </h6>
                                    <div class="fw-bold text-primary small"><?= $rel['min_price'] !== null ? format_rupiah($rel['min_price']) : 'Segera Hadir' ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(() => {
    const adminFeeValue = <?= (float) $adminFee ?>;
    const inputs = document.querySelectorAll('.js-ticket-qty');
    const sumQty = document.getElementById('sumQty');
    const sumSubtotal = document.getElementById('sumSubtotal');
    const sumFee = document.getElementById('sumFee');
    const sumTotal = document.getElementById('sumTotal');
    const submitBtn = document.getElementById('submitBookingBtn');

    function fmtIDR(val) {
        return 'Rp ' + Math.round(val).toLocaleString('id-ID');
    }

    function recalc() {
        let qty = 0;
        let subtotal = 0;
        inputs.forEach(inp => {
            const max = parseInt(inp.max || '0', 10);
            let v = parseInt(inp.value || '0', 10);
            if (isNaN(v) || v < 0) v = 0;
            if (v > max) v = max;
            inp.value = v;
            qty += v;
            subtotal += v * parseFloat(inp.dataset.price || '0');
        });
        const fee = subtotal > 0 ? adminFeeValue : 0;
        const total = subtotal + fee;

        sumQty.textContent = qty;
        sumSubtotal.textContent = fmtIDR(subtotal);
        sumFee.textContent = fmtIDR(fee);
        sumTotal.textContent = fmtIDR(total);
        if (submitBtn) submitBtn.disabled = qty <= 0;
    }

    document.querySelectorAll('.js-qty-inc').forEach(btn => {
        btn.addEventListener('click', () => {
            const inp = document.getElementById(btn.dataset.target);
            inp.value = Math.min(parseInt(inp.max, 10), parseInt(inp.value || '0', 10) + 1);
            recalc();
        });
    });

    document.querySelectorAll('.js-qty-dec').forEach(btn => {
        btn.addEventListener('click', () => {
            const inp = document.getElementById(btn.dataset.target);
            inp.value = Math.max(0, parseInt(inp.value || '0', 10) - 1);
            recalc();
        });
    });

    inputs.forEach(inp => inp.addEventListener('input', recalc));
    recalc();
})();
</script>
<?= $this->endSection() ?>

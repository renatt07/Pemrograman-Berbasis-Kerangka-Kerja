<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- Editorial Event Header Band -->
<section class="tk-hero-editorial py-4">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0 font-mono-tk" style="--bs-breadcrumb-divider-color: rgba(255,255,255,0.5);">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-decoration-none" style="color:rgba(248,247,242,0.82);">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('events') ?>" class="text-decoration-none" style="color:rgba(248,247,242,0.82);">Acara</a></li>
                <li class="breadcrumb-item text-warning active"><?= esc($event['category_name']) ?></li>
            </ol>
        </nav>

        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge-soft badge-soft-warning"><?= esc($event['category_name']) ?></span>
                    <span class="badge-soft badge-soft-info"><?= esc($event['city']) ?></span>
                </div>
                <h1 class="fw-bold mb-3" style="font-size: clamp(1.7rem, 3vw, 2.45rem); line-height:1.15;"><?= esc($event['event_name']) ?></h1>
                <div class="d-flex flex-wrap gap-4 small" style="color:rgba(248,247,242,0.84);">
                    <div><i class="bi bi-calendar3 text-warning me-2"></i><?= format_date_id($event['event_date'], true) ?></div>
                    <div><i class="bi bi-clock text-warning me-2"></i><?= format_time_wib($event['start_time']) ?> – <?= format_time_wib($event['end_time']) ?></div>
                    <div><i class="bi bi-geo-alt text-warning me-2"></i><?= esc($event['venue']) ?></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="rounded-3 overflow-hidden border border-white border-opacity-25" style="aspect-ratio:16/9;">
                    <img src="<?= esc(poster_url($event['poster'])) ?>" alt="<?= esc($event['event_name']) ?>" class="w-100 h-100 object-fit-cover d-block">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Left Column: Info & Description -->
            <div class="col-lg-7">
                <div class="tk-card p-4 mb-4">
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border h-100" style="background:var(--tk-paper);">
                                <div class="font-mono-tk text-muted mb-1" style="font-size:0.68rem;">LOKASI VENUE</div>
                                <div class="fw-bold text-dark small"><?= esc($event['venue']) ?></div>
                                <div class="text-muted small mt-1"><?= esc($event['address'] ?: $event['city']) ?></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border h-100" style="background:var(--tk-paper);">
                                <div class="font-mono-tk text-muted mb-1" style="font-size:0.68rem;">PENYELENGGARA</div>
                                <div class="fw-bold text-dark small"><?= esc($event['organizer_name']) ?></div>
                                <div class="text-muted small mt-1"><i class="bi bi-patch-check-fill text-primary me-1"></i>Official Verified Organizer</div>
                            </div>
                        </div>
                    </div>

                    <div class="tk-kicker-dark mb-2">TENTANG ACARA</div>
                    <h4 class="fw-bold mb-3">Deskripsi &amp; Informasi</h4>
                    <div class="text-secondary" style="line-height: 1.85; white-space: pre-line; font-size:0.94rem;">
                        <?= esc($event['description']) ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Box-Office Ticket Order -->
            <div class="col-lg-5">
                <div class="tk-card p-4 position-sticky" style="top: 82px; border: 1.5px solid var(--tk-ink); box-shadow: 6px 6px 0px var(--tk-ink);">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <div class="tk-kicker-dark" style="font-size:0.66rem;">BOX OFFICE</div>
                            <h5 class="fw-bold mb-0">Pilih Kategori Tiket</h5>
                        </div>
                        <span class="badge-soft badge-soft-warning"><i class="bi bi-clock"></i>15 mnt</span>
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

                                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2" style="border-top:1px dashed var(--tk-border-strong);">
                                        <div>
                                            <div class="font-mono-tk fw-bold fs-6" style="color:var(--tk-ink);"><?= format_rupiah($tc['price']) ?></div>
                                            <div class="font-mono-tk text-muted" style="font-size:0.68rem;">MAKS <?= (int) $tc['max_per_order'] ?>/ORDER</div>
                                        </div>

                                        <?php if ($purchasable): ?>
                                            <div class="input-group input-group-sm" style="width: 112px;">
                                                <button type="button" class="btn btn-outline-dark js-qty-dec" data-target="qty-<?= (int) $tc['id'] ?>">−</button>
                                                <input type="number"
                                                       name="quantities[<?= (int) $tc['id'] ?>]"
                                                       id="qty-<?= (int) $tc['id'] ?>"
                                                       class="form-control text-center fw-bold font-mono-tk js-ticket-qty"
                                                       value="0" min="0" max="<?= $maxAllowed ?>"
                                                       data-price="<?= (float) $tc['price'] ?>"
                                                       data-name="<?= esc($tc['ticket_name']) ?>">
                                                <button type="button" class="btn btn-outline-dark js-qty-inc" data-target="qty-<?= (int) $tc['id'] ?>">+</button>
                                            </div>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-sm btn-secondary" disabled>Tidak Tersedia</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="pt-3 mb-3" style="border-top: 1.5px dashed var(--tk-border-strong);">
                            <div class="font-mono-tk text-muted mb-2" style="font-size:0.7rem; letter-spacing:0.08em;">DATA PEMESAN &amp; E-TICKET</div>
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

                        <div class="p-3 rounded-3 border mb-3 small" style="background:var(--tk-paper);">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Subtotal (<span id="sumQty" class="font-mono-tk fw-bold text-dark">0</span> tiket)</span>
                                <span class="font-mono-tk fw-semibold" id="sumSubtotal">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Biaya Admin Platform</span>
                                <span class="font-mono-tk fw-semibold" id="sumFee">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2" style="border-top:1px dashed var(--tk-border-strong);">
                                <span class="fw-bold text-dark">Total Bayar</span>
                                <span class="font-mono-tk fw-bold fs-5" style="color:var(--tk-ink);" id="sumTotal">Rp 0</span>
                            </div>
                        </div>

                        <?php if (session()->get('isLoggedIn')): ?>
                            <button type="submit" id="submitBookingBtn" class="btn btn-tk-primary w-100 py-2" disabled>
                                <i class="bi bi-ticket-perforated-fill me-1"></i>Kunci Kursi &amp; Bayar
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
            <div class="mt-5 pt-4 border-top" style="border-color: var(--tk-border) !important;">
                <div class="tk-kicker-dark mb-1">REKOMENDASI</div>
                <h4 class="fw-bold mb-3">Acara Serupa Lainnya</h4>
                <div class="row g-4">
                    <?php foreach ($relatedEvents as $rel): ?>
                        <div class="col-md-4">
                            <div class="tk-event-card">
                                <div class="tk-event-poster">
                                    <img src="<?= esc(poster_url($rel['poster'])) ?>" alt="<?= esc($rel['event_name']) ?>">
                                </div>
                                <div class="p-3">
                                    <div class="font-mono-tk text-muted mb-1" style="font-size:0.72rem;"><?= format_date_id($rel['event_date']) ?> &bull; <?= esc($rel['city']) ?></div>
                                    <h6 class="fw-bold mb-2">
                                        <a href="<?= site_url('events/' . $rel['slug']) ?>" class="text-dark text-decoration-none stretched-link"><?= esc($rel['event_name']) ?></a>
                                    </h6>
                                    <div class="font-mono-tk fw-bold small" style="color:var(--tk-ink);"><?= $rel['min_price'] !== null ? format_rupiah($rel['min_price']) : 'Segera Hadir' ?></div>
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

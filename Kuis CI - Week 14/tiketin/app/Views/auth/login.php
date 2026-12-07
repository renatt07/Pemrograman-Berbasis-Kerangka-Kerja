<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-stretch justify-content-center">
            <div class="col-lg-5 d-none d-lg-flex">
                <div class="tk-auth-hero p-4 p-xl-5 d-flex flex-column justify-content-between w-100">
                    <div class="position-relative">
                        <div class="tk-kicker mb-3">// MULTI-ROLE ACCESS</div>
                        <h2 class="fw-bold mb-3" style="line-height:1.15;">Satu Pintu untuk Pembeli &amp; Penyelenggara.</h2>
                        <p class="small mb-4" style="color:rgba(248,247,242,0.72); line-height: 1.7;">
                            Akses riwayat booking dan E-Ticket ber-QR Code, atau kelola acara, kategori tiket, validasi pintu masuk, hingga laporan PDF/Excel sesuai role akun Anda.
                        </p>
                    </div>
                    <div class="position-relative rounded-3 p-3 border border-white border-opacity-15" style="background:rgba(255,255,255,0.06);">
                        <div class="font-mono-tk text-warning mb-2" style="font-size:0.7rem; letter-spacing:0.08em;">ISI CEPAT AKUN DEMO:</div>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-sm btn-light text-start d-flex justify-content-between align-items-center" onclick="fillDemo('admin@tiketin.local','admin1234')">
                                <span class="small"><strong>Super Admin</strong> &bull; admin@tiketin.local</span>
                                <span class="badge-soft badge-soft-primary">Admin</span>
                            </button>
                            <button type="button" class="btn btn-sm btn-light text-start d-flex justify-content-between align-items-center" onclick="fillDemo('organizer@tiketin.local','organizer1234')">
                                <span class="small"><strong>Event Organizer</strong> &bull; organizer@tiketin.local</span>
                                <span class="badge-soft badge-soft-info">Organizer</span>
                            </button>
                            <button type="button" class="btn btn-sm btn-light text-start d-flex justify-content-between align-items-center" onclick="fillDemo('officer@tiketin.local','officer1234')">
                                <span class="small"><strong>Willy Marcelius</strong> &bull; officer@tiketin.local</span>
                                <span class="badge-soft badge-soft-warning">Officer</span>
                            </button>
                            <button type="button" class="btn btn-sm btn-light text-start d-flex justify-content-between align-items-center" onclick="fillDemo('rennard@tiketin.local','customer1234')">
                                <span class="small"><strong>Rennard Filbert</strong> &bull; rennard@tiketin.local</span>
                                <span class="badge-soft badge-soft-success">Customer</span>
                            </button>
                            <button type="button" class="btn btn-sm btn-light text-start d-flex justify-content-between align-items-center" onclick="fillDemo('nathan@tiketin.local','customer1234')">
                                <span class="small"><strong>Nathanael Oliver</strong> &bull; nathan@tiketin.local</span>
                                <span class="badge-soft badge-soft-success">Customer</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8 col-lg-5">
                <div class="tk-card p-4 p-md-5 h-100 d-flex flex-column justify-content-center" style="border:1.5px solid var(--tk-ink);">
                    <div class="mb-4">
                        <div class="tk-kicker-dark mb-1">AUTENTIKASI</div>
                        <h3 class="fw-bold mb-1">Masuk ke TIKETIN</h3>
                        <p class="text-muted small mb-0">Masukkan email dan password akun Anda.</p>
                    </div>

                    <form action="<?= site_url('auth/login') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" name="email" id="loginEmail" class="form-control" placeholder="nama@email.com" value="<?= esc(old('email')) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small fw-semibold mb-0">Password</label>
                                <a href="<?= site_url('forgot-password') ?>" class="small text-decoration-none">Lupa password?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-key text-muted"></i></span>
                                <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Minimal 8 karakter" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-tk-primary w-100 py-2 mt-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Sekarang
                        </button>
                    </form>

                    <div class="d-lg-none mt-4 pt-3 border-top">
                        <div class="font-mono-tk text-muted mb-2" style="font-size:0.7rem;">AKUN DEMO CEPAT:</div>
                        <div class="d-flex flex-wrap gap-1">
                            <button type="button" class="btn btn-outline-dark btn-sm" onclick="fillDemo('admin@tiketin.local','admin1234')">Admin</button>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="fillDemo('organizer@tiketin.local','organizer1234')">Organizer</button>
                            <button type="button" class="btn btn-outline-warning btn-sm" onclick="fillDemo('officer@tiketin.local','officer1234')">Willy (Officer)</button>
                            <button type="button" class="btn btn-outline-success btn-sm" onclick="fillDemo('rennard@tiketin.local','customer1234')">Rennard</button>
                            <button type="button" class="btn btn-outline-success btn-sm" onclick="fillDemo('nathan@tiketin.local','customer1234')">Nathan</button>
                        </div>
                    </div>

                    <div class="text-center small text-muted mt-4">
                        Belum punya akun? <a href="<?= site_url('register') ?>" class="fw-bold text-decoration-none" style="color:var(--tk-ink);">Daftar Customer Baru</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function fillDemo(email, password) {
    document.getElementById('loginEmail').value = email;
    document.getElementById('loginPassword').value = password;
}
</script>
<?= $this->endSection() ?>

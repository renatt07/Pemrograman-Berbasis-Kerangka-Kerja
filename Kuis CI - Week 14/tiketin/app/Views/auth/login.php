<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-stretch justify-content-center">
            <div class="col-lg-5 d-none d-lg-flex">
                <div class="tk-auth-hero p-5 d-flex flex-column justify-content-between w-100">
                    <div>
                        <span class="tk-hero-pill mb-4">
                            <i class="bi bi-shield-lock-fill"></i> RBAC Multi-Role Access
                        </span>
                        <h2 class="fw-bold mb-3">Satu Akun untuk Pengalaman Tiket Digital Terbaik</h2>
                        <p class="text-white-50 mb-4" style="line-height: 1.7;">
                            Pesan tiket acara favorit dalam hitungan detik, terima E-Ticket PDF dengan QR Code terenkripsi, atau kelola acara Anda melalui Dashboard Pengelola.
                        </p>
                    </div>
                    <div class="bg-white bg-opacity-10 rounded-4 p-3 border border-white border-opacity-10">
                        <div class="small fw-semibold text-warning mb-2"><i class="bi bi-lightning-charge-fill me-1"></i>Klik untuk Isi Cepat Akun Demo:</div>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-sm btn-light text-start d-flex justify-content-between align-items-center" onclick="fillDemo('admin@tiketin.local','admin1234')">
                                <span><strong>Super Admin</strong> &bull; admin@tiketin.local</span>
                                <span class="badge bg-primary">Admin</span>
                            </button>
                            <button type="button" class="btn btn-sm btn-light text-start d-flex justify-content-between align-items-center" onclick="fillDemo('organizer@tiketin.local','organizer1234')">
                                <span><strong>Event Organizer</strong> &bull; organizer@tiketin.local</span>
                                <span class="badge bg-info text-dark">Organizer</span>
                            </button>
                            <button type="button" class="btn btn-sm btn-light text-start d-flex justify-content-between align-items-center" onclick="fillDemo('officer@tiketin.local','officer1234')">
                                <span><strong>Ticket Officer</strong> &bull; officer@tiketin.local</span>
                                <span class="badge bg-warning text-dark">Officer</span>
                            </button>
                            <button type="button" class="btn btn-sm btn-light text-start d-flex justify-content-between align-items-center" onclick="fillDemo('rennard@tiketin.local','customer1234')">
                                <span><strong>Customer</strong> &bull; rennard@tiketin.local</span>
                                <span class="badge bg-success">Customer</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8 col-lg-5">
                <div class="tk-card p-4 p-md-5 h-100 d-flex flex-column justify-content-center">
                    <div class="mb-4">
                        <h3 class="fw-bold text-dark mb-1">Masuk ke TIKETIN</h3>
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
                        <div class="small fw-semibold text-muted mb-2">Akun Demo Cepat:</div>
                        <div class="d-flex flex-wrap gap-1">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="fillDemo('admin@tiketin.local','admin1234')">Admin</button>
                            <button type="button" class="btn btn-outline-info btn-sm" onclick="fillDemo('organizer@tiketin.local','organizer1234')">Organizer</button>
                            <button type="button" class="btn btn-outline-warning btn-sm" onclick="fillDemo('officer@tiketin.local','officer1234')">Officer</button>
                            <button type="button" class="btn btn-outline-success btn-sm" onclick="fillDemo('rennard@tiketin.local','customer1234')">Customer</button>
                        </div>
                    </div>

                    <div class="text-center small text-muted mt-4">
                        Belum punya akun? <a href="<?= site_url('register') ?>" class="fw-semibold text-decoration-none">Daftar Customer Baru</a>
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

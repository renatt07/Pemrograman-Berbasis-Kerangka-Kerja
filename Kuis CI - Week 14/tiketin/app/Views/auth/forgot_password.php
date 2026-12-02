<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="tk-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="tk-brand-mark mx-auto mb-3"><i class="bi bi-envelope-paper-fill"></i></span>
                        <h4 class="fw-bold mb-1">Lupa Password</h4>
                        <p class="text-muted small mb-0">Masukkan email terdaftar untuk membuat tautan reset password.</p>
                    </div>

                    <?php if (session()->getFlashdata('reset_link')): ?>
                        <div class="alert alert-info border-0 rounded-3 small mb-4">
                            <div class="fw-semibold mb-1"><i class="bi bi-link-45deg me-1"></i>Mode Simulasi Lokal — Tautan Reset Password:</div>
                            <a href="<?= esc(session()->getFlashdata('reset_link')) ?>" class="btn btn-sm btn-primary mt-1">
                                Buka Halaman Reset Password
                            </a>
                        </div>
                    <?php endif; ?>

                    <form action="<?= site_url('auth/forgot-password') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email Akun</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="<?= esc(old('email')) ?>" required>
                        </div>
                        <button type="submit" class="btn btn-tk-primary w-100 py-2">Kirim Tautan Reset</button>
                    </form>

                    <div class="text-center small mt-4">
                        <a href="<?= site_url('login') ?>" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke halaman Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

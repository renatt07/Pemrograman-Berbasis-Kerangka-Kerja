<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-4">
    <div class="container">
        <h3 class="fw-bold mb-1">Profil & Keamanan Akun</h3>
        <p class="small text-muted mb-4">Kelola informasi akun, perbarui password, dan pantau riwayat aktivitas login serta transaksi Anda.</p>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="tk-card p-4 mb-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-person-vcard text-primary me-2"></i>Data Pribadi</h6>
                    <form action="<?= site_url('customer/profile') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?= esc($user['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" class="form-control bg-light" value="<?= esc($user['email']) ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nomor HP</label>
                            <input type="text" name="phone" class="form-control" value="<?= esc($user['phone']) ?>" required>
                        </div>
                        <button type="submit" class="btn btn-tk-primary btn-sm px-4">Simpan Perubahan</button>
                    </form>
                </div>

                <div class="tk-card p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock text-warning me-2"></i>Ubah Password</h6>
                    <form action="<?= site_url('customer/profile/password') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password Saat Ini</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password Baru</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Min. 8 karakter" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-tk-outline btn-sm px-4">Perbarui Password</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="tk-card p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Aktivitas Akun</h6>
                    <?php if (empty($logs)): ?>
                        <div class="text-muted small py-3 text-center">Belum ada riwayat aktivitas.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table tk-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Aktivitas</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($logs as $log): ?>
                                        <tr>
                                            <td class="text-nowrap small text-muted"><?= format_datetime_id($log['created_at']) ?></td>
                                            <td><span class="badge-soft badge-soft-primary"><?= esc($log['activity']) ?></span></td>
                                            <td class="small"><?= esc($log['description']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Manajemen Acara & Kuota Tiket</h5>
        <p class="small text-muted mb-0">Buat acara baru, kelola kategori tiket, status publikasi, dan penugasan Ticket Officer.</p>
    </div>
    <a href="<?= site_url($portalPrefix . '/events/create') ?>" class="btn btn-tk-primary btn-sm px-3">
        <i class="bi bi-plus-lg me-1"></i>Tambah Acara Baru
    </a>
</div>

<div class="tk-card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold mb-1">Cari Acara / Venue / Kota</label>
            <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($search) ?>" placeholder="Cari nama acara...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Status Publikasi</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Dipublikasikan</option>
                <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="archived" <?= $statusFilter === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-tk-primary btn-sm px-4">Filter</button>
            <a href="<?= site_url($portalPrefix . '/events') ?>" class="btn btn-tk-outline btn-sm px-3">Reset</a>
        </div>
    </form>
</div>

<div class="tk-card p-4">
    <div class="table-responsive">
        <table class="table tk-table js-datatable w-100">
            <thead>
                <tr>
                    <th>Acara</th>
                    <th>Jadwal & Lokasi</th>
                    <th>Kuota / Terjual</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $ev): ?>
                    <?php $avail = max(0, (int) $ev['total_quota'] - (int) $ev['total_reserved'] - (int) $ev['total_sold']); ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= esc(poster_url($ev['poster'])) ?>" alt="" class="rounded-2 object-fit-cover flex-shrink-0" style="width:68px;height:44px;">
                                <div class="min-w-0">
                                    <div class="fw-bold small text-dark"><?= esc($ev['event_name']) ?></div>
                                    <div class="text-muted" style="font-size:0.75rem;">
                                        <?= esc($ev['category_name']) ?> &bull; <?= esc($ev['organizer_name']) ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="small">
                            <div class="fw-medium"><?= format_date_id($ev['event_date']) ?></div>
                            <div class="text-muted" style="font-size:0.76rem;"><?= esc($ev['venue']) ?>, <?= esc($ev['city']) ?></div>
                        </td>
                        <td class="small">
                            <div><strong><?= (int) $ev['total_sold'] ?></strong> terjual / <?= (int) $ev['total_quota'] ?></div>
                            <div class="text-muted" style="font-size:0.74rem;"><?= (int) $ev['ticket_type_count'] ?> jenis &bull; Sisa <?= $avail ?></div>
                        </td>
                        <td>
                            <span class="badge-soft <?= status_badge_class($ev['status']) ?>"><?= status_label_id($ev['status']) ?></span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?= site_url($portalPrefix . '/events/' . $ev['id'] . '/tickets') ?>" class="btn btn-sm btn-tk-accent" title="Kelola Tiket & Petugas">
                                <i class="bi bi-ticket-perforated"></i> Tiket
                            </a>
                            <a href="<?= site_url($portalPrefix . '/events/' . $ev['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary" title="Edit Acara">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?= site_url($portalPrefix . '/events/' . $ev['id'] . '/status') ?>" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <?php if ($ev['status'] === 'published'): ?>
                                    <input type="hidden" name="status" value="archived">
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="Arsipkan Acara"><i class="bi bi-archive"></i></button>
                                <?php else: ?>
                                    <input type="hidden" name="status" value="published">
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Publikasikan Acara"><i class="bi bi-send-check"></i></button>
                                <?php endif; ?>
                            </form>
                            <a href="<?= site_url('events/' . $ev['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Pratinjau">
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <form action="<?= site_url($portalPrefix . '/events/' . $ev['id'] . '/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus acara ini secara permanen dari daftar aktif?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Acara"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

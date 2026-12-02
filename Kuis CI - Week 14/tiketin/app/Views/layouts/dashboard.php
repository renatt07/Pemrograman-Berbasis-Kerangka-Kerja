<?php
$prefix    = $portalPrefix ?? 'admin';
$active    = $activeNav ?? 'dashboard';
$role      = (string) session()->get('role');
$userName  = (string) session()->get('name');
$roleDisp  = (string) session()->get('role_display');
$isAdmin   = $role === 'admin';
$isOfficer = $prefix === 'officer' || $role === 'officer';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Management Portal — TIKETIN') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/tiketin.css') ?>" rel="stylesheet">
</head>
<body>

<div class="tk-admin-shell">
    <!-- Desktop Sidebar -->
    <aside class="tk-sidebar d-none d-lg-flex">
        <div class="tk-sidebar-brand d-flex align-items-center justify-content-between">
            <a href="<?= site_url($prefix . '/dashboard') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="tk-brand-mark" style="background: linear-gradient(135deg, #2563EB, #F59E0B);">
                    <i class="bi bi-ticket-perforated-fill"></i>
                </span>
                <div>
                    <div class="font-display fw-bold text-white lh-1 fs-5">TIKET<span style="color:#F59E0B;">IN</span></div>
                    <div style="font-size:0.68rem; color:rgba(255,255,255,0.65); letter-spacing:0.06em;" class="text-uppercase mt-1">
                        <?= esc($roleDisp ?: ucfirst($role)) ?> Portal
                    </div>
                </div>
            </a>
        </div>

        <nav class="flex-grow-1 pb-4">
            <div class="tk-sidebar-label">Ringkasan</div>
            <a href="<?= site_url($prefix . '/dashboard') ?>" class="tk-sidebar-link <?= $active === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i><span>Dashboard</span>
            </a>

            <?php if (! $isOfficer): ?>
                <div class="tk-sidebar-label">Manajemen Acara</div>
                <?php if ($isAdmin && $prefix === 'admin'): ?>
                    <a href="<?= site_url('admin/users') ?>" class="tk-sidebar-link <?= $active === 'users' ? 'active' : '' ?>">
                        <i class="bi bi-people"></i><span>Data Pengguna</span>
                    </a>
                    <a href="<?= site_url('admin/categories') ?>" class="tk-sidebar-link <?= $active === 'categories' ? 'active' : '' ?>">
                        <i class="bi bi-tags"></i><span>Kategori Acara</span>
                    </a>
                <?php endif; ?>
                <a href="<?= site_url($prefix . '/events') ?>" class="tk-sidebar-link <?= $active === 'events' ? 'active' : '' ?>">
                    <i class="bi bi-calendar2-event"></i><span>Acara & Tiket</span>
                </a>

                <div class="tk-sidebar-label">Transaksi & Tiket</div>
                <a href="<?= site_url($prefix . '/bookings') ?>" class="tk-sidebar-link <?= $active === 'bookings' ? 'active' : '' ?>">
                    <i class="bi bi-receipt-cutoff"></i><span>Pemesanan</span>
                </a>
                <a href="<?= site_url($prefix . '/payments') ?>" class="tk-sidebar-link <?= $active === 'payments' ? 'active' : '' ?>">
                    <i class="bi bi-credit-card-2-front"></i><span>Pembayaran</span>
                </a>
                <a href="<?= site_url($prefix . '/tickets') ?>" class="tk-sidebar-link <?= $active === 'etickets' ? 'active' : '' ?>">
                    <i class="bi bi-ticket-detailed"></i><span>E-Tickets</span>
                </a>
            <?php endif; ?>

            <div class="tk-sidebar-label">Operasional Gate</div>
            <a href="<?= site_url($prefix . '/checkin') ?>" class="tk-sidebar-link <?= $active === 'checkin' ? 'active' : '' ?>">
                <i class="bi bi-qr-code-scan"></i><span>Validasi QR & Check-in</span>
            </a>

            <?php if (! $isOfficer): ?>
                <div class="tk-sidebar-label">Analitik & Sistem</div>
                <a href="<?= site_url($prefix . '/reports') ?>" class="tk-sidebar-link <?= $active === 'reports' ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-bar-graph"></i><span>Laporan (PDF/Excel)</span>
                </a>
            <?php endif; ?>

            <a href="<?= site_url($prefix . '/settings') ?>" class="tk-sidebar-link <?= $active === 'settings' ? 'active' : '' ?>">
                <i class="bi bi-sliders"></i><span>Pengaturan & Audit</span>
            </a>
        </nav>

        <div class="p-3 border-top border-white border-opacity-10">
            <a href="<?= site_url('/') ?>" class="btn btn-sm btn-outline-light w-100 rounded-3 mb-2">
                <i class="bi bi-globe2 me-1"></i>Lihat Storefront Publik
            </a>
            <form action="<?= site_url('logout') ?>" method="POST" class="m-0">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-danger bg-opacity-75 w-100 rounded-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" style="background: var(--tk-primary-deep) !important; width: 270px;">
        <div class="offcanvas-header border-bottom border-white border-opacity-10">
            <span class="font-display fw-bold fs-5 text-white">TIKET<span style="color:#F59E0B;">IN</span></span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-2">
            <a href="<?= site_url($prefix . '/dashboard') ?>" class="tk-sidebar-link <?= $active === 'dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i>Dashboard</a>
            <?php if (! $isOfficer): ?>
                <?php if ($isAdmin && $prefix === 'admin'): ?>
                    <a href="<?= site_url('admin/users') ?>" class="tk-sidebar-link <?= $active === 'users' ? 'active' : '' ?>"><i class="bi bi-people"></i>Data Pengguna</a>
                    <a href="<?= site_url('admin/categories') ?>" class="tk-sidebar-link <?= $active === 'categories' ? 'active' : '' ?>"><i class="bi bi-tags"></i>Kategori Acara</a>
                <?php endif; ?>
                <a href="<?= site_url($prefix . '/events') ?>" class="tk-sidebar-link <?= $active === 'events' ? 'active' : '' ?>"><i class="bi bi-calendar2-event"></i>Acara & Tiket</a>
                <a href="<?= site_url($prefix . '/bookings') ?>" class="tk-sidebar-link <?= $active === 'bookings' ? 'active' : '' ?>"><i class="bi bi-receipt-cutoff"></i>Pemesanan</a>
                <a href="<?= site_url($prefix . '/payments') ?>" class="tk-sidebar-link <?= $active === 'payments' ? 'active' : '' ?>"><i class="bi bi-credit-card-2-front"></i>Pembayaran</a>
                <a href="<?= site_url($prefix . '/tickets') ?>" class="tk-sidebar-link <?= $active === 'etickets' ? 'active' : '' ?>"><i class="bi bi-ticket-detailed"></i>E-Tickets</a>
            <?php endif; ?>
            <a href="<?= site_url($prefix . '/checkin') ?>" class="tk-sidebar-link <?= $active === 'checkin' ? 'active' : '' ?>"><i class="bi bi-qr-code-scan"></i>Validasi QR</a>
            <?php if (! $isOfficer): ?>
                <a href="<?= site_url($prefix . '/reports') ?>" class="tk-sidebar-link <?= $active === 'reports' ? 'active' : '' ?>"><i class="bi bi-file-earmark-bar-graph"></i>Laporan</a>
            <?php endif; ?>
            <a href="<?= site_url($prefix . '/settings') ?>" class="tk-sidebar-link <?= $active === 'settings' ? 'active' : '' ?>"><i class="bi bi-sliders"></i>Pengaturan</a>
            <hr class="border-white border-opacity-10 my-3">
            <a href="<?= site_url('/') ?>" class="btn btn-sm btn-outline-light w-100 rounded-3 mb-2">
                <i class="bi bi-globe2 me-1"></i>Lihat Storefront Publik
            </a>
            <form action="<?= site_url('logout') ?>" method="POST" class="m-0">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-danger bg-opacity-75 w-100 rounded-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Area -->
    <div class="tk-admin-main">
        <header class="tk-admin-topbar d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light btn-sm border d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h6 class="mb-0 fw-bold text-dark"><?= esc($pageHeading ?? str_replace(' — TIKETIN', '', (string) ($title ?? 'Dashboard'))) ?></h6>
                    <div class="text-muted" style="font-size:0.75rem;">
                        <?= format_date_id(date('Y-m-d'), true) ?> &bull; <?= esc($roleDisp ?: ucfirst($role)) ?>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <a href="<?= site_url($prefix . '/checkin') ?>" class="btn btn-tk-accent btn-sm d-none d-md-inline-flex align-items-center gap-1 px-3 text-nowrap">
                    <i class="bi bi-qr-code-scan"></i><span>Scan QR</span>
                </a>
                <div class="d-flex align-items-center gap-2 bg-light border rounded-pill ps-2 pe-3 py-1">
                    <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width:28px;height:28px;font-size:0.78rem;">
                        <?= esc(strtoupper(substr($userName ?: 'U', 0, 1))) ?>
                    </span>
                    <div class="d-none d-sm-block lh-1">
                        <div class="fw-semibold text-dark" style="font-size:0.8rem;"><?= esc($userName) ?></div>
                        <div class="text-muted" style="font-size:0.68rem;"><?= esc(ucfirst($role)) ?></div>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-3 p-lg-4 flex-grow-1">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-3 alert-dismissible fade show d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-check-circle-fill"></i>
                    <span class="small fw-medium"><?= esc(session()->getFlashdata('success')) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-3 alert-dismissible fade show d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                    <span class="small fw-medium"><?= esc(session()->getFlashdata('error')) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (is_array(session()->getFlashdata('errors'))): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-3 alert-dismissible fade show mb-3">
                    <div class="fw-semibold small mb-1">Terdapat kesalahan validasi:</div>
                    <ul class="small mb-0 ps-3">
                        <?php foreach (session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (window.jQuery && $.fn.DataTable) {
        $('.js-datatable').DataTable({
            pageLength: 10,
            order: [],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ baris',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoEmpty: 'Belum ada data',
                zeroRecords: 'Tidak ada data yang cocok',
                paginate: { previous: '‹', next: '›' }
            }
        });
    }
});
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>

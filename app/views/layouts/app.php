<?php
/** @var string $content */
$u = user();
$r = (string)($_GET['r'] ?? 'dashboard');
$isActive = static function (array $routes) use ($r): string {
    foreach ($routes as $x) {
        if ($r === $x || str_starts_with($r, $x . '/')) {
            return ' active';
        }
    }
    return '';
};
$menu = [];
$menu[] = ['Utama', null, null];
$menu[] = ['Dashboard', ['dashboard'], 'speedometer2'];
if (has_role('siswa')) {
    $menu[] = ['Kehadiran Saya', ['saya/absensi'], 'calendar-check'];
    $menu[] = ['Tagihan & Pembayaran', ['saya/tagihan'], 'wallet2'];
}
if (can('induk.lihat')) {
    $menu[] = ['Data Induk', null, null];
    $menu[] = ['Siswa', ['siswa'], 'mortarboard'];
    $menu[] = ['Guru & Pegawai', ['guru'], 'person-badge'];
    $menu[] = ['Kelas / Rombel', ['kelas'], 'door-open'];
    $menu[] = ['Mata Pelajaran', ['mapel'], 'book'];
    if (can('induk.kelola')) {
        $menu[] = ['Tahun Ajaran', ['tahun'], 'calendar3'];
    }
}
if (can('absensi.siswa') || can('absensi.rekap') || has_role('guru')) {
    $menu[] = ['Absensi', null, null];
    if (can('absensi.siswa')) {
        $menu[] = ['Absensi Siswa', ['absensi/siswa'], 'clipboard-check'];
    }
    if (can('absensi.guru')) {
        $menu[] = ['Absensi Guru', ['absensi/guru'], 'person-check'];
    }
    if (can('absensi.rekap')) {
        $menu[] = ['Rekap Absensi Siswa', ['absensi/rekap'], 'table'];
        $menu[] = ['Rekap Absensi Guru', ['absensi/rekap-guru'], 'calendar-week'];
    }
}
if (can('keuangan.lihat')) {
    $menu[] = ['Keuangan', null, null];
    if (can('keuangan.kelola')) {
        $menu[] = ['Pembayaran Siswa', ['keuangan/bayar'], 'cash-coin'];
    }
    $menu[] = ['Tagihan', ['keuangan/tagihan'], 'receipt'];
    $menu[] = ['Riwayat Pembayaran', ['keuangan/riwayat', 'keuangan/kuitansi'], 'clock-history'];
    $menu[] = ['Kas Umum', ['keuangan/kas'], 'journal-text'];
    $menu[] = ['Laporan Keuangan', ['keuangan/laporan'], 'graph-up'];
    $menu[] = ['Tunggakan', ['keuangan/tunggakan'], 'exclamation-diamond'];
    if (can('keuangan.kelola')) {
        $menu[] = ['Jenis Pembayaran', ['keuangan/jenis'], 'tags'];
    }
}
if (has_role('admin')) {
    $menu[] = ['Administrasi', null, null];
    $menu[] = ['Pengguna', ['pengguna'], 'people'];
    $menu[] = ['Pengaturan', ['pengaturan'], 'gear'];
    $menu[] = ['Log Aktivitas', ['log'], 'list-check'];
}
$ta = tahun_aktif();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($title ?? 'Dashboard') . ' · ' . app_name()) ?></title>
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<a href="#main" class="visually-hidden-focusable skip-link">Lewati ke konten</a>
<div class="app-shell">
    <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Menu utama">
        <div class="sidebar-brand">
            <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
            <div class="lh-sm min-w-0">
                <div class="fw-semibold"><?= e(app_name()) ?></div>
                <div class="small opacity-75 text-truncate" style="max-width: 170px"><?= e(nama_sekolah()) ?></div>
            </div>
            <button type="button" class="btn-close btn-close-white ms-auto d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup menu"></button>
        </div>
        <nav class="sidebar-nav">
            <?php foreach ($menu as $m): ?>
                <?php if ($m[1] === null): ?>
                    <div class="nav-heading"><?= e($m[0]) ?></div>
                <?php else: ?>
                    <?php $act = $isActive($m[1]); ?>
                    <a class="nav-link<?= $act ?>" href="<?= e(url($m[1][0])) ?>"<?= $act ? ' aria-current="page"' : '' ?>>
                        <i class="bi bi-<?= e($m[2]) ?>"></i><span><?= e($m[0]) ?></span>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
    </aside>

    <div class="main-area">
        <header class="topbar">
            <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <div class="d-none d-md-flex align-items-center gap-2 text-muted small">
                <i class="bi bi-calendar-event"></i> <?= e(tgl_hari(today())) ?>
                <?php if ($ta): ?><span class="badge rounded-pill bg-soft-primary ms-2">TA <?= e($ta['nama']) ?> · Semester <?= e(setting('semester_aktif', 'Ganjil')) ?></span><?php endif; ?>
            </div>
            <div class="dropdown ms-auto">
                <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar"><?= e(mb_strtoupper(mb_substr($u['nama'], 0, 1))) ?></span>
                    <span class="text-start lh-sm d-none d-md-block">
                        <span class="d-block small fw-semibold"><?= e($u['nama']) ?></span>
                        <span class="d-block text-muted" style="font-size: .75rem"><?= e(role_label($u['role'])) ?></span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?= e(url('profil')) ?>"><i class="bi bi-person-circle me-2"></i>Profil &amp; Kata Sandi</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="post" action="<?= e(url('logout')) ?>">
                            <?= csrf_field() ?>
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main id="main" class="content">
            <?php foreach (flashes() as [$type, $msg]): ?>
                <div class="alert alert-<?= e($type) ?> alert-dismissible fade show" role="<?= $type === 'danger' ? 'alert' : 'status' ?>">
                    <?= e($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endforeach; ?>
            <?= $content ?>
        </main>
        <footer class="app-footer">&copy; <?= date('Y') ?> <?= e(nama_sekolah()) ?> · <?= e(app_name()) ?> v<?= APP_VERSION ?></footer>
    </div>
</div>
<script src="<?= asset('vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>

<div class="page-header">
    <div><h1>Pengguna</h1><p class="subtitle">Akun aplikasi dan hak aksesnya</p></div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalAkunSiswa"><i class="bi bi-people"></i> Buat Akun Siswa Massal</button>
        <a class="btn btn-primary" href="<?= e(url('pengguna/form')) ?>"><i class="bi bi-person-plus"></i> Tambah Pengguna</a>
    </div>
</div>

<div class="row g-2 mb-3">
    <?php foreach (ROLES as $r => $l): ?>
        <div class="col-6 col-md-4 col-xl-2">
            <a class="card stat-card h-100 <?= query('role') === $r ? 'border-primary' : '' ?>" href="<?= e(url('pengguna', ['role' => query('role') === $r ? null : $r])) ?>">
                <div class="card-body py-2"><div class="stat-value"><?= angka($jumlah[$r] ?? 0) ?></div><div class="stat-label"><?= e($l) ?></div></div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="pengguna">
    <input type="hidden" name="role" value="<?= e(query('role')) ?>">
    <div class="col-md-6"><label class="form-label small" for="q">Cari</label><input type="search" class="form-control" id="q" name="q" value="<?= e(query('q')) ?>" placeholder="Nama pengguna atau nama"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search"></i> Cari</button></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Nama pengguna</th><th>Nama</th><th>Role</th><th>Tertaut ke</th><th>Terakhir masuk</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($pg['rows'] as $u): ?>
                <tr class="<?= $u['aktif'] ? '' : 'text-muted' ?>">
                    <td><code><?= e($u['username']) ?></code></td>
                    <td><?= e($u['nama']) ?></td>
                    <td><?= e(role_label($u['role'])) ?></td>
                    <td class="small"><?= $u['guru'] ? 'Guru: ' . e($u['guru']) : ($u['nis'] ? 'Siswa NIS ' . e($u['nis']) . ' (' . e($u['kelas'] ?? '-') . ')' : '-') ?></td>
                    <td class="small"><?= e(tgl($u['last_login'], true)) ?></td>
                    <td><?= $u['aktif'] ? badge('Aktif', 'success') : badge('Nonaktif', 'secondary') ?><?= $u['wajib_ganti_password'] ? ' ' . badge('Sandi awal', 'warning') : '' ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-light" href="<?= e(url('pengguna/form', ['id' => $u['id']])) ?>" title="Ubah"><i class="bi bi-pencil"></i></a>
                        <?php if ((int)$u['id'] !== uid()): ?>
                            <form class="d-inline" method="post" action="<?= e(url('pengguna/hapus')) ?>" data-confirm="Hapus akun <?= e($u['username']) ?>?">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $u['id'] ?>"><button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?= pager($pg) ?></div>
</div>

<div class="card mt-3">
    <div class="card-header">Hak Akses per Role</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0 text-center">
            <thead><tr><th class="text-start">Fitur</th><?php foreach (ROLES as $l): ?><th><?= e($l) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
            <?php
            $fitur = [
                'induk.lihat' => 'Lihat data induk (siswa, guru, kelas, mapel)', 'induk.kelola' => 'Kelola data induk & tahun ajaran',
                'absensi.siswa' => 'Input absensi siswa', 'absensi.guru' => 'Input absensi guru', 'absensi.rekap' => 'Rekap absensi',
                'keuangan.lihat' => 'Lihat keuangan & laporan', 'keuangan.kelola' => 'Kelola pembayaran, tagihan, kas',
                'pengguna' => 'Kelola pengguna', 'pengaturan' => 'Pengaturan sekolah',
            ];
            foreach ($fitur as $k => $l): ?>
                <tr><td class="text-start"><?= e($l) ?></td><?php foreach (array_keys(ROLES) as $r): ?><td><?= in_array($r, HAK_AKSES[$k], true) ? '<i class="bi bi-check-lg text-success" aria-label="ya"></i>' : '<span class="text-muted" aria-label="tidak">–</span>' ?></td><?php endforeach; ?></tr>
            <?php endforeach; ?>
            <tr><td class="text-start">Presensi mandiri, absen kelas perwalian</td><?php foreach (array_keys(ROLES) as $r): ?><td><?= $r === 'guru' ? '<i class="bi bi-check-lg text-success"></i>' : '<span class="text-muted">–</span>' ?></td><?php endforeach; ?></tr>
            <tr><td class="text-start">Portal kehadiran & tagihan pribadi</td><?php foreach (array_keys(ROLES) as $r): ?><td><?= $r === 'siswa' ? '<i class="bi bi-check-lg text-success"></i>' : '<span class="text-muted">–</span>' ?></td><?php endforeach; ?></tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalAkunSiswa" tabindex="-1" aria-labelledby="modalAkunSiswaJudul" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="<?= e(url('pengguna/akun-siswa')) ?>">
            <?= csrf_field() ?>
            <div class="modal-header"><h2 class="modal-title h5" id="modalAkunSiswaJudul">Buat Akun Siswa Massal</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">
                <p class="small text-muted">Akun dibuat untuk siswa aktif yang belum memiliki akun. <strong>Nama pengguna dan kata sandi awal = NIS</strong>; siswa/orang tua wajib mengganti kata sandi saat pertama masuk.</p>
                <label class="small mb-2"><input type="checkbox" class="form-check-input" data-check-all=".cek-akun"> pilih semua</label>
                <?php foreach ($kelas as $k): ?>
                    <div class="form-check"><input class="form-check-input cek-akun" type="checkbox" name="kelas[]" value="<?= $k['id'] ?>" id="ak<?= $k['id'] ?>"<?= $k['tanpa_akun'] ? '' : ' disabled' ?>>
                        <label class="form-check-label" for="ak<?= $k['id'] ?>"><?= e($k['nama']) ?> <span class="text-muted small">(<?= $k['tanpa_akun'] ?> siswa belum punya akun)</span></label></div>
                <?php endforeach; ?>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary"><i class="bi bi-people"></i> Buat Akun</button></div>
        </form>
    </div>
</div>

<div class="page-header">
    <div>
        <h1>Data Siswa</h1>
        <p class="subtitle">Data induk peserta didik</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="<?= e(url('siswa/ekspor', $_GET)) ?>"><i class="bi bi-download"></i> Ekspor CSV</a>
        <?php if (can('induk.kelola')): ?>
            <a class="btn btn-outline-secondary" href="<?= e(url('siswa/impor')) ?>"><i class="bi bi-upload"></i> Impor</a>
            <a class="btn btn-outline-secondary" href="<?= e(url('siswa/pindah')) ?>"><i class="bi bi-arrow-left-right"></i> Kenaikan / Pindah Kelas</a>
            <a class="btn btn-primary" href="<?= e(url('siswa/form', ['kelas' => query('kelas')])) ?>"><i class="bi bi-plus-lg"></i> Tambah Siswa</a>
        <?php endif; ?>
    </div>
</div>

<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="siswa">
    <div class="col-md-4">
        <label class="form-label small" for="q">Cari</label>
        <input type="search" class="form-control" id="q" name="q" value="<?= e(query('q')) ?>" placeholder="Nama, NIS, atau NISN">
    </div>
    <div class="col-md-3">
        <label class="form-label small" for="kelas">Kelas</label>
        <select class="form-select" id="kelas" name="kelas">
            <option value="">Semua kelas</option>
            <?php foreach ($kelas as $k): ?><option value="<?= $k['id'] ?>"<?= selected(query('kelas'), $k['id']) ?>><?= e($k['nama']) ?></option><?php endforeach; ?>
            <option value="none"<?= selected(query('kelas'), 'none') ?>>(Belum ada kelas)</option>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label small" for="status">Status</label>
        <select class="form-select" id="status" name="status">
            <?php foreach (STATUS_SISWA as $k => [$l]): ?><option value="<?= $k ?>"<?= selected(query('status', 'aktif'), $k) ?>><?= e($l) ?></option><?php endforeach; ?>
            <option value="semua"<?= selected(query('status'), 'semua') ?>>Semua</option>
        </select>
    </div>
    <div class="col-md-1">
        <label class="form-label small" for="jk">L/P</label>
        <select class="form-select" id="jk" name="jk"><option value="">-</option><option<?= selected(query('jk'), 'L') ?>>L</option><option<?= selected(query('jk'), 'P') ?>>P</option></select>
    </div>
    <div class="col-md-2 d-flex gap-2">
        <button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Tampilkan</button>
        <a class="btn btn-light" href="<?= e(url('siswa')) ?>" title="Atur ulang"><i class="bi bi-x-lg"></i></a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>#</th><th>NIS / NISN</th><th>Nama</th><th>L/P</th><th>Kelas</th><th>Tempat, Tgl Lahir</th><th>Orang Tua</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php if (!$pg['rows']): ?>
                <tr><td colspan="9"><div class="empty-state"><i class="bi bi-people"></i>Tidak ada data siswa.</div></td></tr>
            <?php endif; ?>
            <?php foreach ($pg['rows'] as $i => $s): ?>
                <tr>
                    <td class="text-muted"><?= $pg['offset'] + $i + 1 ?></td>
                    <td><span class="fw-semibold"><?= e($s['nis']) ?></span><div class="small text-muted"><?= e($s['nisn'] ?? '') ?></div></td>
                    <td><a href="<?= e(url('siswa/lihat', ['id' => $s['id']])) ?>" class="fw-semibold text-decoration-none"><?= e($s['nama']) ?></a></td>
                    <td><?= e($s['jk']) ?></td>
                    <td><?= e($s['kelas'] ?? '-') ?></td>
                    <td class="small"><?= e(($s['tempat_lahir'] ?? '-') . ', ' . tgl_pendek($s['tgl_lahir'])) ?></td>
                    <td class="small"><?= e($s['nama_ayah'] ?? '-') ?><div class="text-muted"><?= e($s['hp_ortu'] ?? '') ?></div></td>
                    <td><?= status_badge(STATUS_SISWA, $s['status']) ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-light" href="<?= e(url('siswa/lihat', ['id' => $s['id']])) ?>" title="Detail"><i class="bi bi-eye"></i></a>
                        <?php if (can('induk.kelola')): ?>
                            <a class="btn btn-sm btn-light" href="<?= e(url('siswa/form', ['id' => $s['id']])) ?>" title="Ubah"><i class="bi bi-pencil"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?= pager($pg) ?></div>
</div>

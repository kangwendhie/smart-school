<div class="page-header">
    <div>
        <h1>Guru &amp; Pegawai</h1>
        <p class="subtitle">Data induk pendidik dan tenaga kependidikan</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="<?= e(url('guru/ekspor')) ?>"><i class="bi bi-download"></i> Ekspor CSV</a>
        <?php if (can('induk.kelola')): ?>
            <a class="btn btn-outline-secondary" href="<?= e(url('guru/impor')) ?>"><i class="bi bi-upload"></i> Impor</a>
            <a class="btn btn-primary" href="<?= e(url('guru/form')) ?>"><i class="bi bi-plus-lg"></i> Tambah</a>
        <?php endif; ?>
    </div>
</div>

<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="guru">
    <div class="col-md-5"><label class="form-label small" for="q">Cari</label><input type="search" class="form-control" id="q" name="q" value="<?= e(query('q')) ?>" placeholder="Nama, NIP, NUPTK, jabatan"></div>
    <div class="col-md-3"><label class="form-label small" for="status">Status kepegawaian</label>
        <select class="form-select" id="status" name="status"><option value="">Semua</option>
            <?php foreach (STATUS_PEGAWAI as $s): ?><option<?= selected(query('status'), $s) ?>><?= e($s) ?></option><?php endforeach; ?>
        </select></div>
    <div class="col-md-2"><label class="form-label small" for="aktif">Keaktifan</label>
        <select class="form-select" id="aktif" name="aktif"><option value="1">Aktif</option><option value="0"<?= selected(query('aktif'), '0') ?>>Nonaktif</option><option value="semua"<?= selected(query('aktif'), 'semua') ?>>Semua</option></select></div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Tampilkan</button></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>#</th><th>Nama</th><th>NIP / NUPTK</th><th>L/P</th><th>Jabatan / Tugas</th><th>Status</th><th>Wali kelas</th><th>No. HP</th><th></th></tr></thead>
            <tbody>
            <?php if (!$pg['rows']): ?><tr><td colspan="9"><div class="empty-state"><i class="bi bi-person-badge"></i>Belum ada data.</div></td></tr><?php endif; ?>
            <?php foreach ($pg['rows'] as $i => $g): ?>
                <tr class="<?= $g['aktif'] ? '' : 'text-muted' ?>">
                    <td class="text-muted"><?= $pg['offset'] + $i + 1 ?></td>
                    <td><a class="fw-semibold text-decoration-none" href="<?= e(url('guru/lihat', ['id' => $g['id']])) ?>"><?= e($g['nama']) ?></a><?= $g['aktif'] ? '' : ' ' . badge('Nonaktif', 'secondary') ?></td>
                    <td class="small"><?= e($g['nip'] ?? '-') ?><div class="text-muted"><?= e($g['nuptk'] ?? '') ?></div></td>
                    <td><?= e($g['jk']) ?></td>
                    <td><?= e($g['jabatan'] ?? '-') ?></td>
                    <td><?= e($g['status_pegawai'] ?? '-') ?></td>
                    <td><?= e($g['wali_kelas'] ?? '-') ?></td>
                    <td class="small"><?= e($g['hp'] ?? '-') ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-light" href="<?= e(url('guru/lihat', ['id' => $g['id']])) ?>" title="Detail"><i class="bi bi-eye"></i></a>
                        <?php if (can('induk.kelola')): ?><a class="btn btn-sm btn-light" href="<?= e(url('guru/form', ['id' => $g['id']])) ?>" title="Ubah"><i class="bi bi-pencil"></i></a><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?= pager($pg) ?></div>
</div>

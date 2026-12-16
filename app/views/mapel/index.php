<div class="page-header">
    <div><h1>Mata Pelajaran</h1><p class="subtitle">Daftar mata pelajaran dan guru pengampu</p></div>
    <?php if (can('induk.kelola')): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalMapel" data-title="Tambah Mata Pelajaran"><i class="bi bi-plus-lg"></i> Tambah</button>
    <?php endif; ?>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Kode</th><th>Mata pelajaran</th><th>Kelompok</th><th>Guru pengampu</th><th></th></tr></thead>
            <tbody>
            <?php if (!$rows): ?><tr><td colspan="5"><div class="empty-state"><i class="bi bi-book"></i>Belum ada mata pelajaran.</div></td></tr><?php endif; ?>
            <?php foreach ($rows as $m): ?>
                <tr>
                    <td class="fw-semibold"><?= e($m['kode']) ?></td>
                    <td><?= e($m['nama']) ?></td>
                    <td><?= e($m['kelompok'] ?? '-') ?></td>
                    <td><?= e($m['guru'] ?? '-') ?></td>
                    <td class="text-end text-nowrap">
                        <?php if (can('induk.kelola')): ?>
                            <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalMapel" data-title="Ubah Mata Pelajaran"
                                data-edit="<?= e(json_encode(['id' => $m['id'], 'kode' => $m['kode'], 'nama' => $m['nama'], 'kelompok' => $m['kelompok'], 'guru_id' => $m['guru_id']])) ?>" title="Ubah"><i class="bi bi-pencil"></i></button>
                            <form class="d-inline" method="post" action="<?= e(url('mapel/hapus')) ?>" data-confirm="Hapus mata pelajaran <?= e($m['nama']) ?>?">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $m['id'] ?>">
                                <button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (can('induk.kelola')): ?>
<div class="modal fade" id="modalMapel" tabindex="-1" aria-labelledby="modalMapelJudul" aria-hidden="true" data-modal-form>
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="<?= e(url('mapel/simpan')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="" data-reset>
            <div class="modal-header"><h2 class="modal-title h5" id="modalMapelJudul" data-default="Tambah Mata Pelajaran">Tambah Mata Pelajaran</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body row g-3">
                <div class="col-4"><label class="form-label" for="m_kode">Kode *</label><input class="form-control" id="m_kode" name="kode" required maxlength="15"></div>
                <div class="col-8"><label class="form-label" for="m_kelompok">Kelompok</label><input class="form-control" id="m_kelompok" name="kelompok" maxlength="40" list="kelompokList" placeholder="Umum / Muatan Lokal / Kejuruan">
                    <datalist id="kelompokList"><option value="Umum"><option value="Muatan Lokal"><option value="Kejuruan"><option value="Pilihan"></datalist></div>
                <div class="col-12"><label class="form-label" for="m_nama">Nama mata pelajaran *</label><input class="form-control" id="m_nama" name="nama" required maxlength="100"></div>
                <div class="col-12"><label class="form-label" for="m_guru">Guru pengampu</label>
                    <select class="form-select" id="m_guru" name="guru_id"><option value="">-</option>
                        <?php foreach ($guru as $g): ?><option value="<?= $g['id'] ?>"><?= e($g['nama']) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button></div>
        </form>
    </div>
</div>
<?php endif; ?>

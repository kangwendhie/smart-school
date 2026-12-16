<div class="page-header">
    <div><h1>Tahun Ajaran</h1><p class="subtitle">Tahun ajaran aktif dipakai untuk tagihan dan rekap. Semester aktif: <strong><?= e(setting('semester_aktif', 'Ganjil')) ?></strong></p></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTahun" data-title="Tambah Tahun Ajaran"><i class="bi bi-plus-lg"></i> Tambah</button>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Tahun ajaran</th><th>Mulai</th><th>Selesai</th><th>Status</th><th class="num">Tagihan</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $t): ?>
                <tr>
                    <td class="fw-semibold"><?= e($t['nama']) ?></td>
                    <td><?= e(tgl($t['tgl_mulai'])) ?></td>
                    <td><?= e(tgl($t['tgl_selesai'])) ?></td>
                    <td><?= $t['aktif'] ? badge('Aktif', 'success') : '<span class="text-muted">-</span>' ?></td>
                    <td class="num"><?= angka($t['jml_tagihan']) ?></td>
                    <td class="text-end text-nowrap">
                        <form class="d-inline-flex gap-1" method="post" action="<?= e(url('tahun/aktifkan')) ?>">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $t['id'] ?>">
                            <select class="form-select form-select-sm" name="semester" aria-label="Semester" style="width:auto">
                                <option<?= selected(setting('semester_aktif'), 'Ganjil') ?>>Ganjil</option><option<?= selected(setting('semester_aktif'), 'Genap') ?>>Genap</option>
                            </select>
                            <button class="btn btn-sm btn-outline-primary text-nowrap"><i class="bi bi-check2-circle"></i> Jadikan aktif</button>
                        </form>
                        <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalTahun" data-title="Ubah Tahun Ajaran"
                            data-edit="<?= e(json_encode(['id' => $t['id'], 'nama' => $t['nama'], 'tgl_mulai' => $t['tgl_mulai'], 'tgl_selesai' => $t['tgl_selesai']])) ?>" title="Ubah"><i class="bi bi-pencil"></i></button>
                        <form class="d-inline" method="post" action="<?= e(url('tahun/hapus')) ?>" data-confirm="Hapus tahun ajaran <?= e($t['nama']) ?>?">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $t['id'] ?>">
                            <button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTahun" tabindex="-1" aria-labelledby="modalTahunJudul" aria-hidden="true" data-modal-form>
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="<?= e(url('tahun/simpan')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="" data-reset>
            <div class="modal-header"><h2 class="modal-title h5" id="modalTahunJudul" data-default="Tambah Tahun Ajaran">Tambah Tahun Ajaran</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body row g-3">
                <div class="col-12"><label class="form-label" for="t_nama">Tahun ajaran *</label><input class="form-control" id="t_nama" name="nama" required pattern="\d{4}/\d{4}" placeholder="<?= (int)date('Y') ?>/<?= (int)date('Y') + 1 ?>"></div>
                <div class="col-6"><label class="form-label" for="t_mulai">Tanggal mulai *</label><input type="date" class="form-control" id="t_mulai" name="tgl_mulai" required></div>
                <div class="col-6"><label class="form-label" for="t_selesai">Tanggal selesai *</label><input type="date" class="form-control" id="t_selesai" name="tgl_selesai" required></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button></div>
        </form>
    </div>
</div>

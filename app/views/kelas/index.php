<div class="page-header">
    <div><h1>Kelas / Rombongan Belajar</h1><p class="subtitle">Daftar kelas beserta wali kelas dan jumlah siswa</p></div>
    <?php if (can('induk.kelola')): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalKelas" data-title="Tambah Kelas"><i class="bi bi-plus-lg"></i> Tambah Kelas</button>
    <?php endif; ?>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Kelas</th><th>Tingkat</th><th>Jurusan</th><th>Ruang</th><th>Wali kelas</th><th class="num">L</th><th class="num">P</th><th class="num">Jumlah</th><th></th></tr></thead>
            <tbody>
            <?php if (!$rows): ?><tr><td colspan="9"><div class="empty-state"><i class="bi bi-door-open"></i>Belum ada kelas.</div></td></tr><?php endif; ?>
            <?php foreach ($rows as $k): ?>
                <tr>
                    <td class="fw-semibold"><?= e($k['nama']) ?></td>
                    <td><?= e($k['tingkat']) ?></td>
                    <td><?= e($k['jurusan'] ?? '-') ?></td>
                    <td><?= e($k['ruang'] ?? '-') ?></td>
                    <td><?= e($k['wali'] ?? '-') ?></td>
                    <td class="num"><?= angka($k['jml_l']) ?></td>
                    <td class="num"><?= angka($k['jml'] - $k['jml_l']) ?></td>
                    <td class="num fw-semibold"><?= angka($k['jml']) ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-light" href="<?= e(url('siswa', ['kelas' => $k['id']])) ?>" title="Lihat siswa"><i class="bi bi-people"></i></a>
                        <?php if (can('induk.kelola')): ?>
                            <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalKelas" data-title="Ubah Kelas"
                                data-edit="<?= e(json_encode(['id' => $k['id'], 'nama' => $k['nama'], 'tingkat' => $k['tingkat'], 'jurusan' => $k['jurusan'], 'ruang' => $k['ruang'], 'wali_guru_id' => $k['wali_guru_id']])) ?>" title="Ubah"><i class="bi bi-pencil"></i></button>
                            <form class="d-inline" method="post" action="<?= e(url('kelas/hapus')) ?>" data-confirm="Hapus kelas <?= e($k['nama']) ?>?">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $k['id'] ?>">
                                <button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <?php if ($rows): ?>
                <tfoot><tr class="fw-semibold"><td colspan="5">Total</td><td class="num"><?= angka(array_sum(array_column($rows, 'jml_l'))) ?></td><td class="num"><?= angka(array_sum(array_column($rows, 'jml')) - array_sum(array_column($rows, 'jml_l'))) ?></td><td class="num"><?= angka(array_sum(array_column($rows, 'jml'))) ?></td><td></td></tr></tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php if (can('induk.kelola')): ?>
<div class="modal fade" id="modalKelas" tabindex="-1" aria-labelledby="modalKelasJudul" aria-hidden="true" data-modal-form>
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="<?= e(url('kelas/simpan')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="" data-reset>
            <div class="modal-header"><h2 class="modal-title h5" id="modalKelasJudul" data-default="Tambah Kelas">Tambah Kelas</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body row g-3">
                <div class="col-8"><label class="form-label" for="k_nama">Nama kelas *</label><input class="form-control" id="k_nama" name="nama" required maxlength="30" placeholder="mis. VII A"></div>
                <div class="col-4"><label class="form-label" for="k_tingkat">Tingkat *</label><input type="number" class="form-control" id="k_tingkat" name="tingkat" min="1" max="13" required value="7"></div>
                <div class="col-8"><label class="form-label" for="k_jurusan">Jurusan / program</label><input class="form-control" id="k_jurusan" name="jurusan" maxlength="60" placeholder="opsional (SMA/SMK)"></div>
                <div class="col-4"><label class="form-label" for="k_ruang">Ruang</label><input class="form-control" id="k_ruang" name="ruang" maxlength="30"></div>
                <div class="col-12"><label class="form-label" for="k_wali">Wali kelas</label>
                    <select class="form-select" id="k_wali" name="wali_guru_id"><option value="">-</option>
                        <?php foreach ($guru as $g): ?><option value="<?= $g['id'] ?>"><?= e($g['nama']) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button></div>
        </form>
    </div>
</div>
<?php endif; ?>

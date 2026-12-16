<div class="page-header">
    <div><h1>Absensi Siswa</h1><p class="subtitle">Input kehadiran harian per kelas</p></div>
    <?php if ($kid): ?><a class="btn btn-outline-secondary" href="<?= e(url('absensi/rekap', ['kelas' => $kid, 'bulan' => date('n', strtotime($tanggal)), 'tahun' => date('Y', strtotime($tanggal))])) ?>"><i class="bi bi-table"></i> Rekap bulan ini</a><?php endif; ?>
</div>

<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="absensi/siswa">
    <div class="col-md-4">
        <label class="form-label small" for="kelas">Kelas</label>
        <select class="form-select" id="kelas" name="kelas" required>
            <option value="">Pilih kelas…</option>
            <?php foreach ($kelas as $k): ?><option value="<?= $k['id'] ?>"<?= selected($kid, $k['id']) ?>><?= e($k['nama']) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label small" for="tanggal">Tanggal</label>
        <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= e($tanggal) ?>" max="<?= e(today()) ?>">
    </div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button></div>
</form>

<?php if (!$kelas): ?>
    <div class="alert alert-info">Anda belum ditetapkan sebagai wali kelas. Hubungi admin/tata usaha.</div>
<?php elseif ($kid): ?>
    <?php if (!hari_sekolah($tanggal)): ?>
        <div class="alert alert-warning"><i class="bi bi-calendar-x"></i> <?= e(tgl_hari($tanggal)) ?> bukan hari sekolah. Absensi tetap dapat disimpan bila ada kegiatan.</div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('absensi/siswa/simpan')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="kelas" value="<?= (int)$kid ?>">
        <input type="hidden" name="tanggal" value="<?= e($tanggal) ?>">
        <div class="card">
            <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <span><?= e(tgl_hari($tanggal)) ?> · <?= count($siswa) ?> siswa
                    <?= $sudah ? badge('Sudah diabsen', 'success') : badge('Belum diabsen', 'warning') ?></span>
                <div class="d-flex flex-wrap gap-2 small" data-absen-ringkas>
                    <?php foreach (STATUS_ABSEN as $k => [$l, $c]): ?><span class="badge text-bg-<?= $c ?>"><?= e($l) ?>: <span data-kode="<?= $k ?>">0</span></span><?php endforeach; ?>
                </div>
                <button type="button" class="btn btn-sm btn-outline-success" data-set-semua="H"><i class="bi bi-check-all"></i> Tandai semua hadir</button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover absen-table mb-0">
                    <thead><tr><th class="d-none d-md-table-cell">#</th><th class="d-none d-md-table-cell">NIS</th><th>Nama siswa</th><th>Kehadiran</th><th class="d-none d-sm-table-cell">Keterangan</th></tr></thead>
                    <tbody>
                    <?php if (!$siswa): ?><tr><td colspan="5"><div class="empty-state">Belum ada siswa aktif di kelas ini.</div></td></tr><?php endif; ?>
                    <?php foreach ($siswa as $i => $s): $cur = $s['status'] ?: 'H'; ?>
                        <tr>
                            <td class="text-muted d-none d-md-table-cell"><?= $i + 1 ?></td>
                            <td class="d-none d-md-table-cell"><?= e($s['nis']) ?></td>
                            <td class="fw-semibold"><?= e($s['nama']) ?> <span class="text-muted small">(<?= e($s['jk']) ?>)</span></td>
                            <td>
                                <div class="absen-opsi" role="radiogroup" aria-label="Kehadiran <?= e($s['nama']) ?>">
                                    <?php foreach (STATUS_ABSEN as $k => [$l, $c]): $rid = 'a' . $s['id'] . $k; ?>
                                        <input type="radio" class="btn-check" name="status[<?= $s['id'] ?>]" id="<?= $rid ?>" value="<?= $k ?>"<?= checked($cur === $k) ?> autocomplete="off">
                                        <label class="btn btn-sm btn-outline-<?= $c ?>" for="<?= $rid ?>" title="<?= e($l) ?>"><?= $k ?></label>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td class="d-none d-sm-table-cell"><input class="form-control form-control-sm" name="ket[<?= $s['id'] ?>]" value="<?= e($s['keterangan'] ?? '') ?>" maxlength="150" placeholder="opsional" aria-label="Keterangan <?= e($s['nama']) ?>"></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($siswa): ?>
                <div class="card-footer bg-white d-flex flex-wrap gap-3 align-items-center">
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan Absensi</button>
                    <span class="small text-muted">H = Hadir · T = Terlambat · S = Sakit · I = Izin · A = Alpa (tanpa keterangan)</span>
                </div>
            <?php endif; ?>
        </div>
    </form>
<?php endif; ?>

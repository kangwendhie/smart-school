<div class="page-header">
    <div><h1>Absensi Guru &amp; Pegawai</h1><p class="subtitle">Input kehadiran harian. Guru juga dapat presensi mandiri dari dashboard masing-masing.</p></div>
    <a class="btn btn-outline-secondary" href="<?= e(url('absensi/rekap-guru')) ?>"><i class="bi bi-calendar-week"></i> Rekap bulanan</a>
</div>
<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="absensi/guru">
    <div class="col-md-3"><label class="form-label small" for="tanggal">Tanggal</label><input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= e($tanggal) ?>" max="<?= e(today()) ?>"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button></div>
</form>

<form method="post" action="<?= e(url('absensi/guru/simpan')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="tanggal" value="<?= e($tanggal) ?>">
    <div class="card">
        <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <span><?= e(tgl_hari($tanggal)) ?> · <?= count($guru) ?> orang</span>
            <div class="d-flex flex-wrap gap-2 small" data-absen-ringkas>
                <?php foreach (STATUS_ABSEN_GURU as $k => [$l, $c]): ?><span class="badge text-bg-<?= $c ?>"><?= e($l) ?>: <span data-kode="<?= $k ?>">0</span></span><?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-sm btn-outline-success" data-set-semua="H"><i class="bi bi-check-all"></i> Tandai semua hadir</button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover absen-table mb-0">
                <thead><tr><th>Nama</th><th>Kehadiran</th><th>Datang</th><th>Pulang</th><th>Keterangan</th></tr></thead>
                <tbody>
                <?php foreach ($guru as $g): $cur = $g['status'] ?: 'H'; ?>
                    <tr>
                        <td><span class="fw-semibold"><?= e($g['nama']) ?></span><div class="small text-muted"><?= e($g['jabatan'] ?? '') ?></div></td>
                        <td>
                            <div class="absen-opsi" role="radiogroup" aria-label="Kehadiran <?= e($g['nama']) ?>">
                                <?php foreach (STATUS_ABSEN_GURU as $k => [$l, $c]): $rid = 'g' . $g['id'] . $k; ?>
                                    <input type="radio" class="btn-check" name="status[<?= $g['id'] ?>]" id="<?= $rid ?>" value="<?= $k ?>"<?= checked($cur === $k) ?> autocomplete="off">
                                    <label class="btn btn-sm btn-outline-<?= $c ?>" for="<?= $rid ?>" title="<?= e($l) ?>"><?= $k ?></label>
                                <?php endforeach; ?>
                            </div>
                        </td>
                        <td><input type="time" class="form-control form-control-sm" name="masuk[<?= $g['id'] ?>]" value="<?= e($g['jam_masuk'] ? substr($g['jam_masuk'], 0, 5) : '') ?>" aria-label="Jam datang <?= e($g['nama']) ?>"></td>
                        <td><input type="time" class="form-control form-control-sm" name="pulang[<?= $g['id'] ?>]" value="<?= e($g['jam_pulang'] ? substr($g['jam_pulang'], 0, 5) : '') ?>" aria-label="Jam pulang <?= e($g['nama']) ?>"></td>
                        <td><input class="form-control form-control-sm" name="ket[<?= $g['id'] ?>]" value="<?= e($g['keterangan'] ?? '') ?>" maxlength="150" aria-label="Keterangan <?= e($g['nama']) ?>"></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white d-flex flex-wrap gap-3 align-items-center">
            <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan Absensi</button>
            <span class="small text-muted">H Hadir · T Terlambat · S Sakit · I Izin · A Alpa · D Dinas luar</span>
        </div>
    </div>
</form>

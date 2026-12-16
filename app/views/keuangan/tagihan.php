<?php $kelola = can('keuangan.kelola'); ?>
<div class="page-header">
    <div><h1>Tagihan Siswa</h1><p class="subtitle">Daftar tagihan per siswa. Buat tagihan massal per kelas dan per bulan.</p></div>
    <?php if ($kelola): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBuat"><i class="bi bi-plus-lg"></i> Buat Tagihan</button>
    <?php endif; ?>
</div>

<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="keuangan/tagihan">
    <div class="col-md-2"><label class="form-label small" for="ta">Tahun ajaran</label>
        <select class="form-select" id="ta" name="ta"><?php foreach ($tahun as $t): ?><option value="<?= $t['id'] ?>"<?= selected($taId, $t['id']) ?>><?= e($t['nama']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label small" for="kelas">Kelas</label>
        <select class="form-select" id="kelas" name="kelas"><option value="">Semua</option><?php foreach ($kelas as $k): ?><option value="<?= $k['id'] ?>"<?= selected(query('kelas'), $k['id']) ?>><?= e($k['nama']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label small" for="jenis">Jenis</label>
        <select class="form-select" id="jenis" name="jenis"><option value="">Semua</option><?php foreach ($jenis as $j): ?><option value="<?= $j['id'] ?>"<?= selected(query('jenis'), $j['id']) ?>><?= e($j['nama']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-1"><label class="form-label small" for="bulan">Bulan</label>
        <select class="form-select" id="bulan" name="bulan"><option value="">-</option><?php foreach (BULAN_TA as $b): ?><option value="<?= $b ?>"<?= selected(query('bulan'), $b) ?>><?= BULAN_PENDEK[$b] ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label small" for="status">Status</label>
        <select class="form-select" id="status" name="status"><option value="">Semua</option><option value="belum_lunas"<?= selected(query('status'), 'belum_lunas') ?>>Belum lunas</option>
            <?php foreach (STATUS_TAGIHAN as $k => [$l]): ?><option value="<?= $k ?>"<?= selected(query('status'), $k) ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label small" for="q">Siswa</label><input type="search" class="form-control" id="q" name="q" value="<?= e(query('q')) ?>" placeholder="Nama / NIS"></div>
    <div class="col-md-1"><button class="btn btn-primary w-100" title="Tampilkan"><i class="bi bi-funnel"></i></button></div>
</form>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="stat-label">Total tagihan (setelah potongan)</div><div class="fs-5 fw-bold money"><?= e(rupiah($sum['tagihan'])) ?></div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="stat-label">Sudah dibayar</div><div class="fs-5 fw-bold text-success money"><?= e(rupiah($sum['terbayar'])) ?></div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="stat-label">Sisa</div><div class="fs-5 fw-bold text-danger money"><?= e(rupiah($sum['tagihan'] - $sum['terbayar'])) ?></div></div></div></div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Siswa</th><th>Kelas</th><th>Tagihan</th><th>Jatuh tempo</th><th class="num">Nominal</th><th class="num">Potongan</th><th class="num">Dibayar</th><th class="num">Sisa</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php if (!$pg['rows']): ?><tr><td colspan="10"><div class="empty-state"><i class="bi bi-receipt"></i>Tidak ada tagihan. <?= $kelola ? 'Klik "Buat Tagihan" untuk membuat tagihan massal.' : '' ?></div></td></tr><?php endif; ?>
            <?php foreach ($pg['rows'] as $t): $lewat = $t['status'] !== 'lunas' && $t['jatuh_tempo'] && $t['jatuh_tempo'] < today(); ?>
                <tr>
                    <td><a class="text-decoration-none fw-semibold" href="<?= e(url('siswa/lihat', ['id' => $t['siswa_id']])) ?>"><?= e($t['nama']) ?></a><div class="small text-muted"><?= e($t['nis']) ?></div></td>
                    <td><?= e($t['kelas'] ?? '-') ?></td>
                    <td><?= e($t['jenis']) ?><div class="small text-muted"><?= e($t['periode']) ?><?= $t['keterangan'] ? ' · ' . e($t['keterangan']) : '' ?></div></td>
                    <td class="<?= $lewat ? 'text-danger' : '' ?>"><?= e(tgl_pendek($t['jatuh_tempo'])) ?></td>
                    <td class="num"><?= e(rupiah($t['nominal'])) ?></td>
                    <td class="num"><?= $t['potongan'] > 0 ? e(rupiah($t['potongan'])) : '-' ?></td>
                    <td class="num"><?= e(rupiah($t['terbayar'])) ?></td>
                    <td class="num fw-semibold"><?= e(rupiah(Keuangan::sisa($t))) ?></td>
                    <td><?= status_badge(STATUS_TAGIHAN, $t['status']) ?></td>
                    <td class="text-end text-nowrap">
                        <?php if ($kelola): ?>
                            <?php if ($t['status'] !== 'lunas'): ?><a class="btn btn-sm btn-success" href="<?= e(url('keuangan/bayar', ['siswa' => $t['siswa_id']])) ?>" title="Bayar"><i class="bi bi-cash-coin"></i></a><?php endif; ?>
                            <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalUbah" title="Ubah / beri potongan"
                                data-edit="<?= e(json_encode(['id' => $t['id'], 'nominal' => $t['nominal'], 'potongan' => $t['potongan'], 'jatuh_tempo' => $t['jatuh_tempo'], 'keterangan' => $t['keterangan']])) ?>"
                                data-title="<?= e($t['jenis'] . ' ' . $t['periode'] . ' — ' . $t['nama']) ?>"><i class="bi bi-pencil"></i></button>
                            <?php if ((float)$t['terbayar'] == 0): ?>
                                <form class="d-inline" method="post" action="<?= e(url('keuangan/tagihan/hapus')) ?>" data-confirm="Hapus tagihan ini?">
                                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $t['id'] ?>"><button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?= pager($pg) ?></div>
</div>

<?php if ($kelola): ?>
<div class="modal fade" id="modalBuat" tabindex="-1" aria-labelledby="modalBuatJudul" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" method="post" action="<?= e(url('keuangan/tagihan/buat')) ?>">
            <?= csrf_field() ?>
            <div class="modal-header"><h2 class="modal-title h5" id="modalBuatJudul">Buat Tagihan Massal</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body row g-3">
                <div class="col-md-5"><label class="form-label" for="b_jenis">Jenis pembayaran *</label>
                    <select class="form-select" id="b_jenis" name="jenis_id" required data-jenis-select>
                        <?php foreach ($jenis as $j): if ($j['aktif']): ?><option value="<?= $j['id'] ?>" data-tipe="<?= e($j['tipe']) ?>" data-nominal="<?= e($j['nominal']) ?>"><?= e($j['nama']) ?></option><?php endif; endforeach; ?>
                    </select></div>
                <div class="col-md-3"><label class="form-label" for="b_ta">Tahun ajaran *</label>
                    <select class="form-select" id="b_ta" name="ta_id"><?php foreach ($tahun as $t): ?><option value="<?= $t['id'] ?>"<?= selected($taId, $t['id']) ?>><?= e($t['nama']) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-4"><label class="form-label" for="b_nom">Nominal per tagihan (Rp) *</label><input class="form-control input-rupiah" id="b_nom" name="nominal" required inputmode="numeric"></div>
                <div class="col-12">
                    <div class="d-flex justify-content-between"><span class="form-label">Kelas *</span>
                        <label class="small"><input type="checkbox" class="form-check-input" data-check-all=".cek-kelas"> pilih semua</label></div>
                    <div class="d-flex flex-wrap gap-3">
                        <?php foreach ($kelas as $k): ?><label class="form-check"><input class="form-check-input cek-kelas" type="checkbox" name="kelas[]" value="<?= $k['id'] ?>"> <?= e($k['nama']) ?></label><?php endforeach; ?>
                    </div>
                    <div class="form-text">Tagihan dibuat untuk semua siswa aktif di kelas terpilih. Tagihan yang sudah ada tidak dibuat ganda.</div>
                </div>
                <div class="col-12" data-bulan-box>
                    <div class="d-flex justify-content-between"><span class="form-label">Bulan</span>
                        <label class="small"><input type="checkbox" class="form-check-input" data-check-all=".cek-bulan"> pilih semua</label></div>
                    <div class="d-flex flex-wrap gap-3">
                        <?php foreach (BULAN_TA as $b): ?><label class="form-check"><input class="form-check-input cek-bulan" type="checkbox" name="bulan[]" value="<?= $b ?>"<?= checked($b === (int)date('n')) ?>> <?= BULAN[$b] ?></label><?php endforeach; ?>
                    </div>
                    <div class="mt-2" style="max-width: 220px"><label class="form-label small" for="b_tempo">Jatuh tempo setiap tanggal</label><input type="number" class="form-control form-control-sm" id="b_tempo" name="tgl_tempo" value="10" min="1" max="28"></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat Tagihan</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalUbah" tabindex="-1" aria-labelledby="modalUbahJudul" aria-hidden="true" data-modal-form>
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="<?= e(url('keuangan/tagihan/ubah')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="">
            <div class="modal-header"><h2 class="modal-title h6" id="modalUbahJudul">Ubah Tagihan</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body row g-3">
                <div class="col-6"><label class="form-label" for="u_nom">Nominal (Rp)</label><input class="form-control input-rupiah" id="u_nom" name="nominal" inputmode="numeric" required></div>
                <div class="col-6"><label class="form-label" for="u_pot">Potongan / beasiswa (Rp)</label><input class="form-control input-rupiah" id="u_pot" name="potongan" inputmode="numeric"></div>
                <div class="col-6"><label class="form-label" for="u_jt">Jatuh tempo</label><input type="date" class="form-control" id="u_jt" name="jatuh_tempo"></div>
                <div class="col-12"><label class="form-label" for="u_ket">Keterangan</label><input class="form-control" id="u_ket" name="keterangan" maxlength="255" placeholder="mis. Beasiswa prestasi 50%"></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button></div>
        </form>
    </div>
</div>
<?php endif; ?>

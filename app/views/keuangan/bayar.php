<div class="page-header">
    <div><h1>Pembayaran Siswa</h1><p class="subtitle">Cari siswa, pilih tagihan yang dibayar, lalu cetak kuitansi</p></div>
    <?php if ($siswa): ?><a class="btn btn-outline-secondary" href="<?= e(url('keuangan/bayar')) ?>"><i class="bi bi-search"></i> Cari siswa lain</a><?php endif; ?>
</div>

<?php if (!$siswa): ?>
    <form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
        <input type="hidden" name="r" value="keuangan/bayar">
        <div class="col-md-6"><label class="form-label" for="q">Cari siswa</label>
            <input type="search" class="form-control form-control-lg" id="q" name="q" value="<?= e($q) ?>" placeholder="Ketik nama, NIS, atau NISN" autofocus required></div>
        <div class="col-md-2"><button class="btn btn-primary btn-lg w-100"><i class="bi bi-search"></i> Cari</button></div>
    </form>
    <?php if ($q !== ''): ?>
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>Status</th><th class="num">Sisa tagihan</th><th></th></tr></thead>
                    <tbody>
                    <?php if (!$hasil): ?><tr><td colspan="6"><div class="empty-state">Siswa tidak ditemukan.</div></td></tr><?php endif; ?>
                    <?php foreach ($hasil as $h): ?>
                        <tr><td><?= e($h['nis']) ?></td><td class="fw-semibold"><?= e($h['nama']) ?></td><td><?= e($h['kelas'] ?? '-') ?></td>
                            <td><?= status_badge(STATUS_SISWA, $h['status']) ?></td><td class="num"><?= e(rupiah($h['sisa'])) ?></td>
                            <td class="text-end"><a class="btn btn-sm btn-primary" href="<?= e(url('keuangan/bayar', ['siswa' => $h['id']])) ?>">Pilih</a></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="row g-3">
        <div class="col-xl-8">
            <form method="post" action="<?= e(url('keuangan/bayar/simpan')) ?>" data-bayar-form data-confirm="Simpan pembayaran ini?">
                <?= csrf_field() ?>
                <input type="hidden" name="siswa_id" value="<?= $siswa['id'] ?>">
                <div class="card">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span><i class="bi bi-person"></i> <?= e($siswa['nama']) ?> · NIS <?= e($siswa['nis']) ?> · Kelas <?= e($siswa['kelas'] ?? '-') ?></span>
                        <?php if ($tagihan): ?><button type="button" class="btn btn-sm btn-outline-success" data-lunasi-semua><i class="bi bi-check-all"></i> Lunasi semua</button><?php endif; ?>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Tagihan</th><th>Jatuh tempo</th><th class="num">Sisa</th><th style="width: 210px">Dibayar sekarang (Rp)</th></tr></thead>
                            <tbody>
                            <?php if (!$tagihan): ?><tr><td colspan="4"><div class="empty-state"><i class="bi bi-emoji-smile"></i>Semua tagihan siswa ini sudah lunas.</div></td></tr><?php endif; ?>
                            <?php foreach ($tagihan as $t): $sisa = Keuangan::sisa($t); $lewat = $t['jatuh_tempo'] && $t['jatuh_tempo'] < today(); ?>
                                <tr>
                                    <td><span class="fw-semibold"><?= e($t['jenis']) ?></span> <?= status_badge(STATUS_TAGIHAN, $t['status']) ?><div class="small text-muted"><?= e($t['periode']) ?><?= str_contains($t['periode'], 'TA ') ? '' : ' · TA ' . e($t['ta']) ?></div></td>
                                    <td class="<?= $lewat ? 'text-danger' : '' ?>"><?= e(tgl_pendek($t['jatuh_tempo'])) ?></td>
                                    <td class="num"><?= e(rupiah($sisa)) ?></td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input class="form-control input-rupiah" id="bayar<?= $t['id'] ?>" name="bayar[<?= $t['id'] ?>]" data-sisa="<?= e($sisa) ?>" inputmode="numeric" aria-label="Jumlah bayar <?= e($t['jenis'] . ' ' . $t['periode']) ?>">
                                            <button type="button" class="btn btn-outline-success" data-lunasi="bayar<?= $t['id'] ?>" title="Isi lunas"><i class="bi bi-check-lg"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if ($tagihan): ?>
                        <div class="card-body border-top row g-3 align-items-end">
                            <div class="col-md-3"><label class="form-label" for="tanggal">Tanggal bayar</label><input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= e(today()) ?>" max="<?= e(today()) ?>"></div>
                            <div class="col-md-3"><label class="form-label" for="metode">Metode</label>
                                <select class="form-select" id="metode" name="metode"><?php foreach (METODE_BAYAR as $m): ?><option><?= e($m) ?></option><?php endforeach; ?></select></div>
                            <div class="col-md-6"><label class="form-label" for="keterangan">Keterangan</label><input class="form-control" id="keterangan" name="keterangan" maxlength="255" placeholder="opsional, mis. dibayar oleh ibu"></div>
                            <div class="col-md-6"><div class="small text-muted">Total dibayar</div><div class="fs-3 fw-bold text-primary money" data-total>Rp 0</div></div>
                            <div class="col-md-6 text-md-end"><button class="btn btn-primary btn-lg"><i class="bi bi-printer"></i> Simpan &amp; Cetak Kuitansi</button></div>
                        </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        <div class="col-xl-4">
            <div class="card mb-3">
                <div class="card-header">Riwayat Pembayaran</div>
                <ul class="list-group list-group-flush">
                    <?php if (!$riwayat): ?><li class="list-group-item text-muted small">Belum ada pembayaran.</li><?php endif; ?>
                    <?php foreach ($riwayat as $r): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center <?= $r['batal'] ? 'text-muted text-decoration-line-through' : '' ?>">
                            <div><a href="<?= e(url('keuangan/kuitansi', ['id' => $r['id']])) ?>" class="small"><?= e($r['no_kuitansi']) ?></a><div class="small text-muted"><?= e(tgl_pendek($r['tanggal'])) ?> · <?= e($r['metode']) ?></div></div>
                            <span class="money fw-semibold"><?= e(rupiah($r['total'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="card">
                <div class="card-header">Tambah Tagihan untuk Siswa Ini</div>
                <div class="card-body">
                    <form method="post" action="<?= e(url('keuangan/tagihan/buat')) ?>" class="row g-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="siswa_id" value="<?= $siswa['id'] ?>">
                        <input type="hidden" name="ta_id" value="<?= (int)(tahun_aktif()['id'] ?? 0) ?>">
                        <div class="col-12"><label class="form-label small" for="t_jenis">Jenis</label>
                            <select class="form-select form-select-sm" id="t_jenis" name="jenis_id" data-jenis-select>
                                <?php foreach ($jenis as $j): ?><option value="<?= $j['id'] ?>" data-tipe="<?= e($j['tipe']) ?>" data-nominal="<?= e($j['nominal']) ?>"><?= e($j['nama']) ?></option><?php endforeach; ?>
                            </select></div>
                        <div class="col-12" data-bulan-box><label class="form-label small" for="t_bulan">Bulan</label>
                            <select class="form-select form-select-sm" id="t_bulan" name="bulan[]"><?php foreach (BULAN_TA as $b): ?><option value="<?= $b ?>"<?= selected($b, date('n')) ?>><?= BULAN[$b] ?></option><?php endforeach; ?></select></div>
                        <div class="col-12"><label class="form-label small" for="t_nom">Nominal (Rp)</label><input class="form-control form-control-sm input-rupiah" id="t_nom" name="nominal" inputmode="numeric" required></div>
                        <div class="col-12"><button class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-plus-lg"></i> Tambah tagihan</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

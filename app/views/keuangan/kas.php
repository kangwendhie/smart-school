<?php
$masuk = (float)($sum['masuk'] ?? 0);
$keluar = (float)($sum['keluar'] ?? 0);
$kelola = can('keuangan.kelola');
?>
<div class="page-header">
    <div><h1>Kas Umum</h1><p class="subtitle">Pemasukan lain (BOS, sumbangan, dll.) dan pengeluaran sekolah. Pembayaran siswa tercatat otomatis di menu Pembayaran.</p></div>
    <?php if ($kelola): ?>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalKas" data-title="Catat Pemasukan" data-edit='{"jenis":"masuk"}'><i class="bi bi-box-arrow-in-down"></i> Pemasukan</button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalKas" data-title="Catat Pengeluaran" data-edit='{"jenis":"keluar"}'><i class="bi bi-box-arrow-up"></i> Pengeluaran</button>
        </div>
    <?php endif; ?>
</div>
<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="keuangan/kas">
    <div class="col-md-3"><label class="form-label small" for="dari">Dari</label><input type="date" class="form-control" id="dari" name="dari" value="<?= e($dari) ?>"></div>
    <div class="col-md-3"><label class="form-label small" for="sampai">Sampai</label><input type="date" class="form-control" id="sampai" name="sampai" value="<?= e($sampai) ?>"></div>
    <div class="col-md-3"><label class="form-label small" for="jenis">Jenis</label>
        <select class="form-select" id="jenis" name="jenis"><option value="">Semua</option><option value="masuk"<?= selected(query('jenis'), 'masuk') ?>>Pemasukan</option><option value="keluar"<?= selected(query('jenis'), 'keluar') ?>>Pengeluaran</option></select></div>
    <div class="col-md-3"><button class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Tampilkan</button></div>
</form>
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="stat-label">Pemasukan</div><div class="fs-5 fw-bold text-success money"><?= e(rupiah($masuk)) ?></div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="stat-label">Pengeluaran</div><div class="fs-5 fw-bold text-danger money"><?= e(rupiah($keluar)) ?></div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="stat-label">Selisih</div><div class="fs-5 fw-bold money"><?= e(rupiah($masuk - $keluar)) ?></div></div></div></div>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Tanggal</th><th>No. bukti</th><th>Kategori</th><th>Uraian</th><th class="num">Masuk</th><th class="num">Keluar</th><th>Petugas</th><th></th></tr></thead>
            <tbody>
            <?php if (!$rows): ?><tr><td colspan="8"><div class="empty-state"><i class="bi bi-journal-text"></i>Belum ada transaksi kas pada periode ini.</div></td></tr><?php endif; ?>
            <?php foreach ($rows as $k): ?>
                <tr>
                    <td><?= e(tgl_pendek($k['tanggal'])) ?></td>
                    <td class="small"><?= e($k['no_bukti'] ?? '-') ?></td>
                    <td><?= e($k['kategori']) ?></td>
                    <td><?= e($k['uraian']) ?></td>
                    <td class="num text-success"><?= $k['jenis'] === 'masuk' ? e(rupiah($k['jumlah'])) : '' ?></td>
                    <td class="num text-danger"><?= $k['jenis'] === 'keluar' ? e(rupiah($k['jumlah'])) : '' ?></td>
                    <td class="small"><?= e($k['petugas'] ?? '-') ?></td>
                    <td class="text-end text-nowrap">
                        <?php if ($kelola): ?>
                            <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalKas" data-title="Ubah Transaksi Kas"
                                data-edit="<?= e(json_encode(['id' => $k['id'], 'tanggal' => $k['tanggal'], 'jenis' => $k['jenis'], 'kategori' => $k['kategori'], 'uraian' => $k['uraian'], 'jumlah' => $k['jumlah'], 'no_bukti' => $k['no_bukti']])) ?>" title="Ubah"><i class="bi bi-pencil"></i></button>
                            <form class="d-inline" method="post" action="<?= e(url('keuangan/kas/hapus')) ?>" data-confirm="Hapus transaksi ini?">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $k['id'] ?>"><button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($kelola): ?>
<div class="modal fade" id="modalKas" tabindex="-1" aria-labelledby="modalKasJudul" aria-hidden="true" data-modal-form>
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="<?= e(url('keuangan/kas/simpan')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="" data-reset>
            <div class="modal-header"><h2 class="modal-title h5" id="modalKasJudul">Transaksi Kas</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body row g-3">
                <div class="col-6"><label class="form-label" for="k_tgl">Tanggal *</label><input type="date" class="form-control" id="k_tgl" name="tanggal" value="<?= e(today()) ?>" required></div>
                <div class="col-6"><label class="form-label" for="k_jenis">Jenis *</label>
                    <select class="form-select" id="k_jenis" name="jenis"><option value="masuk">Pemasukan</option><option value="keluar">Pengeluaran</option></select></div>
                <div class="col-6"><label class="form-label" for="k_kat">Kategori *</label><input class="form-control" id="k_kat" name="kategori" list="katList" required maxlength="60">
                    <datalist id="katList"><?php foreach (array_unique(array_merge(KATEGORI_MASUK, KATEGORI_KELUAR)) as $c): ?><option value="<?= e($c) ?>"><?php endforeach; ?></datalist></div>
                <div class="col-6"><label class="form-label" for="k_bukti">No. bukti</label><input class="form-control" id="k_bukti" name="no_bukti" maxlength="40"></div>
                <div class="col-12"><label class="form-label" for="k_uraian">Uraian *</label><input class="form-control" id="k_uraian" name="uraian" required maxlength="255"></div>
                <div class="col-12"><label class="form-label" for="k_jml">Jumlah (Rp) *</label><input class="form-control input-rupiah" id="k_jml" name="jumlah" required inputmode="numeric"></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button></div>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="page-header">
    <div><h1>Riwayat Pembayaran</h1><p class="subtitle"><?= e(tgl($dari)) ?> s.d. <?= e(tgl($sampai)) ?> · total sah <strong><?= e(rupiah($total)) ?></strong></p></div>
    <a class="btn btn-outline-secondary" href="<?= e(url('keuangan/riwayat', $_GET + ['dari' => $dari, 'sampai' => $sampai, 'format' => 'csv'])) ?>"><i class="bi bi-filetype-csv"></i> Unduh CSV</a>
</div>
<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="keuangan/riwayat">
    <div class="col-md-2"><label class="form-label small" for="dari">Dari</label><input type="date" class="form-control" id="dari" name="dari" value="<?= e($dari) ?>"></div>
    <div class="col-md-2"><label class="form-label small" for="sampai">Sampai</label><input type="date" class="form-control" id="sampai" name="sampai" value="<?= e($sampai) ?>"></div>
    <div class="col-md-2"><label class="form-label small" for="metode">Metode</label>
        <select class="form-select" id="metode" name="metode"><option value="">Semua</option><?php foreach (METODE_BAYAR as $m): ?><option<?= selected(query('metode'), $m) ?>><?= e($m) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label small" for="q">Cari</label><input type="search" class="form-control" id="q" name="q" value="<?= e(query('q')) ?>" placeholder="Nama, NIS, atau no. kuitansi"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Tampilkan</button></div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>No. Kuitansi</th><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Metode</th><th class="num">Jumlah</th><th>Petugas</th><th></th></tr></thead>
            <tbody>
            <?php if (!$pg['rows']): ?><tr><td colspan="8"><div class="empty-state"><i class="bi bi-receipt"></i>Tidak ada pembayaran pada periode ini.</div></td></tr><?php endif; ?>
            <?php foreach ($pg['rows'] as $p): ?>
                <tr class="<?= $p['batal'] ? 'text-muted' : '' ?>">
                    <td><a href="<?= e(url('keuangan/kuitansi', ['id' => $p['id']])) ?>" class="<?= $p['batal'] ? 'text-decoration-line-through' : '' ?>"><?= e($p['no_kuitansi']) ?></a>
                        <?= $p['batal'] ? badge('Batal', 'secondary') : '' ?></td>
                    <td><?= e(tgl_pendek($p['tanggal'])) ?></td>
                    <td><?= e($p['nama']) ?><div class="small text-muted"><?= e($p['nis']) ?></div></td>
                    <td><?= e($p['kelas'] ?? '-') ?></td>
                    <td><?= e($p['metode']) ?></td>
                    <td class="num fw-semibold"><?= e(rupiah($p['total'])) ?></td>
                    <td class="small"><?= e($p['petugas'] ?? '-') ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-light" href="<?= e(url('keuangan/kuitansi', ['id' => $p['id']])) ?>" title="Cetak kuitansi"><i class="bi bi-printer"></i></a>
                        <?php if (can('keuangan.kelola') && !$p['batal']): ?>
                            <button class="btn btn-sm btn-light text-danger" data-bs-toggle="modal" data-bs-target="#modalBatal" data-edit="<?= e(json_encode(['id' => $p['id']])) ?>" data-title="Batalkan <?= e($p['no_kuitansi']) ?>" title="Batalkan"><i class="bi bi-x-circle"></i></button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?= pager($pg) ?></div>
</div>

<?php if (can('keuangan.kelola')): ?>
<div class="modal fade" id="modalBatal" tabindex="-1" aria-labelledby="modalBatalJudul" aria-hidden="true" data-modal-form>
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="<?= e(url('keuangan/batal')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="">
            <div class="modal-header"><h2 class="modal-title h5" id="modalBatalJudul">Batalkan Pembayaran</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">
                <p class="small text-muted">Pembayaran yang dibatalkan tetap tercatat (tidak dihapus) dan tagihan terkait kembali menjadi belum lunas.</p>
                <label class="form-label" for="alasan">Alasan pembatalan *</label>
                <input class="form-control" id="alasan" name="alasan" required minlength="3" maxlength="255" placeholder="mis. salah input nominal">
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button><button class="btn btn-danger"><i class="bi bi-x-circle"></i> Batalkan Pembayaran</button></div>
        </form>
    </div>
</div>
<?php endif; ?>

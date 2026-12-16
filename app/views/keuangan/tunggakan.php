<?php $total = array_sum(array_column($rows, 'sisa')); ?>
<div class="page-header">
    <div><h1>Tunggakan Pembayaran</h1><p class="subtitle">Tagihan siswa aktif yang telah jatuh tempo per <?= e(tgl($per)) ?> · <?= count($rows) ?> siswa · <strong><?= e(rupiah($total)) ?></strong></p></div>
    <a class="btn btn-primary" target="_blank" href="<?= e(url('keuangan/tunggakan', ['per' => $per, 'kelas' => query('kelas'), 'jenis' => query('jenis'), 'format' => 'cetak'])) ?>"><i class="bi bi-printer"></i> Cetak</a>
</div>
<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="keuangan/tunggakan">
    <div class="col-md-3"><label class="form-label small" for="per">Per tanggal</label><input type="date" class="form-control" id="per" name="per" value="<?= e($per) ?>"></div>
    <div class="col-md-3"><label class="form-label small" for="kelas">Kelas</label>
        <select class="form-select" id="kelas" name="kelas"><option value="">Semua</option><?php foreach ($kelas as $k): ?><option value="<?= $k['id'] ?>"<?= selected(query('kelas'), $k['id']) ?>><?= e($k['nama']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-3"><label class="form-label small" for="jenis">Jenis</label>
        <select class="form-select" id="jenis" name="jenis"><option value="">Semua</option><?php foreach ($jenis as $j): ?><option value="<?= $j['id'] ?>"<?= selected(query('jenis'), $j['id']) ?>><?= e($j['nama']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-3"><button class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Tampilkan</button></div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>#</th><th>Siswa</th><th>Kelas</th><th>Rincian tagihan</th><th class="num">Jml</th><th class="num">Sisa</th><th>HP orang tua</th><th></th></tr></thead>
            <tbody>
            <?php if (!$rows): ?><tr><td colspan="8"><div class="empty-state"><i class="bi bi-emoji-smile"></i>Tidak ada tunggakan.</div></td></tr><?php endif; ?>
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td class="text-muted"><?= $i + 1 ?></td>
                    <td><a class="fw-semibold text-decoration-none" href="<?= e(url('siswa/lihat', ['id' => $r['id']])) ?>"><?= e($r['nama']) ?></a><div class="small text-muted"><?= e($r['nis']) ?></div></td>
                    <td><?= e($r['kelas'] ?? '-') ?></td>
                    <td class="small" style="max-width: 360px"><?= e($r['rincian']) ?></td>
                    <td class="num"><?= angka($r['jml']) ?></td>
                    <td class="num fw-semibold text-danger"><?= e(rupiah($r['sisa'])) ?></td>
                    <td class="small"><?= e($r['hp_ortu'] ?? '-') ?></td>
                    <td class="text-end"><?php if (can('keuangan.kelola')): ?><a class="btn btn-sm btn-success" href="<?= e(url('keuangan/bayar', ['siswa' => $r['id']])) ?>" title="Bayar"><i class="bi bi-cash-coin"></i></a><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <?php if ($rows): ?><tfoot><tr class="fw-bold"><td colspan="5">Total</td><td class="num text-danger"><?= e(rupiah($total)) ?></td><td colspan="2"></td></tr></tfoot><?php endif; ?>
        </table>
    </div>
</div>

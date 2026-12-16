<?php
$totJenis = array_sum(array_column($perJenis, 'jumlah'));
$totMasuk = array_sum(array_column($kasMasuk, 'jumlah'));
$totKeluar = array_sum(array_column($kasKeluar, 'jumlah'));
$saldoAkhir = $saldoAwal + $totJenis + $totMasuk - $totKeluar;
?>
<div class="page-header">
    <div><h1>Laporan Keuangan</h1><p class="subtitle">Periode <?= e(tgl($dari)) ?> s.d. <?= e(tgl($sampai)) ?></p></div>
    <a class="btn btn-primary" target="_blank" href="<?= e(url('keuangan/laporan', ['dari' => $dari, 'sampai' => $sampai, 'format' => 'cetak'])) ?>"><i class="bi bi-printer"></i> Cetak Laporan</a>
</div>
<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="keuangan/laporan">
    <div class="col-md-3"><label class="form-label small" for="dari">Dari</label><input type="date" class="form-control" id="dari" name="dari" value="<?= e($dari) ?>"></div>
    <div class="col-md-3"><label class="form-label small" for="sampai">Sampai</label><input type="date" class="form-control" id="sampai" name="sampai" value="<?= e($sampai) ?>"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Tampilkan</button></div>
    <div class="col-md-4 small">
        Cepat: <a href="<?= e(url('keuangan/laporan', ['dari' => date('Y-m-01'), 'sampai' => date('Y-m-t')])) ?>">Bulan ini</a> ·
        <a href="<?= e(url('keuangan/laporan', ['dari' => date('Y-m-01', strtotime('first day of last month')), 'sampai' => date('Y-m-t', strtotime('last day of last month'))])) ?>">Bulan lalu</a>
        <?php $ta = tahun_aktif(); if ($ta): ?> · <a href="<?= e(url('keuangan/laporan', ['dari' => $ta['tgl_mulai'], 'sampai' => min(today(), $ta['tgl_selesai'])])) ?>">TA <?= e($ta['nama']) ?></a><?php endif; ?>
    </div>
</form>

<div class="row g-3 mb-3">
    <?php foreach ([['Saldo awal', $saldoAwal, 'secondary'], ['Total penerimaan', $totJenis + $totMasuk, 'success'], ['Total pengeluaran', $totKeluar, 'danger'], ['Saldo akhir', $saldoAkhir, 'primary']] as [$l, $v, $c]): ?>
        <div class="col-md-6 col-xl-3"><div class="card"><div class="card-body"><div class="stat-label"><?= e($l) ?></div><div class="fs-5 fw-bold money text-<?= $c ?>"><?= e(rupiah($v)) ?></div></div></div></div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Penerimaan</div>
            <table class="table mb-0">
                <tbody>
                <tr class="table-light"><th colspan="2">A. Pembayaran siswa</th></tr>
                <?php if (!$perJenis): ?><tr><td colspan="2" class="text-muted">-</td></tr><?php endif; ?>
                <?php foreach ($perJenis as $j): ?><tr><td class="ps-4"><?= e($j['nama']) ?></td><td class="num"><?= e(rupiah($j['jumlah'])) ?></td></tr><?php endforeach; ?>
                <tr class="table-light"><th colspan="2">B. Pemasukan lain</th></tr>
                <?php if (!$kasMasuk): ?><tr><td colspan="2" class="text-muted">-</td></tr><?php endif; ?>
                <?php foreach ($kasMasuk as $k): ?><tr><td class="ps-4"><?= e($k['kategori']) ?></td><td class="num"><?= e(rupiah($k['jumlah'])) ?></td></tr><?php endforeach; ?>
                <tr class="fw-bold"><td>Jumlah penerimaan</td><td class="num"><?= e(rupiah($totJenis + $totMasuk)) ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Pengeluaran</div>
            <table class="table mb-0">
                <tbody>
                <?php if (!$kasKeluar): ?><tr><td colspan="2" class="text-muted">-</td></tr><?php endif; ?>
                <?php foreach ($kasKeluar as $k): ?><tr><td><?= e($k['kategori']) ?></td><td class="num"><?= e(rupiah($k['jumlah'])) ?></td></tr><?php endforeach; ?>
                <tr class="fw-bold"><td>Jumlah pengeluaran</td><td class="num"><?= e(rupiah($totKeluar)) ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Buku Kas</div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Tanggal</th><th>No. bukti</th><th>Uraian</th><th class="num">Masuk</th><th class="num">Keluar</th><th class="num">Saldo</th></tr></thead>
            <tbody>
            <tr class="table-light"><td colspan="5">Saldo awal</td><td class="num fw-semibold"><?= e(rupiah($saldoAwal)) ?></td></tr>
            <?php $saldo = $saldoAwal; foreach ($buku as $b): $saldo += $b['jenis'] === 'masuk' ? $b['jumlah'] : -$b['jumlah']; ?>
                <tr>
                    <td><?= e(tgl_pendek($b['tanggal'])) ?></td><td class="small"><?= e($b['no_bukti']) ?></td><td><?= e($b['uraian']) ?></td>
                    <td class="num text-success"><?= $b['jenis'] === 'masuk' ? e(rupiah($b['jumlah'])) : '' ?></td>
                    <td class="num text-danger"><?= $b['jenis'] === 'keluar' ? e(rupiah($b['jumlah'])) : '' ?></td>
                    <td class="num"><?= e(rupiah($saldo)) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

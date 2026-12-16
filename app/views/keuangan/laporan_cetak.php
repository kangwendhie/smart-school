<?php
$totJenis = array_sum(array_column($perJenis, 'jumlah'));
$totMasuk = array_sum(array_column($kasMasuk, 'jumlah'));
$totKeluar = array_sum(array_column($kasKeluar, 'jumlah'));
$saldoAkhir = $saldoAwal + $totJenis + $totMasuk - $totKeluar;
?>
<h1 class="judul">Laporan Keuangan Sekolah</h1>
<div class="sub-judul">Periode <?= e(tgl($dari)) ?> s.d. <?= e(tgl($sampai)) ?></div>

<table class="tbl" style="margin-bottom:12px">
    <tr><th colspan="2" style="text-align:left">I. RINGKASAN</th></tr>
    <tr><td>Saldo awal</td><td class="num"><?= e(rupiah($saldoAwal)) ?></td></tr>
    <tr><td>Penerimaan pembayaran siswa</td><td class="num"><?= e(rupiah($totJenis)) ?></td></tr>
    <tr><td>Pemasukan lain</td><td class="num"><?= e(rupiah($totMasuk)) ?></td></tr>
    <tr><td>Pengeluaran</td><td class="num">(<?= e(rupiah($totKeluar)) ?>)</td></tr>
    <tr><td><strong>Saldo akhir</strong></td><td class="num"><strong><?= e(rupiah($saldoAkhir)) ?></strong></td></tr>
</table>

<table class="tbl" style="margin-bottom:12px">
    <tr><th colspan="2" style="text-align:left">II. RINCIAN PENERIMAAN</th></tr>
    <?php foreach ($perJenis as $j): ?><tr><td>Pembayaran <?= e($j['nama']) ?></td><td class="num"><?= e(rupiah($j['jumlah'])) ?></td></tr><?php endforeach; ?>
    <?php foreach ($kasMasuk as $k): ?><tr><td><?= e($k['kategori']) ?></td><td class="num"><?= e(rupiah($k['jumlah'])) ?></td></tr><?php endforeach; ?>
    <tr><td><strong>Jumlah</strong></td><td class="num"><strong><?= e(rupiah($totJenis + $totMasuk)) ?></strong></td></tr>
</table>

<table class="tbl" style="margin-bottom:12px">
    <tr><th colspan="2" style="text-align:left">III. RINCIAN PENGELUARAN</th></tr>
    <?php foreach ($kasKeluar as $k): ?><tr><td><?= e($k['kategori']) ?></td><td class="num"><?= e(rupiah($k['jumlah'])) ?></td></tr><?php endforeach; ?>
    <tr><td><strong>Jumlah</strong></td><td class="num"><strong><?= e(rupiah($totKeluar)) ?></strong></td></tr>
</table>

<table class="tbl">
    <thead><tr><th colspan="6" style="text-align:left">IV. BUKU KAS</th></tr><tr><th>Tanggal</th><th>No. Bukti</th><th>Uraian</th><th>Masuk</th><th>Keluar</th><th>Saldo</th></tr></thead>
    <tbody>
    <tr><td colspan="5">Saldo awal</td><td class="num"><?= e(rupiah($saldoAwal)) ?></td></tr>
    <?php $saldo = $saldoAwal; foreach ($buku as $b): $saldo += $b['jenis'] === 'masuk' ? $b['jumlah'] : -$b['jumlah']; ?>
        <tr><td class="c"><?= e(tgl_pendek($b['tanggal'])) ?></td><td><?= e($b['no_bukti']) ?></td><td><?= e($b['uraian']) ?></td>
            <td class="num"><?= $b['jenis'] === 'masuk' ? e(rupiah($b['jumlah'])) : '' ?></td>
            <td class="num"><?= $b['jenis'] === 'keluar' ? e(rupiah($b['jumlah'])) : '' ?></td>
            <td class="num"><?= e(rupiah($saldo)) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>

<div class="ttd">
    <div>Mengetahui,<br>Kepala Sekolah<div class="space"></div><div class="nama"><?= e(setting('kepala_sekolah', '..............................')) ?></div><?php if (setting('nip_kepala')): ?>NIP. <?= e(setting('nip_kepala')) ?><?php endif; ?></div>
    <div><?= e(setting('kota', '................')) ?>, <?= e(tgl(today())) ?><br>Bendahara<div class="space"></div><div class="nama"><?= e(setting('bendahara', '..............................')) ?></div><?php if (setting('nip_bendahara')): ?>NIP. <?= e(setting('nip_bendahara')) ?><?php endif; ?></div>
</div>

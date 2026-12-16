<div style="display:flex;justify-content:space-between;align-items:flex-start">
    <div>
        <h1 class="judul" style="text-align:left">Kuitansi Pembayaran</h1>
        <div class="mono">No. <?= e($p['no_kuitansi']) ?></div>
    </div>
    <?php if ($p['batal']): ?><div class="cap-batal">DIBATALKAN</div><?php endif; ?>
</div>
<table class="bio" style="margin-top:10px">
    <tr><td style="width:28%">Telah terima dari</td><td>: <strong><?= e($p['nama']) ?></strong> (NIS <?= e($p['nis']) ?>, Kelas <?= e($p['kelas'] ?? '-') ?>)</td></tr>
    <tr><td>Tanggal</td><td>: <?= e(tgl($p['tanggal'])) ?></td></tr>
    <tr><td>Metode pembayaran</td><td>: <?= e($p['metode']) ?></td></tr>
    <?php if ($p['keterangan']): ?><tr><td>Keterangan</td><td>: <?= e($p['keterangan']) ?></td></tr><?php endif; ?>
</table>
<table class="tbl" style="margin-top:8px">
    <thead><tr><th style="width:5%">No</th><th>Pembayaran</th><th>Periode</th><th style="width:22%">Jumlah</th></tr></thead>
    <tbody>
    <?php foreach ($detail as $i => $d): ?>
        <tr><td class="c"><?= $i + 1 ?></td><td><?= e($d['jenis']) ?></td><td><?= e($d['periode']) ?></td><td class="num"><?= e(rupiah($d['jumlah'])) ?></td></tr>
    <?php endforeach; ?>
    <tr><td colspan="3" style="text-align:right"><strong>TOTAL</strong></td><td class="num"><strong><?= e(rupiah($p['total'])) ?></strong></td></tr>
    </tbody>
</table>
<p class="terbilang" style="margin-top:8px">Terbilang: <?= e(ucfirst(terbilang((float)$p['total']))) ?> rupiah</p>
<?php if ($p['batal']): ?>
    <p style="color:#b42318;font-size:9pt">Dibatalkan oleh <?= e($p['pembatal'] ?? '-') ?> pada <?= e(tgl($p['batal_at'], true)) ?>. Alasan: <?= e($p['batal_alasan']) ?></p>
<?php endif; ?>
<div class="ttd" style="margin-top:14px">
    <div><br>Penyetor,<div class="space"></div><div>(..............................)</div></div>
    <div><?= e(setting('kota', '................')) ?>, <?= e(tgl($p['tanggal'])) ?><br>Petugas / Bendahara,<div class="space"></div><div class="nama"><?= e($p['petugas'] ?? setting('bendahara', '..............................')) ?></div></div>
</div>
<?php if (can('keuangan.kelola')): ?>
<div class="no-print" style="margin-top:16px;display:flex;gap:8px">
    <a class="btn btn-sm btn-outline-primary" href="<?= e(url('keuangan/bayar', ['siswa' => $p['siswa_id']])) ?>">← Kembali ke pembayaran siswa</a>
    <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('keuangan/bayar')) ?>">Pembayaran siswa lain</a>
</div>
<?php endif; ?>

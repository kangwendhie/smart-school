<?php $total = array_sum(array_column($rows, 'sisa')); ?>
<h1 class="judul">Daftar Tunggakan Pembayaran Siswa</h1>
<div class="sub-judul">Per <?= e(tgl($per)) ?></div>
<table class="tbl">
    <thead><tr><th>No</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Rincian</th><th>Sisa</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $i => $r): ?>
        <tr><td class="c"><?= $i + 1 ?></td><td><?= e($r['nis']) ?></td><td><?= e($r['nama']) ?></td><td class="c"><?= e($r['kelas'] ?? '-') ?></td><td style="font-size:8pt"><?= e($r['rincian']) ?></td><td class="num"><?= e(rupiah($r['sisa'])) ?></td></tr>
    <?php endforeach; ?>
    <tr><td colspan="5" style="text-align:right"><strong>TOTAL</strong></td><td class="num"><strong><?= e(rupiah($total)) ?></strong></td></tr>
    </tbody>
</table>
<div class="ttd">
    <div>Mengetahui,<br>Kepala Sekolah<div class="space"></div><div class="nama"><?= e(setting('kepala_sekolah', '..............................')) ?></div></div>
    <div><?= e(setting('kota', '................')) ?>, <?= e(tgl(today())) ?><br>Bendahara<div class="space"></div><div class="nama"><?= e(setting('bendahara', '..............................')) ?></div></div>
</div>

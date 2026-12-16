<?php
$sisa = 0;
foreach ($tagihan as $t) {
    $sisa += Keuangan::sisa($t);
}
?>
<div class="page-header">
    <div><h1>Tagihan &amp; Pembayaran</h1><p class="subtitle">Sisa tagihan: <strong class="<?= $sisa > 0 ? 'text-danger' : 'text-success' ?>"><?= e(rupiah($sisa)) ?></strong></p></div>
</div>
<div class="row g-3">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-header">Daftar Tagihan</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Tagihan</th><th>Jatuh tempo</th><th class="num">Nominal</th><th class="num">Sisa</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (!$tagihan): ?><tr><td colspan="5"><div class="empty-state">Belum ada tagihan.</div></td></tr><?php endif; ?>
                    <?php foreach ($tagihan as $t): ?>
                        <tr>
                            <td><?= e($t['jenis']) ?><div class="small text-muted"><?= e($t['periode']) ?><?= $t['potongan'] > 0 ? ' · potongan ' . e(rupiah($t['potongan'])) : '' ?></div></td>
                            <td><?= e(tgl_pendek($t['jatuh_tempo'])) ?></td>
                            <td class="num"><?= e(rupiah($t['nominal'] - $t['potongan'])) ?></td>
                            <td class="num fw-semibold"><?= e(rupiah(Keuangan::sisa($t))) ?></td>
                            <td><?= status_badge(STATUS_TAGIHAN, $t['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card">
            <div class="card-header">Riwayat Pembayaran</div>
            <ul class="list-group list-group-flush">
                <?php if (!$bayar): ?><li class="list-group-item text-muted">Belum ada pembayaran.</li><?php endif; ?>
                <?php foreach ($bayar as $p): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center <?= $p['batal'] ? 'text-muted text-decoration-line-through' : '' ?>">
                        <div><a href="<?= e(url('keuangan/kuitansi', ['id' => $p['id']])) ?>" target="_blank"><?= e($p['no_kuitansi']) ?></a><div class="small text-muted"><?= e(tgl($p['tanggal'])) ?> · <?= e($p['metode']) ?></div></div>
                        <span class="fw-semibold money"><?= e(rupiah($p['total'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php if (setting('info_pembayaran')): ?>
            <div class="alert alert-info mt-3 small"><i class="bi bi-info-circle"></i> <?= nl2br(e(setting('info_pembayaran'))) ?></div>
        <?php endif; ?>
    </div>
</div>

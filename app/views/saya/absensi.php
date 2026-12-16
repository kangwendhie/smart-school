<?php
$hit = array_fill_keys(array_keys(STATUS_ABSEN), 0);
foreach ($rows as $r) {
    $hit[$r['status']] = ($hit[$r['status']] ?? 0) + 1;
}
?>
<div class="page-header">
    <div><h1>Kehadiran Saya</h1><p class="subtitle"><?= e(BULAN[$bulan] . ' ' . $tahun) ?></p></div>
</div>
<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="saya/absensi">
    <div class="col-md-3"><label class="form-label small" for="bulan">Bulan</label>
        <select class="form-select" id="bulan" name="bulan"><?php foreach (BULAN as $n => $b): ?><option value="<?= $n ?>"<?= selected($bulan, $n) ?>><?= $b ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label small" for="tahun">Tahun</label><input type="number" class="form-control" id="tahun" name="tahun" value="<?= $tahun ?>"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Tampilkan</button></div>
</form>
<div class="d-flex flex-wrap gap-2 mb-3">
    <?php foreach (STATUS_ABSEN as $k => [$l, $c]): ?><span class="badge text-bg-<?= $c ?> fs-6 fw-normal"><?= e($l) ?>: <?= $hit[$k] ?></span><?php endforeach; ?>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Tanggal</th><th>Status</th><th>Keterangan</th></tr></thead>
            <tbody>
            <?php if (!$rows): ?><tr><td colspan="3"><div class="empty-state">Belum ada data kehadiran pada bulan ini.</div></td></tr><?php endif; ?>
            <?php foreach ($rows as $r): ?>
                <tr><td><?= e(tgl_hari($r['tanggal'])) ?></td><td><?= absen_badge($r['status']) ?></td><td><?= e($r['keterangan'] ?? '') ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

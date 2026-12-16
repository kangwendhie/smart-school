<div class="page-header">
    <div><h1>Log Aktivitas</h1><p class="subtitle">Jejak audit: masuk/keluar, perubahan data, pembayaran, dan pembatalan</p></div>
</div>
<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="log">
    <div class="col-md-6"><label class="form-label small" for="q">Cari</label><input type="search" class="form-control" id="q" name="q" value="<?= e(query('q')) ?>" placeholder="Aksi, keterangan, atau nama pengguna"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search"></i> Cari</button></div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Keterangan</th><th>IP</th></tr></thead>
            <tbody>
            <?php foreach ($pg['rows'] as $l): ?>
                <tr><td class="text-nowrap small"><?= e(tgl($l['created_at'], true)) ?></td><td><?= e($l['username'] ?? '-') ?></td><td><?= e($l['aksi']) ?></td><td class="small"><?= e($l['keterangan'] ?? '') ?></td><td class="small text-muted"><?= e($l['ip'] ?? '') ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?= pager($pg) ?></div>
</div>

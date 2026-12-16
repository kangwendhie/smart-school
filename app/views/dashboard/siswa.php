<?php
$s = $siswa;
$tot = array_sum($rekapTa);
$hadirTa = ($rekapTa['H'] ?? 0) + ($rekapTa['T'] ?? 0);
$sisaTotal = 0;
foreach ($tagihan as $t) {
    $sisaTotal += Keuangan::sisa($t);
}
?>
<div class="page-header">
    <div>
        <h1>Halo, <?= e($s['nama'] ?? $u['nama']) ?></h1>
        <p class="subtitle">Portal Siswa &amp; Orang Tua · <?= e(nama_sekolah()) ?></p>
    </div>
</div>
<?php if (!$s): ?>
    <div class="alert alert-warning">Akun Anda belum ditautkan ke data siswa. Hubungi tata usaha sekolah.</div>
<?php else: ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="profil-head mb-3">
                    <div class="profil-avatar"><?= e(mb_strtoupper(mb_substr($s['nama'], 0, 1))) ?></div>
                    <div>
                        <div class="fw-semibold fs-5"><?= e($s['nama']) ?></div>
                        <div class="text-muted">Kelas <?= e($s['kelas'] ?? '-') ?></div>
                    </div>
                </div>
                <dl class="dl-grid">
                    <dt>NIS</dt><dd><?= e($s['nis']) ?></dd>
                    <dt>NISN</dt><dd><?= e($s['nisn'] ?: '-') ?></dd>
                    <dt>Wali kelas</dt><dd><?= e($s['wali'] ?? '-') ?></dd>
                    <dt>Orang tua</dt><dd><?= e($s['nama_ayah'] ?: '-') ?> / <?= e($s['nama_ibu'] ?: '-') ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><span>Kehadiran</span><a href="<?= e(url('saya/absensi')) ?>" class="small">Detail</a></div>
            <div class="card-body">
                <div class="display-6 fw-bold"><?= $tot ? angka($hadirTa / $tot * 100, 1) : '0' ?>%</div>
                <div class="text-muted small mb-3">kehadiran tahun ajaran ini (<?= angka($tot) ?> hari tercatat)</div>
                <div class="small fw-semibold mb-1">Bulan <?= e(BULAN[(int)date('n')]) ?>:</div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach (STATUS_ABSEN as $k => [$l, $c]): ?>
                        <span class="badge text-bg-<?= $c ?>"><?= e($l) ?> <?= angka($rekap[$k] ?? 0) ?></span>
                    <?php endforeach; ?>
                </div>
                <div class="small fw-semibold mt-3 mb-1">7 hari terakhir:</div>
                <div class="d-flex flex-wrap gap-1">
                    <?php foreach (array_reverse($absenTerakhir) as $a): ?>
                        <span class="badge text-bg-<?= STATUS_ABSEN[$a['status']][1] ?? 'secondary' ?>" title="<?= e(tgl_hari($a['tanggal'])) ?>"><?= e(date('d/m', strtotime($a['tanggal']))) ?> <?= e($a['status']) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><span>Tagihan Belum Lunas</span><a href="<?= e(url('saya/tagihan')) ?>" class="small">Detail</a></div>
            <div class="card-body">
                <div class="fs-3 fw-bold <?= $sisaTotal > 0 ? 'text-danger' : 'text-success' ?>"><?= e(rupiah($sisaTotal)) ?></div>
                <div class="text-muted small mb-3"><?= $sisaTotal > 0 ? count($tagihan) . ' tagihan belum lunas' : 'Semua tagihan sudah lunas. Terima kasih!' ?></div>
                <?php foreach (array_slice($tagihan, 0, 5) as $t): ?>
                    <div class="d-flex justify-content-between small border-bottom py-1">
                        <span><?= e($t['jenis']) ?> · <?= e($t['periode']) ?></span>
                        <span class="money"><?= e(rupiah(Keuangan::sisa($t))) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

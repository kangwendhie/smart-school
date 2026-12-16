<?php
$tot = array_sum($rekap);
$hadir = ($rekap['H'] ?? 0) + ($rekap['T'] ?? 0);
$sisa = 0;
foreach ($tagihan as $t) {
    $sisa += Keuangan::sisa($t);
}
?>
<div class="page-header">
    <div class="profil-head">
        <div class="profil-avatar"><?= e(mb_strtoupper(mb_substr($s['nama'], 0, 1))) ?></div>
        <div>
            <h1><?= e($s['nama']) ?></h1>
            <p class="subtitle">NIS <?= e($s['nis']) ?> · Kelas <?= e($s['kelas'] ?? '-') ?> · <?= status_badge(STATUS_SISWA, $s['status']) ?></p>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="<?= e(url('siswa')) ?>"><i class="bi bi-arrow-left"></i> Kembali</a>
        <a class="btn btn-outline-secondary" href="<?= e(url('siswa/cetak', ['id' => $s['id']])) ?>" target="_blank"><i class="bi bi-printer"></i> Cetak Buku Induk</a>
        <?php if (can('keuangan.kelola')): ?>
            <a class="btn btn-outline-primary" href="<?= e(url('keuangan/bayar', ['siswa' => $s['id']])) ?>"><i class="bi bi-cash-coin"></i> Bayar</a>
        <?php endif; ?>
        <?php if (can('induk.kelola')): ?>
            <a class="btn btn-primary" href="<?= e(url('siswa/form', ['id' => $s['id']])) ?>"><i class="bi bi-pencil"></i> Ubah</a>
            <form method="post" action="<?= e(url('siswa/hapus')) ?>" data-confirm="Hapus data siswa <?= e($s['nama']) ?>? Data absensi siswa ini ikut terhapus.">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $s['id'] ?>">
                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header">Biodata Siswa</div>
            <div class="card-body">
                <dl class="dl-grid">
                    <dt>NIS</dt><dd><?= e($s['nis']) ?></dd>
                    <dt>NISN</dt><dd><?= e($s['nisn'] ?: '-') ?></dd>
                    <dt>NIK</dt><dd><?= e($s['nik'] ?: '-') ?></dd>
                    <dt>Jenis kelamin</dt><dd><?= $s['jk'] === 'P' ? 'Perempuan' : 'Laki-laki' ?></dd>
                    <dt>Tempat, tanggal lahir</dt><dd><?= e(($s['tempat_lahir'] ?: '-') . ', ' . tgl($s['tgl_lahir'])) ?></dd>
                    <dt>Agama</dt><dd><?= e($s['agama'] ?: '-') ?></dd>
                    <dt>Alamat</dt><dd><?= e($s['alamat'] ?: '-') ?></dd>
                    <dt>No. HP</dt><dd><?= e($s['hp'] ?: '-') ?></dd>
                    <dt>Kelas / wali kelas</dt><dd><?= e($s['kelas'] ?? '-') ?> / <?= e($s['wali'] ?? '-') ?></dd>
                    <dt>Tahun masuk</dt><dd><?= e($s['tahun_masuk'] ?: '-') ?></dd>
                    <dt>Asal sekolah</dt><dd><?= e($s['asal_sekolah'] ?: '-') ?></dd>
                    <?php if ($s['status'] !== 'aktif'): ?><dt>Tanggal keluar</dt><dd><?= e(tgl($s['tgl_keluar'])) ?></dd><?php endif; ?>
                    <dt>Keterangan</dt><dd><?= e($s['keterangan'] ?: '-') ?></dd>
                </dl>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Data Orang Tua / Wali</div>
            <div class="card-body">
                <dl class="dl-grid">
                    <dt>Nama ayah</dt><dd><?= e($s['nama_ayah'] ?: '-') ?> <span class="text-muted">(<?= e($s['pekerjaan_ayah'] ?: '-') ?>)</span></dd>
                    <dt>Nama ibu</dt><dd><?= e($s['nama_ibu'] ?: '-') ?> <span class="text-muted">(<?= e($s['pekerjaan_ibu'] ?: '-') ?>)</span></dd>
                    <dt>Nama wali</dt><dd><?= e($s['nama_wali'] ?: '-') ?></dd>
                    <dt>No. HP orang tua</dt><dd><?= e($s['hp_ortu'] ?: '-') ?></dd>
                    <dt>Akun portal</dt><dd><?= $akun ? '<code>' . e($akun['username']) . '</code> ' . ($akun['aktif'] ? '' : badge('Nonaktif', 'secondary')) : '<span class="text-muted">Belum dibuat</span>' ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header">Kehadiran Tahun Ajaran Ini</div>
            <div class="card-body">
                <div class="d-flex align-items-end gap-2 mb-2">
                    <div class="display-6 fw-bold"><?= $tot ? angka($hadir / $tot * 100, 1) : 0 ?>%</div>
                    <div class="text-muted pb-2">dari <?= angka($tot) ?> hari tercatat</div>
                </div>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <?php foreach (STATUS_ABSEN as $k => [$l, $c]): ?><span class="badge text-bg-<?= $c ?>"><?= e($l) ?> <?= angka($rekap[$k] ?? 0) ?></span><?php endforeach; ?>
                </div>
                <?php if ($absen): ?>
                    <div class="small fw-semibold mb-1">Ketidakhadiran / keterlambatan terakhir</div>
                    <ul class="list-unstyled small mb-0">
                        <?php foreach ($absen as $a): ?>
                            <li class="d-flex justify-content-between border-bottom py-1"><span><?= e(tgl_hari($a['tanggal'])) ?></span><span><?= absen_badge($a['status']) ?> <span class="text-muted"><?= e($a['keterangan'] ?? '') ?></span></span></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        <?php if (can('keuangan.lihat')): ?>
        <div class="card">
            <div class="card-header d-flex justify-content-between"><span>Tagihan</span><span class="<?= $sisa > 0 ? 'text-danger' : 'text-success' ?>">Sisa <?= e(rupiah($sisa)) ?></span></div>
            <div class="table-responsive" style="max-height: 420px">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Tagihan</th><th class="num">Nominal</th><th class="num">Sisa</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (!$tagihan): ?><tr><td colspan="4" class="text-muted text-center py-3">Belum ada tagihan.</td></tr><?php endif; ?>
                    <?php foreach ($tagihan as $t): ?>
                        <tr><td><?= e($t['jenis']) ?><div class="small text-muted"><?= e($t['periode']) ?></div></td>
                            <td class="num"><?= e(rupiah($t['nominal'] - $t['potongan'])) ?></td>
                            <td class="num"><?= e(rupiah(Keuangan::sisa($t))) ?></td>
                            <td><?= status_badge(STATUS_TAGIHAN, $t['status']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

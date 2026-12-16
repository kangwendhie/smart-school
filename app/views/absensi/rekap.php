<?php
$route = $jenis === 'siswa' ? 'absensi/rekap' : 'absensi/rekap-guru';
$param = ['kelas' => $kid ?: null, 'bulan' => $bulan, 'tahun' => $tahun];
?>
<div class="page-header">
    <div><h1><?= e($title) ?></h1><p class="subtitle"><?= e(BULAN[$bulan] . ' ' . $tahun) ?><?= $namaKelas ? ' · Kelas ' . e($namaKelas) : '' ?></p></div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="<?= e(url($route, $param + ['format' => 'csv'])) ?>"><i class="bi bi-filetype-csv"></i> Unduh CSV</a>
        <a class="btn btn-primary" target="_blank" href="<?= e(url($route, $param + ['format' => 'cetak'])) ?>"><i class="bi bi-printer"></i> Cetak</a>
    </div>
</div>

<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="<?= e($route) ?>">
    <?php if ($jenis === 'siswa'): ?>
        <div class="col-md-3"><label class="form-label small" for="kelas">Kelas</label>
            <select class="form-select" id="kelas" name="kelas">
                <?php foreach ($kelas as $k): ?><option value="<?= $k['id'] ?>"<?= selected($kid, $k['id']) ?>><?= e($k['nama']) ?></option><?php endforeach; ?>
            </select></div>
    <?php endif; ?>
    <div class="col-md-3"><label class="form-label small" for="bulan">Bulan</label>
        <select class="form-select" id="bulan" name="bulan"><?php foreach (BULAN as $n => $b): ?><option value="<?= $n ?>"<?= selected($bulan, $n) ?>><?= $b ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label small" for="tahun">Tahun</label><input type="number" class="form-control" id="tahun" name="tahun" value="<?= $tahun ?>" min="2000" max="2100"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-bordered rekap-table mb-0">
            <thead>
            <tr>
                <th rowspan="2">No</th><th rowspan="2" class="nama">Nama</th>
                <th colspan="<?= count($tglList) ?>">Tanggal</th>
                <th colspan="<?= count($kodeMap) ?>">Jumlah</th><th rowspan="2">% Hadir</th>
            </tr>
            <tr>
                <?php foreach ($tglList as $t): ?><th class="<?= hari_sekolah($t) ? '' : 'libur' ?>" title="<?= e(tgl_hari($t)) ?>"><?= (int)date('j', strtotime($t)) ?></th><?php endforeach; ?>
                <?php foreach ($kodeMap as $k => [$l, $c]): ?><th title="<?= e($l) ?>"><?= $k ?></th><?php endforeach; ?>
            </tr>
            </thead>
            <tbody>
            <?php if (!$baris): ?><tr><td colspan="<?= count($tglList) + count($kodeMap) + 3 ?>"><div class="empty-state">Tidak ada data.</div></td></tr><?php endif; ?>
            <?php foreach ($baris as $i => $b):
                $hit = array_fill_keys(array_keys($kodeMap), 0); ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="nama"><?= e($b['nama']) ?></td>
                    <?php foreach ($tglList as $t): $k = $data[$b['id']][$t] ?? ''; if ($k !== '') { $hit[$k]++; } ?>
                        <td class="<?= hari_sekolah($t) ? '' : 'libur' ?> kode-<?= e($k) ?>"><?= $k === 'H' ? '•' : e($k) ?></td>
                    <?php endforeach; ?>
                    <?php foreach ($hit as $k => $n): ?><td class="fw-semibold"><?= $n ?: '' ?></td><?php endforeach; ?>
                    <?php $tot = array_sum($hit); ?>
                    <td class="fw-semibold"><?= $tot ? angka(($hit['H'] + $hit['T']) / $tot * 100, 1) . '%' : '-' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white small text-muted">• = Hadir · kolom abu-abu = hari libur (Minggu<?= setting('hari_sekolah', '6') === '5' ? '/Sabtu' : '' ?>). % Hadir dihitung dari hari yang sudah diabsen (Hadir + Terlambat).</div>
</div>

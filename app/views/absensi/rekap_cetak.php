<h1 class="judul"><?= e($title) ?></h1>
<div class="sub-judul">
    Bulan <?= e(BULAN[$bulan] . ' ' . $tahun) ?><?= $namaKelas ? ' · Kelas ' . e($namaKelas) : '' ?>
    <?php $ta = tahun_aktif(); if ($ta): ?> · Tahun Ajaran <?= e($ta['nama']) ?><?php endif; ?>
</div>
<table class="tbl rekap">
    <thead>
    <tr>
        <th rowspan="2">No</th><th rowspan="2">Nama</th>
        <th colspan="<?= count($tglList) ?>">Tanggal</th>
        <th colspan="<?= count($kodeMap) ?>">Jumlah</th><th rowspan="2">%</th>
    </tr>
    <tr>
        <?php foreach ($tglList as $t): ?><th><?= (int)date('j', strtotime($t)) ?></th><?php endforeach; ?>
        <?php foreach ($kodeMap as $k => $x): ?><th><?= $k ?></th><?php endforeach; ?>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($baris as $i => $b): $hit = array_fill_keys(array_keys($kodeMap), 0); ?>
        <tr>
            <td class="c"><?= $i + 1 ?></td>
            <td style="white-space:nowrap"><?= e($b['nama']) ?></td>
            <?php foreach ($tglList as $t): $k = $data[$b['id']][$t] ?? ''; if ($k !== '') { $hit[$k]++; } ?>
                <td class="c<?= hari_sekolah($t) ? '' : ' libur' ?>"><?= $k === 'H' ? '•' : e($k) ?></td>
            <?php endforeach; ?>
            <?php foreach ($hit as $n): ?><td class="c"><?= $n ?: '' ?></td><?php endforeach; ?>
            <?php $tot = array_sum($hit); ?>
            <td class="c"><?= $tot ? angka(($hit['H'] + $hit['T']) / $tot * 100, 0) : '-' ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div style="font-size:8pt;margin-top:4px">Keterangan: • Hadir, <?php foreach ($kodeMap as $k => [$l]): if ($k !== 'H'): ?><?= $k ?> <?= e($l) ?>, <?php endif; endforeach; ?>kolom abu-abu = hari libur.</div>
<div class="ttd">
    <div>Mengetahui,<br>Kepala Sekolah<div class="space"></div><div class="nama"><?= e(setting('kepala_sekolah', '..............................')) ?></div><?php if (setting('nip_kepala')): ?>NIP. <?= e(setting('nip_kepala')) ?><?php endif; ?></div>
    <div><?= e(setting('kota', '................')) ?>, <?= e(tgl(today())) ?><br><?= $jenis === 'siswa' ? 'Wali Kelas' : 'Petugas' ?><div class="space"></div><div class="nama"><?= e($wali ?: '..............................') ?></div></div>
</div>

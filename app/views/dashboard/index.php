<?php
$sapa = (int)date('G') < 11 ? 'Selamat pagi' : ((int)date('G') < 15 ? 'Selamat siang' : ((int)date('G') < 18 ? 'Selamat sore' : 'Selamat malam'));
?>
<div class="page-header">
    <div>
        <h1><?= e($sapa) ?>, <?= e($u['nama']) ?></h1>
        <p class="subtitle"><?= e(role_label($u['role'])) ?> · <?= e(nama_sekolah()) ?></p>
    </div>
</div>

<?php if (!empty($akunBawaan)): ?>
    <div class="alert alert-warning d-flex gap-2 align-items-start">
        <i class="bi bi-shield-exclamation fs-5"></i>
        <div>
            <strong>Akun masih memakai kata sandi bawaan:</strong> <?= e(implode(', ', $akunBawaan)) ?>.
            Ganti kata sandi atau nonaktifkan akun tersebut di menu <a href="<?= e(url('pengguna')) ?>">Pengguna</a> sebelum aplikasi dipakai sungguhan.
        </div>
    </div>
<?php endif; ?>

<?php if (has_role('guru')): ?>
    <div class="row g-3 mb-3">
        <div class="col-lg-5">
            <div class="card check-in-card h-100">
                <div class="card-body">
                    <h2 class="h6 mb-3"><i class="bi bi-fingerprint"></i> Presensi Saya Hari Ini</h2>
                    <?php if (!$u['guru_id']): ?>
                        <p class="text-muted mb-0">Akun Anda belum ditautkan ke data guru. Hubungi admin.</p>
                    <?php else: ?>
                        <?php $a = $absenSaya ?? null; ?>
                        <div class="d-flex gap-4 mb-3">
                            <div><div class="small text-muted">Datang</div><div class="fs-4 fw-bold"><?= e(($a['jam_masuk'] ?? null) ? substr($a['jam_masuk'], 0, 5) : '--:--') ?></div></div>
                            <div><div class="small text-muted">Pulang</div><div class="fs-4 fw-bold"><?= e(($a['jam_pulang'] ?? null) ? substr($a['jam_pulang'], 0, 5) : '--:--') ?></div></div>
                            <div><div class="small text-muted">Status</div><div class="mt-1"><?= absen_badge($a['status'] ?? null) ?></div></div>
                        </div>
                        <?php if (!$a || (!$a['jam_masuk'] && in_array($a['status'], ['H', 'T'], true))): ?>
                            <form method="post" action="<?= e(url('absensi/mandiri')) ?>"><?= csrf_field() ?><input type="hidden" name="aksi" value="masuk">
                                <button class="btn btn-primary"><i class="bi bi-box-arrow-in-right"></i> Presensi Datang</button></form>
                        <?php elseif ($a['jam_masuk'] && !$a['jam_pulang']): ?>
                            <form method="post" action="<?= e(url('absensi/mandiri')) ?>"><?= csrf_field() ?><input type="hidden" name="aksi" value="pulang">
                                <button class="btn btn-outline-primary"><i class="bi bi-box-arrow-right"></i> Presensi Pulang</button></form>
                        <?php else: ?>
                            <p class="text-success mb-0"><i class="bi bi-check2-circle"></i> Presensi hari ini sudah lengkap.</p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">Kelas Perwalian</div>
                <div class="card-body">
                    <?php if (empty($kelasWali)): ?>
                        <p class="text-muted mb-0">Anda tidak menjadi wali kelas mana pun.</p>
                    <?php else: foreach ($kelasWali as $k): ?>
                        <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                            <div class="flex-grow-1">
                                <div class="fw-semibold"><?= e($k['nama']) ?></div>
                                <div class="small text-muted"><?= angka($k['jml']) ?> siswa aktif</div>
                            </div>
                            <?php if ((int)$k['sudah'] > 0): ?>
                                <span class="badge text-bg-success">Sudah diabsen</span>
                            <?php else: ?>
                                <span class="badge text-bg-warning">Belum diabsen</span>
                            <?php endif; ?>
                            <a class="btn btn-sm btn-primary" href="<?= e(url('absensi/siswa', ['kelas' => $k['id']])) ?>"><i class="bi bi-clipboard-check"></i> Absen</a>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (isset($stat)): ?>
<div class="row g-3 mb-3">
    <?php
    $cards = [
        ['Siswa aktif', angka($stat['siswa']), 'L ' . angka($stat['siswa_l']) . ' · P ' . angka($stat['siswa'] - $stat['siswa_l']), 'mortarboard', 'primary', 'siswa'],
        ['Guru & pegawai', angka($stat['guru']), 'aktif', 'person-badge', 'success', 'guru'],
        ['Kelas / rombel', angka($stat['kelas']), 'rombongan belajar', 'door-open', 'warning', 'kelas'],
        ['Mata pelajaran', angka($stat['mapel']), 'terdaftar', 'book', 'info', 'mapel'],
    ];
    foreach ($cards as [$label, $val, $sub, $icon, $color, $route]): ?>
        <div class="col-6 col-xl-3">
            <a class="card stat-card h-100" href="<?= e(url($route)) ?>">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-soft-<?= $color ?>"><i class="bi bi-<?= $icon ?>"></i></div>
                    <div class="min-w-0">
                        <div class="stat-value"><?= $val ?></div>
                        <div class="stat-label"><?= e($label) ?> · <?= e($sub) ?></div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if (isset($uang)): ?>
<div class="row g-3 mb-3">
    <?php
    $cards = [
        ['Penerimaan siswa bulan ini', rupiah($uang['masuk_bulan']), 'hari ini ' . rupiah($uang['masuk_hari']), 'cash-coin', 'success', 'keuangan/riwayat'],
        ['Kas masuk lain (bulan ini)', rupiah($uang['kas_masuk']), 'BOS, sumbangan, dll.', 'box-arrow-in-down', 'info', 'keuangan/kas'],
        ['Pengeluaran bulan ini', rupiah($uang['kas_keluar']), 'kas umum', 'box-arrow-up', 'warning', 'keuangan/kas'],
        ['Tunggakan jatuh tempo', rupiah($uang['tunggakan']), angka($uang['siswa_nunggak']) . ' siswa', 'exclamation-diamond', 'danger', 'keuangan/tunggakan'],
    ];
    foreach ($cards as [$label, $val, $sub, $icon, $color, $route]): ?>
        <div class="col-md-6 col-xl-3">
            <a class="card stat-card h-100" href="<?= e(url($route)) ?>">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-soft-<?= $color ?>"><i class="bi bi-<?= $icon ?>"></i></div>
                    <div class="min-w-0">
                        <div class="stat-value money"><?= e($val) ?></div>
                        <div class="stat-label"><?= e($label) ?><br><?= e($sub) ?></div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="row g-3">
    <?php if (isset($absenHariIni)): ?>
        <?php
        $totalAbsen = array_sum($absenHariIni);
        $hadir = ($absenHariIni['H'] ?? 0) + ($absenHariIni['T'] ?? 0);
        ?>
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Kehadiran Siswa Hari Ini</span>
                    <?php if (can('absensi.siswa')): ?><a class="btn btn-sm btn-outline-primary" href="<?= e(url('absensi/siswa')) ?>">Input absensi</a><?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if ($totalAbsen === 0): ?>
                        <p class="text-muted">Belum ada absensi siswa yang diinput hari ini.</p>
                    <?php else: ?>
                        <div class="d-flex align-items-end gap-2 mb-2">
                            <div class="display-6 fw-bold"><?= angka($hadir / $totalAbsen * 100, 1) ?>%</div>
                            <div class="text-muted pb-2">hadir dari <?= angka($totalAbsen) ?> siswa tercatat</div>
                        </div>
                        <div class="stack-bar mb-2" aria-hidden="true">
                            <?php foreach (STATUS_ABSEN as $k => [$l, $c]): if (!empty($absenHariIni[$k])): ?>
                                <span class="bg-<?= $c ?>" style="width: <?= $absenHariIni[$k] / $totalAbsen * 100 ?>%"></span>
                            <?php endif; endforeach; ?>
                        </div>
                        <div class="d-flex flex-wrap gap-3 small mb-3">
                            <?php foreach (STATUS_ABSEN as $k => [$l, $c]): ?>
                                <span><i class="bi bi-circle-fill text-<?= $c ?>"></i> <?= e($l) ?>: <strong><?= angka($absenHariIni[$k] ?? 0) ?></strong></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($kelasBelum) && hari_sekolah($hari)): ?>
                        <div class="small fw-semibold mb-1">Kelas belum diabsen (<?= count($kelasBelum) ?>):</div>
                        <div class="d-flex flex-wrap gap-1">
                            <?php foreach ($kelasBelum as $k): ?>
                                <a class="badge rounded-pill text-bg-light border text-decoration-none" href="<?= e(url('absensi/siswa', ['kelas' => $k['id']])) ?>" title="Wali: <?= e($k['wali'] ?? '-') ?>"><?= e($k['nama']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($guruHariIni)): ?>
                        <hr>
                        <div class="small"><strong>Guru hari ini:</strong>
                            <?php foreach (STATUS_ABSEN_GURU as $k => [$l, $c]): if (!empty($guruHariIni[$k])): ?>
                                <span class="ms-2"><?= e($l) ?> <?= angka($guruHariIni[$k]) ?></span>
                            <?php endif; endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header">Tren Kehadiran Siswa (7 hari sekolah terakhir)</div>
                <div class="card-body">
                    <?php if (empty($tren)): ?>
                        <p class="text-muted mb-0">Belum ada data.</p>
                    <?php else: foreach (array_reverse($tren) as $t): $p = $t['total'] ? $t['hadir'] / $t['total'] * 100 : 0; ?>
                        <div class="bar-row">
                            <span><?= e(HARI[(int)date('w', strtotime($t['tanggal']))] . ', ' . date('d/m', strtotime($t['tanggal']))) ?></span>
                            <span class="bar"><span style="width: <?= $p ?>%"></span></span>
                            <span class="fw-semibold"><?= angka($p, 1) ?>%</span>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($bayarTerakhir)): ?>
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Pembayaran Terakhir</span>
                    <a class="btn btn-sm btn-outline-primary" href="<?= e(url('keuangan/riwayat')) ?>">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>No. Kuitansi</th><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th class="num">Jumlah</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($bayarTerakhir as $p): ?>
                            <tr class="<?= $p['batal'] ? 'text-decoration-line-through text-muted' : '' ?>">
                                <td><a href="<?= e(url('keuangan/kuitansi', ['id' => $p['id']])) ?>"><?= e($p['no_kuitansi']) ?></a></td>
                                <td><?= e(tgl_pendek($p['tanggal'])) ?></td>
                                <td><?= e($p['nama']) ?></td>
                                <td><?= e($p['kelas'] ?? '-') ?></td>
                                <td class="num"><?= e(rupiah($p['total'])) ?></td>
                                <td><?= $p['batal'] ? badge('Batal', 'secondary') : '' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

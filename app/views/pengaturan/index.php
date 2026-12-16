<?php
$txt = static function (string $k, string $label, string $col = 'col-md-6', string $extra = '') use ($s): string {
    return '<div class="' . $col . '"><label class="form-label" for="p_' . $k . '">' . e($label) . '</label>'
        . '<input class="form-control" id="p_' . $k . '" name="' . $k . '" value="' . e($s[$k]) . '" ' . $extra . '></div>';
};
?>
<div class="page-header">
    <div><h1>Pengaturan</h1><p class="subtitle">Identitas sekolah, penandatangan laporan, dan aturan absensi</p></div>
</div>
<form method="post" action="<?= e(url('pengaturan')) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-xl-7">
            <div class="card mb-3">
                <div class="card-header">Identitas Sekolah (kop laporan)</div>
                <div class="card-body row g-3">
                    <?= $txt('nama_sekolah', 'Nama sekolah', 'col-md-8', 'required maxlength="150"') ?>
                    <?= $txt('npsn', 'NPSN', 'col-md-4', 'maxlength="20"') ?>
                    <div class="col-md-4"><label class="form-label" for="p_jenjang">Jenjang</label>
                        <select class="form-select" id="p_jenjang" name="jenjang"><?php foreach (['SD', 'SMP', 'SMA', 'SMK', 'MI', 'MTs', 'MA'] as $j): ?><option<?= selected($s['jenjang'], $j) ?>><?= $j ?></option><?php endforeach; ?></select></div>
                    <?= $txt('yayasan', 'Yayasan / dinas induk (baris atas kop)', 'col-md-8', 'maxlength="150" placeholder="mis. PEMERINTAH KABUPATEN ... / YAYASAN ..."') ?>
                    <?= $txt('alamat', 'Alamat', 'col-md-8', 'maxlength="255"') ?>
                    <?= $txt('kota', 'Kota/Kabupaten', 'col-md-4', 'maxlength="60"') ?>
                    <?= $txt('telepon', 'Telepon', 'col-md-4', 'maxlength="40"') ?>
                    <?= $txt('email', 'Email', 'col-md-4', 'maxlength="120"') ?>
                    <?= $txt('website', 'Website', 'col-md-4', 'maxlength="120"') ?>
                    <?= $txt('nama_aplikasi', 'Nama aplikasi', 'col-md-6', 'maxlength="40"') ?>
                </div>
            </div>
            <div class="card">
                <div class="card-header">Penandatangan</div>
                <div class="card-body row g-3">
                    <?= $txt('kepala_sekolah', 'Nama kepala sekolah', 'col-md-7', 'maxlength="120"') ?>
                    <?= $txt('nip_kepala', 'NIP kepala sekolah', 'col-md-5', 'maxlength="30"') ?>
                    <?= $txt('bendahara', 'Nama bendahara', 'col-md-7', 'maxlength="120"') ?>
                    <?= $txt('nip_bendahara', 'NIP bendahara', 'col-md-5', 'maxlength="30"') ?>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card mb-3">
                <div class="card-header">Absensi</div>
                <div class="card-body row g-3">
                    <div class="col-md-6"><label class="form-label" for="p_hari">Hari sekolah</label>
                        <select class="form-select" id="p_hari" name="hari_sekolah"><option value="6"<?= selected($s['hari_sekolah'], '6') ?>>6 hari (Senin–Sabtu)</option><option value="5"<?= selected($s['hari_sekolah'], '5') ?>>5 hari (Senin–Jumat)</option></select></div>
                    <?= $txt('jam_masuk', 'Batas jam masuk guru', 'col-md-6', 'type="time"') ?>
                    <div class="col-12">
                        <input type="hidden" name="guru_absen_semua_kelas" value="0">
                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="p_semua" name="guru_absen_semua_kelas" value="1"<?= checked($s['guru_absen_semua_kelas'] === '1') ?>>
                            <label class="form-check-label" for="p_semua">Semua guru boleh mengabsen semua kelas</label></div>
                        <div class="form-text">Bila nonaktif, guru hanya dapat mengabsen kelas yang ia menjadi wali kelasnya.</div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">Keuangan</div>
                <div class="card-body">
                    <label class="form-label" for="p_info">Informasi pembayaran untuk orang tua</label>
                    <textarea class="form-control" id="p_info" name="info_pembayaran" rows="4" maxlength="1000" placeholder="mis. Transfer ke Bank ... No. Rek ... a.n. ..."><?= e($s['info_pembayaran']) ?></textarea>
                    <div class="form-text">Ditampilkan di portal siswa/orang tua pada halaman tagihan.</div>
                </div>
            </div>
        </div>
    </div>
    <button class="btn btn-primary btn-lg mt-3"><i class="bi bi-save"></i> Simpan Pengaturan</button>
</form>

<?php
$old = $_SESSION['old'] ?? null;
unset($_SESSION['old']);
$v = static fn(string $k) => $old[$k] ?? ($s[$k] ?? '');
$txt = static function (string $name, string $label, string $col = 'col-md-6', string $extra = '') use ($v): string {
    return '<div class="' . $col . '"><label class="form-label" for="f_' . $name . '">' . e($label) . '</label>'
        . '<input class="form-control" id="f_' . $name . '" name="' . $name . '" value="' . e($v($name)) . '" ' . $extra . '></div>';
};
?>
<div class="page-header">
    <div>
        <h1><?= e($title) ?></h1>
        <p class="subtitle">Isian bertanda * wajib diisi</p>
    </div>
    <a class="btn btn-outline-secondary" href="<?= e($s['id'] ? url('siswa/lihat', ['id' => $s['id']]) : url('siswa')) ?>"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<form method="post" action="<?= e(url('siswa/simpan')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
    <div class="card mb-3">
        <div class="card-header">Identitas Siswa</div>
        <div class="card-body row g-3">
            <?= $txt('nis', 'NIS *', 'col-md-3', 'required maxlength="20"') ?>
            <?= $txt('nisn', 'NISN', 'col-md-3', 'maxlength="10" inputmode="numeric" pattern="\d{10}" title="10 digit angka"') ?>
            <?= $txt('nik', 'NIK', 'col-md-3', 'maxlength="16" inputmode="numeric" pattern="\d{16}" title="16 digit angka"') ?>
            <div class="col-md-3">
                <label class="form-label" for="f_jk">Jenis kelamin *</label>
                <select class="form-select" id="f_jk" name="jk"><option value="L"<?= selected($v('jk'), 'L') ?>>Laki-laki</option><option value="P"<?= selected($v('jk'), 'P') ?>>Perempuan</option></select>
            </div>
            <?= $txt('nama', 'Nama lengkap *', 'col-md-6', 'required maxlength="120"') ?>
            <?= $txt('tempat_lahir', 'Tempat lahir', 'col-md-3', 'maxlength="60"') ?>
            <?= $txt('tgl_lahir', 'Tanggal lahir', 'col-md-3', 'type="date"') ?>
            <div class="col-md-3">
                <label class="form-label" for="f_agama">Agama</label>
                <select class="form-select" id="f_agama" name="agama"><option value="">-</option>
                    <?php foreach (AGAMA as $a): ?><option<?= selected($v('agama'), $a) ?>><?= e($a) ?></option><?php endforeach; ?>
                </select>
            </div>
            <?= $txt('hp', 'No. HP siswa', 'col-md-3', 'maxlength="30"') ?>
            <?= $txt('alamat', 'Alamat', 'col-md-6', 'maxlength="255"') ?>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">Data Akademik</div>
        <div class="card-body row g-3">
            <div class="col-md-3">
                <label class="form-label" for="f_kelas">Kelas</label>
                <select class="form-select" id="f_kelas" name="kelas_id"><option value="">(Belum ada kelas)</option>
                    <?php foreach ($kelas as $k): ?><option value="<?= $k['id'] ?>"<?= selected($v('kelas_id'), $k['id']) ?>><?= e($k['nama']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <?= $txt('tahun_masuk', 'Tahun masuk', 'col-md-2', 'type="number" min="1990" max="2100"') ?>
            <?= $txt('asal_sekolah', 'Asal sekolah', 'col-md-4', 'maxlength="120"') ?>
            <div class="col-md-3">
                <label class="form-label" for="f_status">Status</label>
                <select class="form-select" id="f_status" name="status">
                    <?php foreach (STATUS_SISWA as $k => [$l]): ?><option value="<?= $k ?>"<?= selected($v('status'), $k) ?>><?= e($l) ?></option><?php endforeach; ?>
                </select>
            </div>
            <?= $txt('tgl_keluar', 'Tanggal keluar/lulus', 'col-md-3', 'type="date"') ?>
            <?= $txt('keterangan', 'Keterangan', 'col-md-9', 'maxlength="255"') ?>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">Orang Tua / Wali</div>
        <div class="card-body row g-3">
            <?= $txt('nama_ayah', 'Nama ayah', 'col-md-4', 'maxlength="120"') ?>
            <?= $txt('pekerjaan_ayah', 'Pekerjaan ayah', 'col-md-2', 'maxlength="60"') ?>
            <?= $txt('nama_ibu', 'Nama ibu', 'col-md-4', 'maxlength="120"') ?>
            <?= $txt('pekerjaan_ibu', 'Pekerjaan ibu', 'col-md-2', 'maxlength="60"') ?>
            <?= $txt('nama_wali', 'Nama wali (bila ada)', 'col-md-6', 'maxlength="120"') ?>
            <?= $txt('hp_ortu', 'No. HP orang tua/wali', 'col-md-6', 'maxlength="30"') ?>
        </div>
    </div>
    <button class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Simpan</button>
</form>

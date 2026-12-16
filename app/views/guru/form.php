<?php
$old = $_SESSION['old'] ?? null;
unset($_SESSION['old']);
$v = static fn(string $k) => $old[$k] ?? ($g[$k] ?? '');
$txt = static function (string $name, string $label, string $col = 'col-md-6', string $extra = '') use ($v): string {
    return '<div class="' . $col . '"><label class="form-label" for="f_' . $name . '">' . e($label) . '</label>'
        . '<input class="form-control" id="f_' . $name . '" name="' . $name . '" value="' . e($v($name)) . '" ' . $extra . '></div>';
};
?>
<div class="page-header">
    <div><h1><?= e($title) ?></h1><p class="subtitle">Isian bertanda * wajib diisi</p></div>
    <a class="btn btn-outline-secondary" href="<?= e($g['id'] ? url('guru/lihat', ['id' => $g['id']]) : url('guru')) ?>"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<form method="post" action="<?= e(url('guru/simpan')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
    <div class="card mb-3">
        <div class="card-body row g-3">
            <?= $txt('nama', 'Nama lengkap & gelar *', 'col-md-6', 'required maxlength="120"') ?>
            <?= $txt('nip', 'NIP', 'col-md-3', 'maxlength="18" inputmode="numeric" pattern="\d{18}" title="18 digit angka"') ?>
            <?= $txt('nuptk', 'NUPTK', 'col-md-3', 'maxlength="30"') ?>
            <div class="col-md-3"><label class="form-label" for="f_jk">Jenis kelamin</label>
                <select class="form-select" id="f_jk" name="jk"><option value="L"<?= selected($v('jk'), 'L') ?>>Laki-laki</option><option value="P"<?= selected($v('jk'), 'P') ?>>Perempuan</option></select></div>
            <?= $txt('tempat_lahir', 'Tempat lahir', 'col-md-3', 'maxlength="60"') ?>
            <?= $txt('tgl_lahir', 'Tanggal lahir', 'col-md-3', 'type="date"') ?>
            <div class="col-md-3"><label class="form-label" for="f_agama">Agama</label>
                <select class="form-select" id="f_agama" name="agama"><option value="">-</option>
                    <?php foreach (AGAMA as $a): ?><option<?= selected($v('agama'), $a) ?>><?= e($a) ?></option><?php endforeach; ?></select></div>
            <?= $txt('jabatan', 'Jabatan / tugas', 'col-md-4', 'maxlength="80" placeholder="mis. Guru Matematika"') ?>
            <div class="col-md-3"><label class="form-label" for="f_sp">Status kepegawaian</label>
                <select class="form-select" id="f_sp" name="status_pegawai"><option value="">-</option>
                    <?php foreach (STATUS_PEGAWAI as $s): ?><option<?= selected($v('status_pegawai'), $s) ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
            <?= $txt('tmt', 'TMT (mulai bertugas)', 'col-md-2', 'type="date"') ?>
            <?= $txt('pendidikan', 'Pendidikan terakhir', 'col-md-3', 'maxlength="60"') ?>
            <?= $txt('alamat', 'Alamat', 'col-md-6', 'maxlength="255"') ?>
            <?= $txt('hp', 'No. HP', 'col-md-3', 'maxlength="30"') ?>
            <?= $txt('email', 'Email', 'col-md-3', 'type="email" maxlength="120"') ?>
            <div class="col-12">
                <input type="hidden" name="aktif" value="0">
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="f_aktif" name="aktif" value="1"<?= checked((string)$v('aktif') === '1') ?>><label class="form-check-label" for="f_aktif">Masih aktif bertugas</label></div>
            </div>
        </div>
    </div>
    <button class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Simpan</button>
</form>

<?php
$old = $_SESSION['old'] ?? null;
unset($_SESSION['old']);
$v = static fn(string $k) => $old[$k] ?? ($u[$k] ?? '');
$role = (string)$v('role');
?>
<div class="page-header">
    <div><h1><?= e($title) ?></h1></div>
    <a class="btn btn-outline-secondary" href="<?= e(url('pengguna')) ?>"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<form method="post" action="<?= e(url('pengguna/simpan')) ?>" style="max-width: 760px">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
    <div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-6"><label class="form-label" for="f_un">Nama pengguna *</label><input class="form-control" id="f_un" name="username" value="<?= e($v('username')) ?>" required pattern="[a-z0-9_.]{3,50}" autocomplete="off"><div class="form-text">Huruf kecil, angka, titik, garis bawah.</div></div>
            <div class="col-md-6"><label class="form-label" for="f_nama">Nama tampilan *</label><input class="form-control" id="f_nama" name="nama" value="<?= e($v('nama')) ?>" required maxlength="120"></div>
            <div class="col-md-6"><label class="form-label" for="f_role">Role *</label>
                <select class="form-select" id="f_role" name="role" onchange="document.querySelectorAll('[data-role-show]').forEach(e=>e.hidden=!e.dataset.roleShow.split(',').includes(this.value))">
                    <?php foreach (ROLES as $r => $l): ?><option value="<?= $r ?>"<?= selected($role, $r) ?>><?= e($l) ?></option><?php endforeach; ?>
                </select></div>
            <div class="col-md-6"><label class="form-label" for="f_pass"><?= $u['id'] ? 'Kata sandi baru' : 'Kata sandi *' ?></label>
                <input type="password" class="form-control" id="f_pass" name="password" minlength="6" autocomplete="new-password" <?= $u['id'] ? 'placeholder="kosongkan bila tidak diubah"' : 'required' ?>></div>
            <div class="col-12" data-role-show="guru,kepsek,tu,bendahara"<?= in_array($role, ['guru', 'kepsek', 'tu', 'bendahara'], true) ? '' : ' hidden' ?>>
                <label class="form-label" for="f_guru">Tautkan ke data guru/pegawai</label>
                <select class="form-select" id="f_guru" name="guru_id"><option value="">-</option>
                    <?php foreach ($guru as $g): ?><option value="<?= $g['id'] ?>"<?= selected($v('guru_id'), $g['id']) ?>><?= e($g['nama']) ?><?= $g['nip'] ? ' — ' . e($g['nip']) : '' ?></option><?php endforeach; ?>
                </select>
                <div class="form-text">Wajib untuk role Guru (agar dapat mengabsen kelas perwalian dan presensi mandiri).</div>
            </div>
            <div class="col-12" data-role-show="siswa"<?= $role === 'siswa' ? '' : ' hidden' ?>>
                <label class="form-label" for="f_siswa">Tautkan ke data siswa *</label>
                <select class="form-select" id="f_siswa" name="siswa_id"><option value="">-</option>
                    <?php foreach ($siswa as $s): ?><option value="<?= $s['id'] ?>"<?= selected($v('siswa_id'), $s['id']) ?>><?= e($s['kelas'] ?? '-') ?> · <?= e($s['nis']) ?> · <?= e($s['nama']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <input type="hidden" name="aktif" value="0">
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="f_aktif" name="aktif" value="1"<?= checked((string)$v('aktif') === '1') ?>><label class="form-check-label" for="f_aktif">Akun aktif</label></div>
            </div>
            <div class="col-md-6">
                <input type="hidden" name="wajib_ganti" value="0">
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="f_wg" name="wajib_ganti" value="1"<?= checked((string)($old['wajib_ganti'] ?? $u['wajib_ganti_password']) === '1') ?>><label class="form-check-label" for="f_wg">Wajib ganti kata sandi saat masuk</label></div>
            </div>
        </div>
    </div>
    <button class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Simpan</button>
</form>

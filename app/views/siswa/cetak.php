<h1 class="judul">Lembar Buku Induk Peserta Didik</h1>
<div class="sub-judul">Tahun Masuk <?= e($s['tahun_masuk'] ?: '-') ?></div>

<div class="seksi">A. Keterangan Peserta Didik</div>
<table class="bio">
    <tr><td>1. Nomor Induk Siswa (NIS)</td><td>: <?= e($s['nis']) ?></td></tr>
    <tr><td>2. NISN</td><td>: <?= e($s['nisn'] ?: '-') ?></td></tr>
    <tr><td>3. NIK</td><td>: <?= e($s['nik'] ?: '-') ?></td></tr>
    <tr><td>4. Nama lengkap</td><td>: <strong><?= e(mb_strtoupper($s['nama'])) ?></strong></td></tr>
    <tr><td>5. Jenis kelamin</td><td>: <?= $s['jk'] === 'P' ? 'Perempuan' : 'Laki-laki' ?></td></tr>
    <tr><td>6. Tempat, tanggal lahir</td><td>: <?= e(($s['tempat_lahir'] ?: '-') . ', ' . tgl($s['tgl_lahir'])) ?></td></tr>
    <tr><td>7. Agama</td><td>: <?= e($s['agama'] ?: '-') ?></td></tr>
    <tr><td>8. Alamat</td><td>: <?= e($s['alamat'] ?: '-') ?></td></tr>
    <tr><td>9. No. HP</td><td>: <?= e($s['hp'] ?: '-') ?></td></tr>
</table>

<div class="seksi">B. Keterangan Pendidikan</div>
<table class="bio">
    <tr><td>1. Asal sekolah</td><td>: <?= e($s['asal_sekolah'] ?: '-') ?></td></tr>
    <tr><td>2. Diterima tahun</td><td>: <?= e($s['tahun_masuk'] ?: '-') ?></td></tr>
    <tr><td>3. Kelas saat ini</td><td>: <?= e($s['kelas'] ?? '-') ?></td></tr>
    <tr><td>4. Wali kelas</td><td>: <?= e($s['wali'] ?? '-') ?></td></tr>
    <tr><td>5. Status</td><td>: <?= e(STATUS_SISWA[$s['status']][0] ?? $s['status']) ?><?= $s['tgl_keluar'] ? ' (' . e(tgl($s['tgl_keluar'])) . ')' : '' ?></td></tr>
</table>

<div class="seksi">C. Keterangan Orang Tua / Wali</div>
<table class="bio">
    <tr><td>1. Nama ayah</td><td>: <?= e($s['nama_ayah'] ?: '-') ?></td></tr>
    <tr><td>2. Pekerjaan ayah</td><td>: <?= e($s['pekerjaan_ayah'] ?: '-') ?></td></tr>
    <tr><td>3. Nama ibu</td><td>: <?= e($s['nama_ibu'] ?: '-') ?></td></tr>
    <tr><td>4. Pekerjaan ibu</td><td>: <?= e($s['pekerjaan_ibu'] ?: '-') ?></td></tr>
    <tr><td>5. Nama wali</td><td>: <?= e($s['nama_wali'] ?: '-') ?></td></tr>
    <tr><td>6. No. HP orang tua/wali</td><td>: <?= e($s['hp_ortu'] ?: '-') ?></td></tr>
</table>

<div class="ttd">
    <div></div>
    <div>
        <?= e(setting('kota', '................')) ?>, <?= e(tgl(today())) ?><br>Kepala Sekolah,
        <div class="space"></div>
        <div class="nama"><?= e(setting('kepala_sekolah', '..............................')) ?></div>
        <?php if (setting('nip_kepala')): ?><div>NIP. <?= e(setting('nip_kepala')) ?></div><?php endif; ?>
    </div>
</div>

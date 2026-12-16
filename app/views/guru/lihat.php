<div class="page-header">
    <div class="profil-head">
        <div class="profil-avatar"><?= e(mb_strtoupper(mb_substr($g['nama'], 0, 1))) ?></div>
        <div>
            <h1><?= e($g['nama']) ?></h1>
            <p class="subtitle"><?= e($g['jabatan'] ?? '-') ?> · <?= e($g['status_pegawai'] ?? '-') ?> <?= $g['aktif'] ? '' : badge('Nonaktif', 'secondary') ?></p>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="<?= e(url('guru')) ?>"><i class="bi bi-arrow-left"></i> Kembali</a>
        <?php if (can('induk.kelola')): ?>
            <a class="btn btn-primary" href="<?= e(url('guru/form', ['id' => $g['id']])) ?>"><i class="bi bi-pencil"></i> Ubah</a>
            <form method="post" action="<?= e(url('guru/hapus')) ?>" data-confirm="Hapus data <?= e($g['nama']) ?>? Riwayat absensinya ikut terhapus. Sebaiknya cukup dinonaktifkan.">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $g['id'] ?>">
                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
        <?php endif; ?>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Biodata</div>
            <div class="card-body">
                <dl class="dl-grid">
                    <dt>NIP</dt><dd><?= e($g['nip'] ?: '-') ?></dd>
                    <dt>NUPTK</dt><dd><?= e($g['nuptk'] ?: '-') ?></dd>
                    <dt>Jenis kelamin</dt><dd><?= $g['jk'] === 'P' ? 'Perempuan' : 'Laki-laki' ?></dd>
                    <dt>Tempat, tanggal lahir</dt><dd><?= e(($g['tempat_lahir'] ?: '-') . ', ' . tgl($g['tgl_lahir'])) ?></dd>
                    <dt>Agama</dt><dd><?= e($g['agama'] ?: '-') ?></dd>
                    <dt>Pendidikan terakhir</dt><dd><?= e($g['pendidikan'] ?: '-') ?></dd>
                    <dt>TMT</dt><dd><?= e(tgl($g['tmt'])) ?></dd>
                    <dt>Alamat</dt><dd><?= e($g['alamat'] ?: '-') ?></dd>
                    <dt>No. HP</dt><dd><?= e($g['hp'] ?: '-') ?></dd>
                    <dt>Email</dt><dd><?= e($g['email'] ?: '-') ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header">Tugas</div>
            <div class="card-body">
                <dl class="dl-grid">
                    <dt>Wali kelas</dt><dd><?= $kelas ? e(implode(', ', array_column($kelas, 'nama'))) : '-' ?></dd>
                    <dt>Mengampu</dt><dd><?= $mapel ? e(implode(', ', array_column($mapel, 'nama'))) : '-' ?></dd>
                    <dt>Akun aplikasi</dt><dd><?php foreach ($akun as $a): ?><code><?= e($a['username']) ?></code> (<?= e(role_label($a['role'])) ?>) <?php endforeach; ?><?= $akun ? '' : '-' ?></dd>
                </dl>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Kehadiran Bulan <?= e(BULAN[(int)date('n')]) ?></div>
            <div class="card-body d-flex flex-wrap gap-2">
                <?php foreach (STATUS_ABSEN_GURU as $k => [$l, $c]): ?><span class="badge text-bg-<?= $c ?>"><?= e($l) ?> <?= angka($rekap[$k] ?? 0) ?></span><?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

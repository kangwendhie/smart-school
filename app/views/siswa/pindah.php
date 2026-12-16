<div class="page-header">
    <div>
        <h1>Kenaikan &amp; Pindah Kelas</h1>
        <p class="subtitle">Pindahkan siswa antarkelas secara massal, atau tandai lulus / pindah sekolah / keluar</p>
    </div>
    <a class="btn btn-outline-secondary" href="<?= e(url('siswa')) ?>"><i class="bi bi-arrow-left"></i> Data Siswa</a>
</div>

<form class="filter-bar row g-2 align-items-end" method="get" action="index.php">
    <input type="hidden" name="r" value="siswa/pindah">
    <div class="col-md-4">
        <label class="form-label small" for="asal">Kelas asal</label>
        <select class="form-select" id="asal" name="asal" onchange="this.form.submit()">
            <option value="">Pilih kelas…</option>
            <?php foreach ($kelas as $k): ?><option value="<?= $k['id'] ?>"<?= selected($asal, $k['id']) ?>><?= e($k['nama']) ?> (<?= $k['jml'] ?> siswa)</option><?php endforeach; ?>
        </select>
    </div>
</form>

<?php if ($asal): ?>
<form method="post" action="<?= e(url('siswa/pindah')) ?>" data-confirm="Proses perubahan untuk siswa yang dicentang?">
    <?= csrf_field() ?>
    <input type="hidden" name="asal" value="<?= (int)$asal ?>">
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th style="width:40px"><input class="form-check-input" type="checkbox" data-check-all=".cek-siswa" checked aria-label="Pilih semua"></th><th>NIS</th><th>Nama</th><th>L/P</th></tr></thead>
                <tbody>
                <?php if (!$siswa): ?><tr><td colspan="4"><div class="empty-state">Tidak ada siswa aktif di kelas ini.</div></td></tr><?php endif; ?>
                <?php foreach ($siswa as $s): ?>
                    <tr><td><input class="form-check-input cek-siswa" type="checkbox" name="siswa[]" value="<?= $s['id'] ?>" checked aria-label="Pilih <?= e($s['nama']) ?>"></td>
                        <td><?= e($s['nis']) ?></td><td><?= e($s['nama']) ?></td><td><?= e($s['jk']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small" for="aksi">Tindakan</label>
                <select class="form-select" id="aksi" name="aksi">
                    <option value="kelas">Naik / pindah ke kelas tujuan</option>
                    <option value="lulus">Tandai LULUS</option>
                    <option value="pindah">Tandai PINDAH SEKOLAH</option>
                    <option value="keluar">Tandai KELUAR</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small" for="tujuan">Kelas tujuan</label>
                <select class="form-select" id="tujuan" name="tujuan">
                    <option value="">-</option>
                    <?php foreach ($kelas as $k): if ((int)$k['id'] !== (int)$asal): ?><option value="<?= $k['id'] ?>"><?= e($k['nama']) ?></option><?php endif; endforeach; ?>
                </select>
            </div>
            <div class="col-md-4"><button class="btn btn-primary w-100"><i class="bi bi-check2-square"></i> Proses</button></div>
            <div class="col-12 small text-muted">Siswa berstatus Lulus/Keluar tidak muncul lagi di daftar absensi, dan akun portalnya dinonaktifkan.</div>
        </div>
    </div>
</form>
<?php endif; ?>

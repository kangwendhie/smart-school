<div class="page-header">
    <div>
        <h1>Impor Data Siswa</h1>
        <p class="subtitle">Masukkan banyak siswa sekaligus dari file CSV (Excel)</p>
    </div>
    <a class="btn btn-outline-secondary" href="<?= e(url('siswa')) ?>"><i class="bi bi-arrow-left"></i> Data Siswa</a>
</div>

<?php if ($hasil !== null): ?>
    <div class="alert <?= $hasil['gagal'] ? 'alert-warning' : 'alert-success' ?>">
        <strong>Hasil impor:</strong> <?= $hasil['baru'] ?> siswa baru, <?= $hasil['ubah'] ?> diperbarui, <?= count($hasil['gagal']) ?> baris gagal/dilewati.
        <?php if ($hasil['gagal']): ?>
            <ul class="small mb-0 mt-2"><?php foreach (array_slice($hasil['gagal'], 0, 50) as $g): ?><li><?= e($g) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <form method="post" action="<?= e(url('siswa/impor')) ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="berkas">File CSV</label>
                        <input type="file" class="form-control" id="berkas" name="berkas" accept=".csv,text/csv" required>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="timpa" name="timpa" value="1">
                        <label class="form-check-label" for="timpa">Perbarui data bila NIS sudah ada</label>
                    </div>
                    <button class="btn btn-primary"><i class="bi bi-upload"></i> Impor</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Petunjuk</div>
            <div class="card-body small">
                <ol class="mb-2">
                    <li>Unduh <a href="<?= e(url('siswa/templat')) ?>">templat CSV</a>, buka di Excel.</li>
                    <li>Isi satu siswa per baris. Kolom wajib: <code>nis</code>, <code>nama</code>.</li>
                    <li>Kolom <code>kelas</code> diisi nama kelas persis seperti di menu Kelas (mis. <code>VII A</code>).</li>
                    <li>Tanggal lahir format <code>dd/mm/yyyy</code> atau <code>yyyy-mm-dd</code>. <code>jk</code> diisi L atau P.</li>
                    <li>Simpan sebagai <strong>CSV (dipisahkan titik koma/koma)</strong>, lalu unggah.</li>
                </ol>
                Hasil <a href="<?= e(url('siswa/ekspor')) ?>">ekspor data siswa</a> dapat juga diunggah kembali.
            </div>
        </div>
    </div>
</div>

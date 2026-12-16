<div class="page-header">
    <div><h1>Impor Data Guru &amp; Pegawai</h1><p class="subtitle">Dari file CSV (Excel)</p></div>
    <a class="btn btn-outline-secondary" href="<?= e(url('guru')) ?>"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<?php if ($hasil !== null): ?>
    <div class="alert <?= $hasil['gagal'] ? 'alert-warning' : 'alert-success' ?>">
        <strong>Hasil impor:</strong> <?= $hasil['baru'] ?> baru, <?= $hasil['ubah'] ?> diperbarui, <?= count($hasil['gagal']) ?> gagal.
        <?php if ($hasil['gagal']): ?><ul class="small mb-0 mt-2"><?php foreach ($hasil['gagal'] as $g): ?><li><?= e($g) ?></li><?php endforeach; ?></ul><?php endif; ?>
    </div>
<?php endif; ?>
<div class="row g-3">
    <div class="col-lg-6"><div class="card"><div class="card-body">
        <form method="post" action="<?= e(url('guru/impor')) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="berkas">File CSV</label><input type="file" class="form-control" id="berkas" name="berkas" accept=".csv,text/csv" required></div>
            <button class="btn btn-primary"><i class="bi bi-upload"></i> Impor</button>
        </form>
    </div></div></div>
    <div class="col-lg-6"><div class="card"><div class="card-header">Petunjuk</div><div class="card-body small">
        Unduh <a href="<?= e(url('guru/templat')) ?>">templat CSV</a>, isi satu orang per baris (kolom <code>nama</code> wajib).
        Data dengan NIP yang sama akan diperbarui. Tanggal format <code>dd/mm/yyyy</code>.
    </div></div></div>
</div>

<div class="page-header">
    <div><h1>Jenis Pembayaran</h1><p class="subtitle">SPP, uang gedung, seragam, kegiatan, dan lainnya</p></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalJenis" data-title="Tambah Jenis Pembayaran"><i class="bi bi-plus-lg"></i> Tambah</button>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Kode</th><th>Nama</th><th>Tipe</th><th class="num">Nominal bawaan</th><th>Keterangan</th><th class="num">Tagihan</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $j): ?>
                <tr class="<?= $j['aktif'] ? '' : 'text-muted' ?>">
                    <td class="fw-semibold"><?= e($j['kode']) ?></td>
                    <td><?= e($j['nama']) ?></td>
                    <td><?= $j['tipe'] === 'bulanan' ? badge('Bulanan', 'info') : badge('Sekali bayar', 'secondary') ?></td>
                    <td class="num"><?= e(rupiah($j['nominal'])) ?></td>
                    <td class="small"><?= e($j['keterangan'] ?? '') ?></td>
                    <td class="num"><?= angka($j['jml']) ?></td>
                    <td><?= $j['aktif'] ? badge('Aktif', 'success') : badge('Nonaktif', 'secondary') ?></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalJenis" data-title="Ubah Jenis Pembayaran"
                            data-edit="<?= e(json_encode(['id' => $j['id'], 'kode' => $j['kode'], 'nama' => $j['nama'], 'tipe' => $j['tipe'], 'nominal' => $j['nominal'], 'aktif' => $j['aktif'], 'keterangan' => $j['keterangan']])) ?>" title="Ubah"><i class="bi bi-pencil"></i></button>
                        <form class="d-inline" method="post" action="<?= e(url('keuangan/jenis/hapus')) ?>" data-confirm="Hapus jenis pembayaran <?= e($j['nama']) ?>?">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $j['id'] ?>"><button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalJenis" tabindex="-1" aria-labelledby="modalJenisJudul" aria-hidden="true" data-modal-form>
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="<?= e(url('keuangan/jenis/simpan')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="" data-reset>
            <div class="modal-header"><h2 class="modal-title h5" id="modalJenisJudul" data-default="Tambah Jenis Pembayaran">Tambah Jenis Pembayaran</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body row g-3">
                <div class="col-4"><label class="form-label" for="j_kode">Kode *</label><input class="form-control" id="j_kode" name="kode" required maxlength="15"></div>
                <div class="col-8"><label class="form-label" for="j_nama">Nama *</label><input class="form-control" id="j_nama" name="nama" required maxlength="100"></div>
                <div class="col-6"><label class="form-label" for="j_tipe">Tipe</label>
                    <select class="form-select" id="j_tipe" name="tipe"><option value="bulanan">Bulanan (mis. SPP)</option><option value="sekali">Sekali bayar / per tahun</option></select></div>
                <div class="col-6"><label class="form-label" for="j_nom">Nominal bawaan (Rp)</label><input class="form-control input-rupiah" id="j_nom" name="nominal" inputmode="numeric"></div>
                <div class="col-12"><label class="form-label" for="j_ket">Keterangan</label><input class="form-control" id="j_ket" name="keterangan" maxlength="255"></div>
                <div class="col-12"><input type="hidden" name="aktif" value="0"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="j_aktif" name="aktif" value="1" checked><label class="form-check-label" for="j_aktif">Aktif</label></div></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button></div>
        </form>
    </div>
</div>

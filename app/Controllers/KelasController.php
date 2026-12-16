<?php
declare(strict_types=1);

final class KelasController
{
    public static function index(): void
    {
        require_can('induk.lihat');
        view('kelas/index', [
            'title' => 'Kelas / Rombel',
            'rows'  => DB::all("SELECT k.*, g.nama AS wali,
                    (SELECT COUNT(*) FROM siswa s WHERE s.kelas_id = k.id AND s.status = 'aktif') AS jml,
                    (SELECT COUNT(*) FROM siswa s WHERE s.kelas_id = k.id AND s.status = 'aktif' AND s.jk = 'L') AS jml_l
                FROM kelas k LEFT JOIN guru g ON g.id = k.wali_guru_id ORDER BY k.tingkat, k.nama"),
            'guru'  => DB::all('SELECT id, nama FROM guru WHERE aktif = 1 ORDER BY nama'),
        ]);
    }

    public static function simpan(): void
    {
        require_can('induk.kelola');
        $id = (int)input('id');
        $data = [
            'nama'         => (string)input('nama'),
            'tingkat'      => max(1, min(13, (int)input('tingkat'))),
            'jurusan'      => input_null('jurusan'),
            'ruang'        => input_null('ruang'),
            'wali_guru_id' => int_or_null(input('wali_guru_id')),
        ];
        if ($data['nama'] === '') {
            flash('danger', 'Nama kelas wajib diisi.');
            redirect('kelas');
        }
        try {
            if ($id) {
                DB::update('kelas', $data, 'id = ?', [$id]);
            } else {
                DB::insert('kelas', $data);
            }
            log_aktivitas($id ? 'Ubah kelas' : 'Tambah kelas', $data['nama']);
            flash('success', 'Kelas ' . $data['nama'] . ' tersimpan.');
        } catch (PDOException $e) {
            if (!DB::isDuplicate($e)) {
                throw $e;
            }
            flash('danger', 'Nama kelas "' . $data['nama'] . '" sudah ada.');
        }
        redirect('kelas');
    }

    public static function hapus(): void
    {
        require_can('induk.kelola');
        $id = (int)input('id');
        if (DB::val("SELECT COUNT(*) FROM siswa WHERE kelas_id = ? AND status = 'aktif'", [$id]) > 0) {
            flash('warning', 'Kelas masih berisi siswa aktif. Pindahkan siswanya terlebih dahulu.');
            redirect('kelas');
        }
        $nama = DB::val('SELECT nama FROM kelas WHERE id = ?', [$id]);
        DB::exec('DELETE FROM kelas WHERE id = ?', [$id]);
        log_aktivitas('Hapus kelas', (string)$nama);
        flash('success', 'Kelas dihapus.');
        redirect('kelas');
    }
}

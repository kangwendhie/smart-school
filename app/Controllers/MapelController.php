<?php
declare(strict_types=1);

final class MapelController
{
    public static function index(): void
    {
        require_can('induk.lihat');
        view('mapel/index', [
            'title' => 'Mata Pelajaran',
            'rows'  => DB::all('SELECT m.*, g.nama AS guru FROM mapel m LEFT JOIN guru g ON g.id = m.guru_id ORDER BY m.kelompok, m.nama'),
            'guru'  => DB::all('SELECT id, nama FROM guru WHERE aktif = 1 ORDER BY nama'),
        ]);
    }

    public static function simpan(): void
    {
        require_can('induk.kelola');
        $id = (int)input('id');
        $data = [
            'kode'     => strtoupper((string)input('kode')),
            'nama'     => (string)input('nama'),
            'kelompok' => input_null('kelompok'),
            'guru_id'  => int_or_null(input('guru_id')),
        ];
        if ($data['kode'] === '' || $data['nama'] === '') {
            flash('danger', 'Kode dan nama mata pelajaran wajib diisi.');
            redirect('mapel');
        }
        try {
            $id ? DB::update('mapel', $data, 'id = ?', [$id]) : DB::insert('mapel', $data);
            log_aktivitas($id ? 'Ubah mapel' : 'Tambah mapel', $data['kode'] . ' ' . $data['nama']);
            flash('success', 'Mata pelajaran tersimpan.');
        } catch (PDOException $e) {
            if (!DB::isDuplicate($e)) {
                throw $e;
            }
            flash('danger', 'Kode mata pelajaran "' . $data['kode'] . '" sudah dipakai.');
        }
        redirect('mapel');
    }

    public static function hapus(): void
    {
        require_can('induk.kelola');
        DB::exec('DELETE FROM mapel WHERE id = ?', [(int)input('id')]);
        log_aktivitas('Hapus mapel', (string)input('id'));
        flash('success', 'Mata pelajaran dihapus.');
        redirect('mapel');
    }
}

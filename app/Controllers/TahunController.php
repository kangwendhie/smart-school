<?php
declare(strict_types=1);

final class TahunController
{
    public static function index(): void
    {
        require_can('induk.kelola');
        view('tahun/index', [
            'title' => 'Tahun Ajaran',
            'rows'  => DB::all('SELECT t.*, (SELECT COUNT(*) FROM tagihan g WHERE g.tahun_ajaran_id = t.id) AS jml_tagihan FROM tahun_ajaran t ORDER BY t.nama DESC'),
        ]);
    }

    public static function simpan(): void
    {
        require_can('induk.kelola');
        $id = (int)input('id');
        $nama = (string)input('nama');
        $mulai = valid_date(input('tgl_mulai'));
        $selesai = valid_date(input('tgl_selesai'));
        if (!preg_match('/^(\d{4})\/(\d{4})$/', $nama, $m) || (int)$m[2] !== (int)$m[1] + 1) {
            flash('danger', 'Format tahun ajaran harus seperti 2026/2027.');
            redirect('tahun');
        }
        if (!$mulai || !$selesai || $mulai >= $selesai) {
            flash('danger', 'Tanggal mulai dan selesai tidak valid.');
            redirect('tahun');
        }
        $data = ['nama' => $nama, 'tgl_mulai' => $mulai, 'tgl_selesai' => $selesai];
        try {
            $id ? DB::update('tahun_ajaran', $data, 'id = ?', [$id]) : DB::insert('tahun_ajaran', $data + ['aktif' => 0]);
            log_aktivitas('Simpan tahun ajaran', $nama);
            flash('success', 'Tahun ajaran ' . $nama . ' tersimpan.');
        } catch (PDOException $e) {
            if (!DB::isDuplicate($e)) {
                throw $e;
            }
            flash('danger', 'Tahun ajaran ' . $nama . ' sudah ada.');
        }
        redirect('tahun');
    }

    public static function aktifkan(): void
    {
        require_can('induk.kelola');
        $id = (int)input('id');
        DB::tx(static function () use ($id) {
            DB::exec('UPDATE tahun_ajaran SET aktif = 0');
            DB::exec('UPDATE tahun_ajaran SET aktif = 1 WHERE id = ?', [$id]);
        });
        if (in_array(input('semester'), ['Ganjil', 'Genap'], true)) {
            setting_set('semester_aktif', (string)input('semester'));
        }
        log_aktivitas('Aktifkan tahun ajaran', (string)DB::val('SELECT nama FROM tahun_ajaran WHERE id = ?', [$id]));
        flash('success', 'Tahun ajaran aktif diperbarui.');
        redirect('tahun');
    }

    public static function hapus(): void
    {
        require_can('induk.kelola');
        $id = (int)input('id');
        try {
            if ((int)DB::val('SELECT aktif FROM tahun_ajaran WHERE id = ?', [$id]) === 1) {
                flash('warning', 'Tahun ajaran aktif tidak dapat dihapus.');
            } else {
                DB::exec('DELETE FROM tahun_ajaran WHERE id = ?', [$id]);
                flash('success', 'Tahun ajaran dihapus.');
            }
        } catch (PDOException $e) {
            if (!DB::isFkError($e)) {
                throw $e;
            }
            flash('warning', 'Tahun ajaran sudah dipakai pada data tagihan sehingga tidak dapat dihapus.');
        }
        redirect('tahun');
    }
}

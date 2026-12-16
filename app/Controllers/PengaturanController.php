<?php
declare(strict_types=1);

final class PengaturanController
{
    public const FIELD = [
        'nama_aplikasi', 'nama_sekolah', 'npsn', 'jenjang', 'yayasan', 'alamat', 'kota', 'telepon', 'email', 'website',
        'kepala_sekolah', 'nip_kepala', 'bendahara', 'nip_bendahara', 'hari_sekolah', 'jam_masuk',
        'guru_absen_semua_kelas', 'info_pembayaran',
    ];

    public static function index(): void
    {
        require_can('pengaturan');
        if (is_post()) {
            foreach (self::FIELD as $k) {
                $v = (string)input($k);
                if ($k === 'hari_sekolah') {
                    $v = $v === '5' ? '5' : '6';
                } elseif ($k === 'jam_masuk') {
                    $v = valid_time($v) ?? '07:00';
                } elseif ($k === 'guru_absen_semua_kelas') {
                    $v = $v === '1' ? '1' : '0';
                }
                setting_set($k, mb_substr($v, 0, 1000));
            }
            log_aktivitas('Ubah pengaturan');
            flash('success', 'Pengaturan tersimpan.');
            redirect('pengaturan');
        }
        $s = [];
        foreach (self::FIELD as $k) {
            $s[$k] = setting($k);
        }
        view('pengaturan/index', ['title' => 'Pengaturan', 's' => $s]);
    }

    public static function log(): void
    {
        require_can('pengaturan');
        $where = ['1=1'];
        $p = [];
        if (($q = (string)query('q')) !== '') {
            $where[] = '(l.aksi LIKE ? OR l.keterangan LIKE ? OR u.username LIKE ?)';
            array_push($p, "%$q%", "%$q%", "%$q%");
        }
        $pg = paginate('l.*, u.username, u.nama', 'FROM log_aktivitas l LEFT JOIN users u ON u.id = l.user_id WHERE ' . implode(' AND ', $where), 'ORDER BY l.id DESC', $p, 50);
        view('log/index', ['title' => 'Log Aktivitas', 'pg' => $pg]);
    }
}

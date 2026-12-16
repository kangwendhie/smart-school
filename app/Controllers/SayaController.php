<?php
declare(strict_types=1);

/** Portal siswa / orang tua: hanya data milik siswa yang ditautkan ke akun. */
final class SayaController
{
    private static function siswaId(): int
    {
        require_role('siswa');
        $sid = (int)(user()['siswa_id'] ?? 0);
        if (!$sid) {
            abort(403, 'Akun Anda belum ditautkan ke data siswa. Hubungi tata usaha sekolah.');
        }
        return $sid;
    }

    public static function absensi(): void
    {
        $sid = self::siswaId();
        $bulan = max(1, min(12, (int)query('bulan', date('n'))));
        $tahun = max(2000, min(2100, (int)query('tahun', date('Y'))));
        $awal = sprintf('%04d-%02d-01', $tahun, $bulan);
        view('saya/absensi', [
            'title' => 'Kehadiran Saya',
            'bulan' => $bulan,
            'tahun' => $tahun,
            'rows'  => DB::all('SELECT * FROM absensi_siswa WHERE siswa_id = ? AND tanggal BETWEEN ? AND ? ORDER BY tanggal', [$sid, $awal, date('Y-m-t', strtotime($awal))]),
        ]);
    }

    public static function tagihan(): void
    {
        $sid = self::siswaId();
        view('saya/tagihan', [
            'title'   => 'Tagihan & Pembayaran',
            'tagihan' => DB::all('SELECT t.*, j.nama AS jenis, ta.nama AS ta FROM tagihan t
                JOIN jenis_pembayaran j ON j.id = t.jenis_id JOIN tahun_ajaran ta ON ta.id = t.tahun_ajaran_id
                WHERE t.siswa_id = ? ORDER BY ta.nama DESC, t.jatuh_tempo IS NULL, t.jatuh_tempo, j.kode', [$sid]),
            'bayar'   => DB::all('SELECT * FROM pembayaran WHERE siswa_id = ? ORDER BY tanggal DESC, id DESC', [$sid]),
        ]);
    }
}

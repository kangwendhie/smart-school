<?php
declare(strict_types=1);

final class DashboardController
{
    public static function index(): void
    {
        $u = user();
        $hari = today();
        $awalBulan = date('Y-m-01');
        $d = ['title' => 'Dashboard', 'u' => $u, 'hari' => $hari];

        if (has_role('siswa')) {
            self::siswa($d);
            return;
        }

        if (can('induk.lihat')) {
            $d['stat'] = DB::one("SELECT
                (SELECT COUNT(*) FROM siswa WHERE status = 'aktif') AS siswa,
                (SELECT COUNT(*) FROM siswa WHERE status = 'aktif' AND jk = 'L') AS siswa_l,
                (SELECT COUNT(*) FROM guru WHERE aktif = 1) AS guru,
                (SELECT COUNT(*) FROM kelas) AS kelas,
                (SELECT COUNT(*) FROM mapel) AS mapel");
        }

        if (can('absensi.rekap') || can('absensi.siswa')) {
            $d['absenHariIni'] = DB::pairs('SELECT status, COUNT(*) FROM absensi_siswa WHERE tanggal = ? GROUP BY status', [$hari]);
            $d['kelasBelum'] = DB::all("SELECT k.id, k.nama, g.nama AS wali,
                    (SELECT COUNT(*) FROM siswa s WHERE s.kelas_id = k.id AND s.status = 'aktif') AS jml
                FROM kelas k LEFT JOIN guru g ON g.id = k.wali_guru_id
                WHERE NOT EXISTS (SELECT 1 FROM absensi_siswa a WHERE a.kelas_id = k.id AND a.tanggal = ?)
                ORDER BY k.tingkat, k.nama", [$hari]);
            $d['tren'] = DB::all("SELECT tanggal, COUNT(*) AS total, SUM(status IN ('H','T')) AS hadir
                FROM absensi_siswa WHERE tanggal >= ? GROUP BY tanggal ORDER BY tanggal DESC LIMIT 7", [date('Y-m-d', strtotime('-14 days'))]);
            $d['guruHariIni'] = DB::pairs('SELECT status, COUNT(*) FROM absensi_guru WHERE tanggal = ? GROUP BY status', [$hari]);
        }

        if (can('keuangan.lihat')) {
            $d['uang'] = [
                'masuk_bulan'   => (float)DB::val('SELECT COALESCE(SUM(total), 0) FROM pembayaran WHERE batal = 0 AND tanggal BETWEEN ? AND ?', [$awalBulan, $hari]),
                'masuk_hari'    => (float)DB::val('SELECT COALESCE(SUM(total), 0) FROM pembayaran WHERE batal = 0 AND tanggal = ?', [$hari]),
                'kas_masuk'     => (float)DB::val("SELECT COALESCE(SUM(jumlah), 0) FROM kas WHERE jenis = 'masuk' AND tanggal BETWEEN ? AND ?", [$awalBulan, $hari]),
                'kas_keluar'    => (float)DB::val("SELECT COALESCE(SUM(jumlah), 0) FROM kas WHERE jenis = 'keluar' AND tanggal BETWEEN ? AND ?", [$awalBulan, $hari]),
                'tunggakan'     => (float)DB::val("SELECT COALESCE(SUM(nominal - potongan - terbayar), 0) FROM tagihan WHERE status <> 'lunas' AND (jatuh_tempo IS NULL OR jatuh_tempo <= ?)", [$hari]),
                'siswa_nunggak' => (int)DB::val("SELECT COUNT(DISTINCT siswa_id) FROM tagihan WHERE status <> 'lunas' AND (jatuh_tempo IS NULL OR jatuh_tempo <= ?)", [$hari]),
            ];
            $d['bayarTerakhir'] = DB::all('SELECT p.*, s.nama, s.nis, k.nama AS kelas FROM pembayaran p
                JOIN siswa s ON s.id = p.siswa_id LEFT JOIN kelas k ON k.id = s.kelas_id
                ORDER BY p.id DESC LIMIT 6');
        }

        if (has_role('guru') && $u['guru_id']) {
            $d['absenSaya'] = DB::one('SELECT * FROM absensi_guru WHERE guru_id = ? AND tanggal = ?', [$u['guru_id'], $hari]);
            $d['kelasWali'] = DB::all("SELECT k.*,
                    (SELECT COUNT(*) FROM siswa s WHERE s.kelas_id = k.id AND s.status = 'aktif') AS jml,
                    (SELECT COUNT(*) FROM absensi_siswa a WHERE a.kelas_id = k.id AND a.tanggal = ?) AS sudah
                FROM kelas k WHERE k.wali_guru_id = ? ORDER BY k.nama", [$hari, $u['guru_id']]);
        }

        if (has_role('admin')) {
            $d['akunBawaan'] = self::akunPasswordBawaan();
        }

        view('dashboard/index', $d);
    }

    private static function siswa(array $d): void
    {
        $sid = (int)$d['u']['siswa_id'];
        $d['siswa'] = DB::one('SELECT s.*, k.nama AS kelas, g.nama AS wali FROM siswa s
            LEFT JOIN kelas k ON k.id = s.kelas_id LEFT JOIN guru g ON g.id = k.wali_guru_id WHERE s.id = ?', [$sid]);
        $d['rekap'] = DB::pairs('SELECT status, COUNT(*) FROM absensi_siswa WHERE siswa_id = ? AND tanggal >= ? GROUP BY status', [$sid, date('Y-m-01')]);
        $ta = tahun_aktif();
        $d['rekapTa'] = $ta ? DB::pairs('SELECT status, COUNT(*) FROM absensi_siswa WHERE siswa_id = ? AND tanggal BETWEEN ? AND ? GROUP BY status', [$sid, $ta['tgl_mulai'], $ta['tgl_selesai']]) : [];
        $d['tagihan'] = DB::all("SELECT t.*, j.nama AS jenis FROM tagihan t JOIN jenis_pembayaran j ON j.id = t.jenis_id
            WHERE t.siswa_id = ? AND t.status <> 'lunas' ORDER BY t.jatuh_tempo IS NULL, t.jatuh_tempo", [$sid]);
        $d['absenTerakhir'] = DB::all('SELECT * FROM absensi_siswa WHERE siswa_id = ? ORDER BY tanggal DESC LIMIT 7', [$sid]);
        view('dashboard/siswa', $d);
    }

    /** Akun contoh yang masih memakai kata sandi bawaan (peringatan keamanan untuk admin). */
    private static function akunPasswordBawaan(): array
    {
        $bawaan = ['kepsek' => 'kepsek123', 'tatausaha' => 'tatausaha123', 'bendahara' => 'bendahara123', 'guru' => 'guru123', 'siswa' => 'siswa123', 'admin' => 'admin123'];
        $hasil = [];
        foreach (DB::all('SELECT username, password FROM users WHERE aktif = 1 AND username IN (' . DB::in($bawaan) . ')', array_keys($bawaan)) as $r) {
            if (password_verify($bawaan[$r['username']], $r['password'])) {
                $hasil[] = $r['username'];
            }
        }
        return $hasil;
    }
}

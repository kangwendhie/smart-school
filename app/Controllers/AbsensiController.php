<?php
declare(strict_types=1);

final class AbsensiController
{
    /** Daftar kelas yang boleh dipilih pengguna saat ini. */
    private static function daftarKelas(): array
    {
        $izin = kelas_diizinkan();
        if ($izin === null) {
            return DB::all('SELECT id, nama FROM kelas ORDER BY tingkat, nama');
        }
        return $izin ? DB::all('SELECT id, nama FROM kelas WHERE id IN (' . DB::in($izin) . ') ORDER BY tingkat, nama', $izin) : [];
    }

    private static function tanggalInput(string $v): string
    {
        $t = valid_date($v) ?? today();
        // Absensi tidak boleh untuk tanggal yang akan datang.
        return $t > today() ? today() : $t;
    }

    /* ---------------- Absensi siswa harian ---------------- */

    public static function siswa(): void
    {
        require_can('absensi.siswa');
        $kelas = self::daftarKelas();
        $tanggal = self::tanggalInput((string)query('tanggal'));
        $kid = int_or_null(query('kelas')) ?? (count($kelas) === 1 ? (int)$kelas[0]['id'] : null);
        if ($kid !== null && !in_array($kid, array_map('intval', array_column($kelas, 'id')), true)) {
            abort(403, 'Anda hanya dapat mengabsen kelas perwalian Anda.');
        }
        $siswa = [];
        $sudah = false;
        if ($kid) {
            $siswa = DB::all("SELECT s.id, s.nis, s.nama, s.jk, a.status, a.keterangan, a.updated_at, a.created_at
                FROM siswa s LEFT JOIN absensi_siswa a ON a.siswa_id = s.id AND a.tanggal = ?
                WHERE s.kelas_id = ? AND s.status = 'aktif' ORDER BY s.nama", [$tanggal, $kid]);
            $sudah = (bool)array_filter(array_column($siswa, 'status'));
        }
        view('absensi/siswa', [
            'title'   => 'Absensi Siswa',
            'kelas'   => $kelas,
            'kid'     => $kid,
            'tanggal' => $tanggal,
            'siswa'   => $siswa,
            'sudah'   => $sudah,
        ]);
    }

    public static function simpanSiswa(): void
    {
        require_can('absensi.siswa');
        $kid = (int)input('kelas');
        $tanggal = valid_date(input('tanggal'));
        if (!$tanggal || $tanggal > today()) {
            flash('danger', 'Tanggal absensi tidak valid.');
            redirect('absensi/siswa', ['kelas' => $kid]);
        }
        $izin = kelas_diizinkan();
        if ($izin !== null && !in_array($kid, $izin, true)) {
            abort(403, 'Anda hanya dapat mengabsen kelas perwalian Anda.');
        }
        $status = (array)($_POST['status'] ?? []);
        $ket = (array)($_POST['ket'] ?? []);
        $valid = array_map('intval', array_column(DB::all("SELECT id FROM siswa WHERE kelas_id = ? AND status = 'aktif'", [$kid]), 'id'));
        $n = 0;
        DB::tx(static function () use ($status, $ket, $valid, $kid, $tanggal, &$n) {
            $st = DB::pdo()->prepare('INSERT INTO absensi_siswa (siswa_id, kelas_id, tanggal, status, keterangan, user_id, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE status = VALUES(status), keterangan = VALUES(keterangan), kelas_id = VALUES(kelas_id),
                    user_id = VALUES(user_id), updated_at = VALUES(created_at)');
            foreach ($status as $sid => $kode) {
                $sid = (int)$sid;
                if (!in_array($sid, $valid, true) || !isset(STATUS_ABSEN[$kode])) {
                    continue;
                }
                $k = trim((string)($ket[$sid] ?? ''));
                $st->execute([$sid, $kid, $tanggal, $kode, $k !== '' ? mb_substr($k, 0, 150) : null, uid() ?: null, now()]);
                $n++;
            }
        });
        $nk = DB::val('SELECT nama FROM kelas WHERE id = ?', [$kid]);
        log_aktivitas('Absensi siswa', "$nk, " . tgl($tanggal) . ", $n siswa");
        flash('success', "Absensi kelas $nk tanggal " . tgl($tanggal) . " tersimpan ($n siswa).");
        redirect('absensi/siswa', ['kelas' => $kid, 'tanggal' => $tanggal]);
    }

    /* ---------------- Absensi guru harian ---------------- */

    public static function guru(): void
    {
        require_can('absensi.guru');
        $tanggal = self::tanggalInput((string)query('tanggal'));
        view('absensi/guru', [
            'title'   => 'Absensi Guru & Pegawai',
            'tanggal' => $tanggal,
            'guru'    => DB::all('SELECT g.id, g.nama, g.nip, g.jabatan, a.status, a.jam_masuk, a.jam_pulang, a.keterangan
                FROM guru g LEFT JOIN absensi_guru a ON a.guru_id = g.id AND a.tanggal = ?
                WHERE g.aktif = 1 ORDER BY g.nama', [$tanggal]),
        ]);
    }

    public static function simpanGuru(): void
    {
        require_can('absensi.guru');
        $tanggal = valid_date(input('tanggal'));
        if (!$tanggal || $tanggal > today()) {
            flash('danger', 'Tanggal tidak valid.');
            redirect('absensi/guru');
        }
        $status = (array)($_POST['status'] ?? []);
        $n = 0;
        DB::tx(static function () use ($status, $tanggal, &$n) {
            $st = DB::pdo()->prepare('INSERT INTO absensi_guru (guru_id, tanggal, status, jam_masuk, jam_pulang, keterangan, user_id, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE status = VALUES(status), jam_masuk = VALUES(jam_masuk), jam_pulang = VALUES(jam_pulang),
                    keterangan = VALUES(keterangan), user_id = VALUES(user_id), updated_at = VALUES(created_at)');
            $aktif = array_map('intval', array_column(DB::all('SELECT id FROM guru WHERE aktif = 1'), 'id'));
            foreach ($status as $gid => $kode) {
                $gid = (int)$gid;
                if (!in_array($gid, $aktif, true) || !isset(STATUS_ABSEN_GURU[$kode])) {
                    continue;
                }
                $hadir = in_array($kode, ['H', 'T'], true);
                $k = trim((string)($_POST['ket'][$gid] ?? ''));
                $st->execute([$gid, $tanggal, $kode,
                    $hadir ? valid_time($_POST['masuk'][$gid] ?? '') : null,
                    $hadir ? valid_time($_POST['pulang'][$gid] ?? '') : null,
                    $k !== '' ? mb_substr($k, 0, 150) : null, uid() ?: null, now()]);
                $n++;
            }
        });
        log_aktivitas('Absensi guru', tgl($tanggal) . ", $n orang");
        flash('success', 'Absensi guru tanggal ' . tgl($tanggal) . " tersimpan ($n orang).");
        redirect('absensi/guru', ['tanggal' => $tanggal]);
    }

    /** Presensi mandiri guru (datang / pulang) dari dashboard. */
    public static function mandiri(): void
    {
        if (!is_post()) {
            redirect('dashboard');
        }
        $gid = (int)(user()['guru_id'] ?? 0);
        if (!$gid) {
            abort(403, 'Akun Anda belum ditautkan ke data guru.');
        }
        $jam = date('H:i');
        $a = DB::one('SELECT * FROM absensi_guru WHERE guru_id = ? AND tanggal = ?', [$gid, today()]);
        if (input('aksi') === 'masuk') {
            $status = $jam > setting('jam_masuk', '07:00') ? 'T' : 'H';
            if ($a) {
                if ($a['jam_masuk']) {
                    flash('info', 'Presensi datang sudah tercatat pukul ' . substr($a['jam_masuk'], 0, 5) . '.');
                    redirect('dashboard');
                }
                DB::update('absensi_guru', ['status' => $status, 'jam_masuk' => $jam, 'updated_at' => now()], 'id = ?', [$a['id']]);
            } else {
                DB::insert('absensi_guru', ['guru_id' => $gid, 'tanggal' => today(), 'status' => $status, 'jam_masuk' => $jam,
                    'keterangan' => 'Presensi mandiri', 'user_id' => uid(), 'created_at' => now()]);
            }
            log_aktivitas('Presensi datang', $jam);
            flash('success', 'Presensi datang tercatat pukul ' . $jam . ($status === 'T' ? ' (terlambat).' : '.'));
        } elseif (input('aksi') === 'pulang' && $a && $a['jam_masuk']) {
            DB::update('absensi_guru', ['jam_pulang' => $jam, 'updated_at' => now()], 'id = ?', [$a['id']]);
            log_aktivitas('Presensi pulang', $jam);
            flash('success', 'Presensi pulang tercatat pukul ' . $jam . '. Terima kasih!');
        }
        redirect('dashboard');
    }

    /* ---------------- Rekap ---------------- */

    /** @return array{0:int,1:int,2:string,3:string,4:array<string>} [bulan, tahun, awal, akhir, daftar tanggal] */
    private static function periode(): array
    {
        $bulan = max(1, min(12, (int)query('bulan', date('n'))));
        $tahun = max(2000, min(2100, (int)query('tahun', date('Y'))));
        $awal = sprintf('%04d-%02d-01', $tahun, $bulan);
        $akhir = date('Y-m-t', strtotime($awal));
        $tgl = [];
        for ($t = strtotime($awal); $t <= strtotime($akhir); $t += 86400) {
            $tgl[] = date('Y-m-d', $t);
        }
        return [$bulan, $tahun, $awal, $akhir, $tgl];
    }

    public static function rekapSiswa(): void
    {
        require_can('absensi.rekap');
        [$bulan, $tahun, $awal, $akhir, $tglList] = self::periode();
        $kelas = self::daftarKelas();
        $kid = int_or_null(query('kelas')) ?? (int)($kelas[0]['id'] ?? 0);
        if ($kid && !in_array($kid, array_map('intval', array_column($kelas, 'id')), true)) {
            abort(403, 'Anda hanya dapat melihat rekap kelas perwalian Anda.');
        }
        $siswa = $kid ? DB::all("SELECT id, nis, nama, jk FROM siswa WHERE kelas_id = ? AND status = 'aktif' ORDER BY nama", [$kid]) : [];
        $data = [];
        if ($siswa) {
            $ids = array_column($siswa, 'id');
            foreach (DB::all('SELECT siswa_id, tanggal, status FROM absensi_siswa WHERE tanggal BETWEEN ? AND ? AND siswa_id IN (' . DB::in($ids) . ')', [$awal, $akhir, ...$ids]) as $r) {
                $data[$r['siswa_id']][$r['tanggal']] = $r['status'];
            }
        }
        $d = [
            'title' => 'Rekap Absensi Siswa', 'bulan' => $bulan, 'tahun' => $tahun, 'tglList' => $tglList,
            'kelas' => $kelas, 'kid' => $kid, 'namaKelas' => $kid ? DB::val('SELECT nama FROM kelas WHERE id = ?', [$kid]) : '',
            'wali' => $kid ? DB::val('SELECT g.nama FROM kelas k JOIN guru g ON g.id = k.wali_guru_id WHERE k.id = ?', [$kid]) : '',
            'baris' => $siswa, 'data' => $data, 'kodeMap' => STATUS_ABSEN, 'jenis' => 'siswa',
        ];
        self::keluaran($d);
    }

    public static function rekapGuru(): void
    {
        require_can('absensi.rekap');
        [$bulan, $tahun, $awal, $akhir, $tglList] = self::periode();
        $guru = DB::all('SELECT id, nip, nama, jk FROM guru WHERE aktif = 1 ORDER BY nama');
        $data = [];
        foreach (DB::all('SELECT guru_id, tanggal, status FROM absensi_guru WHERE tanggal BETWEEN ? AND ?', [$awal, $akhir]) as $r) {
            $data[$r['guru_id']][$r['tanggal']] = $r['status'];
        }
        self::keluaran([
            'title' => 'Rekap Absensi Guru & Pegawai', 'bulan' => $bulan, 'tahun' => $tahun, 'tglList' => $tglList,
            'kelas' => [], 'kid' => 0, 'namaKelas' => '', 'wali' => '',
            'baris' => $guru, 'data' => $data, 'kodeMap' => STATUS_ABSEN_GURU, 'jenis' => 'guru',
        ]);
    }

    /** Tampilkan rekap sebagai halaman, cetak, atau CSV. */
    private static function keluaran(array $d): void
    {
        $format = (string)query('format');
        if ($format === 'csv') {
            $head = ['No', $d['jenis'] === 'siswa' ? 'NIS' : 'NIP', 'Nama'];
            foreach ($d['tglList'] as $t) {
                $head[] = date('j', strtotime($t));
            }
            $head = array_merge($head, array_keys($d['kodeMap']), ['% Hadir']);
            $out = csv_open('rekap-absensi-' . $d['jenis'] . '-' . $d['tahun'] . '-' . $d['bulan'] . '.csv', $head);
            foreach ($d['baris'] as $i => $b) {
                $row = [$i + 1, $b['nis'] ?? $b['nip'] ?? '', $b['nama']];
                $hit = array_fill_keys(array_keys($d['kodeMap']), 0);
                foreach ($d['tglList'] as $t) {
                    $k = $d['data'][$b['id']][$t] ?? '';
                    $row[] = $k;
                    if ($k !== '') {
                        $hit[$k]++;
                    }
                }
                $tot = array_sum($hit);
                $row = array_merge($row, array_values($hit), [$tot ? round(($hit['H'] + $hit['T']) / $tot * 100, 1) : '']);
                csv_row($out, $row);
            }
            exit;
        }
        if ($format === 'cetak') {
            view('absensi/rekap_cetak', $d + ['orientation' => 'landscape'], 'print');
            return;
        }
        view('absensi/rekap', $d);
    }
}

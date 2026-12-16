<?php
declare(strict_types=1);

final class SiswaController
{
    /** Kolom isian siswa => label (dipakai form, impor, ekspor). */
    public const KOLOM = [
        'nis' => 'NIS', 'nisn' => 'NISN', 'nik' => 'NIK', 'nama' => 'Nama Lengkap', 'jk' => 'L/P',
        'tempat_lahir' => 'Tempat Lahir', 'tgl_lahir' => 'Tanggal Lahir', 'agama' => 'Agama', 'alamat' => 'Alamat',
        'hp' => 'No. HP Siswa', 'kelas' => 'Kelas', 'tahun_masuk' => 'Tahun Masuk', 'asal_sekolah' => 'Asal Sekolah',
        'nama_ayah' => 'Nama Ayah', 'pekerjaan_ayah' => 'Pekerjaan Ayah', 'nama_ibu' => 'Nama Ibu',
        'pekerjaan_ibu' => 'Pekerjaan Ibu', 'nama_wali' => 'Nama Wali', 'hp_ortu' => 'No. HP Orang Tua',
        'status' => 'Status', 'keterangan' => 'Keterangan',
    ];

    /** @return array{0:string,1:array} */
    private static function filter(): array
    {
        $where = ['1=1'];
        $p = [];
        $q = (string)query('q');
        if ($q !== '') {
            $where[] = '(s.nama LIKE ? OR s.nis LIKE ? OR s.nisn LIKE ?)';
            array_push($p, "%$q%", "$q%", "$q%");
        }
        $kelas = query('kelas');
        if ($kelas === 'none') {
            $where[] = 's.kelas_id IS NULL';
        } elseif (($k = int_or_null($kelas)) !== null) {
            $where[] = 's.kelas_id = ?';
            $p[] = $k;
        }
        $status = (string)query('status', 'aktif');
        if ($status !== 'semua' && isset(STATUS_SISWA[$status])) {
            $where[] = 's.status = ?';
            $p[] = $status;
        }
        if (in_array(query('jk'), ['L', 'P'], true)) {
            $where[] = 's.jk = ?';
            $p[] = query('jk');
        }
        // Guru hanya melihat siswa di kelas perwaliannya (kecuali diizinkan semua kelas).
        $izin = has_role('guru') ? kelas_diizinkan() : null;
        if ($izin !== null) {
            $where[] = $izin ? 's.kelas_id IN (' . DB::in($izin) . ')' : '0=1';
            array_push($p, ...$izin);
        }
        return ['FROM siswa s LEFT JOIN kelas k ON k.id = s.kelas_id WHERE ' . implode(' AND ', $where), $p];
    }

    public static function index(): void
    {
        require_can('induk.lihat');
        [$from, $p] = self::filter();
        $pg = paginate('s.*, k.nama AS kelas', $from, 'ORDER BY k.tingkat IS NULL, k.tingkat, k.nama, s.nama', $p, 30);
        view('siswa/index', [
            'title' => 'Data Siswa',
            'pg'    => $pg,
            'kelas' => DB::all('SELECT id, nama FROM kelas ORDER BY tingkat, nama'),
        ]);
    }

    public static function lihat(): void
    {
        require_can('induk.lihat');
        $s = self::cari((int)query('id'));
        $ta = tahun_aktif();
        view('siswa/lihat', [
            'title'   => $s['nama'],
            's'       => $s,
            'rekap'   => $ta ? DB::pairs('SELECT status, COUNT(*) FROM absensi_siswa WHERE siswa_id = ? AND tanggal BETWEEN ? AND ? GROUP BY status', [$s['id'], $ta['tgl_mulai'], $ta['tgl_selesai']]) : [],
            'absen'   => DB::all("SELECT * FROM absensi_siswa WHERE siswa_id = ? AND status <> 'H' ORDER BY tanggal DESC LIMIT 15", [$s['id']]),
            'tagihan' => can('keuangan.lihat') ? DB::all('SELECT t.*, j.nama AS jenis FROM tagihan t JOIN jenis_pembayaran j ON j.id = t.jenis_id
                          WHERE t.siswa_id = ? ORDER BY t.tahun_ajaran_id DESC, t.jatuh_tempo IS NULL, t.jatuh_tempo, t.id', [$s['id']]) : [],
            'akun'    => DB::one('SELECT username, aktif, last_login FROM users WHERE siswa_id = ?', [$s['id']]),
        ]);
    }

    public static function cetak(): void
    {
        require_can('induk.lihat');
        $s = self::cari((int)query('id'));
        view('siswa/cetak', ['title' => 'Buku Induk - ' . $s['nama'], 's' => $s], 'print');
    }

    public static function form(): void
    {
        require_can('induk.kelola');
        $id = (int)query('id');
        $s = $id ? self::cari($id) : ['id' => 0, 'status' => 'aktif', 'jk' => 'L', 'kelas_id' => int_or_null(query('kelas')), 'tahun_masuk' => date('Y'), 'agama' => 'Islam'];
        view('siswa/form', [
            'title' => $id ? 'Ubah Data Siswa' : 'Tambah Siswa',
            's'     => $s,
            'kelas' => DB::all('SELECT id, nama FROM kelas ORDER BY tingkat, nama'),
        ]);
    }

    public static function simpan(): void
    {
        require_can('induk.kelola');
        $id = (int)input('id');
        $data = [
            'nis' => (string)input('nis'), 'nisn' => input_null('nisn'), 'nik' => input_null('nik'),
            'nama' => (string)input('nama'), 'jk' => input('jk') === 'P' ? 'P' : 'L',
            'tempat_lahir' => input_null('tempat_lahir'), 'tgl_lahir' => valid_date(input('tgl_lahir')),
            'agama' => input_null('agama'), 'alamat' => input_null('alamat'), 'hp' => input_null('hp'),
            'kelas_id' => int_or_null(input('kelas_id')), 'tahun_masuk' => int_or_null(input('tahun_masuk')),
            'asal_sekolah' => input_null('asal_sekolah'), 'nama_ayah' => input_null('nama_ayah'),
            'pekerjaan_ayah' => input_null('pekerjaan_ayah'), 'nama_ibu' => input_null('nama_ibu'),
            'pekerjaan_ibu' => input_null('pekerjaan_ibu'), 'nama_wali' => input_null('nama_wali'),
            'hp_ortu' => input_null('hp_ortu'),
            'status' => isset(STATUS_SISWA[input('status')]) ? input('status') : 'aktif',
            'tgl_keluar' => valid_date(input('tgl_keluar')), 'keterangan' => input_null('keterangan'),
        ];
        $err = self::validasi($data);
        if ($err) {
            $_SESSION['old'] = $_POST;
            flash('danger', $err);
            redirect('siswa/form', ['id' => $id ?: null]);
        }
        try {
            if ($id) {
                self::cari($id);
                $data['updated_at'] = now();
                DB::update('siswa', $data, 'id = ?', [$id]);
                DB::update('users', ['nama' => $data['nama']], 'siswa_id = ?', [$id]);
                log_aktivitas('Ubah siswa', $data['nis'] . ' ' . $data['nama']);
            } else {
                $data['created_at'] = now();
                $id = DB::insert('siswa', $data);
                log_aktivitas('Tambah siswa', $data['nis'] . ' ' . $data['nama']);
            }
        } catch (PDOException $e) {
            if (DB::isDuplicate($e)) {
                $_SESSION['old'] = $_POST;
                flash('danger', 'NIS atau NISN sudah dipakai siswa lain.');
                redirect('siswa/form', ['id' => $id ?: null]);
            }
            throw $e;
        }
        unset($_SESSION['old']);
        flash('success', 'Data siswa tersimpan.');
        redirect('siswa/lihat', ['id' => $id]);
    }

    private static function validasi(array $d): string
    {
        if ($d['nis'] === '' || !preg_match('/^[A-Za-z0-9.\/-]{1,20}$/', $d['nis'])) {
            return 'NIS wajib diisi (maks. 20 karakter, huruf/angka).';
        }
        if ($d['nisn'] !== null && !preg_match('/^\d{10}$/', $d['nisn'])) {
            return 'NISN harus 10 digit angka.';
        }
        if ($d['nik'] !== null && !preg_match('/^\d{16}$/', $d['nik'])) {
            return 'NIK harus 16 digit angka.';
        }
        if (mb_strlen($d['nama']) < 2) {
            return 'Nama siswa wajib diisi.';
        }
        return '';
    }

    public static function hapus(): void
    {
        require_can('induk.kelola');
        $s = self::cari((int)input('id'));
        if (DB::val('SELECT 1 FROM tagihan WHERE siswa_id = ? LIMIT 1', [$s['id']])) {
            flash('warning', 'Siswa ' . $s['nama'] . ' sudah memiliki data keuangan sehingga tidak dapat dihapus. Ubah statusnya menjadi Pindah/Keluar/Lulus.');
            redirect('siswa/lihat', ['id' => $s['id']]);
        }
        DB::exec('DELETE FROM siswa WHERE id = ?', [$s['id']]);
        log_aktivitas('Hapus siswa', $s['nis'] . ' ' . $s['nama']);
        flash('success', 'Data siswa dihapus.');
        redirect('siswa');
    }

    /** Pindah kelas / kenaikan kelas / kelulusan massal. */
    public static function pindah(): void
    {
        require_can('induk.kelola');
        if (is_post()) {
            $ids = array_map('intval', (array)($_POST['siswa'] ?? []));
            $aksi = (string)input('aksi');
            $tujuan = int_or_null(input('tujuan'));
            if ($ids === []) {
                flash('warning', 'Pilih minimal satu siswa.');
                back('siswa/pindah');
            }
            $in = DB::in($ids);
            if ($aksi === 'kelas') {
                if (!$tujuan || !DB::val('SELECT 1 FROM kelas WHERE id = ?', [$tujuan])) {
                    flash('warning', 'Pilih kelas tujuan.');
                    back('siswa/pindah');
                }
                $n = DB::exec("UPDATE siswa SET kelas_id = ?, updated_at = ? WHERE id IN ($in)", [$tujuan, now(), ...$ids]);
                $nk = DB::val('SELECT nama FROM kelas WHERE id = ?', [$tujuan]);
                log_aktivitas('Pindah kelas', "$n siswa ke $nk");
                flash('success', "$n siswa dipindahkan ke kelas $nk.");
            } elseif (isset(STATUS_SISWA[$aksi]) && $aksi !== 'aktif') {
                $n = DB::exec("UPDATE siswa SET status = ?, tgl_keluar = ?, updated_at = ? WHERE id IN ($in)", [$aksi, today(), now(), ...$ids]);
                DB::exec("UPDATE users SET aktif = 0 WHERE siswa_id IN ($in)", $ids);
                log_aktivitas('Ubah status siswa', "$n siswa menjadi $aksi");
                flash('success', "$n siswa diubah statusnya menjadi " . STATUS_SISWA[$aksi][0] . '.');
            }
            redirect('siswa/pindah', ['asal' => input('asal')]);
        }
        $asal = int_or_null(query('asal'));
        view('siswa/pindah', [
            'title' => 'Kenaikan & Pindah Kelas',
            'kelas' => DB::all("SELECT k.id, k.nama, (SELECT COUNT(*) FROM siswa s WHERE s.kelas_id = k.id AND s.status = 'aktif') AS jml FROM kelas k ORDER BY k.tingkat, k.nama"),
            'asal'  => $asal,
            'siswa' => $asal ? DB::all("SELECT * FROM siswa WHERE kelas_id = ? AND status = 'aktif' ORDER BY nama", [$asal]) : [],
        ]);
    }

    public static function ekspor(): void
    {
        require_can('induk.lihat');
        [$from, $p] = self::filter();
        $out = csv_open('data-siswa-' . date('Ymd') . '.csv', array_values(self::KOLOM));
        foreach (DB::all("SELECT s.*, k.nama AS kelas $from ORDER BY k.tingkat, k.nama, s.nama", $p) as $s) {
            $row = [];
            foreach (array_keys(self::KOLOM) as $k) {
                $row[] = $k === 'tgl_lahir' ? ($s[$k] ? date('d/m/Y', strtotime($s[$k])) : '') : ($s[$k] ?? '');
            }
            csv_row($out, $row);
        }
        exit;
    }

    public static function templat(): void
    {
        require_can('induk.kelola');
        $out = csv_open('templat-impor-siswa.csv', array_keys(self::KOLOM));
        csv_row($out, ['260001', '0012345678', '', 'Contoh Nama Siswa', 'L', 'Bandung', '15/08/2013', 'Islam', 'Jl. Contoh No. 1',
            '', 'VII A', date('Y'), 'SD Negeri 1', 'Nama Ayah', 'Wiraswasta', 'Nama Ibu', 'Ibu Rumah Tangga', '', '081234567890', 'aktif', '']);
        exit;
    }

    public static function impor(): void
    {
        require_can('induk.kelola');
        $hasil = null;
        if (is_post()) {
            $f = $_FILES['berkas'] ?? null;
            if (!$f || $f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
                flash('danger', 'Pilih berkas CSV terlebih dahulu.');
                redirect('siswa/impor');
            }
            $rows = csv_read($f['tmp_name']);
            $kelasMap = array_change_key_case(DB::pairs('SELECT nama, id FROM kelas'), CASE_LOWER);
            $timpa = input('timpa') === '1';
            $hasil = ['baru' => 0, 'ubah' => 0, 'gagal' => []];
            foreach ($rows as $i => $r) {
                $baris = $i + 2;
                $data = [];
                foreach (self::KOLOM as $k => $label) {
                    $v = $r[$k] ?? $r[strtolower(str_replace(' ', '_', $label))] ?? '';
                    $data[$k] = $v === '' ? null : $v;
                }
                $data['nis'] = (string)$data['nis'];
                $data['nama'] = (string)$data['nama'];
                $data['jk'] = strtoupper((string)$data['jk']) === 'P' ? 'P' : 'L';
                $data['tgl_lahir'] = $data['tgl_lahir'] ? valid_date($data['tgl_lahir']) : null;
                $data['tahun_masuk'] = int_or_null($data['tahun_masuk']);
                $data['status'] = isset(STATUS_SISWA[strtolower((string)$data['status'])]) ? strtolower((string)$data['status']) : 'aktif';
                $namaKelas = trim((string)$data['kelas']);
                unset($data['kelas']);
                $data['kelas_id'] = $kelasMap[strtolower($namaKelas)] ?? null;
                if ($namaKelas !== '' && $data['kelas_id'] === null) {
                    $hasil['gagal'][] = "Baris $baris: kelas \"" . $namaKelas . '" tidak ditemukan di menu Kelas.';
                    continue;
                }
                // Excel sering membuang angka 0 di depan NISN.
                if ($data['nisn'] !== null && ctype_digit($data['nisn']) && strlen($data['nisn']) < 10) {
                    $data['nisn'] = str_pad($data['nisn'], 10, '0', STR_PAD_LEFT);
                }
                if ($e = self::validasi($data)) {
                    $hasil['gagal'][] = "Baris $baris: $e";
                    continue;
                }
                try {
                    $ada = DB::val('SELECT id FROM siswa WHERE nis = ?', [$data['nis']]);
                    if ($ada) {
                        if (!$timpa) {
                            $hasil['gagal'][] = "Baris $baris: NIS {$data['nis']} sudah ada (dilewati).";
                            continue;
                        }
                        DB::update('siswa', $data + ['updated_at' => now()], 'id = ?', [$ada]);
                        $hasil['ubah']++;
                    } else {
                        DB::insert('siswa', $data + ['created_at' => now()]);
                        $hasil['baru']++;
                    }
                } catch (PDOException $e) {
                    $hasil['gagal'][] = "Baris $baris: " . (DB::isDuplicate($e) ? 'NISN sudah dipakai siswa lain.' : 'gagal disimpan.');
                }
            }
            log_aktivitas('Impor siswa', "baru {$hasil['baru']}, ubah {$hasil['ubah']}, gagal " . count($hasil['gagal']));
        }
        view('siswa/impor', ['title' => 'Impor Data Siswa', 'hasil' => $hasil]);
    }

    public static function cari(int $id): array
    {
        $s = DB::one('SELECT s.*, k.nama AS kelas, g.nama AS wali FROM siswa s
            LEFT JOIN kelas k ON k.id = s.kelas_id LEFT JOIN guru g ON g.id = k.wali_guru_id WHERE s.id = ?', [$id]);
        if (!$s) {
            abort(404, 'Data siswa tidak ditemukan.');
        }
        if (has_role('guru')) {
            $izin = kelas_diizinkan();
            if ($izin !== null && !in_array((int)$s['kelas_id'], $izin, true)) {
                abort(403, 'Anda hanya dapat melihat siswa di kelas perwalian Anda.');
            }
        }
        return $s;
    }
}

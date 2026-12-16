<?php
declare(strict_types=1);

final class GuruController
{
    public const KOLOM = [
        'nip' => 'NIP', 'nuptk' => 'NUPTK', 'nama' => 'Nama Lengkap', 'jk' => 'L/P', 'tempat_lahir' => 'Tempat Lahir',
        'tgl_lahir' => 'Tanggal Lahir', 'agama' => 'Agama', 'pendidikan' => 'Pendidikan Terakhir', 'jabatan' => 'Jabatan / Tugas',
        'status_pegawai' => 'Status Kepegawaian', 'tmt' => 'TMT', 'alamat' => 'Alamat', 'hp' => 'No. HP', 'email' => 'Email',
    ];

    public static function index(): void
    {
        require_can('induk.lihat');
        $where = ['1=1'];
        $p = [];
        if (($q = (string)query('q')) !== '') {
            $where[] = '(g.nama LIKE ? OR g.nip LIKE ? OR g.nuptk LIKE ? OR g.jabatan LIKE ?)';
            array_push($p, "%$q%", "$q%", "$q%", "%$q%");
        }
        $aktif = query('aktif', '1');
        if ($aktif !== 'semua') {
            $where[] = 'g.aktif = ?';
            $p[] = $aktif === '0' ? 0 : 1;
        }
        if (($st = (string)query('status')) !== '') {
            $where[] = 'g.status_pegawai = ?';
            $p[] = $st;
        }
        $pg = paginate("g.*, (SELECT GROUP_CONCAT(k.nama ORDER BY k.nama SEPARATOR ', ') FROM kelas k WHERE k.wali_guru_id = g.id) AS wali_kelas",
            'FROM guru g WHERE ' . implode(' AND ', $where), 'ORDER BY g.nama', $p, 30);
        view('guru/index', ['title' => 'Guru & Pegawai', 'pg' => $pg]);
    }

    public static function lihat(): void
    {
        require_can('induk.lihat');
        $g = self::cari((int)query('id'));
        view('guru/lihat', [
            'title' => $g['nama'],
            'g'     => $g,
            'kelas' => DB::all('SELECT nama FROM kelas WHERE wali_guru_id = ? ORDER BY nama', [$g['id']]),
            'mapel' => DB::all('SELECT kode, nama FROM mapel WHERE guru_id = ? ORDER BY nama', [$g['id']]),
            'rekap' => DB::pairs('SELECT status, COUNT(*) FROM absensi_guru WHERE guru_id = ? AND tanggal >= ? GROUP BY status', [$g['id'], date('Y-m-01')]),
            'akun'  => DB::all('SELECT username, role, aktif FROM users WHERE guru_id = ?', [$g['id']]),
        ]);
    }

    public static function form(): void
    {
        require_can('induk.kelola');
        $id = (int)query('id');
        view('guru/form', [
            'title' => $id ? 'Ubah Data Guru/Pegawai' : 'Tambah Guru/Pegawai',
            'g'     => $id ? self::cari($id) : ['id' => 0, 'jk' => 'L', 'aktif' => 1, 'agama' => 'Islam'],
        ]);
    }

    public static function simpan(): void
    {
        require_can('induk.kelola');
        $id = (int)input('id');
        $data = self::ambil($_POST);
        $data['aktif'] = input('aktif') === '1' ? 1 : 0;
        if ($err = self::validasi($data)) {
            $_SESSION['old'] = $_POST;
            flash('danger', $err);
            redirect('guru/form', ['id' => $id ?: null]);
        }
        try {
            if ($id) {
                self::cari($id);
                DB::update('guru', $data + ['updated_at' => now()], 'id = ?', [$id]);
                log_aktivitas('Ubah guru', $data['nama']);
            } else {
                $id = DB::insert('guru', $data + ['created_at' => now()]);
                log_aktivitas('Tambah guru', $data['nama']);
            }
        } catch (PDOException $e) {
            if (DB::isDuplicate($e)) {
                $_SESSION['old'] = $_POST;
                flash('danger', 'NIP sudah dipakai guru/pegawai lain.');
                redirect('guru/form', ['id' => $id ?: null]);
            }
            throw $e;
        }
        unset($_SESSION['old']);
        flash('success', 'Data guru/pegawai tersimpan.');
        redirect('guru/lihat', ['id' => $id]);
    }

    private static function ambil(array $src): array
    {
        $g = static function (string $k) use ($src): ?string {
            $v = trim((string)($src[$k] ?? ''));
            return $v === '' ? null : $v;
        };
        return [
            'nip' => $g('nip'), 'nuptk' => $g('nuptk'), 'nama' => (string)$g('nama'),
            'jk' => strtoupper((string)$g('jk')) === 'P' ? 'P' : 'L', 'tempat_lahir' => $g('tempat_lahir'),
            'tgl_lahir' => valid_date($g('tgl_lahir')), 'agama' => $g('agama'), 'pendidikan' => $g('pendidikan'),
            'jabatan' => $g('jabatan'), 'status_pegawai' => $g('status_pegawai'), 'tmt' => valid_date($g('tmt')),
            'alamat' => $g('alamat'), 'hp' => $g('hp'), 'email' => $g('email'),
        ];
    }

    private static function validasi(array $d): string
    {
        if (mb_strlen($d['nama']) < 2) {
            return 'Nama wajib diisi.';
        }
        if ($d['nip'] !== null && !preg_match('/^\d{18}$/', $d['nip'])) {
            return 'NIP harus 18 digit angka (kosongkan bila tidak ada).';
        }
        if ($d['email'] !== null && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Format email tidak valid.';
        }
        return '';
    }

    public static function hapus(): void
    {
        require_can('induk.kelola');
        $g = self::cari((int)input('id'));
        DB::exec('DELETE FROM guru WHERE id = ?', [$g['id']]);
        log_aktivitas('Hapus guru', $g['nama']);
        flash('success', 'Data ' . $g['nama'] . ' dihapus.');
        redirect('guru');
    }

    public static function ekspor(): void
    {
        require_can('induk.lihat');
        $out = csv_open('data-guru-' . date('Ymd') . '.csv', array_keys(self::KOLOM));
        foreach (DB::all('SELECT * FROM guru ORDER BY nama') as $g) {
            $row = [];
            foreach (array_keys(self::KOLOM) as $k) {
                $row[] = in_array($k, ['tgl_lahir', 'tmt'], true) ? ($g[$k] ? date('d/m/Y', strtotime($g[$k])) : '') : $g[$k];
            }
            csv_row($out, $row);
        }
        exit;
    }

    public static function templat(): void
    {
        require_can('induk.kelola');
        $out = csv_open('templat-impor-guru.csv', array_keys(self::KOLOM));
        csv_row($out, ['198001012005011001', '', 'Contoh Nama, S.Pd.', 'L', 'Bandung', '01/01/1980', 'Islam', 'S1 Pendidikan', 'Guru Matematika', 'PNS', '01/01/2005', 'Jl. Contoh', '081234567890', '']);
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
                redirect('guru/impor');
            }
            $hasil = ['baru' => 0, 'ubah' => 0, 'gagal' => []];
            foreach (csv_read($f['tmp_name']) as $i => $r) {
                $data = self::ambil($r);
                if ($e = self::validasi($data)) {
                    $hasil['gagal'][] = 'Baris ' . ($i + 2) . ": $e";
                    continue;
                }
                $ada = $data['nip'] ? DB::val('SELECT id FROM guru WHERE nip = ?', [$data['nip']]) : DB::val('SELECT id FROM guru WHERE nama = ? AND nip IS NULL', [$data['nama']]);
                if ($ada) {
                    DB::update('guru', $data + ['updated_at' => now()], 'id = ?', [$ada]);
                    $hasil['ubah']++;
                } else {
                    DB::insert('guru', $data + ['aktif' => 1, 'created_at' => now()]);
                    $hasil['baru']++;
                }
            }
            log_aktivitas('Impor guru', "baru {$hasil['baru']}, ubah {$hasil['ubah']}");
        }
        view('guru/impor', ['title' => 'Impor Data Guru', 'hasil' => $hasil]);
    }

    private static function cari(int $id): array
    {
        $g = DB::one('SELECT * FROM guru WHERE id = ?', [$id]);
        if (!$g) {
            abort(404, 'Data guru tidak ditemukan.');
        }
        return $g;
    }
}

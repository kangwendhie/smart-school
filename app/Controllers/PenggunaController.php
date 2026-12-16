<?php
declare(strict_types=1);

final class PenggunaController
{
    public static function index(): void
    {
        require_can('pengguna');
        $where = ['1=1'];
        $p = [];
        if (isset(ROLES[query('role')])) {
            $where[] = 'u.role = ?';
            $p[] = query('role');
        }
        if (($q = (string)query('q')) !== '') {
            $where[] = '(u.username LIKE ? OR u.nama LIKE ?)';
            array_push($p, "%$q%", "%$q%");
        }
        $pg = paginate('u.*, g.nama AS guru, s.nis, k.nama AS kelas',
            'FROM users u LEFT JOIN guru g ON g.id = u.guru_id LEFT JOIN siswa s ON s.id = u.siswa_id LEFT JOIN kelas k ON k.id = s.kelas_id WHERE ' . implode(' AND ', $where),
            "ORDER BY FIELD(u.role, 'admin', 'kepsek', 'tu', 'bendahara', 'guru', 'siswa'), u.nama", $p, 40);
        view('pengguna/index', [
            'title'  => 'Pengguna',
            'pg'     => $pg,
            'jumlah' => DB::pairs('SELECT role, COUNT(*) FROM users GROUP BY role'),
            'kelas'  => DB::all("SELECT k.id, k.nama, (SELECT COUNT(*) FROM siswa s WHERE s.kelas_id = k.id AND s.status = 'aktif' AND NOT EXISTS (SELECT 1 FROM users u WHERE u.siswa_id = s.id)) AS tanpa_akun FROM kelas k ORDER BY k.tingkat, k.nama"),
        ]);
    }

    public static function form(): void
    {
        require_can('pengguna');
        $id = (int)query('id');
        $u = $id ? DB::one('SELECT * FROM users WHERE id = ?', [$id]) : ['id' => 0, 'role' => 'guru', 'aktif' => 1, 'wajib_ganti_password' => 1];
        if (!$u) {
            abort(404, 'Pengguna tidak ditemukan.');
        }
        view('pengguna/form', [
            'title' => $id ? 'Ubah Pengguna' : 'Tambah Pengguna',
            'u'     => $u,
            'guru'  => DB::all('SELECT id, nama, nip FROM guru WHERE aktif = 1 ORDER BY nama'),
            'siswa' => DB::all("SELECT s.id, s.nis, s.nama, k.nama AS kelas FROM siswa s LEFT JOIN kelas k ON k.id = s.kelas_id WHERE s.status = 'aktif' ORDER BY k.tingkat, k.nama, s.nama"),
        ]);
    }

    public static function simpan(): void
    {
        require_can('pengguna');
        $id = (int)input('id');
        $role = (string)input('role');
        $data = [
            'username' => strtolower((string)input('username')),
            'nama'     => (string)input('nama'),
            'role'     => isset(ROLES[$role]) ? $role : 'guru',
            'guru_id'  => in_array($role, ['guru', 'kepsek', 'tu', 'bendahara'], true) ? int_or_null(input('guru_id')) : null,
            'siswa_id' => $role === 'siswa' ? int_or_null(input('siswa_id')) : null,
            'aktif'    => input('aktif') === '1' ? 1 : 0,
            'wajib_ganti_password' => input('wajib_ganti') === '1' ? 1 : 0,
        ];
        $pass = (string)($_POST['password'] ?? '');
        $err = '';
        if (!preg_match('/^[a-z0-9_.]{3,50}$/', $data['username'])) {
            $err = 'Nama pengguna 3–50 karakter: huruf kecil, angka, titik, atau garis bawah.';
        } elseif ($data['nama'] === '') {
            $err = 'Nama wajib diisi.';
        } elseif ($role === 'siswa' && !$data['siswa_id']) {
            $err = 'Akun siswa harus ditautkan ke data siswa.';
        } elseif ($role === 'guru' && !$data['guru_id']) {
            $err = 'Akun guru harus ditautkan ke data guru (untuk absensi wali kelas & presensi mandiri).';
        } elseif (!$id && strlen($pass) < 6) {
            $err = 'Kata sandi minimal 6 karakter.';
        } elseif ($pass !== '' && strlen($pass) < 6) {
            $err = 'Kata sandi baru minimal 6 karakter.';
        } elseif ($id === uid() && ($data['role'] !== 'admin' || !$data['aktif'])) {
            $err = 'Anda tidak dapat menurunkan role atau menonaktifkan akun Anda sendiri.';
        }
        if ($err) {
            $_SESSION['old'] = $_POST;
            flash('danger', $err);
            redirect('pengguna/form', ['id' => $id ?: null]);
        }
        if ($pass !== '') {
            $data['password'] = password_hash($pass, PASSWORD_DEFAULT);
        }
        try {
            if ($id) {
                DB::update('users', $data, 'id = ?', [$id]);
            } else {
                $id = DB::insert('users', $data + ['created_at' => now()]);
            }
        } catch (PDOException $e) {
            if (!DB::isDuplicate($e)) {
                throw $e;
            }
            $_SESSION['old'] = $_POST;
            flash('danger', 'Nama pengguna "' . $data['username'] . '" sudah dipakai.');
            redirect('pengguna/form', ['id' => $id ?: null]);
        }
        unset($_SESSION['old']);
        log_aktivitas('Simpan pengguna', $data['username'] . ' (' . $data['role'] . ')' . ($pass !== '' ? ', kata sandi diatur' : ''));
        flash('success', 'Pengguna ' . $data['username'] . ' tersimpan.');
        redirect('pengguna');
    }

    public static function hapus(): void
    {
        require_can('pengguna');
        $id = (int)input('id');
        if ($id === uid()) {
            flash('danger', 'Anda tidak dapat menghapus akun Anda sendiri.');
            redirect('pengguna');
        }
        $u = DB::one('SELECT username FROM users WHERE id = ?', [$id]);
        DB::exec('DELETE FROM users WHERE id = ?', [$id]);
        log_aktivitas('Hapus pengguna', (string)($u['username'] ?? $id));
        flash('success', 'Pengguna dihapus.');
        redirect('pengguna');
    }

    /** Buat akun portal untuk semua siswa aktif yang belum punya akun (username = NIS, sandi awal = NIS). */
    public static function akunSiswa(): void
    {
        require_can('pengguna');
        $kelas = array_map('intval', (array)($_POST['kelas'] ?? []));
        if (!$kelas) {
            flash('warning', 'Pilih minimal satu kelas.');
            redirect('pengguna');
        }
        $siswa = DB::all("SELECT s.id, s.nis, s.nama FROM siswa s WHERE s.status = 'aktif' AND s.kelas_id IN (" . DB::in($kelas) . ')
            AND NOT EXISTS (SELECT 1 FROM users u WHERE u.siswa_id = s.id)', $kelas);
        $dibuat = 0;
        $lewat = [];
        @set_time_limit(0);
        foreach ($siswa as $s) {
            $username = strtolower(preg_replace('/[^A-Za-z0-9_.]/', '', $s['nis']));
            if (strlen($username) < 3 || DB::val('SELECT 1 FROM users WHERE username = ?', [$username])) {
                $lewat[] = $s['nis'];
                continue;
            }
            DB::insert('users', [
                'username' => $username, 'password' => password_hash($s['nis'], PASSWORD_DEFAULT), 'nama' => $s['nama'],
                'role' => 'siswa', 'siswa_id' => $s['id'], 'aktif' => 1, 'wajib_ganti_password' => 1, 'created_at' => now(),
            ]);
            $dibuat++;
        }
        log_aktivitas('Buat akun siswa', "$dibuat akun dibuat");
        flash('success', "$dibuat akun siswa dibuat. Nama pengguna & kata sandi awal = NIS (wajib diganti saat pertama masuk)."
            . ($lewat ? ' Dilewati (nama pengguna sudah dipakai): ' . implode(', ', array_slice($lewat, 0, 20)) : ''));
        redirect('pengguna', ['role' => 'siswa']);
    }
}

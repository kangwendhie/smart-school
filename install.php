<?php
declare(strict_types=1);

/**
 * Wizard instalasi SMART SCHOOL.
 *
 * Web : buka http://domain-anda/install.php lalu isi formulir.
 * CLI : php install.php --db-host=127.0.0.1 --db-name=smart_school --db-user=smart_school --db-pass=RAHASIA \
 *           --admin-password=RAHASIA [--sekolah="Nama Sekolah"] [--tanpa-demo]
 */
require __DIR__ . '/app/bootstrap.php';
require BASE_PATH . '/database/seed.php';

/** Pemeriksaan kesiapan server. @return array<array{0:string,1:bool,2:string}> */
function cek_server(): array
{
    return [
        ['PHP 8.1 atau lebih baru', version_compare(PHP_VERSION, '8.1.0', '>='), 'Terpasang: PHP ' . PHP_VERSION . '. aaPanel: Website → situs → PHP Version'],
        ['Ekstensi PDO MySQL', extension_loaded('pdo_mysql'), 'aaPanel: App Store → PHP → Setting → Install extensions → pdo_mysql'],
        ['Ekstensi mbstring', extension_loaded('mbstring'), 'aaPanel: App Store → PHP → Setting → Install extensions → mbstring'],
        ['Folder aplikasi dapat ditulis (membuat config.php)', is_writable(BASE_PATH) || is_writable(BASE_PATH . '/config.php'), 'aaPanel: Files → klik kanan folder situs → Permission 755, owner www'],
        ['Folder storage/ dapat ditulis', is_dir(BASE_PATH . '/storage') && is_writable(BASE_PATH . '/storage'), 'aaPanel: Files → storage → Permission 755, owner www'],
    ];
}

/** Jalankan instalasi. @return string isi config.php */
function run_install(array $db, array $sekolah, string $adminUser, string $adminPass, bool $demo): string
{
    $db += ['port' => 3306, 'charset' => 'utf8mb4'];
    $pdo = DB::connect($db);
    DB::use($pdo);

    $ada = (int)DB::val("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name IN ('users', 'siswa', 'pengaturan')");
    if ($ada > 0) {
        throw new RuntimeException('Database "' . $db['database'] . '" sudah berisi tabel SMART SCHOOL. Gunakan database kosong, atau hapus tabel lama lewat phpMyAdmin bila ingin instal ulang.');
    }
    $sql = (string)file_get_contents(BASE_PATH . '/database/schema.sql');
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);
    try {
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
            $pdo->exec($stmt);
        }
        DB::tx(static function () use ($sekolah, $adminUser, $adminPass, $demo) {
            seed_dasar($sekolah, $adminUser, $adminPass);
            if ($demo) {
                seed_demo();
            }
        });
    } catch (Throwable $e) {
        // Bersihkan tabel yang sempat dibuat agar instalasi dapat diulang.
        preg_match_all('/CREATE TABLE (\w+)/', $sql, $m);
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($m[1] as $t) {
            $pdo->exec('DROP TABLE IF EXISTS ' . $t);
        }
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        throw $e;
    }

    $config = [
        'app_name' => 'SMART SCHOOL',
        'timezone' => 'Asia/Jakarta',
        'debug'    => false,
        'db'       => [
            'host' => $db['host'], 'port' => (int)$db['port'], 'database' => $db['database'],
            'username' => $db['username'], 'password' => $db['password'], 'charset' => 'utf8mb4',
        ],
    ];
    $isi = "<?php\n// Dibuat otomatis oleh install.php pada " . now() . "\nreturn " . var_export($config, true) . ";\n";
    if (!is_dir(BASE_PATH . '/storage')) {
        @mkdir(BASE_PATH . '/storage', 0755, true);
    }
    @file_put_contents(BASE_PATH . '/config.php', $isi);
    @file_put_contents(BASE_PATH . '/storage/installed.lock', 'Terinstal: ' . now() . PHP_EOL);
    return $isi;
}

/* ===================== CLI ===================== */
if (PHP_SAPI === 'cli') {
    if (is_installed()) {
        fwrite(STDERR, "Aplikasi sudah terinstal. Hapus storage/installed.lock dan config.php untuk instal ulang.\n");
        exit(1);
    }
    $o = [];
    foreach (array_slice($argv, 1) as $a) {
        if (preg_match('/^--([a-z-]+)(?:=(.*))?$/', $a, $m)) {
            $o[$m[1]] = $m[2] ?? '1';
        }
    }
    if (strlen($o['admin-password'] ?? '') < 6 || empty($o['db-name']) || empty($o['db-user'])) {
        fwrite(STDERR, "Contoh: php install.php --db-name=smart_school --db-user=smart_school --db-pass=RAHASIA --admin-password=RAHASIA\n");
        exit(1);
    }
    try {
        run_install(
            ['host' => $o['db-host'] ?? '127.0.0.1', 'port' => (int)($o['db-port'] ?? 3306), 'database' => $o['db-name'], 'username' => $o['db-user'], 'password' => $o['db-pass'] ?? ''],
            ['nama' => $o['sekolah'] ?? 'SMP Smart School', 'npsn' => '', 'jenjang' => 'SMP', 'alamat' => '', 'kota' => ''],
            $o['admin-user'] ?? 'admin', $o['admin-password'], !isset($o['tanpa-demo'])
        );
    } catch (Throwable $e) {
        fwrite(STDERR, 'Gagal: ' . $e->getMessage() . "\n");
        exit(1);
    }
    echo "Instalasi selesai. Masuk dengan: " . ($o['admin-user'] ?? 'admin') . "\n";
    exit(0);
}

/* ===================== WEB ===================== */
header('X-Frame-Options: DENY');
header('Cache-Control: no-store');
$cek = cek_server();
$siap = !in_array(false, array_column($cek, 1), true);
$error = '';
$selesai = false;
$configManual = '';
$f = [
    'db_host' => '127.0.0.1', 'db_port' => '3306', 'db_name' => '', 'db_user' => '', 'db_pass' => '',
    'nama' => '', 'npsn' => '', 'jenjang' => 'SMP', 'alamat' => '', 'kota' => '',
    'admin_user' => 'admin', 'demo' => '1',
];

if (is_installed()) {
    $error = 'Aplikasi sudah terinstal. Untuk keamanan, hapus file install.php dari server.';
} elseif (is_post()) {
    csrf_verify();
    foreach ($f as $k => $v) {
        $f[$k] = trim((string)($_POST[$k] ?? ($k === 'demo' ? '' : $v)));
    }
    $f['db_pass'] = (string)($_POST['db_pass'] ?? '');
    $pass = (string)($_POST['admin_pass'] ?? '');
    $pass2 = (string)($_POST['admin_pass2'] ?? '');
    if (!$siap) {
        $error = 'Perbaiki dahulu persyaratan server yang belum terpenuhi.';
    } elseif ($f['db_name'] === '' || $f['db_user'] === '') {
        $error = 'Nama database dan pengguna database wajib diisi.';
    } elseif ($f['nama'] === '') {
        $error = 'Nama sekolah wajib diisi.';
    } elseif (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $f['admin_user'])) {
        $error = 'Nama pengguna admin 3–50 karakter (huruf, angka, titik, garis bawah).';
    } elseif (strlen($pass) < 6) {
        $error = 'Kata sandi admin minimal 6 karakter.';
    } elseif ($pass !== $pass2) {
        $error = 'Konfirmasi kata sandi admin tidak sama.';
    } elseif ($f['demo'] === '1' && array_key_exists(strtolower($f['admin_user']), AKUN_DEMO)) {
        $error = 'Nama pengguna admin bentrok dengan akun contoh. Gunakan nama lain, mis. "admin".';
    } else {
        try {
            $isi = run_install(
                ['host' => $f['db_host'], 'port' => (int)$f['db_port'], 'database' => $f['db_name'], 'username' => $f['db_user'], 'password' => $f['db_pass']],
                ['nama' => $f['nama'], 'npsn' => $f['npsn'], 'jenjang' => $f['jenjang'], 'alamat' => $f['alamat'], 'kota' => $f['kota']],
                $f['admin_user'], $pass, $f['demo'] === '1'
            );
            $selesai = true;
            if (!is_file(BASE_PATH . '/config.php')) {
                $configManual = $isi;
            }
        } catch (PDOException $e) {
            $code = (int)($e->errorInfo[1] ?? $e->getCode());
            $error = match (true) {
                $code === 1045 => 'Koneksi database ditolak: nama pengguna atau kata sandi database salah.',
                $code === 1049 => 'Database "' . $f['db_name'] . '" tidak ditemukan. Buat dulu di aaPanel → Databases → Add database.',
                $code === 2002 => 'Server MySQL tidak dapat dihubungi. Pastikan MySQL berjalan dan host/port benar (biasanya 127.0.0.1 : 3306).',
                default => 'Kesalahan database: ' . $e->getMessage(),
            };
        } catch (Throwable $e) {
            $error = $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Instalasi SMART SCHOOL</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="auth-body">
<main class="container py-5" style="max-width: 860px">
    <div class="card border-0 shadow-lg">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="auth-logo"><i class="bi bi-mortarboard-fill"></i></div>
                <h1 class="h3 mt-3 mb-1">Instalasi SMART SCHOOL</h1>
                <p class="text-muted mb-0">Data Induk · Absensi · Keuangan — v<?= APP_VERSION ?></p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle"></i> <?= e($error) ?></div>
            <?php endif; ?>

            <?php if ($selesai): ?>
                <div class="alert alert-success"><i class="bi bi-check-circle"></i> <strong>Instalasi berhasil!</strong> Database, tabel, dan akun pengguna telah dibuat.</div>
                <?php if ($configManual !== ''): ?>
                    <div class="alert alert-warning">
                        File <code>config.php</code> tidak dapat dibuat otomatis (izin folder). Buat file <code>config.php</code> di folder aplikasi
                        dengan isi berikut melalui aaPanel → Files, lalu buat juga file kosong <code>storage/installed.lock</code>:
                        <textarea class="form-control font-monospace small mt-2" rows="14" readonly><?= e($configManual) ?></textarea>
                    </div>
                <?php endif; ?>
                <h2 class="h6 mt-4">Akun pengguna</h2>
                <table class="table table-sm table-bordered akun-demo">
                    <thead><tr><th>Role</th><th>Nama pengguna</th><th>Kata sandi</th></tr></thead>
                    <tbody>
                    <tr><td>Administrator</td><td><code><?= e($f['admin_user']) ?></code></td><td><em>(yang Anda isi tadi)</em></td></tr>
                    <?php if ($f['demo'] === '1'): foreach (AKUN_DEMO as $un => [$n, $r, $p]): ?>
                        <tr><td><?= e(ROLES[$r]) ?></td><td><code><?= e($un) ?></code></td><td><code><?= e($p) ?></code></td></tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
                <div class="alert alert-info small">
                    <i class="bi bi-shield-lock"></i> Setelah mencoba, <strong>ganti kata sandi akun contoh</strong> (menu Pengguna) atau nonaktifkan,
                    dan <strong>hapus file <code>install.php</code></strong> dari server.
                </div>
                <a href="index.php" class="btn btn-primary btn-lg w-100"><i class="bi bi-box-arrow-in-right"></i> Buka Aplikasi</a>
            <?php elseif (!is_installed()): ?>
                <h2 class="h6">1. Pemeriksaan server</h2>
                <ul class="list-group mb-4">
                    <?php foreach ($cek as [$label, $ok, $info]): ?>
                        <li class="list-group-item d-flex gap-2">
                            <i class="bi <?= $ok ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' ?>"></i>
                            <div><?= e($label) ?><?php if (!$ok): ?><div class="small text-danger"><?= e($info) ?></div><?php endif; ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <form method="post" action="install.php" autocomplete="off">
                    <?= csrf_field() ?>
                    <h2 class="h6">2. Database MySQL</h2>
                    <p class="small text-muted">Buat database dulu di <strong>aaPanel → Databases → Add database</strong>, lalu salin nama database, pengguna, dan kata sandinya ke sini.</p>
                    <div class="row g-3 mb-4">
                        <div class="col-md-8"><label class="form-label" for="db_host">Host</label><input class="form-control" id="db_host" name="db_host" value="<?= e($f['db_host']) ?>" required></div>
                        <div class="col-md-4"><label class="form-label" for="db_port">Port</label><input class="form-control" id="db_port" name="db_port" value="<?= e($f['db_port']) ?>" inputmode="numeric" required></div>
                        <div class="col-md-4"><label class="form-label" for="db_name">Nama database</label><input class="form-control" id="db_name" name="db_name" value="<?= e($f['db_name']) ?>" required></div>
                        <div class="col-md-4"><label class="form-label" for="db_user">Pengguna database</label><input class="form-control" id="db_user" name="db_user" value="<?= e($f['db_user']) ?>" required></div>
                        <div class="col-md-4"><label class="form-label" for="db_pass">Kata sandi database</label><input type="password" class="form-control" id="db_pass" name="db_pass" value="<?= e($f['db_pass']) ?>"></div>
                    </div>

                    <h2 class="h6">3. Identitas sekolah</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-md-8"><label class="form-label" for="nama">Nama sekolah</label><input class="form-control" id="nama" name="nama" value="<?= e($f['nama']) ?>" placeholder="mis. SMP Negeri 1 Harapan" required></div>
                        <div class="col-md-4"><label class="form-label" for="npsn">NPSN</label><input class="form-control" id="npsn" name="npsn" value="<?= e($f['npsn']) ?>"></div>
                        <div class="col-md-4">
                            <label class="form-label" for="jenjang">Jenjang</label>
                            <select class="form-select" id="jenjang" name="jenjang">
                                <?php foreach (['SD', 'SMP', 'SMA', 'SMK', 'MI', 'MTs', 'MA'] as $j): ?>
                                    <option<?= selected($f['jenjang'], $j) ?>><?= $j ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label" for="kota">Kota/Kabupaten</label><input class="form-control" id="kota" name="kota" value="<?= e($f['kota']) ?>"></div>
                        <div class="col-md-12"><label class="form-label" for="alamat">Alamat</label><input class="form-control" id="alamat" name="alamat" value="<?= e($f['alamat']) ?>"></div>
                    </div>

                    <h2 class="h6">4. Akun administrator</h2>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4"><label class="form-label" for="admin_user">Nama pengguna</label><input class="form-control" id="admin_user" name="admin_user" value="<?= e($f['admin_user']) ?>" required></div>
                        <div class="col-md-4"><label class="form-label" for="admin_pass">Kata sandi</label><input type="password" class="form-control" id="admin_pass" name="admin_pass" minlength="6" required autocomplete="new-password"></div>
                        <div class="col-md-4"><label class="form-label" for="admin_pass2">Ulangi kata sandi</label><input type="password" class="form-control" id="admin_pass2" name="admin_pass2" minlength="6" required autocomplete="new-password"></div>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="demo" name="demo" value="1"<?= checked($f['demo'] === '1') ?>>
                        <label class="form-check-label" for="demo">
                            Isi <strong>data contoh</strong> dan buat <strong>akun contoh per role</strong>
                            (Kepala Sekolah, Tata Usaha, Bendahara, Guru, Siswa)
                        </label>
                        <div class="form-text">Disarankan untuk mencoba aplikasi. Kosongkan bila langsung dipakai dengan data asli.</div>
                    </div>
                    <button class="btn btn-primary btn-lg w-100"<?= $siap ? '' : ' disabled' ?>><i class="bi bi-rocket-takeoff"></i> Instal Sekarang</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</main>
</body>
</html>

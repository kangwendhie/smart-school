<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

if (!is_installed()) {
    // Instalasi manual (impor smart_school.sql + config.php): tandai terinstal bila tabel sudah ada.
    $adaTabel = false;
    if (is_file(BASE_PATH . '/config.php')) {
        try {
            $adaTabel = (bool)DB::val("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'users'");
        } catch (Throwable) {
            $adaTabel = false;
        }
    }
    if (!$adaTabel || @file_put_contents(BASE_PATH . '/storage/installed.lock', 'Terinstal (manual): ' . now() . PHP_EOL) === false) {
        header('Location: install.php');
        exit;
    }
}

header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

$routes = require BASE_PATH . '/app/routes.php';
$route = is_string($_GET['r'] ?? null) ? $_GET['r'] : '';
if ($route === '') {
    $route = user() ? 'dashboard' : 'login';
}

if (!isset($routes[$route])) {
    abort(404, 'Halaman yang Anda cari tidak tersedia.');
}

[$class, $method, $public] = $routes[$route] + [2 => false];

if (is_post()) {
    csrf_verify();
}
if (!$public && !user()) {
    flash('warning', 'Silakan masuk terlebih dahulu.');
    redirect('login');
}
// Pengguna dengan kata sandi bawaan wajib menggantinya lebih dulu.
if (!$public && (int)(user()['wajib_ganti_password'] ?? 0) === 1 && !in_array($route, ['profil', 'logout'], true)) {
    flash('warning', 'Demi keamanan, silakan ganti kata sandi Anda terlebih dahulu.');
    redirect('profil');
}

try {
    $class::$method();
} catch (Throwable $e) {
    error_log((string)$e);
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (cfg('debug')) {
        throw $e;
    }
    abort(500, 'Terjadi kesalahan pada server. Silakan coba lagi atau hubungi administrator.');
}

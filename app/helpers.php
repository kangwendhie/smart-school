<?php
declare(strict_types=1);

function cfg(string $key, mixed $default = null): mixed
{
    $value = $GLOBALS['__config'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $route = 'dashboard', array $params = []): string
{
    $params = array_filter($params, static fn($v) => $v !== null && $v !== '' && $v !== []);
    unset($params['r']);
    $q = http_build_query($params);
    return 'index.php?r=' . str_replace('%2F', '/', rawurlencode($route)) . ($q !== '' ? '&' . $q : '');
}

/** URL halaman saat ini dengan sebagian parameter diganti. */
function url_with(array $replace): string
{
    $q = array_merge($_GET, $replace);
    $r = $q['r'] ?? 'dashboard';
    unset($q['r']);
    return url((string)$r, $q);
}

function asset(string $path): string
{
    return 'assets/' . $path . '?v=' . APP_VERSION;
}

function redirect(string $route, array $params = []): never
{
    header('Location: ' . url($route, $params));
    exit;
}

/** Kembali ke halaman sebelumnya (hanya URL aplikasi sendiri). */
function back(string $fallback = 'dashboard'): never
{
    $ref = (string)($_SERVER['HTTP_REFERER'] ?? '');
    $host = (string)($_SERVER['HTTP_HOST'] ?? '');
    if ($ref !== '' && parse_url($ref, PHP_URL_HOST) === $host) {
        header('Location: ' . $ref);
        exit;
    }
    redirect($fallback);
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function today(): string
{
    return date('Y-m-d');
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Ambil input POST (string di-trim). */
function input(string $key, mixed $default = ''): mixed
{
    $v = $_POST[$key] ?? $default;
    return is_string($v) ? trim($v) : $v;
}

/** Input POST kosong menjadi null. */
function input_null(string $key): ?string
{
    $v = input($key);
    return is_string($v) && $v !== '' ? $v : null;
}

/** Ambil parameter GET (string di-trim). */
function query(string $key, mixed $default = ''): mixed
{
    $v = $_GET[$key] ?? $default;
    return is_string($v) ? trim($v) : (is_array($v) ? $default : $v);
}

function int_or_null(mixed $v): ?int
{
    return ($v === '' || $v === null || !is_numeric($v)) ? null : (int)$v;
}

/** Tanggal Y-m-d yang valid, atau null. Menerima juga format dd/mm/yyyy. */
function valid_date(mixed $v): ?string
{
    $v = trim((string)$v);
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m) && checkdate((int)$m[2], (int)$m[3], (int)$m[1])) {
        return $v;
    }
    if (preg_match('#^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$#', $v, $m) && checkdate((int)$m[2], (int)$m[1], (int)$m[3])) {
        return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
    }
    return null;
}

/** Jam H:i yang valid, atau null. */
function valid_time(mixed $v): ?string
{
    $v = trim((string)$v);
    return preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $v) ? substr($v, 0, 5) : null;
}

/** Ubah "1.500.000" / "1500000,50" / "Rp 150.000" menjadi angka. */
function parse_rupiah(mixed $v): float
{
    $v = preg_replace('/[^0-9,.-]/', '', (string)$v);
    if ($v === '' || $v === null) {
        return 0.0;
    }
    if (str_contains($v, ',')) {
        $v = str_replace('.', '', $v);
        $v = str_replace(',', '.', $v);
    } elseif (substr_count($v, '.') >= 1 && preg_match('/\.\d{3}$/', $v)) {
        $v = str_replace('.', '', $v);
    }
    return round((float)$v, 2);
}

function client_ip(): string
{
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? 'cli'), 0, 45);
}

/* ---------- Flash & CSRF ---------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = [$type, $message];
}

function flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $token = $_POST['_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        abort(419, 'Sesi formulir telah kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

/* ---------- Pengguna & hak akses ---------- */

function user(): ?array
{
    return Auth::user();
}

function uid(): int
{
    return (int)(Auth::user()['id'] ?? 0);
}

function role(): string
{
    return (string)(Auth::user()['role'] ?? '');
}

function has_role(string ...$roles): bool
{
    return in_array(role(), $roles, true);
}

/** Apakah pengguna saat ini memiliki hak akses fitur (lihat HAK_AKSES). */
function can(string $hak): bool
{
    return in_array(role(), HAK_AKSES[$hak] ?? [], true);
}

function require_can(string ...$hak): void
{
    foreach ($hak as $h) {
        if (can($h)) {
            return;
        }
    }
    abort(403, 'Anda tidak memiliki akses ke halaman ini.');
}

function require_role(string ...$roles): void
{
    if (!has_role(...$roles)) {
        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}

function role_label(?string $role): string
{
    return ROLES[$role] ?? (string)$role;
}

/** ID kelas yang boleh diabsen pengguna saat ini (null = semua kelas). */
function kelas_diizinkan(): ?array
{
    if (has_role('admin', 'tu', 'kepsek')) {
        return null;
    }
    if (has_role('guru')) {
        if (setting('guru_absen_semua_kelas', '0') === '1') {
            return null;
        }
        $gid = (int)(user()['guru_id'] ?? 0);
        return array_map('intval', array_column(DB::all('SELECT id FROM kelas WHERE wali_guru_id = ?', [$gid]), 'id'));
    }
    return [];
}

function abort(int $code, string $message = ''): never
{
    http_response_code($code);
    $titles = [403 => 'Akses Ditolak', 404 => 'Tidak Ditemukan', 419 => 'Sesi Kedaluwarsa'];
    view('errors/error', [
        'title'   => $titles[$code] ?? 'Terjadi Kesalahan',
        'code'    => $code,
        'message' => $message,
    ], Auth::user() ? 'app' : 'blank');
    exit;
}

/** Catat aktivitas pengguna (jejak audit). */
function log_aktivitas(string $aksi, string $keterangan = '', ?int $userId = null): void
{
    try {
        DB::insert('log_aktivitas', [
            'user_id'    => $userId ?? (uid() ?: null),
            'aksi'       => mb_substr($aksi, 0, 60),
            'keterangan' => mb_substr($keterangan, 0, 500),
            'ip'         => client_ip(),
            'created_at' => now(),
        ]);
    } catch (Throwable $e) {
        error_log('Gagal mencatat log: ' . $e->getMessage());
    }
}

/* ---------- View ---------- */

function view(string $__name, array $__data = [], string $__layout = 'app'): void
{
    $__file = BASE_PATH . '/app/views/' . $__name . '.php';
    if (!is_file($__file)) {
        throw new RuntimeException("View tidak ditemukan: $__name");
    }
    extract($__data, EXTR_SKIP);
    ob_start();
    require $__file;
    $content = ob_get_clean();
    if ($__layout === '') {
        echo $content;
        return;
    }
    require BASE_PATH . '/app/views/layouts/' . $__layout . '.php';
}

/** Potongan tampilan (partial) tanpa layout. */
function partial(string $name, array $data = []): void
{
    view($name, $data, '');
}

function setting(string $key, string $default = ''): string
{
    $cache = &$GLOBALS['__settings'];
    if ($cache === null) {
        $cache = [];
        try {
            foreach (DB::all('SELECT kunci, nilai FROM pengaturan') as $row) {
                $cache[$row['kunci']] = (string)$row['nilai'];
            }
        } catch (Throwable) {
            // tabel belum ada (belum instalasi)
        }
    }
    return ($cache[$key] ?? '') !== '' ? $cache[$key] : $default;
}

function setting_set(string $key, string $value): void
{
    DB::run('INSERT INTO pengaturan (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)', [$key, $value]);
    $GLOBALS['__settings'] = null;
}

function app_name(): string
{
    return setting('nama_aplikasi', (string)cfg('app_name', 'SMART SCHOOL'));
}

function nama_sekolah(): string
{
    return setting('nama_sekolah', 'Nama Sekolah');
}

/** Tahun ajaran aktif: ['id'=>..,'nama'=>..] atau null. */
function tahun_aktif(): ?array
{
    static $ta = false;
    if ($ta === false) {
        $ta = DB::one('SELECT * FROM tahun_ajaran WHERE aktif = 1 ORDER BY id DESC LIMIT 1');
    }
    return $ta;
}

/* ---------- Format ---------- */

function angka(mixed $n, int $dec = 0): string
{
    return number_format((float)$n, $dec, ',', '.');
}

function rupiah(mixed $n): string
{
    $n = (float)$n;
    return ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs($n), 0, ',', '.');
}

function tgl(?string $dt, bool $withTime = false): string
{
    if ($dt === null || $dt === '' || str_starts_with($dt, '0000')) {
        return '-';
    }
    $ts = strtotime($dt);
    if ($ts === false) {
        return '-';
    }
    $s = date('j', $ts) . ' ' . BULAN[(int)date('n', $ts)] . ' ' . date('Y', $ts);
    if ($withTime) {
        $s .= ', ' . date('H:i', $ts);
    }
    return $s;
}

function tgl_hari(?string $dt): string
{
    if (!$dt) {
        return '-';
    }
    $ts = strtotime($dt);
    return $ts === false ? '-' : HARI[(int)date('w', $ts)] . ', ' . tgl($dt);
}

function tgl_pendek(?string $dt): string
{
    if (!$dt || str_starts_with($dt, '0000')) {
        return '-';
    }
    $ts = strtotime($dt);
    return $ts === false ? '-' : date('d/m/Y', $ts);
}

/** Terbilang (untuk kuitansi). */
function terbilang(float $n): string
{
    $n = (int)floor(abs($n));
    $h = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
    if ($n < 12) {
        return $h[$n];
    }
    if ($n < 20) {
        return terbilang($n - 10) . ' belas';
    }
    if ($n < 100) {
        return trim(terbilang(intdiv($n, 10)) . ' puluh ' . terbilang($n % 10));
    }
    if ($n < 200) {
        return trim('seratus ' . terbilang($n - 100));
    }
    if ($n < 1000) {
        return trim(terbilang(intdiv($n, 100)) . ' ratus ' . terbilang($n % 100));
    }
    if ($n < 2000) {
        return trim('seribu ' . terbilang($n - 1000));
    }
    if ($n < 1000000) {
        return trim(terbilang(intdiv($n, 1000)) . ' ribu ' . terbilang($n % 1000));
    }
    if ($n < 1000000000) {
        return trim(terbilang(intdiv($n, 1000000)) . ' juta ' . terbilang($n % 1000000));
    }
    return trim(terbilang(intdiv($n, 1000000000)) . ' miliar ' . terbilang($n % 1000000000));
}

function badge(string $label, string $color): string
{
    return '<span class="badge badge-status text-bg-' . e($color) . '">' . e($label) . '</span>';
}

function status_badge(array $map, ?string $s): string
{
    [$label, $color] = $map[$s ?? ''] ?? [(string)$s, 'secondary'];
    return badge($label, $color);
}

function absen_badge(?string $kode): string
{
    if ($kode === null || $kode === '') {
        return '<span class="text-muted">-</span>';
    }
    [$label, $color] = STATUS_ABSEN_GURU[$kode] ?? [$kode, 'secondary'];
    return '<span class="badge badge-status text-bg-' . e($color) . '" title="' . e($label) . '">' . e($label) . '</span>';
}

function selected(mixed $a, mixed $b): string
{
    return (string)$a === (string)$b ? ' selected' : '';
}

function checked(bool $cond): string
{
    return $cond ? ' checked' : '';
}

/** Apakah tanggal termasuk hari sekolah (berdasarkan pengaturan 5/6 hari). */
function hari_sekolah(string $tanggal): bool
{
    $w = (int)date('w', strtotime($tanggal));
    if ($w === 0) {
        return false;
    }
    return !($w === 6 && setting('hari_sekolah', '6') === '5');
}

/* ---------- Pagination ---------- */

/**
 * @return array{rows: array, page: int, pages: int, total: int, per_page: int, offset: int}
 */
function paginate(string $select, string $fromWhere, string $orderBy, array $params, int $perPage = 25): array
{
    $total = (int)DB::val("SELECT COUNT(*) $fromWhere", $params);
    $pages = max(1, (int)ceil($total / $perPage));
    $page = min(max(1, (int)query('page', '1')), $pages);
    $offset = ($page - 1) * $perPage;
    $rows = DB::all("SELECT $select $fromWhere $orderBy LIMIT $perPage OFFSET $offset", $params);
    return compact('rows', 'page', 'pages', 'total', 'offset') + ['per_page' => $perPage];
}

function pager(array $pg): string
{
    $info = 'Total ' . angka($pg['total']) . ' data';
    if ($pg['pages'] <= 1) {
        return '<div class="small text-muted">' . $info . '</div>';
    }
    $html = '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">';
    $html .= '<div class="small text-muted">Menampilkan ' . angka($pg['offset'] + 1) . '–'
        . angka(min($pg['offset'] + $pg['per_page'], $pg['total'])) . ' dari ' . angka($pg['total']) . ' data</div>';
    $html .= '<nav aria-label="Navigasi halaman"><ul class="pagination pagination-sm mb-0">';
    $start = max(1, $pg['page'] - 2);
    $end = min($pg['pages'], $pg['page'] + 2);
    $item = static function (int $p, string $label, bool $active = false, bool $disabled = false): string {
        $cls = 'page-item' . ($active ? ' active' : '') . ($disabled ? ' disabled' : '');
        $aria = $active ? ' aria-current="page"' : '';
        return '<li class="' . $cls . '"><a class="page-link" href="' . e(url_with(['page' => $p])) . '"' . $aria . '>' . $label . '</a></li>';
    };
    $html .= $item(max(1, $pg['page'] - 1), '&laquo;', false, $pg['page'] === 1);
    if ($start > 1) {
        $html .= $item(1, '1');
        if ($start > 2) {
            $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
        }
    }
    for ($p = $start; $p <= $end; $p++) {
        $html .= $item($p, (string)$p, $p === $pg['page']);
    }
    if ($end < $pg['pages']) {
        if ($end < $pg['pages'] - 1) {
            $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
        }
        $html .= $item($pg['pages'], angka($pg['pages']));
    }
    $html .= $item(min($pg['pages'], $pg['page'] + 1), '&raquo;', false, $pg['page'] === $pg['pages']);
    return $html . '</ul></nav></div>';
}

/* ---------- CSV ---------- */

/** Mulai unduhan CSV (pemisah titik koma agar langsung terbaca Excel berbahasa Indonesia). */
function csv_open(string $filename, array $header)
{
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $filename) . '"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, $header, ';', '"', '');
    return $out;
}

function csv_row($out, array $row): void
{
    $row = array_map(static function ($v) {
        $v = (string)($v ?? '');
        // Cegah formula injection saat dibuka di spreadsheet.
        return preg_match('/^[=+\-@\t\r]/', $v) && !is_numeric($v) ? "'" . $v : $v;
    }, $row);
    fputcsv($out, $row, ';', '"', '');
}

/**
 * Baca CSV unggahan (pemisah ; atau , dideteksi otomatis).
 * Baris pertama = judul kolom; dikembalikan sebagai array asosiatif per baris (kunci huruf kecil).
 * @return array<int, array<string,string>>
 */
function csv_read(string $path): array
{
    $fh = fopen($path, 'r');
    if (!$fh) {
        return [];
    }
    $first = (string)fgets($fh);
    $first = preg_replace('/^\xEF\xBB\xBF/', '', $first);
    $delim = substr_count($first, ';') >= substr_count($first, ',') ? ';' : ',';
    $head = array_map(static fn($h) => strtolower(trim(str_replace(' ', '_', $h))), str_getcsv(trim($first), $delim, '"', ''));
    $rows = [];
    while (($r = fgetcsv($fh, 0, $delim, '"', '')) !== false) {
        if ($r === [null] || implode('', $r) === '') {
            continue;
        }
        $row = [];
        foreach ($head as $i => $h) {
            $row[$h] = trim((string)($r[$i] ?? ''));
        }
        $rows[] = $row;
    }
    fclose($fh);
    return $rows;
}

function is_installed(): bool
{
    return is_file(BASE_PATH . '/config.php') && is_file(BASE_PATH . '/storage/installed.lock');
}

<?php
declare(strict_types=1);

final class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    public static function attempt(string $username, string $password): bool
    {
        $u = DB::one('SELECT * FROM users WHERE username = ? AND aktif = 1', [$username]);
        if (!$u || !password_verify($password, $u['password'])) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$u['id'];
        unset($_SESSION['csrf']);
        $data = ['last_login' => now()];
        if (password_needs_rehash($u['password'], PASSWORD_DEFAULT)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        DB::update('users', $data, 'id = ?', [$u['id']]);
        self::$loaded = false;
        return true;
    }

    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            self::$user = null;
            $id = (int)($_SESSION['uid'] ?? 0);
            if ($id > 0) {
                try {
                    self::$user = DB::one(
                        'SELECT u.*, g.nama AS guru_nama, s.nama AS siswa_nama, s.kelas_id AS siswa_kelas_id
                           FROM users u
                           LEFT JOIN guru g ON g.id = u.guru_id
                           LEFT JOIN siswa s ON s.id = u.siswa_id
                          WHERE u.id = ? AND u.aktif = 1', [$id]);
                } catch (Throwable) {
                    self::$user = null;
                }
            }
        }
        return self::$user;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        self::$user = null;
        self::$loaded = true;
    }
}

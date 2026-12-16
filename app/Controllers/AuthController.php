<?php
declare(strict_types=1);

final class AuthController
{
    public static function login(): void
    {
        if (user()) {
            redirect('dashboard');
        }
        $error = '';
        $username = '';
        if (is_post()) {
            $username = (string)input('username');
            $password = (string)($_POST['password'] ?? '');
            // Pembatasan percobaan sederhana per sesi.
            $gagal = (int)($_SESSION['login_gagal'] ?? 0);
            $tunggu = (int)($_SESSION['login_tunggu'] ?? 0);
            if ($tunggu > time()) {
                $error = 'Terlalu banyak percobaan. Coba lagi dalam ' . ($tunggu - time()) . ' detik.';
            } elseif (Auth::attempt($username, $password)) {
                unset($_SESSION['login_gagal'], $_SESSION['login_tunggu']);
                log_aktivitas('Masuk', 'Berhasil masuk');
                redirect('dashboard');
            } else {
                $gagal++;
                $_SESSION['login_gagal'] = $gagal;
                if ($gagal >= 5) {
                    $_SESSION['login_tunggu'] = time() + 60;
                    $_SESSION['login_gagal'] = 0;
                }
                log_aktivitas('Gagal masuk', 'Nama pengguna: ' . $username);
                $error = 'Nama pengguna atau kata sandi salah.';
            }
        }
        view('auth/login', ['title' => 'Masuk', 'error' => $error, 'username' => $username], 'blank');
    }

    public static function logout(): void
    {
        if (is_post()) {
            log_aktivitas('Keluar');
            Auth::logout();
            session_start();
            flash('success', 'Anda telah keluar.');
        }
        redirect('login');
    }

    public static function profil(): void
    {
        $u = user();
        if (is_post()) {
            $lama = (string)($_POST['password_lama'] ?? '');
            $baru = (string)($_POST['password_baru'] ?? '');
            $ulang = (string)($_POST['password_ulang'] ?? '');
            $row = DB::one('SELECT password FROM users WHERE id = ?', [$u['id']]);
            if (!password_verify($lama, (string)$row['password'])) {
                flash('danger', 'Kata sandi lama salah.');
            } elseif (strlen($baru) < 6) {
                flash('danger', 'Kata sandi baru minimal 6 karakter.');
            } elseif ($baru !== $ulang) {
                flash('danger', 'Konfirmasi kata sandi baru tidak sama.');
            } elseif ($baru === $lama) {
                flash('danger', 'Kata sandi baru harus berbeda dari kata sandi lama.');
            } else {
                DB::update('users', ['password' => password_hash($baru, PASSWORD_DEFAULT), 'wajib_ganti_password' => 0], 'id = ?', [$u['id']]);
                log_aktivitas('Ganti kata sandi');
                flash('success', 'Kata sandi berhasil diganti.');
                redirect('dashboard');
            }
            redirect('profil');
        }
        view('auth/profil', ['title' => 'Profil & Kata Sandi', 'u' => $u]);
    }
}

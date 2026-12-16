# Panduan Instalasi SMART SCHOOL di aaPanel

Panduan ini memakai paket **`smart-school-v1.0.0.zip`**, yang ada di folder `dist/` repositori.

## Kebutuhan

| Komponen | Versi |
|---|---|
| Web server | Nginx atau Apache (keduanya tersedia di aaPanel) |
| PHP | **8.1 atau lebih baru** (disarankan 8.2/8.3), dengan ekstensi `pdo_mysql` dan `mbstring` |
| Database | MySQL 5.7+/8.x atau MariaDB 10.4+ |

Ekstensi `pdo_mysql` dan `mbstring` biasanya sudah aktif di PHP bawaan aaPanel. Bila belum, buka **App Store → PHP 8.x → Setting → Install extensions**.

---

## Langkah 1: Buat website

1. Buka **Website → Add site**.
2. Isi **Domain** (mis. `sekolah.example.sch.id`, atau IP server bila belum punya domain).
3. Pada **Database**, pilih **MySQL**, lalu isi *Username* dan *Password*. aaPanel otomatis membuat database dan pengguna dengan nama yang sama.
   Catat **nama database, username, dan password** ini karena akan diminta oleh installer.
4. Pada **PHP Version**, pilih **PHP-81** atau yang lebih baru.
5. Klik **Confirm**.

> Bila database belum dibuat di langkah ini, buat lewat menu **Databases → Add database**. Gunakan charset **utf8mb4**.

## Langkah 2: Unggah aplikasi

1. Buka **Files**, lalu masuk ke folder situs (mis. `/www/wwwroot/sekolah.example.sch.id`).
2. Hapus file bawaan aaPanel: `index.html`, `404.html`, dan bila ada, `.htaccess` bawaan.
   Jangan hapus `.user.ini`.
3. Klik **Upload**, lalu unggah `smart-school-v1.0.0.zip`.
4. Klik kanan file ZIP, pilih **Unzip**, dan ekstrak ke folder situs itu sendiri.
   Setelah diekstrak, `index.php`, `install.php`, `app/`, `assets/`, dan file lain harus berada **langsung** di folder situs, tidak di dalam subfolder.
5. Pilih semua file, klik **Permission**, lalu atur **755** dengan owner **www** dan centang *apply to subdirectories*.

> Bila mengunduh dari GitHub lewat tombol **Code → Download ZIP**, semua isi berada di dalam subfolder `smart-school-…/`. Pindahkan isinya ke folder situs. Paket di folder `dist/` sudah langsung berisi file aplikasi.

## Langkah 3: Pasang aturan keamanan (khusus Nginx)

aaPanel umumnya memakai **Nginx**, yang tidak membaca file `.htaccess`. Agar folder sistem (`app/`, `database/`, `storage/`, dan `config.php`) tidak bisa dibuka dari browser:

1. Buka **Website → (situs Anda) → Conf** (atau **Setting**), lalu pilih tab **URL rewrite**.
2. Salin seluruh isi file **`nginx-aapanel.conf`** dari paket, tempel ke kotak teks, lalu klik **Save**.

Bila server memakai **Apache**, langkah ini dilewati karena file `.htaccess` sudah disertakan.

Untuk memeriksa, buka `http://domain-anda/database/schema.sql`. Halaman harus menampilkan **403 Forbidden**.

## Langkah 4: Jalankan installer

1. Buka `http://domain-anda/` di browser. Anda akan otomatis diarahkan ke **install.php**.
2. Periksa **Pemeriksaan server**. Semua butir harus bertanda ✔. Petunjuk perbaikan ditampilkan di samping butir yang gagal.
3. Isi bagian **Database MySQL**:
   - Host: `localhost` (atau `127.0.0.1`), Port: `3306`
   - Nama database, username, dan password dari Langkah 1.
4. Isi **Identitas sekolah** dan **Akun administrator** (kata sandi minimal 6 karakter).
5. **Data contoh**:
   - Centang bila ingin mencoba aplikasi dulu. Installer akan mengisi 72 siswa, 9 guru, 6 kelas, absensi 20 hari, tagihan, pembayaran, serta akun contoh untuk setiap peran.
   - Kosongkan bila aplikasi langsung dipakai dengan data asli.
6. Klik **Instal Sekarang**. Proses memakan waktu beberapa detik.
7. Halaman sukses menampilkan daftar akun. Klik **Buka Aplikasi**.

## Langkah 5: Setelah instalasi (penting)

1. **Hapus `install.php`** lewat **Files**. Installer tidak bisa dijalankan ulang selama file `storage/installed.lock` ada, tetapi tetap sebaiknya dihapus.
2. Login sebagai admin, lalu buka **Pengaturan** dan lengkapi:
   - Identitas sekolah: NPSN, alamat, telepon, nama yayasan. Data ini dipakai sebagai kop surat cetakan.
   - Nama dan NIP kepala sekolah dan bendahara, untuk tanda tangan laporan.
   - Hari sekolah (5/6 hari) dan jam masuk, sebagai batas status terlambat pada absen mandiri guru.
3. Bila memakai data contoh, **ganti kata sandi akun contoh** atau nonaktifkan akun tersebut di menu **Pengguna**.
4. Aktifkan **SSL** di **Website → (situs) → SSL → Let's Encrypt** agar login terenkripsi.

---

## Cara alternatif: impor database lewat phpMyAdmin

Cara ini dipakai bila installer tidak bisa dijalankan, mis. karena folder tidak dapat ditulis.

1. Unggah dan ekstrak aplikasi seperti pada Langkah 2–3.
2. Buka **Databases → (database Anda) → Import**, atau phpMyAdmin, lalu impor salah satu file:
   - `database/smart_school.sql`: dengan data contoh dan akun per peran.
   - `database/smart_school_kosong.sql`: hanya struktur dan akun admin.
3. Di **Files**, salin `config.sample.php` menjadi **`config.php`**. Buka file itu dan isi bagian `db`:
   ```php
   'db' => [
       'host'     => 'localhost',
       'port'     => 3306,
       'database' => 'nama_database_anda',
       'username' => 'user_database_anda',
       'password' => 'password_database_anda',
       'charset'  => 'utf8mb4',
   ],
   ```
4. Hapus `install.php`, lalu buka situs.
5. Login dengan **`admin` / `admin123`**. Aplikasi akan langsung meminta Anda mengganti kata sandi.

Pada file SQL dengan data contoh, tahun ajaran aktif dan data contoh mengikuti tanggal saat paket dibuat. Ubah atau buat tahun ajaran baru di menu **Tahun Ajaran** sesuai kebutuhan.

---

## Mulai memakai data asli (urutan yang disarankan)

1. **Tahun Ajaran**: pastikan tahun ajaran dan semester yang aktif sudah benar.
2. **Guru**: tambah satu per satu atau **Impor CSV**. Unduh templatnya dari halaman impor.
3. **Kelas**: buat kelas dan tentukan wali kelasnya.
4. **Siswa**: **Impor CSV** (kolom `kelas` diisi nama kelas persis seperti di menu Kelas).
5. **Pengguna**:
   - Buat akun guru, lalu tautkan ke data guru.
   - Gunakan **Buat Akun Siswa Massal** per kelas. Username dan kata sandi awal sama dengan NIS.
6. **Keuangan → Jenis Pembayaran**: sesuaikan nominal SPP dan pembayaran lainnya.
7. **Keuangan → Tagihan → Buat Tagihan**: pilih jenis, kelas, dan bulan.

File CSV dapat dibuka dan disimpan dengan Excel. Pemisah `;` maupun `,` sama-sama terbaca.

## Pemecahan masalah

| Gejala | Penyebab dan solusi |
|---|---|
| *Access denied for user* | Username atau password database salah. Cek di menu **Databases**. |
| *Unknown database* | Nama database salah, atau database belum dibuat. |
| *Can't connect to MySQL server* | Coba host `127.0.0.1` sebagai pengganti `localhost`, dan pastikan layanan MySQL berjalan (**App Store → MySQL**). |
| Halaman putih atau error 500 | Pastikan versi PHP ≥ 8.1. Lihat log di **Website → (situs) → Logs**. Untuk sementara, `'debug' => true` di `config.php` dapat dipakai untuk melihat pesan error. |
| Butir "Folder … dapat ditulis" gagal | Atur permission **755**, owner **www** (Langkah 2.5). |
| CSS/tampilan berantakan | Folder `assets/` belum terunggah lengkap. Ekstrak ulang ZIP. |
| "Database sudah berisi tabel" | Installer menolak menimpa data. Gunakan database kosong, atau kosongkan tabelnya di phpMyAdmin. |
| Lupa kata sandi admin | Di phpMyAdmin, jalankan perintah di bawah ini, lalu login dengan `admin123`. |

Perintah reset kata sandi admin (phpMyAdmin → SQL):

```sql
UPDATE users
SET password = '$2y$10$dKzzaEumcux7WzhEruL7t.Prk37pziZdlcFJ0H7TeXZynhZtPSZ7m',
    wajib_ganti_password = 1
WHERE username = 'admin';
```

## Cadangan (backup)

Gunakan **Cron → Add Cron → Backup Database** dan **Backup Site** di aaPanel untuk mencadangkan database dan folder situs secara terjadwal.

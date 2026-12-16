# SMART SCHOOL

Aplikasi web manajemen sekolah yang memuat tiga modul utama:

1. **Data Induk**: siswa (buku induk), guru/pegawai, kelas, mata pelajaran, tahun ajaran.
2. **Absensi**: absensi harian siswa per kelas, absensi guru, absen mandiri guru (masuk/pulang), rekap bulanan (layar, cetak, CSV).
3. **Keuangan**: jenis pembayaran, tagihan (SPP bulanan dan pembayaran sekali bayar), kasir pembayaran dan kuitansi, riwayat dan pembatalan, kas masuk/keluar, laporan keuangan, daftar tunggakan.

Aplikasi ini dibuat dengan PHP 8 murni dan MySQL/MariaDB, tanpa framework dan tanpa Composer. Cukup diunggah ke hosting atau ke **aaPanel**, lalu dipasang lewat browser.

> **Cara memasang:** baca **[PANDUAN-INSTALASI.md](PANDUAN-INSTALASI.md)**.
> Paket siap unggah: **`dist/smart-school-v1.0.0.zip`**.

---

## Peran pengguna dan akun contoh

Bila saat instalasi kotak **"Isi data contoh dan buat akun contoh per role"** dicentang, akun-akun berikut ikut dibuat:

| Peran | Username | Kata sandi | Keterangan |
|---|---|---|---|
| Administrator | `admin` | *(ditentukan saat instalasi)* | Akses penuh: pengguna, pengaturan, log |
| Kepala Sekolah | `kepsek` | `kepsek123` | Melihat data induk, rekap absensi, laporan keuangan |
| Tata Usaha | `tatausaha` | `tatausaha123` | Mengelola data induk dan absensi |
| Bendahara | `bendahara` | `bendahara123` | Mengelola tagihan, pembayaran, kas |
| Guru (wali kelas VII A) | `guru` | `guru123` | Absensi kelas perwalian, absen mandiri |
| Siswa (kelas VII A) | `siswa` | `siswa123` | Portal siswa: kehadiran dan tagihan sendiri |

Bila memakai file `database/smart_school.sql` (impor manual), kata sandi admin adalah `admin123` dan wajib diganti saat login pertama.

> ⚠️ **Segera ganti kata sandi akun contoh**, atau nonaktifkan akun tersebut di menu **Pengguna**. Selama masih ada akun yang memakai kata sandi bawaan, dasbor admin menampilkan peringatan.

### Hak akses

| Fitur | Admin | Kepsek | TU | Bendahara | Guru | Siswa |
|---|:-:|:-:|:-:|:-:|:-:|:-:|
| Lihat data induk | ✔ | ✔ | ✔ | ✔ | ✔ | |
| Kelola data induk (tambah/ubah/impor) | ✔ | | ✔ | | | |
| Absensi siswa | ✔ | | ✔ | | ✔¹ | |
| Absensi guru | ✔ | | ✔ | | | |
| Rekap absensi | ✔ | ✔ | ✔ | | ✔¹ | |
| Lihat keuangan dan laporan | ✔ | ✔ | | ✔ | | |
| Kelola tagihan, pembayaran, kas | ✔ | | | ✔ | | |
| Pengguna dan pengaturan | ✔ | | | | | |
| Portal siswa (kehadiran dan tagihan sendiri) | | | | | | ✔ |

¹ Guru hanya dapat mengakses kelas yang ia pegang sebagai wali kelas. Admin dapat membuka akses semua kelas lewat **Pengaturan → Semua guru boleh mengabsen semua kelas**. Setiap guru juga dapat melakukan absen mandiri dari dasbor.

---

## Fitur ringkas

**Data Induk**
- Buku induk siswa dengan biodata lengkap (NIS, NISN, NIK, orang tua/wali, alamat). Tersedia cetak lembar buku induk.
- Impor dan ekspor siswa maupun guru melalui CSV (Excel), lengkap dengan templat.
- Kenaikan/pindah kelas massal, serta penandaan lulus, pindah sekolah, atau keluar.
- Tahun ajaran dan semester aktif.
- Pembuatan akun siswa massal per kelas (username dan kata sandi awal = NIS, wajib diganti saat login pertama).

**Absensi**
- Absensi siswa per kelas per tanggal dengan status Hadir/Terlambat/Sakit/Izin/Alpa, serta tombol "tandai semua hadir".
- Absensi guru, dengan status tambahan Dinas Luar.
- Absen mandiri guru dari dasbor: jam masuk dan pulang tercatat, dan status otomatis menjadi *Terlambat* bila melewati jam masuk.
- Rekap bulanan per kelas atau untuk guru, dengan persentase kehadiran. Tersedia cetak dan CSV.

**Keuangan**
- Jenis pembayaran bulanan (SPP) maupun sekali bayar (uang gedung, seragam, kegiatan).
- Pembuatan tagihan massal per kelas atau per siswa, dengan bulan yang bisa dipilih. Tagihan yang sudah ada tidak digandakan.
- Potongan/keringanan per tagihan.
- Kasir pembayaran: pembayaran bisa dicicil atau dilunasi, satu transaksi bisa mencakup banyak tagihan, dan kuitansi bernomor otomatis (`KW/2026/07/0001`) dicetak lengkap dengan terbilang.
- Pembatalan pembayaran disertai alasan; tagihan otomatis kembali terbuka.
- Kas masuk/keluar di luar pembayaran siswa.
- Laporan keuangan per periode: saldo awal, penerimaan per jenis, kas per kategori, dan buku kas.
- Daftar tunggakan per siswa. Laporan dan tunggakan dapat dicetak.

**Keamanan**
- Kata sandi disimpan dengan bcrypt.
- Token CSRF di semua formulir.
- Login dibatasi: setelah 5 kali gagal, pengguna harus menunggu 60 detik.
- Log aktivitas pengguna.
- Folder sistem diblokir dari akses langsung oleh `.htaccess` (Apache) dan `nginx-aapanel.conf` (Nginx).

---

## Struktur folder

```
index.php            Pintu masuk aplikasi (index.php?r=rute)
install.php          Wizard instalasi (HAPUS setelah terpasang)
config.sample.php    Contoh konfigurasi (config.php dibuat oleh installer)
nginx-aapanel.conf   Aturan keamanan untuk Nginx (aaPanel)
app/                 Kode aplikasi: Controllers, views, helper, DB
assets/              CSS, JS, Bootstrap 5, Bootstrap Icons (lokal, tanpa CDN)
database/
  schema.sql               Struktur tabel
  seed.php                 Data awal dan data contoh (dipakai installer)
  smart_school.sql         Siap impor: struktur + data contoh + akun per peran
  smart_school_kosong.sql  Siap impor: struktur + akun admin saja
storage/             File penanda instalasi
tools/build.sh       Pembuat paket ZIP dan file SQL (untuk pengembang)
dist/                Paket ZIP siap unggah
```

## Untuk pengembang

Menjalankan aplikasi secara lokal, lalu membuka http://127.0.0.1:8000:

```bash
php -S 127.0.0.1:8000
```

Membuat ulang `dist/*.zip` dan `database/*.sql`:

```bash
DB_USER=root DB_PASS= bash tools/build.sh
```

Instalasi lewat baris perintah:

```bash
php install.php --db-name=smart_school --db-user=smart_school --db-pass=RAHASIA --admin-password=RAHASIA [--tanpa-demo]
```

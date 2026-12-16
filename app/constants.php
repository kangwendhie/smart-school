<?php
declare(strict_types=1);

const ROLES = [
    'admin'     => 'Administrator',
    'kepsek'    => 'Kepala Sekolah',
    'tu'        => 'Tata Usaha',
    'bendahara' => 'Bendahara',
    'guru'      => 'Guru / Wali Kelas',
    'siswa'     => 'Siswa / Orang Tua',
];

/** Hak akses per fitur => role yang diizinkan. */
const HAK_AKSES = [
    'induk.lihat'     => ['admin', 'kepsek', 'tu', 'bendahara', 'guru'],
    'induk.kelola'    => ['admin', 'tu'],
    'absensi.siswa'   => ['admin', 'tu', 'guru'],
    'absensi.guru'    => ['admin', 'tu'],
    'absensi.rekap'   => ['admin', 'kepsek', 'tu', 'guru'],
    'keuangan.lihat'  => ['admin', 'kepsek', 'bendahara'],
    'keuangan.kelola' => ['admin', 'bendahara'],
    'pengguna'        => ['admin'],
    'pengaturan'      => ['admin'],
];

const BULAN = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const BULAN_PENDEK = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const HARI = [0 => 'Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
/** Urutan bulan dalam satu tahun ajaran (Juli s.d. Juni). */
const BULAN_TA = [7, 8, 9, 10, 11, 12, 1, 2, 3, 4, 5, 6];

/** Status kehadiran: kode => [label, warna bootstrap]. */
const STATUS_ABSEN = [
    'H' => ['Hadir', 'success'],
    'T' => ['Terlambat', 'warning'],
    'S' => ['Sakit', 'info'],
    'I' => ['Izin', 'primary'],
    'A' => ['Alpa', 'danger'],
];
const STATUS_ABSEN_GURU = STATUS_ABSEN + ['D' => ['Dinas Luar', 'secondary']];

const STATUS_SISWA = [
    'aktif'  => ['Aktif', 'success'],
    'lulus'  => ['Lulus', 'primary'],
    'pindah' => ['Pindah', 'warning'],
    'keluar' => ['Keluar', 'secondary'],
];

const STATUS_TAGIHAN = [
    'belum'    => ['Belum Bayar', 'danger'],
    'sebagian' => ['Sebagian', 'warning'],
    'lunas'    => ['Lunas', 'success'],
];

const AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
const STATUS_PEGAWAI = ['PNS', 'PPPK', 'GTY/PTY', 'GTT/PTT', 'Honorer'];
const METODE_BAYAR = ['Tunai', 'Transfer Bank', 'QRIS', 'Lainnya'];
const KATEGORI_MASUK = ['Dana BOS', 'Sumbangan', 'Kantin', 'Lain-lain'];
const KATEGORI_KELUAR = ['Gaji / Honor', 'ATK', 'Listrik & Air', 'Internet', 'Pemeliharaan', 'Kegiatan Siswa', 'Konsumsi', 'Lain-lain'];

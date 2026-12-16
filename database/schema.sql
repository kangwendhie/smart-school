-- SMART SCHOOL - struktur database (MySQL 5.7+ / MariaDB 10.3+)
-- Dipakai otomatis oleh install.php. Untuk instalasi manual gunakan database/smart_school.sql.

SET NAMES utf8mb4;

CREATE TABLE pengaturan (
    kunci VARCHAR(60) NOT NULL PRIMARY KEY,
    nilai TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE nomor_urut (
    kunci VARCHAR(40) NOT NULL PRIMARY KEY,
    nilai INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tahun_ajaran (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(20) NOT NULL,
    tgl_mulai DATE NOT NULL,
    tgl_selesai DATE NOT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 0,
    UNIQUE KEY uk_tahun_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE guru (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(30) NULL,
    nuptk VARCHAR(30) NULL,
    nama VARCHAR(120) NOT NULL,
    jk CHAR(1) NOT NULL DEFAULT 'L',
    tempat_lahir VARCHAR(60) NULL,
    tgl_lahir DATE NULL,
    agama VARCHAR(20) NULL,
    pendidikan VARCHAR(60) NULL,
    jabatan VARCHAR(80) NULL,
    status_pegawai VARCHAR(20) NULL,
    tmt DATE NULL,
    alamat VARCHAR(255) NULL,
    hp VARCHAR(30) NULL,
    email VARCHAR(120) NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NULL,
    UNIQUE KEY uk_guru_nip (nip),
    KEY idx_guru_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kelas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(30) NOT NULL,
    tingkat TINYINT UNSIGNED NOT NULL,
    jurusan VARCHAR(60) NULL,
    ruang VARCHAR(30) NULL,
    wali_guru_id INT UNSIGNED NULL,
    UNIQUE KEY uk_kelas_nama (nama),
    CONSTRAINT fk_kelas_wali FOREIGN KEY (wali_guru_id) REFERENCES guru (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mapel (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(15) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    kelompok VARCHAR(40) NULL,
    guru_id INT UNSIGNED NULL,
    UNIQUE KEY uk_mapel_kode (kode),
    CONSTRAINT fk_mapel_guru FOREIGN KEY (guru_id) REFERENCES guru (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE siswa (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL,
    nisn VARCHAR(20) NULL,
    nik VARCHAR(20) NULL,
    nama VARCHAR(120) NOT NULL,
    jk CHAR(1) NOT NULL DEFAULT 'L',
    tempat_lahir VARCHAR(60) NULL,
    tgl_lahir DATE NULL,
    agama VARCHAR(20) NULL,
    alamat VARCHAR(255) NULL,
    hp VARCHAR(30) NULL,
    kelas_id INT UNSIGNED NULL,
    tahun_masuk SMALLINT UNSIGNED NULL,
    asal_sekolah VARCHAR(120) NULL,
    nama_ayah VARCHAR(120) NULL,
    pekerjaan_ayah VARCHAR(60) NULL,
    nama_ibu VARCHAR(120) NULL,
    pekerjaan_ibu VARCHAR(60) NULL,
    nama_wali VARCHAR(120) NULL,
    hp_ortu VARCHAR(30) NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'aktif',
    tgl_keluar DATE NULL,
    keterangan VARCHAR(255) NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NULL,
    UNIQUE KEY uk_siswa_nis (nis),
    UNIQUE KEY uk_siswa_nisn (nisn),
    KEY idx_siswa_kelas (kelas_id, status),
    KEY idx_siswa_nama (nama),
    CONSTRAINT fk_siswa_kelas FOREIGN KEY (kelas_id) REFERENCES kelas (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(120) NOT NULL,
    role VARCHAR(20) NOT NULL,
    guru_id INT UNSIGNED NULL,
    siswa_id INT UNSIGNED NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    wajib_ganti_password TINYINT(1) NOT NULL DEFAULT 0,
    last_login DATETIME NULL,
    created_at DATETIME NOT NULL,
    UNIQUE KEY uk_users_username (username),
    KEY idx_users_role (role),
    CONSTRAINT fk_users_guru FOREIGN KEY (guru_id) REFERENCES guru (id) ON DELETE SET NULL,
    CONSTRAINT fk_users_siswa FOREIGN KEY (siswa_id) REFERENCES siswa (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE absensi_siswa (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT UNSIGNED NOT NULL,
    kelas_id INT UNSIGNED NULL,
    tanggal DATE NOT NULL,
    status CHAR(1) NOT NULL,
    keterangan VARCHAR(150) NULL,
    user_id INT UNSIGNED NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NULL,
    UNIQUE KEY uk_absen_siswa (siswa_id, tanggal),
    KEY idx_absen_kelas (kelas_id, tanggal),
    KEY idx_absen_tanggal (tanggal, status),
    CONSTRAINT fk_absen_siswa FOREIGN KEY (siswa_id) REFERENCES siswa (id) ON DELETE CASCADE,
    CONSTRAINT fk_absen_kelas FOREIGN KEY (kelas_id) REFERENCES kelas (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE absensi_guru (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    guru_id INT UNSIGNED NOT NULL,
    tanggal DATE NOT NULL,
    status CHAR(1) NOT NULL,
    jam_masuk TIME NULL,
    jam_pulang TIME NULL,
    keterangan VARCHAR(150) NULL,
    user_id INT UNSIGNED NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NULL,
    UNIQUE KEY uk_absen_guru (guru_id, tanggal),
    KEY idx_absen_guru_tanggal (tanggal, status),
    CONSTRAINT fk_absen_guru FOREIGN KEY (guru_id) REFERENCES guru (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE jenis_pembayaran (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(15) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    tipe VARCHAR(10) NOT NULL DEFAULT 'bulanan',
    nominal DECIMAL(14,2) NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    keterangan VARCHAR(255) NULL,
    UNIQUE KEY uk_jenis_kode (kode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tagihan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT UNSIGNED NOT NULL,
    jenis_id INT UNSIGNED NOT NULL,
    tahun_ajaran_id INT UNSIGNED NOT NULL,
    bulan TINYINT UNSIGNED NOT NULL DEFAULT 0,
    periode VARCHAR(60) NOT NULL,
    nominal DECIMAL(14,2) NOT NULL,
    potongan DECIMAL(14,2) NOT NULL DEFAULT 0,
    terbayar DECIMAL(14,2) NOT NULL DEFAULT 0,
    status VARCHAR(10) NOT NULL DEFAULT 'belum',
    jatuh_tempo DATE NULL,
    keterangan VARCHAR(255) NULL,
    created_at DATETIME NOT NULL,
    UNIQUE KEY uk_tagihan (siswa_id, jenis_id, tahun_ajaran_id, bulan),
    KEY idx_tagihan_status (status, jatuh_tempo),
    KEY idx_tagihan_jenis (jenis_id, tahun_ajaran_id),
    CONSTRAINT fk_tagihan_siswa FOREIGN KEY (siswa_id) REFERENCES siswa (id) ON DELETE RESTRICT,
    CONSTRAINT fk_tagihan_jenis FOREIGN KEY (jenis_id) REFERENCES jenis_pembayaran (id) ON DELETE RESTRICT,
    CONSTRAINT fk_tagihan_tahun FOREIGN KEY (tahun_ajaran_id) REFERENCES tahun_ajaran (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pembayaran (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_kuitansi VARCHAR(30) NOT NULL,
    siswa_id INT UNSIGNED NOT NULL,
    tanggal DATE NOT NULL,
    total DECIMAL(14,2) NOT NULL,
    metode VARCHAR(20) NOT NULL DEFAULT 'Tunai',
    keterangan VARCHAR(255) NULL,
    user_id INT UNSIGNED NULL,
    batal TINYINT(1) NOT NULL DEFAULT 0,
    batal_alasan VARCHAR(255) NULL,
    batal_oleh INT UNSIGNED NULL,
    batal_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    UNIQUE KEY uk_kuitansi (no_kuitansi),
    KEY idx_bayar_tanggal (tanggal, batal),
    KEY idx_bayar_siswa (siswa_id),
    CONSTRAINT fk_bayar_siswa FOREIGN KEY (siswa_id) REFERENCES siswa (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pembayaran_detail (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pembayaran_id INT UNSIGNED NOT NULL,
    tagihan_id INT UNSIGNED NOT NULL,
    jumlah DECIMAL(14,2) NOT NULL,
    KEY idx_detail_tagihan (tagihan_id),
    CONSTRAINT fk_detail_bayar FOREIGN KEY (pembayaran_id) REFERENCES pembayaran (id) ON DELETE CASCADE,
    CONSTRAINT fk_detail_tagihan FOREIGN KEY (tagihan_id) REFERENCES tagihan (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    jenis VARCHAR(6) NOT NULL,
    kategori VARCHAR(60) NOT NULL,
    uraian VARCHAR(255) NOT NULL,
    jumlah DECIMAL(14,2) NOT NULL,
    no_bukti VARCHAR(40) NULL,
    user_id INT UNSIGNED NULL,
    created_at DATETIME NOT NULL,
    KEY idx_kas_tanggal (tanggal, jenis)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE log_aktivitas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    aksi VARCHAR(60) NOT NULL,
    keterangan VARCHAR(500) NULL,
    ip VARCHAR(45) NULL,
    created_at DATETIME NOT NULL,
    KEY idx_log_waktu (created_at),
    KEY idx_log_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

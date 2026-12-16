-- SMART SCHOOL v1.0.0 - database siap impor (phpMyAdmin / aaPanel)
-- Login awal: admin / admin123  (segera ganti setelah masuk)


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `absensi_guru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `absensi_guru` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `guru_id` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `status` char(1) NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_pulang` time DEFAULT NULL,
  `keterangan` varchar(150) DEFAULT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_absen_guru` (`guru_id`,`tanggal`),
  KEY `idx_absen_guru_tanggal` (`tanggal`,`status`),
  CONSTRAINT `fk_absen_guru` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `absensi_guru` DISABLE KEYS */;
/*!40000 ALTER TABLE `absensi_guru` ENABLE KEYS */;
DROP TABLE IF EXISTS `absensi_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `absensi_siswa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` int(10) unsigned NOT NULL,
  `kelas_id` int(10) unsigned DEFAULT NULL,
  `tanggal` date NOT NULL,
  `status` char(1) NOT NULL,
  `keterangan` varchar(150) DEFAULT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_absen_siswa` (`siswa_id`,`tanggal`),
  KEY `idx_absen_kelas` (`kelas_id`,`tanggal`),
  KEY `idx_absen_tanggal` (`tanggal`,`status`),
  CONSTRAINT `fk_absen_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_absen_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `absensi_siswa` DISABLE KEYS */;
/*!40000 ALTER TABLE `absensi_siswa` ENABLE KEYS */;
DROP TABLE IF EXISTS `guru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `guru` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nip` varchar(30) DEFAULT NULL,
  `nuptk` varchar(30) DEFAULT NULL,
  `nama` varchar(120) NOT NULL,
  `jk` char(1) NOT NULL DEFAULT 'L',
  `tempat_lahir` varchar(60) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `agama` varchar(20) DEFAULT NULL,
  `pendidikan` varchar(60) DEFAULT NULL,
  `jabatan` varchar(80) DEFAULT NULL,
  `status_pegawai` varchar(20) DEFAULT NULL,
  `tmt` date DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `hp` varchar(30) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_guru_nip` (`nip`),
  KEY `idx_guru_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `guru` DISABLE KEYS */;
/*!40000 ALTER TABLE `guru` ENABLE KEYS */;
DROP TABLE IF EXISTS `jenis_pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_pembayaran` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tipe` varchar(10) NOT NULL DEFAULT 'bulanan',
  `nominal` decimal(14,2) NOT NULL DEFAULT 0.00,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_jenis_kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `jenis_pembayaran` DISABLE KEYS */;
INSERT INTO `jenis_pembayaran` VALUES
(1,'SPP','SPP Bulanan','bulanan',150000.00,1,'Sumbangan Pembinaan Pendidikan per bulan'),
(2,'GDG','Uang Gedung / Pembangunan','sekali',1500000.00,1,'Dibayar sekali saat masuk, dapat diangsur'),
(3,'SRG','Seragam','sekali',750000.00,1,'Paket seragam sekolah'),
(4,'KGT','Kegiatan Tahunan','sekali',300000.00,1,'Kegiatan ekstrakurikuler, MPLS, dan lomba');
/*!40000 ALTER TABLE `jenis_pembayaran` ENABLE KEYS */;
DROP TABLE IF EXISTS `kas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `jenis` varchar(6) NOT NULL,
  `kategori` varchar(60) NOT NULL,
  `uraian` varchar(255) NOT NULL,
  `jumlah` decimal(14,2) NOT NULL,
  `no_bukti` varchar(40) DEFAULT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_kas_tanggal` (`tanggal`,`jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `kas` DISABLE KEYS */;
/*!40000 ALTER TABLE `kas` ENABLE KEYS */;
DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(30) NOT NULL,
  `tingkat` tinyint(3) unsigned NOT NULL,
  `jurusan` varchar(60) DEFAULT NULL,
  `ruang` varchar(30) DEFAULT NULL,
  `wali_guru_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_kelas_nama` (`nama`),
  KEY `fk_kelas_wali` (`wali_guru_id`),
  CONSTRAINT `fk_kelas_wali` FOREIGN KEY (`wali_guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
DROP TABLE IF EXISTS `log_aktivitas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `log_aktivitas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `aksi` varchar(60) NOT NULL,
  `keterangan` varchar(500) DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_log_waktu` (`created_at`),
  KEY `idx_log_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `log_aktivitas` DISABLE KEYS */;
/*!40000 ALTER TABLE `log_aktivitas` ENABLE KEYS */;
DROP TABLE IF EXISTS `mapel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mapel` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelompok` varchar(40) DEFAULT NULL,
  `guru_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_mapel_kode` (`kode`),
  KEY `fk_mapel_guru` (`guru_id`),
  CONSTRAINT `fk_mapel_guru` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `mapel` DISABLE KEYS */;
/*!40000 ALTER TABLE `mapel` ENABLE KEYS */;
DROP TABLE IF EXISTS `nomor_urut`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `nomor_urut` (
  `kunci` varchar(40) NOT NULL,
  `nilai` int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `nomor_urut` DISABLE KEYS */;
/*!40000 ALTER TABLE `nomor_urut` ENABLE KEYS */;
DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `no_kuitansi` varchar(30) NOT NULL,
  `siswa_id` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `total` decimal(14,2) NOT NULL,
  `metode` varchar(20) NOT NULL DEFAULT 'Tunai',
  `keterangan` varchar(255) DEFAULT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `batal` tinyint(1) NOT NULL DEFAULT 0,
  `batal_alasan` varchar(255) DEFAULT NULL,
  `batal_oleh` int(10) unsigned DEFAULT NULL,
  `batal_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_kuitansi` (`no_kuitansi`),
  KEY `idx_bayar_tanggal` (`tanggal`,`batal`),
  KEY `idx_bayar_siswa` (`siswa_id`),
  CONSTRAINT `fk_bayar_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
DROP TABLE IF EXISTS `pembayaran_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran_detail` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pembayaran_id` int(10) unsigned NOT NULL,
  `tagihan_id` int(10) unsigned NOT NULL,
  `jumlah` decimal(14,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_detail_tagihan` (`tagihan_id`),
  KEY `fk_detail_bayar` (`pembayaran_id`),
  CONSTRAINT `fk_detail_bayar` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayaran` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_tagihan` FOREIGN KEY (`tagihan_id`) REFERENCES `tagihan` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `pembayaran_detail` DISABLE KEYS */;
/*!40000 ALTER TABLE `pembayaran_detail` ENABLE KEYS */;
DROP TABLE IF EXISTS `pengaturan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengaturan` (
  `kunci` varchar(60) NOT NULL,
  `nilai` text DEFAULT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `pengaturan` DISABLE KEYS */;
INSERT INTO `pengaturan` VALUES
('alamat',''),
('bendahara',''),
('db_versi','1'),
('email',''),
('guru_absen_semua_kelas','0'),
('hari_sekolah','6'),
('jam_masuk','07:00'),
('jenjang','SMP'),
('kepala_sekolah',''),
('kota',''),
('nama_aplikasi','SMART SCHOOL'),
('nama_sekolah','SMP Smart School'),
('nip_bendahara',''),
('nip_kepala',''),
('npsn',''),
('semester_aktif','Ganjil'),
('telepon',''),
('website',''),
('yayasan','');
/*!40000 ALTER TABLE `pengaturan` ENABLE KEYS */;
DROP TABLE IF EXISTS `siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siswa` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nis` varchar(20) NOT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `nama` varchar(120) NOT NULL,
  `jk` char(1) NOT NULL DEFAULT 'L',
  `tempat_lahir` varchar(60) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `agama` varchar(20) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `hp` varchar(30) DEFAULT NULL,
  `kelas_id` int(10) unsigned DEFAULT NULL,
  `tahun_masuk` smallint(5) unsigned DEFAULT NULL,
  `asal_sekolah` varchar(120) DEFAULT NULL,
  `nama_ayah` varchar(120) DEFAULT NULL,
  `pekerjaan_ayah` varchar(60) DEFAULT NULL,
  `nama_ibu` varchar(120) DEFAULT NULL,
  `pekerjaan_ibu` varchar(60) DEFAULT NULL,
  `nama_wali` varchar(120) DEFAULT NULL,
  `hp_ortu` varchar(30) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'aktif',
  `tgl_keluar` date DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_siswa_nis` (`nis`),
  UNIQUE KEY `uk_siswa_nisn` (`nisn`),
  KEY `idx_siswa_kelas` (`kelas_id`,`status`),
  KEY `idx_siswa_nama` (`nama`),
  CONSTRAINT `fk_siswa_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
/*!40000 ALTER TABLE `siswa` ENABLE KEYS */;
DROP TABLE IF EXISTS `tagihan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tagihan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` int(10) unsigned NOT NULL,
  `jenis_id` int(10) unsigned NOT NULL,
  `tahun_ajaran_id` int(10) unsigned NOT NULL,
  `bulan` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `periode` varchar(60) NOT NULL,
  `nominal` decimal(14,2) NOT NULL,
  `potongan` decimal(14,2) NOT NULL DEFAULT 0.00,
  `terbayar` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status` varchar(10) NOT NULL DEFAULT 'belum',
  `jatuh_tempo` date DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_tagihan` (`siswa_id`,`jenis_id`,`tahun_ajaran_id`,`bulan`),
  KEY `idx_tagihan_status` (`status`,`jatuh_tempo`),
  KEY `idx_tagihan_jenis` (`jenis_id`,`tahun_ajaran_id`),
  KEY `fk_tagihan_tahun` (`tahun_ajaran_id`),
  CONSTRAINT `fk_tagihan_jenis` FOREIGN KEY (`jenis_id`) REFERENCES `jenis_pembayaran` (`id`),
  CONSTRAINT `fk_tagihan_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`),
  CONSTRAINT `fk_tagihan_tahun` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `tagihan` DISABLE KEYS */;
/*!40000 ALTER TABLE `tagihan` ENABLE KEYS */;
DROP TABLE IF EXISTS `tahun_ajaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tahun_ajaran` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(20) NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_tahun_nama` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `tahun_ajaran` DISABLE KEYS */;
INSERT INTO `tahun_ajaran` VALUES
(1,'2026/2027','2026-07-01','2027-06-30',1);
/*!40000 ALTER TABLE `tahun_ajaran` ENABLE KEYS */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `role` varchar(20) NOT NULL,
  `guru_id` int(10) unsigned DEFAULT NULL,
  `siswa_id` int(10) unsigned DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `wajib_ganti_password` tinyint(1) NOT NULL DEFAULT 0,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_username` (`username`),
  KEY `idx_users_role` (`role`),
  KEY `fk_users_guru` (`guru_id`),
  KEY `fk_users_siswa` (`siswa_id`),
  CONSTRAINT `fk_users_guru` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_users_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'admin','$2y$10$1AFY6rO8/03mZk7OoJWKA./13ChK1q9OeVG557ZWyKfLse916HXKa','Administrator','admin',NULL,NULL,1,1,NULL,'2026-12-16 20:30:15');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


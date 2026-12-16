<?php
declare(strict_types=1);

/** route => [Controller, method, publik?] */
return [
    'login'               => ['AuthController', 'login', true],
    'logout'              => ['AuthController', 'logout'],
    'profil'              => ['AuthController', 'profil'],
    'dashboard'           => ['DashboardController', 'index'],

    // Data induk
    'siswa'               => ['SiswaController', 'index'],
    'siswa/form'          => ['SiswaController', 'form'],
    'siswa/simpan'        => ['SiswaController', 'simpan'],
    'siswa/lihat'         => ['SiswaController', 'lihat'],
    'siswa/cetak'         => ['SiswaController', 'cetak'],
    'siswa/hapus'         => ['SiswaController', 'hapus'],
    'siswa/ekspor'        => ['SiswaController', 'ekspor'],
    'siswa/impor'         => ['SiswaController', 'impor'],
    'siswa/templat'       => ['SiswaController', 'templat'],
    'siswa/pindah'        => ['SiswaController', 'pindah'],
    'guru'                => ['GuruController', 'index'],
    'guru/form'           => ['GuruController', 'form'],
    'guru/simpan'         => ['GuruController', 'simpan'],
    'guru/lihat'          => ['GuruController', 'lihat'],
    'guru/hapus'          => ['GuruController', 'hapus'],
    'guru/ekspor'         => ['GuruController', 'ekspor'],
    'guru/impor'          => ['GuruController', 'impor'],
    'guru/templat'        => ['GuruController', 'templat'],
    'kelas'               => ['KelasController', 'index'],
    'kelas/simpan'        => ['KelasController', 'simpan'],
    'kelas/hapus'         => ['KelasController', 'hapus'],
    'mapel'               => ['MapelController', 'index'],
    'mapel/simpan'        => ['MapelController', 'simpan'],
    'mapel/hapus'         => ['MapelController', 'hapus'],
    'tahun'               => ['TahunController', 'index'],
    'tahun/simpan'        => ['TahunController', 'simpan'],
    'tahun/aktifkan'      => ['TahunController', 'aktifkan'],
    'tahun/hapus'         => ['TahunController', 'hapus'],

    // Absensi
    'absensi/siswa'       => ['AbsensiController', 'siswa'],
    'absensi/siswa/simpan'=> ['AbsensiController', 'simpanSiswa'],
    'absensi/guru'        => ['AbsensiController', 'guru'],
    'absensi/guru/simpan' => ['AbsensiController', 'simpanGuru'],
    'absensi/mandiri'     => ['AbsensiController', 'mandiri'],
    'absensi/rekap'       => ['AbsensiController', 'rekapSiswa'],
    'absensi/rekap-guru'  => ['AbsensiController', 'rekapGuru'],

    // Keuangan
    'keuangan/jenis'          => ['KeuanganController', 'jenis'],
    'keuangan/jenis/simpan'   => ['KeuanganController', 'simpanJenis'],
    'keuangan/jenis/hapus'    => ['KeuanganController', 'hapusJenis'],
    'keuangan/tagihan'        => ['KeuanganController', 'tagihan'],
    'keuangan/tagihan/buat'   => ['KeuanganController', 'buatTagihan'],
    'keuangan/tagihan/ubah'   => ['KeuanganController', 'ubahTagihan'],
    'keuangan/tagihan/hapus'  => ['KeuanganController', 'hapusTagihan'],
    'keuangan/bayar'          => ['KeuanganController', 'bayar'],
    'keuangan/bayar/simpan'   => ['KeuanganController', 'simpanBayar'],
    'keuangan/kuitansi'       => ['KeuanganController', 'kuitansi'],
    'keuangan/riwayat'        => ['KeuanganController', 'riwayat'],
    'keuangan/batal'          => ['KeuanganController', 'batal'],
    'keuangan/kas'            => ['KeuanganController', 'kas'],
    'keuangan/kas/simpan'     => ['KeuanganController', 'simpanKas'],
    'keuangan/kas/hapus'      => ['KeuanganController', 'hapusKas'],
    'keuangan/laporan'        => ['KeuanganController', 'laporan'],
    'keuangan/tunggakan'      => ['KeuanganController', 'tunggakan'],

    // Portal siswa / orang tua
    'saya/absensi'        => ['SayaController', 'absensi'],
    'saya/tagihan'        => ['SayaController', 'tagihan'],

    // Administrasi
    'pengguna'            => ['PenggunaController', 'index'],
    'pengguna/form'       => ['PenggunaController', 'form'],
    'pengguna/simpan'     => ['PenggunaController', 'simpan'],
    'pengguna/hapus'      => ['PenggunaController', 'hapus'],
    'pengguna/akun-siswa' => ['PenggunaController', 'akunSiswa'],
    'pengaturan'          => ['PengaturanController', 'index'],
    'log'                 => ['PengaturanController', 'log'],
];

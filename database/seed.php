<?php
declare(strict_types=1);

/** Akun contoh per role: username => [nama, role, password bawaan]. */
const AKUN_DEMO = [
    'kepsek'    => ['Kepala Sekolah', 'kepsek', 'kepsek123'],
    'tatausaha' => ['Petugas Tata Usaha', 'tu', 'tatausaha123'],
    'bendahara' => ['Bendahara Sekolah', 'bendahara', 'bendahara123'],
    'guru'      => ['Guru / Wali Kelas', 'guru', 'guru123'],
    'siswa'     => ['Siswa / Orang Tua', 'siswa', 'siswa123'],
];

/** Tahun ajaran berjalan, mis. "2026/2027". */
function ta_berjalan(): array
{
    $y = (int)date('Y');
    $awal = (int)date('n') >= 7 ? $y : $y - 1;
    return [$awal . '/' . ($awal + 1), $awal . '-07-01', ($awal + 1) . '-06-30'];
}

/** Data dasar yang selalu dibuat saat instalasi. */
function seed_dasar(array $sekolah, string $adminUser, string $adminPass): void
{
    $set = [
        'nama_aplikasi'          => 'SMART SCHOOL',
        'nama_sekolah'           => $sekolah['nama'] ?: 'Nama Sekolah',
        'npsn'                   => $sekolah['npsn'] ?? '',
        'jenjang'                => $sekolah['jenjang'] ?? 'SMP',
        'alamat'                 => $sekolah['alamat'] ?? '',
        'kota'                   => $sekolah['kota'] ?? '',
        'telepon'                => '',
        'email'                  => '',
        'website'                => '',
        'yayasan'                => '',
        'kepala_sekolah'         => '',
        'nip_kepala'             => '',
        'bendahara'              => '',
        'nip_bendahara'          => '',
        'semester_aktif'         => (int)date('n') >= 7 ? 'Ganjil' : 'Genap',
        'hari_sekolah'           => '6',
        'jam_masuk'              => '07:00',
        'guru_absen_semua_kelas' => '0',
        'db_versi'               => '1',
    ];
    foreach ($set as $k => $v) {
        DB::insert('pengaturan', ['kunci' => $k, 'nilai' => $v]);
    }
    [$nama, $mulai, $selesai] = ta_berjalan();
    DB::insert('tahun_ajaran', ['nama' => $nama, 'tgl_mulai' => $mulai, 'tgl_selesai' => $selesai, 'aktif' => 1]);

    foreach ([
        ['SPP', 'SPP Bulanan', 'bulanan', 150000, 'Sumbangan Pembinaan Pendidikan per bulan'],
        ['GDG', 'Uang Gedung / Pembangunan', 'sekali', 1500000, 'Dibayar sekali saat masuk, dapat diangsur'],
        ['SRG', 'Seragam', 'sekali', 750000, 'Paket seragam sekolah'],
        ['KGT', 'Kegiatan Tahunan', 'sekali', 300000, 'Kegiatan ekstrakurikuler, MPLS, dan lomba'],
    ] as [$kode, $n, $tipe, $nom, $ket]) {
        DB::insert('jenis_pembayaran', ['kode' => $kode, 'nama' => $n, 'tipe' => $tipe, 'nominal' => $nom, 'aktif' => 1, 'keterangan' => $ket]);
    }

    DB::insert('users', [
        'username'   => $adminUser,
        'password'   => password_hash($adminPass, PASSWORD_DEFAULT),
        'nama'       => 'Administrator',
        'role'       => 'admin',
        'aktif'      => 1,
        'created_at' => now(),
    ]);
}

/** Data contoh: guru, kelas, mapel, siswa, absensi, tagihan, pembayaran, kas, dan akun per role. */
function seed_demo(): void
{
    mt_srand(20260716);
    $ta = DB::one('SELECT * FROM tahun_ajaran WHERE aktif = 1');
    $thn = (int)substr($ta['nama'], 0, 4);
    $now = now();

    // --- Guru & pegawai ---
    $guruData = [
        ['196805121993031004', 'Drs. Bambang Wicaksono, M.Pd.', 'L', 'Kepala Sekolah', 'PNS', 'S2 Manajemen Pendidikan'],
        ['197603142005012008', 'Sri Wahyuni, S.Pd.', 'P', 'Guru Matematika', 'PNS', 'S1 Pendidikan Matematika'],
        ['198107222009021003', 'Agus Setiawan, S.Pd.', 'L', 'Guru Bahasa Indonesia', 'PNS', 'S1 Pendidikan Bahasa Indonesia'],
        ['198911032019032011', 'Rina Marlina, S.Pd.', 'P', 'Guru Bahasa Inggris', 'PPPK', 'S1 Pendidikan Bahasa Inggris'],
        [null, 'Dedi Kurniawan, S.Si.', 'L', 'Guru IPA', 'GTY/PTY', 'S1 Fisika'],
        [null, 'Fitri Handayani, S.Pd.', 'P', 'Guru IPS', 'GTY/PTY', 'S1 Pendidikan Geografi'],
        [null, 'Ahmad Fauzi, S.Pd.I.', 'L', 'Guru PAI', 'GTT/PTT', 'S1 Pendidikan Agama Islam'],
        [null, 'Yoga Pratama, S.Pd.', 'L', 'Guru PJOK', 'Honorer', 'S1 Pendidikan Jasmani'],
        [null, 'Siti Nurhaliza, A.Md.', 'P', 'Staf Tata Usaha', 'Honorer', 'D3 Administrasi'],
    ];
    $guruIds = [];
    foreach ($guruData as $i => [$nip, $nama, $jk, $jab, $st, $pend]) {
        $guruIds[] = DB::insert('guru', [
            'nip' => $nip, 'nuptk' => $nip ? substr($nip, 0, 16) : null, 'nama' => $nama, 'jk' => $jk,
            'tempat_lahir' => ['Bandung', 'Surabaya', 'Semarang', 'Yogyakarta', 'Malang'][$i % 5],
            'tgl_lahir' => sprintf('%d-%02d-%02d', 1968 + $i * 3, ($i % 12) + 1, ($i * 3 % 27) + 1),
            'agama' => 'Islam', 'pendidikan' => $pend, 'jabatan' => $jab, 'status_pegawai' => $st,
            'tmt' => sprintf('%d-07-01', 1995 + $i * 3), 'alamat' => 'Jl. Pendidikan No. ' . ($i + 1),
            'hp' => '0812' . str_pad((string)(3400000 + $i * 7311), 8, '0', STR_PAD_LEFT),
            'email' => null, 'aktif' => 1, 'created_at' => $now,
        ]);
    }

    // --- Kelas (wali kelas guru ke-2 dst.) ---
    $kelasIds = [];
    foreach ([['VII A', 7], ['VII B', 7], ['VIII A', 8], ['VIII B', 8], ['IX A', 9], ['IX B', 9]] as $i => [$nk, $tk]) {
        $kelasIds[] = ['id' => DB::insert('kelas', ['nama' => $nk, 'tingkat' => $tk, 'ruang' => 'R.' . ($i + 1), 'wali_guru_id' => $guruIds[$i + 1]]), 'tingkat' => $tk];
    }

    // --- Mata pelajaran ---
    foreach ([
        ['PAI', 'Pendidikan Agama Islam dan Budi Pekerti', 'Umum', 6], ['PP', 'Pendidikan Pancasila', 'Umum', 2],
        ['BIN', 'Bahasa Indonesia', 'Umum', 2], ['MTK', 'Matematika', 'Umum', 1], ['IPA', 'Ilmu Pengetahuan Alam', 'Umum', 4],
        ['IPS', 'Ilmu Pengetahuan Sosial', 'Umum', 5], ['BIG', 'Bahasa Inggris', 'Umum', 3], ['PJOK', 'Pendidikan Jasmani, Olahraga, dan Kesehatan', 'Umum', 7],
        ['INF', 'Informatika', 'Umum', 4], ['SBD', 'Seni Budaya', 'Umum', null], ['MULOK', 'Bahasa Daerah', 'Muatan Lokal', 2],
    ] as [$kode, $nama, $kel, $g]) {
        DB::insert('mapel', ['kode' => $kode, 'nama' => $nama, 'kelompok' => $kel, 'guru_id' => $g !== null ? $guruIds[$g] : null]);
    }

    // --- Siswa ---
    $depanL = ['Ahmad', 'Budi', 'Dimas', 'Fajar', 'Galih', 'Hendra', 'Irfan', 'Joko', 'Kevin', 'Lutfi', 'Muhammad', 'Naufal', 'Rizky', 'Satria', 'Taufik', 'Wahyu', 'Yusuf', 'Zaki', 'Bayu', 'Dafa'];
    $depanP = ['Aisyah', 'Bunga', 'Citra', 'Dewi', 'Elsa', 'Fitri', 'Gita', 'Hana', 'Intan', 'Jihan', 'Kirana', 'Laila', 'Nabila', 'Putri', 'Rahma', 'Salsabila', 'Tiara', 'Wulan', 'Zahra', 'Anisa'];
    $belakang = ['Pratama', 'Saputra', 'Hidayat', 'Nugroho', 'Wijaya', 'Kusuma', 'Ramadhan', 'Lestari', 'Permata', 'Anggraini', 'Firmansyah', 'Maulana', 'Setiawan', 'Rahayu', 'Purnama', 'Sari', 'Utami', 'Santoso'];
    $kerjaAyah = ['Wiraswasta', 'Karyawan Swasta', 'PNS', 'Petani', 'Pedagang', 'Buruh', 'TNI/Polri'];
    $kerjaIbu = ['Ibu Rumah Tangga', 'Wiraswasta', 'Guru', 'Karyawan Swasta', 'Pedagang'];
    $siswaPerKelas = [];
    $no = 0;
    foreach ($kelasIds as $k) {
        $masuk = $thn - ($k['tingkat'] - 7);
        for ($j = 0; $j < 12; $j++) {
            $no++;
            $jk = mt_rand(0, 1) ? 'L' : 'P';
            $nama = ($jk === 'L' ? $depanL[mt_rand(0, 19)] : $depanP[mt_rand(0, 19)]) . ' ' . $belakang[mt_rand(0, 17)];
            $ayah = $depanL[mt_rand(0, 19)] . ' ' . $belakang[mt_rand(0, 17)];
            $sid = DB::insert('siswa', [
                'nis' => sprintf('%02d%04d', $masuk % 100, $no),
                'nisn' => sprintf('00%02d%06d', ($masuk - 13) % 100, 100000 + $no * 37),
                'nama' => $nama, 'jk' => $jk,
                'tempat_lahir' => ['Bandung', 'Bogor', 'Cimahi', 'Garut', 'Sumedang'][mt_rand(0, 4)],
                'tgl_lahir' => sprintf('%d-%02d-%02d', $masuk - 12 - mt_rand(0, 1), mt_rand(1, 12), mt_rand(1, 28)),
                'agama' => mt_rand(1, 10) > 1 ? 'Islam' : 'Kristen',
                'alamat' => 'Jl. Melati No. ' . mt_rand(1, 120) . ', RT 0' . mt_rand(1, 9) . '/RW 0' . mt_rand(1, 9),
                'kelas_id' => $k['id'], 'tahun_masuk' => $masuk, 'asal_sekolah' => 'SD Negeri ' . mt_rand(1, 20),
                'nama_ayah' => $ayah, 'pekerjaan_ayah' => $kerjaAyah[mt_rand(0, 6)],
                'nama_ibu' => $depanP[mt_rand(0, 19)] . ' ' . $belakang[mt_rand(0, 17)], 'pekerjaan_ibu' => $kerjaIbu[mt_rand(0, 4)],
                'hp_ortu' => '0813' . mt_rand(10000000, 99999999),
                'status' => 'aktif', 'created_at' => $now,
            ]);
            $siswaPerKelas[$k['id']][] = $sid;
        }
    }

    // --- Absensi 20 hari sekolah terakhir (sebelum hari ini) ---
    $tanggal = [];
    $d = strtotime('-1 day');
    while (count($tanggal) < 20) {
        $t = date('Y-m-d', $d);
        if (hari_sekolah($t) && $t >= $ta['tgl_mulai']) {
            $tanggal[] = $t;
        }
        $d -= 86400;
        if ($d < strtotime($ta['tgl_mulai'])) {
            break;
        }
    }
    $pilih = static function (array $bobot): string {
        $r = mt_rand(1, 1000);
        foreach ($bobot as $k => $w) {
            $r -= $w;
            if ($r <= 0) {
                return $k;
            }
        }
        return 'H';
    };
    $stS = DB::pdo()->prepare('INSERT INTO absensi_siswa (siswa_id, kelas_id, tanggal, status, keterangan, created_at) VALUES (?, ?, ?, ?, ?, ?)');
    $stG = DB::pdo()->prepare('INSERT INTO absensi_guru (guru_id, tanggal, status, jam_masuk, jam_pulang, keterangan, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)');
    DB::tx(static function () use ($tanggal, $siswaPerKelas, $guruIds, $pilih, $stS, $stG, $now) {
        foreach ($tanggal as $t) {
            foreach ($siswaPerKelas as $kid => $list) {
                foreach ($list as $sid) {
                    $s = $pilih(['H' => 900, 'T' => 35, 'S' => 30, 'I' => 20, 'A' => 15]);
                    $ket = ['S' => 'Surat dokter', 'I' => 'Acara keluarga', 'T' => 'Datang 07.15'][$s] ?? null;
                    $stS->execute([$sid, $kid, $t, $s, $ket, $now]);
                }
            }
            foreach ($guruIds as $gid) {
                $s = $pilih(['H' => 930, 'T' => 25, 'S' => 15, 'I' => 10, 'D' => 20]);
                $hadir = in_array($s, ['H', 'T'], true);
                $stG->execute([$gid, $t, $s,
                    $hadir ? sprintf('%02d:%02d', $s === 'T' ? 7 : 6, $s === 'T' ? mt_rand(5, 40) : mt_rand(30, 59)) : null,
                    $hadir ? sprintf('14:%02d', mt_rand(0, 45)) : null,
                    $s === 'D' ? 'Rapat MKKS' : null, $now]);
            }
        }
    });

    // --- Tagihan & pembayaran ---
    $jenis = DB::all('SELECT * FROM jenis_pembayaran');
    $byKode = array_column($jenis, null, 'kode');
    $bulanBerjalan = (int)date('n');
    $bulanSpp = [];
    foreach (BULAN_TA as $b) {
        $bulanSpp[] = $b;
        if ($b === $bulanBerjalan) {
            break;
        }
    }
    $semua = array_merge(...array_values($siswaPerKelas));
    Keuangan::buatTagihan($byKode['SPP'], $ta, $semua, $bulanSpp, 150000);
    Keuangan::buatTagihan($byKode['KGT'], $ta, $semua, [], 300000);
    $kelas7 = [];
    foreach ($kelasIds as $k) {
        if ($k['tingkat'] === 7) {
            $kelas7 = array_merge($kelas7, $siswaPerKelas[$k['id']]);
        }
    }
    Keuangan::buatTagihan($byKode['GDG'], $ta, $kelas7, [], 1500000);
    Keuangan::buatTagihan($byKode['SRG'], $ta, $kelas7, [], 750000);

    // Sebagian besar siswa membayar SPP tepat waktu; sebagian menunggak.
    foreach ($semua as $idx => $sid) {
        $profil = mt_rand(1, 100); // 1-70 rajin, 71-90 telat 1-2 bulan, 91-100 menunggak banyak
        $tagihan = DB::all('SELECT * FROM tagihan WHERE siswa_id = ? ORDER BY jatuh_tempo IS NULL, jatuh_tempo, id', [$sid]);
        foreach ($tagihan as $t) {
            $sisa = Keuangan::sisa($t);
            if ($t['bulan'] > 0) {
                $tglBayar = sprintf('%04d-%02d-%02d', Keuangan::tahunKalender($ta['nama'], (int)$t['bulan']), $t['bulan'], mt_rand(3, 12));
                $lewat = (int)$t['bulan'] === $bulanBerjalan;
                if ($tglBayar > today()) {
                    continue;
                }
                if (($profil > 70 && $profil <= 90 && $lewat) || ($profil > 90 && $t['bulan'] != 7)) {
                    continue;
                }
            } else {
                $tglBayar = sprintf('%04d-07-%02d', $thn, mt_rand(10, 25));
                if ($profil > 85) {
                    continue;
                }
                if ($profil > 60) {
                    $sisa = round($sisa / 2, -3); // baru mengangsur separuh
                }
            }
            Keuangan::bayar($sid, [(int)$t['id'] => $sisa], $tglBayar, mt_rand(1, 3) === 1 ? 'Transfer Bank' : 'Tunai', '');
        }
    }

    // --- Kas umum ---
    for ($m = 7; ; $m = $m % 12 + 1) {
        $th = Keuangan::tahunKalender($ta['nama'], $m);
        $awalBulan = sprintf('%04d-%02d-', $th, $m);
        if ($awalBulan . '01' > today()) {
            break;
        }
        $rows = [
            ['keluar', 'Gaji / Honor', 'Honor guru & pegawai non-PNS bulan ' . BULAN[$m], 12500000, '02'],
            ['keluar', 'Listrik & Air', 'Tagihan listrik & PDAM bulan ' . BULAN[$m], mt_rand(14, 22) * 100000, '05'],
            ['keluar', 'Internet', 'Langganan internet sekolah', 750000, '05'],
            ['keluar', 'ATK', 'Pembelian alat tulis kantor', mt_rand(5, 15) * 100000, '08'],
        ];
        if (in_array($m, [7, 10, 1, 4], true)) {
            $rows[] = ['masuk', 'Dana BOS', 'Penerimaan Dana BOS tahap triwulan', 45000000, '01'];
        }
        foreach ($rows as $n => [$jn, $kat, $ur, $jml, $hari]) {
            if ($awalBulan . $hari > today()) {
                continue;
            }
            DB::insert('kas', ['tanggal' => $awalBulan . $hari, 'jenis' => $jn, 'kategori' => $kat, 'uraian' => $ur, 'jumlah' => $jml,
                'no_bukti' => sprintf('BK/%02d/%02d', $m, $n + 1), 'created_at' => $now]);
        }
        if ($m === $bulanBerjalan) {
            break;
        }
    }

    // --- Pengaturan kepala sekolah & bendahara ---
    setting_set('kepala_sekolah', $guruData[0][1]);
    setting_set('nip_kepala', $guruData[0][0]);
    setting_set('bendahara', 'Siti Nurhaliza, A.Md.');

    // --- Akun contoh per role ---
    $siswaDemo = $siswaPerKelas[$kelasIds[0]['id']][0];
    foreach (AKUN_DEMO as $username => [$nama, $role, $pass]) {
        $data = ['username' => $username, 'password' => password_hash($pass, PASSWORD_DEFAULT), 'nama' => $nama,
            'role' => $role, 'aktif' => 1, 'created_at' => $now];
        if ($role === 'kepsek') {
            $data['guru_id'] = $guruIds[0];
            $data['nama'] = $guruData[0][1];
        } elseif ($role === 'guru') {
            $data['guru_id'] = $guruIds[1];
            $data['nama'] = $guruData[1][1];
        } elseif ($role === 'siswa') {
            $data['siswa_id'] = $siswaDemo;
            $data['nama'] = (string)DB::val('SELECT nama FROM siswa WHERE id = ?', [$siswaDemo]);
        } elseif ($role === 'tu') {
            $data['guru_id'] = $guruIds[8];
            $data['nama'] = $guruData[8][1];
        }
        DB::insert('users', $data);
    }
}

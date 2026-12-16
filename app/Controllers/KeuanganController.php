<?php
declare(strict_types=1);

final class KeuanganController
{
    /* ---------------- Jenis pembayaran ---------------- */

    public static function jenis(): void
    {
        require_can('keuangan.kelola');
        view('keuangan/jenis', [
            'title' => 'Jenis Pembayaran',
            'rows'  => DB::all('SELECT j.*, (SELECT COUNT(*) FROM tagihan t WHERE t.jenis_id = j.id) AS jml FROM jenis_pembayaran j ORDER BY j.aktif DESC, j.kode'),
        ]);
    }

    public static function simpanJenis(): void
    {
        require_can('keuangan.kelola');
        $id = (int)input('id');
        $data = [
            'kode'       => strtoupper((string)input('kode')),
            'nama'       => (string)input('nama'),
            'tipe'       => input('tipe') === 'sekali' ? 'sekali' : 'bulanan',
            'nominal'    => parse_rupiah(input('nominal')),
            'aktif'      => input('aktif') === '1' ? 1 : 0,
            'keterangan' => input_null('keterangan'),
        ];
        if ($data['kode'] === '' || $data['nama'] === '') {
            flash('danger', 'Kode dan nama wajib diisi.');
            redirect('keuangan/jenis');
        }
        try {
            $id ? DB::update('jenis_pembayaran', $data, 'id = ?', [$id]) : DB::insert('jenis_pembayaran', $data);
            log_aktivitas('Simpan jenis pembayaran', $data['kode'] . ' ' . $data['nama']);
            flash('success', 'Jenis pembayaran tersimpan.');
        } catch (PDOException $e) {
            if (!DB::isDuplicate($e)) {
                throw $e;
            }
            flash('danger', 'Kode "' . $data['kode'] . '" sudah dipakai.');
        }
        redirect('keuangan/jenis');
    }

    public static function hapusJenis(): void
    {
        require_can('keuangan.kelola');
        try {
            DB::exec('DELETE FROM jenis_pembayaran WHERE id = ?', [(int)input('id')]);
            flash('success', 'Jenis pembayaran dihapus.');
        } catch (PDOException $e) {
            if (!DB::isFkError($e)) {
                throw $e;
            }
            flash('warning', 'Jenis pembayaran sudah dipakai pada tagihan. Nonaktifkan saja.');
        }
        redirect('keuangan/jenis');
    }

    /* ---------------- Tagihan ---------------- */

    public static function tagihan(): void
    {
        require_can('keuangan.lihat');
        $ta = tahun_aktif();
        $taId = int_or_null(query('ta')) ?? (int)($ta['id'] ?? 0);
        $where = ['t.tahun_ajaran_id = ?'];
        $p = [$taId];
        if (($k = int_or_null(query('kelas'))) !== null) {
            $where[] = 's.kelas_id = ?';
            $p[] = $k;
        }
        if (($j = int_or_null(query('jenis'))) !== null) {
            $where[] = 't.jenis_id = ?';
            $p[] = $j;
        }
        if (($b = int_or_null(query('bulan'))) !== null) {
            $where[] = 't.bulan = ?';
            $p[] = $b;
        }
        if (isset(STATUS_TAGIHAN[query('status')])) {
            $where[] = 't.status = ?';
            $p[] = query('status');
        } elseif (query('status') === 'belum_lunas') {
            $where[] = "t.status <> 'lunas'";
        }
        if (($q = (string)query('q')) !== '') {
            $where[] = '(s.nama LIKE ? OR s.nis LIKE ?)';
            array_push($p, "%$q%", "$q%");
        }
        $from = 'FROM tagihan t JOIN siswa s ON s.id = t.siswa_id JOIN jenis_pembayaran j ON j.id = t.jenis_id
                 LEFT JOIN kelas k ON k.id = s.kelas_id WHERE ' . implode(' AND ', $where);
        $pg = paginate('t.*, s.nama, s.nis, k.nama AS kelas, j.nama AS jenis, j.tipe', $from,
            'ORDER BY k.tingkat, k.nama, s.nama, t.jatuh_tempo IS NULL, t.jatuh_tempo, j.kode', $p, 40);
        $sum = DB::one("SELECT COALESCE(SUM(t.nominal - t.potongan), 0) AS tagihan, COALESCE(SUM(t.terbayar), 0) AS terbayar $from", $p);
        view('keuangan/tagihan', [
            'title' => 'Tagihan Siswa',
            'pg'    => $pg,
            'sum'   => $sum,
            'taId'  => $taId,
            'tahun' => DB::all('SELECT id, nama FROM tahun_ajaran ORDER BY nama DESC'),
            'kelas' => DB::all('SELECT id, nama FROM kelas ORDER BY tingkat, nama'),
            'jenis' => DB::all('SELECT * FROM jenis_pembayaran ORDER BY aktif DESC, kode'),
        ]);
    }

    public static function buatTagihan(): void
    {
        require_can('keuangan.kelola');
        $jenis = DB::one('SELECT * FROM jenis_pembayaran WHERE id = ?', [(int)input('jenis_id')]);
        $ta = DB::one('SELECT * FROM tahun_ajaran WHERE id = ?', [(int)input('ta_id')]);
        $nominal = parse_rupiah(input('nominal'));
        if (!$jenis || !$ta) {
            flash('danger', 'Pilih jenis pembayaran dan tahun ajaran.');
            redirect('keuangan/tagihan');
        }
        $kelas = array_map('intval', (array)($_POST['kelas'] ?? []));
        $siswaIds = [];
        $sid = int_or_null(input('siswa_id'));
        $kembali = $sid ? ['keuangan/bayar', ['siswa' => $sid]] : ['keuangan/tagihan', []];
        if ($sid !== null) {
            $siswaIds = [$sid];
        } elseif ($kelas) {
            $siswaIds = array_column(DB::all("SELECT id FROM siswa WHERE status = 'aktif' AND kelas_id IN (" . DB::in($kelas) . ')', $kelas), 'id');
        }
        $bulan = array_map('intval', (array)($_POST['bulan'] ?? []));
        if (!$siswaIds) {
            flash('warning', 'Tidak ada siswa yang dipilih (pilih minimal satu kelas).');
            redirect(...$kembali);
        }
        if ($jenis['tipe'] === 'bulanan' && !$bulan) {
            flash('warning', 'Pilih minimal satu bulan untuk tagihan bulanan.');
            redirect(...$kembali);
        }
        [$dibuat, $lewat] = Keuangan::buatTagihan($jenis, $ta, $siswaIds, $bulan, $nominal, (int)input('tgl_tempo', '10'));
        log_aktivitas('Buat tagihan', "{$jenis['nama']} TA {$ta['nama']}: $dibuat dibuat, $lewat sudah ada");
        flash($dibuat ? 'success' : 'warning', "$dibuat tagihan {$jenis['nama']} dibuat." . ($lewat ? " $lewat tagihan dilewati karena sudah ada." : ''));
        if ($sid) {
            redirect('keuangan/bayar', ['siswa' => $sid]);
        }
        redirect('keuangan/tagihan', ['ta' => $ta['id'], 'jenis' => $jenis['id']]);
    }

    public static function ubahTagihan(): void
    {
        require_can('keuangan.kelola');
        $id = (int)input('id');
        $t = DB::one('SELECT * FROM tagihan WHERE id = ?', [$id]);
        if (!$t) {
            abort(404, 'Tagihan tidak ditemukan.');
        }
        $nominal = parse_rupiah(input('nominal'));
        $potongan = parse_rupiah(input('potongan'));
        if ($potongan > $nominal || $nominal - $potongan + 0.001 < (float)$t['terbayar']) {
            flash('danger', 'Nominal dikurangi potongan tidak boleh lebih kecil dari jumlah yang sudah dibayar (' . rupiah($t['terbayar']) . ').');
            back('keuangan/tagihan');
        }
        DB::update('tagihan', [
            'nominal' => $nominal, 'potongan' => $potongan,
            'jatuh_tempo' => valid_date(input('jatuh_tempo')), 'keterangan' => input_null('keterangan'),
        ], 'id = ?', [$id]);
        Keuangan::hitungUlang($id);
        log_aktivitas('Ubah tagihan', "#$id {$t['periode']} nominal $nominal potongan $potongan");
        flash('success', 'Tagihan diperbarui.');
        back('keuangan/tagihan');
    }

    public static function hapusTagihan(): void
    {
        require_can('keuangan.kelola');
        $id = (int)input('id');
        if (DB::val('SELECT 1 FROM pembayaran_detail WHERE tagihan_id = ? LIMIT 1', [$id])) {
            flash('warning', 'Tagihan sudah memiliki riwayat pembayaran sehingga tidak dapat dihapus. Gunakan potongan untuk membebaskan sisa tagihan.');
        } else {
            DB::exec('DELETE FROM tagihan WHERE id = ?', [$id]);
            log_aktivitas('Hapus tagihan', "#$id");
            flash('success', 'Tagihan dihapus.');
        }
        back('keuangan/tagihan');
    }

    /* ---------------- Pembayaran ---------------- */

    public static function bayar(): void
    {
        require_can('keuangan.kelola');
        $sid = int_or_null(query('siswa'));
        $q = (string)query('q');
        $hasil = [];
        if (!$sid && $q !== '') {
            $hasil = DB::all("SELECT s.id, s.nis, s.nama, k.nama AS kelas, s.status,
                    (SELECT COALESCE(SUM(t.nominal - t.potongan - t.terbayar), 0) FROM tagihan t WHERE t.siswa_id = s.id AND t.status <> 'lunas') AS sisa
                FROM siswa s LEFT JOIN kelas k ON k.id = s.kelas_id
                WHERE s.nama LIKE ? OR s.nis LIKE ? OR s.nisn LIKE ? ORDER BY s.status = 'aktif' DESC, s.nama LIMIT 30", ["%$q%", "$q%", "$q%"]);
            if (count($hasil) === 1) {
                redirect('keuangan/bayar', ['siswa' => $hasil[0]['id']]);
            }
        }
        $siswa = $sid ? DB::one('SELECT s.*, k.nama AS kelas FROM siswa s LEFT JOIN kelas k ON k.id = s.kelas_id WHERE s.id = ?', [$sid]) : null;
        view('keuangan/bayar', [
            'title'   => 'Pembayaran Siswa',
            'q'       => $q,
            'hasil'   => $hasil,
            'siswa'   => $siswa,
            'tagihan' => $siswa ? DB::all("SELECT t.*, j.nama AS jenis, ta.nama AS ta FROM tagihan t
                JOIN jenis_pembayaran j ON j.id = t.jenis_id JOIN tahun_ajaran ta ON ta.id = t.tahun_ajaran_id
                WHERE t.siswa_id = ? AND t.status <> 'lunas' ORDER BY ta.nama, t.jatuh_tempo IS NULL, t.jatuh_tempo, j.kode", [$sid]) : [],
            'riwayat' => $siswa ? DB::all('SELECT * FROM pembayaran WHERE siswa_id = ? ORDER BY tanggal DESC, id DESC LIMIT 10', [$sid]) : [],
            'jenis'   => DB::all('SELECT * FROM jenis_pembayaran WHERE aktif = 1 ORDER BY kode'),
        ]);
    }

    public static function simpanBayar(): void
    {
        require_can('keuangan.kelola');
        $sid = (int)input('siswa_id');
        $alokasi = [];
        foreach ((array)($_POST['bayar'] ?? []) as $tid => $v) {
            $n = parse_rupiah($v);
            if ($n > 0) {
                $alokasi[(int)$tid] = $n;
            }
        }
        $tanggal = valid_date(input('tanggal')) ?? today();
        if ($tanggal > today()) {
            $tanggal = today();
        }
        $metode = in_array(input('metode'), METODE_BAYAR, true) ? (string)input('metode') : 'Tunai';
        try {
            $pid = Keuangan::bayar($sid, $alokasi, $tanggal, $metode, (string)input('keterangan'));
        } catch (InvalidArgumentException $e) {
            flash('danger', $e->getMessage());
            redirect('keuangan/bayar', ['siswa' => $sid]);
        }
        $p = DB::one('SELECT no_kuitansi, total FROM pembayaran WHERE id = ?', [$pid]);
        log_aktivitas('Pembayaran', $p['no_kuitansi'] . ' ' . rupiah($p['total']));
        flash('success', 'Pembayaran ' . rupiah($p['total']) . ' tersimpan dengan nomor kuitansi ' . $p['no_kuitansi'] . '.');
        redirect('keuangan/kuitansi', ['id' => $pid]);
    }

    public static function kuitansi(): void
    {
        $p = DB::one('SELECT p.*, s.nama, s.nis, k.nama AS kelas, u.nama AS petugas, ub.nama AS pembatal
            FROM pembayaran p JOIN siswa s ON s.id = p.siswa_id LEFT JOIN kelas k ON k.id = s.kelas_id
            LEFT JOIN users u ON u.id = p.user_id LEFT JOIN users ub ON ub.id = p.batal_oleh WHERE p.id = ?', [(int)query('id')]);
        if (!$p) {
            abort(404, 'Pembayaran tidak ditemukan.');
        }
        // Siswa/orang tua hanya dapat melihat kuitansinya sendiri.
        if (!can('keuangan.lihat') && !(has_role('siswa') && (int)user()['siswa_id'] === (int)$p['siswa_id'])) {
            abort(403, 'Anda tidak memiliki akses ke kuitansi ini.');
        }
        $detail = DB::all('SELECT d.jumlah, t.periode, t.nominal, t.potongan, t.terbayar, j.nama AS jenis
            FROM pembayaran_detail d JOIN tagihan t ON t.id = d.tagihan_id JOIN jenis_pembayaran j ON j.id = t.jenis_id
            WHERE d.pembayaran_id = ? ORDER BY d.id', [$p['id']]);
        view('keuangan/kuitansi', ['title' => 'Kuitansi ' . $p['no_kuitansi'], 'p' => $p, 'detail' => $detail, 'orientation' => 'kuitansi'], 'print');
    }

    public static function riwayat(): void
    {
        require_can('keuangan.lihat');
        $dari = valid_date(query('dari')) ?? date('Y-m-01');
        $sampai = valid_date(query('sampai')) ?? today();
        $where = ['p.tanggal BETWEEN ? AND ?'];
        $p = [$dari, $sampai];
        if (($q = (string)query('q')) !== '') {
            $where[] = '(s.nama LIKE ? OR s.nis LIKE ? OR p.no_kuitansi LIKE ?)';
            array_push($p, "%$q%", "$q%", "%$q%");
        }
        if (in_array(query('metode'), METODE_BAYAR, true)) {
            $where[] = 'p.metode = ?';
            $p[] = query('metode');
        }
        $from = 'FROM pembayaran p JOIN siswa s ON s.id = p.siswa_id LEFT JOIN kelas k ON k.id = s.kelas_id
                 LEFT JOIN users u ON u.id = p.user_id WHERE ' . implode(' AND ', $where);
        if (query('format') === 'csv') {
            $out = csv_open("pembayaran-$dari-$sampai.csv", ['No. Kuitansi', 'Tanggal', 'NIS', 'Nama', 'Kelas', 'Metode', 'Jumlah', 'Status', 'Petugas']);
            foreach (DB::all("SELECT p.*, s.nis, s.nama, k.nama AS kelas, u.nama AS petugas $from ORDER BY p.tanggal, p.id", $p) as $r) {
                csv_row($out, [$r['no_kuitansi'], $r['tanggal'], $r['nis'], $r['nama'], $r['kelas'], $r['metode'], $r['total'], $r['batal'] ? 'Batal' : 'Sah', $r['petugas']]);
            }
            exit;
        }
        $pg = paginate('p.*, s.nis, s.nama, k.nama AS kelas, u.nama AS petugas', $from, 'ORDER BY p.tanggal DESC, p.id DESC', $p, 40);
        $total = (float)DB::val("SELECT COALESCE(SUM(p.total), 0) $from AND p.batal = 0", $p);
        view('keuangan/riwayat', ['title' => 'Riwayat Pembayaran', 'pg' => $pg, 'dari' => $dari, 'sampai' => $sampai, 'total' => $total]);
    }

    public static function batal(): void
    {
        require_can('keuangan.kelola');
        $id = (int)input('id');
        $alasan = trim((string)input('alasan'));
        if (mb_strlen($alasan) < 3) {
            flash('danger', 'Alasan pembatalan wajib diisi.');
            back('keuangan/riwayat');
        }
        try {
            Keuangan::batal($id, mb_substr($alasan, 0, 255));
        } catch (InvalidArgumentException $e) {
            flash('danger', $e->getMessage());
            back('keuangan/riwayat');
        }
        $no = DB::val('SELECT no_kuitansi FROM pembayaran WHERE id = ?', [$id]);
        log_aktivitas('Batal pembayaran', $no . ': ' . $alasan);
        flash('success', 'Pembayaran ' . $no . ' dibatalkan. Tagihan terkait kembali terbuka.');
        back('keuangan/riwayat');
    }

    /* ---------------- Kas umum ---------------- */

    public static function kas(): void
    {
        require_can('keuangan.lihat');
        $dari = valid_date(query('dari')) ?? date('Y-m-01');
        $sampai = valid_date(query('sampai')) ?? date('Y-m-t');
        $where = ['tanggal BETWEEN ? AND ?'];
        $p = [$dari, $sampai];
        if (in_array(query('jenis'), ['masuk', 'keluar'], true)) {
            $where[] = 'jenis = ?';
            $p[] = query('jenis');
        }
        $w = implode(' AND ', $where);
        view('keuangan/kas', [
            'title'  => 'Kas Umum',
            'rows'   => DB::all("SELECT k.*, u.nama AS petugas FROM kas k LEFT JOIN users u ON u.id = k.user_id WHERE $w ORDER BY tanggal DESC, k.id DESC", $p),
            'sum'    => DB::pairs("SELECT jenis, SUM(jumlah) FROM kas WHERE $w GROUP BY jenis", $p),
            'dari'   => $dari,
            'sampai' => $sampai,
        ]);
    }

    public static function simpanKas(): void
    {
        require_can('keuangan.kelola');
        $id = (int)input('id');
        $data = [
            'tanggal'  => valid_date(input('tanggal')) ?? today(),
            'jenis'    => input('jenis') === 'masuk' ? 'masuk' : 'keluar',
            'kategori' => (string)input('kategori') ?: 'Lain-lain',
            'uraian'   => (string)input('uraian'),
            'jumlah'   => parse_rupiah(input('jumlah')),
            'no_bukti' => input_null('no_bukti'),
        ];
        if ($data['uraian'] === '' || $data['jumlah'] <= 0) {
            flash('danger', 'Uraian dan jumlah (lebih dari 0) wajib diisi.');
            redirect('keuangan/kas');
        }
        if ($id) {
            DB::update('kas', $data, 'id = ?', [$id]);
        } else {
            DB::insert('kas', $data + ['user_id' => uid() ?: null, 'created_at' => now()]);
        }
        log_aktivitas('Simpan kas', $data['jenis'] . ' ' . rupiah($data['jumlah']) . ' ' . $data['uraian']);
        flash('success', 'Transaksi kas tersimpan.');
        redirect('keuangan/kas', ['dari' => date('Y-m-01', strtotime($data['tanggal'])), 'sampai' => date('Y-m-t', strtotime($data['tanggal']))]);
    }

    public static function hapusKas(): void
    {
        require_can('keuangan.kelola');
        $k = DB::one('SELECT * FROM kas WHERE id = ?', [(int)input('id')]);
        if ($k) {
            DB::exec('DELETE FROM kas WHERE id = ?', [$k['id']]);
            log_aktivitas('Hapus kas', $k['jenis'] . ' ' . rupiah($k['jumlah']) . ' ' . $k['uraian']);
            flash('success', 'Transaksi kas dihapus.');
        }
        back('keuangan/kas');
    }

    /* ---------------- Laporan ---------------- */

    public static function laporan(): void
    {
        require_can('keuangan.lihat');
        $dari = valid_date(query('dari')) ?? date('Y-m-01');
        $sampai = valid_date(query('sampai')) ?? today();
        // Saldo awal = semua penerimaan - pengeluaran sebelum periode.
        $saldoAwal = (float)DB::val('SELECT COALESCE(SUM(total), 0) FROM pembayaran WHERE batal = 0 AND tanggal < ?', [$dari])
            + (float)DB::val("SELECT COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE -jumlah END), 0) FROM kas WHERE tanggal < ?", [$dari]);
        $perJenis = DB::all('SELECT j.kode, j.nama, SUM(d.jumlah) AS jumlah, COUNT(DISTINCT p.id) AS transaksi
            FROM pembayaran_detail d JOIN pembayaran p ON p.id = d.pembayaran_id JOIN tagihan t ON t.id = d.tagihan_id
            JOIN jenis_pembayaran j ON j.id = t.jenis_id WHERE p.batal = 0 AND p.tanggal BETWEEN ? AND ?
            GROUP BY j.id, j.kode, j.nama ORDER BY j.kode', [$dari, $sampai]);
        $kasMasuk = DB::all("SELECT kategori, SUM(jumlah) AS jumlah FROM kas WHERE jenis = 'masuk' AND tanggal BETWEEN ? AND ? GROUP BY kategori ORDER BY kategori", [$dari, $sampai]);
        $kasKeluar = DB::all("SELECT kategori, SUM(jumlah) AS jumlah FROM kas WHERE jenis = 'keluar' AND tanggal BETWEEN ? AND ? GROUP BY kategori ORDER BY kategori", [$dari, $sampai]);
        // Buku kas: gabungan penerimaan siswa (per hari) dan kas umum.
        $buku = DB::all("SELECT tanggal, 'masuk' AS jenis, CONCAT('Penerimaan pembayaran siswa (', COUNT(*), ' kuitansi)') AS uraian, SUM(total) AS jumlah, '' AS no_bukti, 0 AS urut
                FROM pembayaran WHERE batal = 0 AND tanggal BETWEEN ? AND ? GROUP BY tanggal
            UNION ALL
            SELECT tanggal, jenis, CONCAT(kategori, ' - ', uraian), jumlah, COALESCE(no_bukti, ''), 1 FROM kas WHERE tanggal BETWEEN ? AND ?
            ORDER BY tanggal, urut", [$dari, $sampai, $dari, $sampai]);
        $d = compact('dari', 'sampai', 'saldoAwal', 'perJenis', 'kasMasuk', 'kasKeluar', 'buku') + ['title' => 'Laporan Keuangan'];
        if (query('format') === 'cetak') {
            view('keuangan/laporan_cetak', $d, 'print');
            return;
        }
        view('keuangan/laporan', $d);
    }

    public static function tunggakan(): void
    {
        require_can('keuangan.lihat');
        $per = valid_date(query('per')) ?? today();
        $where = ["t.status <> 'lunas'", '(t.jatuh_tempo IS NULL OR t.jatuh_tempo <= ?)', "s.status = 'aktif'"];
        $p = [$per];
        if (($k = int_or_null(query('kelas'))) !== null) {
            $where[] = 's.kelas_id = ?';
            $p[] = $k;
        }
        if (($j = int_or_null(query('jenis'))) !== null) {
            $where[] = 't.jenis_id = ?';
            $p[] = $j;
        }
        $rows = DB::all('SELECT s.id, s.nis, s.nama, s.hp_ortu, k.nama AS kelas, COUNT(*) AS jml,
                SUM(t.nominal - t.potongan - t.terbayar) AS sisa,
                GROUP_CONCAT(CONCAT(j.kode, \' \', t.periode) ORDER BY t.jatuh_tempo SEPARATOR \'; \') AS rincian
            FROM tagihan t JOIN siswa s ON s.id = t.siswa_id JOIN jenis_pembayaran j ON j.id = t.jenis_id
            LEFT JOIN kelas k ON k.id = s.kelas_id
            WHERE ' . implode(' AND ', $where) . '
            GROUP BY s.id, s.nis, s.nama, s.hp_ortu, k.nama, k.tingkat ORDER BY k.tingkat, k.nama, s.nama', $p);
        $d = [
            'title' => 'Tunggakan Pembayaran', 'rows' => $rows, 'per' => $per,
            'kelas' => DB::all('SELECT id, nama FROM kelas ORDER BY tingkat, nama'),
            'jenis' => DB::all('SELECT id, kode, nama FROM jenis_pembayaran ORDER BY kode'),
        ];
        if (query('format') === 'cetak') {
            view('keuangan/tunggakan_cetak', $d, 'print');
            return;
        }
        view('keuangan/tunggakan', $d);
    }
}

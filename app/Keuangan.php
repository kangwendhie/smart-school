<?php
declare(strict_types=1);

/** Logika keuangan: tagihan, pembayaran, kuitansi. */
final class Keuangan
{
    /** Tahun kalender dari bulan dalam tahun ajaran "2026/2027" (Juli–Des = 2026, Jan–Jun = 2027). */
    public static function tahunKalender(string $namaTa, int $bulan): int
    {
        $awal = (int)substr($namaTa, 0, 4);
        return $bulan >= 7 ? $awal : $awal + 1;
    }

    public static function periode(array $jenis, array $ta, int $bulan): string
    {
        if ($jenis['tipe'] === 'bulanan' && $bulan > 0) {
            return BULAN[$bulan] . ' ' . self::tahunKalender($ta['nama'], $bulan);
        }
        return 'TA ' . $ta['nama'];
    }

    /**
     * Buat tagihan untuk banyak siswa sekaligus. Tagihan yang sudah ada dilewati.
     * @param int[] $siswaIds
     * @param int[] $bulanList  daftar bulan (1-12) untuk jenis bulanan; diabaikan untuk jenis sekali bayar
     * @return array{0:int,1:int} [dibuat, dilewati]
     */
    public static function buatTagihan(array $jenis, array $ta, array $siswaIds, array $bulanList, float $nominal, int $tglJatuhTempo = 10): array
    {
        $bulanList = $jenis['tipe'] === 'bulanan' ? array_values(array_unique(array_map('intval', $bulanList))) : [0];
        $dibuat = 0;
        $lewat = 0;
        DB::tx(static function () use ($jenis, $ta, $siswaIds, $bulanList, $nominal, $tglJatuhTempo, &$dibuat, &$lewat) {
            $st = DB::pdo()->prepare('INSERT IGNORE INTO tagihan
                (siswa_id, jenis_id, tahun_ajaran_id, bulan, periode, nominal, potongan, terbayar, status, jatuh_tempo, created_at)
                VALUES (?, ?, ?, ?, ?, ?, 0, 0, ?, ?, ?)');
            foreach ($siswaIds as $sid) {
                foreach ($bulanList as $b) {
                    if ($b > 0) {
                        $th = self::tahunKalender($ta['nama'], $b);
                        $jt = sprintf('%04d-%02d-%02d', $th, $b, min(max(1, $tglJatuhTempo), 28));
                    } else {
                        $jt = null;
                    }
                    $st->execute([(int)$sid, (int)$jenis['id'], (int)$ta['id'], $b, self::periode($jenis, $ta, $b),
                        $nominal, $nominal <= 0 ? 'lunas' : 'belum', $jt, now()]);
                    $st->rowCount() > 0 ? $dibuat++ : $lewat++;
                }
            }
        });
        return [$dibuat, $lewat];
    }

    /** Hitung ulang jumlah terbayar & status satu tagihan dari pembayaran yang tidak dibatalkan. */
    public static function hitungUlang(int $tagihanId): void
    {
        $t = DB::one('SELECT nominal, potongan FROM tagihan WHERE id = ?', [$tagihanId]);
        if (!$t) {
            return;
        }
        $bayar = (float)DB::val('SELECT COALESCE(SUM(d.jumlah), 0) FROM pembayaran_detail d
            JOIN pembayaran p ON p.id = d.pembayaran_id WHERE d.tagihan_id = ? AND p.batal = 0', [$tagihanId]);
        $harus = max(0, (float)$t['nominal'] - (float)$t['potongan']);
        $status = $bayar + 0.001 >= $harus ? 'lunas' : ($bayar > 0 ? 'sebagian' : 'belum');
        DB::update('tagihan', ['terbayar' => $bayar, 'status' => $status], 'id = ?', [$tagihanId]);
    }

    public static function sisa(array $t): float
    {
        return max(0, (float)$t['nominal'] - (float)$t['potongan'] - (float)$t['terbayar']);
    }

    /**
     * Simpan pembayaran satu siswa untuk satu/banyak tagihan dalam satu kuitansi.
     * @param array<int,float> $alokasi tagihan_id => jumlah dibayar
     * @return int id pembayaran
     */
    public static function bayar(int $siswaId, array $alokasi, string $tanggal, string $metode, string $keterangan): int
    {
        return DB::tx(static function () use ($siswaId, $alokasi, $tanggal, $metode, $keterangan) {
            $total = 0.0;
            $valid = [];
            foreach ($alokasi as $tid => $jml) {
                $jml = round((float)$jml, 2);
                if ($jml <= 0) {
                    continue;
                }
                $t = DB::one('SELECT * FROM tagihan WHERE id = ? AND siswa_id = ? FOR UPDATE', [(int)$tid, $siswaId]);
                if (!$t) {
                    throw new InvalidArgumentException('Tagihan tidak ditemukan.');
                }
                $sisa = self::sisa($t);
                if ($jml > $sisa + 0.001) {
                    throw new InvalidArgumentException('Jumlah bayar untuk ' . $t['periode'] . ' melebihi sisa tagihan (' . rupiah($sisa) . ').');
                }
                $valid[(int)$tid] = $jml;
                $total += $jml;
            }
            if ($valid === []) {
                throw new InvalidArgumentException('Isi jumlah bayar pada minimal satu tagihan.');
            }
            $ts = strtotime($tanggal);
            $seq = DB::nextSeq('KW' . date('Ym', $ts));
            $no = sprintf('KW/%s/%s/%04d', date('Y', $ts), date('m', $ts), $seq);
            $pid = DB::insert('pembayaran', [
                'no_kuitansi' => $no,
                'siswa_id'    => $siswaId,
                'tanggal'     => $tanggal,
                'total'       => $total,
                'metode'      => $metode,
                'keterangan'  => $keterangan !== '' ? $keterangan : null,
                'user_id'     => uid() ?: null,
                'created_at'  => now(),
            ]);
            foreach ($valid as $tid => $jml) {
                DB::insert('pembayaran_detail', ['pembayaran_id' => $pid, 'tagihan_id' => $tid, 'jumlah' => $jml]);
                self::hitungUlang($tid);
            }
            return $pid;
        });
    }

    public static function batal(int $pembayaranId, string $alasan): void
    {
        DB::tx(static function () use ($pembayaranId, $alasan) {
            $p = DB::one('SELECT * FROM pembayaran WHERE id = ? FOR UPDATE', [$pembayaranId]);
            if (!$p || (int)$p['batal'] === 1) {
                throw new InvalidArgumentException('Pembayaran tidak ditemukan atau sudah dibatalkan.');
            }
            DB::update('pembayaran', [
                'batal' => 1, 'batal_alasan' => $alasan, 'batal_oleh' => uid() ?: null, 'batal_at' => now(),
            ], 'id = ?', [$pembayaranId]);
            foreach (DB::all('SELECT tagihan_id FROM pembayaran_detail WHERE pembayaran_id = ?', [$pembayaranId]) as $d) {
                self::hitungUlang((int)$d['tagihan_id']);
            }
        });
    }
}

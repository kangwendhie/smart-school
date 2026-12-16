<?php
declare(strict_types=1);

/** Pembungkus PDO sederhana untuk MySQL / MariaDB. */
final class DB
{
    private static ?PDO $pdo = null;

    /** Buat koneksi baru dari array konfigurasi (dipakai juga oleh installer). */
    public static function connect(array $c): PDO
    {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $c['host'], (int)($c['port'] ?? 3306), $c['database'], $c['charset'] ?? 'utf8mb4');
        $pdo = new PDO($dsn, $c['username'], $c['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 5,
        ]);
        $pdo->exec("SET time_zone = '" . date('P') . "'");
        return $pdo;
    }

    public static function pdo(): PDO
    {
        return self::$pdo ??= self::connect(cfg('db'));
    }

    public static function use(PDO $pdo): void
    {
        self::$pdo = $pdo;
    }

    public static function run(string $sql, array $params = []): PDOStatement
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st;
    }

    public static function all(string $sql, array $params = []): array
    {
        return self::run($sql, $params)->fetchAll();
    }

    public static function one(string $sql, array $params = []): ?array
    {
        $row = self::run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function val(string $sql, array $params = []): mixed
    {
        $v = self::run($sql, $params)->fetchColumn();
        return $v === false ? null : $v;
    }

    /** Pasangan kolom pertama => kolom kedua. */
    public static function pairs(string $sql, array $params = []): array
    {
        return self::run($sql, $params)->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public static function exec(string $sql, array $params = []): int
    {
        return self::run($sql, $params)->rowCount();
    }

    public static function insert(string $table, array $data): int
    {
        $cols = array_keys($data);
        $sql = 'INSERT INTO ' . $table . ' (' . implode(', ', $cols) . ') VALUES ('
            . implode(', ', array_fill(0, count($cols), '?')) . ')';
        self::run($sql, array_values($data));
        return (int)self::pdo()->lastInsertId();
    }

    public static function update(string $table, array $data, string $where, array $params = []): int
    {
        $set = implode(', ', array_map(static fn($c) => "$c = ?", array_keys($data)));
        return self::exec("UPDATE $table SET $set WHERE $where", [...array_values($data), ...$params]);
    }

    /** Jalankan dalam transaksi (bersarang aman: hanya transaksi terluar yang commit). */
    public static function tx(callable $fn): mixed
    {
        $pdo = self::pdo();
        if ($pdo->inTransaction()) {
            return $fn();
        }
        $pdo->beginTransaction();
        try {
            $result = $fn();
            $pdo->commit();
            return $result;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /** Bangun klausa IN (?, ?, ?). */
    public static function in(array $values): string
    {
        return implode(', ', array_fill(0, max(1, count($values)), '?'));
    }

    /** Nomor urut atomik (aman dipakai bersamaan). */
    public static function nextSeq(string $key): int
    {
        self::run('INSERT INTO nomor_urut (kunci, nilai) VALUES (?, LAST_INSERT_ID(1))
                   ON DUPLICATE KEY UPDATE nilai = LAST_INSERT_ID(nilai + 1)', [$key]);
        return (int)self::pdo()->lastInsertId();
    }

    /** Apakah exception berasal dari pelanggaran UNIQUE. */
    public static function isDuplicate(Throwable $e): bool
    {
        return $e instanceof PDOException && (($e->errorInfo[1] ?? null) === 1062);
    }

    /** Apakah exception berasal dari pelanggaran foreign key (data masih dipakai). */
    public static function isFkError(Throwable $e): bool
    {
        return $e instanceof PDOException && in_array($e->errorInfo[1] ?? null, [1451, 1452], true);
    }
}

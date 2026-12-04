<?php

/**
 * One-off: copy every row from database/database.sqlite into the MySQL
 * database configured in .env (DB_DATABASE).
 *
 * Usage: php database/sqlite_to_mysql.php
 */

$env = parse_ini_file(__DIR__ . '/../.env');
$sqlitePath = __DIR__ . '/../database/database.sqlite';
$mysqlDb = $env['DB_DATABASE'] ?? 'kalakar_bharat';
$mysqlHost = $env['DB_HOST'] ?? '127.0.0.1';
$mysqlPort = $env['DB_PORT'] ?? '3306';
$mysqlUser = $env['DB_USERNAME'] ?? 'root';
$mysqlPass = $env['DB_PASSWORD'] ?? '';

if (! is_file($sqlitePath)) {
    fwrite(STDERR, "SQLite database not found: $sqlitePath\n");
    exit(1);
}

$sqlite = new PDO('sqlite:' . $sqlitePath);
$sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$mysql = new PDO(
    sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $mysqlHost, $mysqlPort, $mysqlDb),
    $mysqlUser,
    $mysqlPass
);
$mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Insert order that satisfies foreign keys (also belt-and-braces: checks disabled below).
$order = [
    'users', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs',
    'password_reset_tokens', 'notifications', 'conversations',
    'conversation_participants', 'conversation_user', 'campaigns',
    'applications', 'payments', 'messages', 'milestones', 'deliveries',
    'migrations',
];

$sqliteTables = $sqlite->query(
    "SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name"
)->fetchAll(PDO::FETCH_COLUMN);

$missing = array_diff($sqliteTables, $order);
if ($missing) {
    fwrite(STDERR, 'Tables not in copy order: ' . implode(', ', $missing) . "\n");
    $order = array_merge($order, $missing);
}

$mysql->exec('SET FOREIGN_KEY_CHECKS=0');
$mysql->exec('SET UNIQUE_CHECKS=0');

$grandTotal = 0;
$problems = [];

foreach ($order as $table) {
    if (! in_array($table, $sqliteTables, true)) {
        continue;
    }

    $srcCols = $sqlite->query("PRAGMA table_info(\"$table\")")->fetchAll(PDO::FETCH_ASSOC);
    $dstCols = $mysql->query("SHOW COLUMNS FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
    $srcNames = array_column($srcCols, 'name');
    $dstNames = array_column($dstCols, 'Field');

    $onlySrc = array_diff($srcNames, $dstNames);
    $onlyDst = array_diff($dstNames, $srcNames);
    if ($onlySrc || $onlyDst) {
        $problems[] = "$table => only sqlite: [" . implode(',', $onlySrc) . '] only mysql: [' . implode(',', $onlyDst) . ']';
    }

    $cols = array_values(array_intersect($srcNames, $dstNames));
    if (! $cols) {
        echo str_pad($table, 30) . "skipped (no common columns)\n";
        continue;
    }

    // MySQL datetime/timestamp columns reject '' under strict mode -> NULL instead.
    $dateCols = [];
    foreach ($dstCols as $c) {
        if (preg_match('/^(datetime|timestamp|date|time)/i', $c['Type']) && in_array($c['Field'], $cols, true)) {
            $dateCols[] = $c['Field'];
        }
    }

    $rows = $sqlite->query("SELECT * FROM \"$table\"")->fetchAll(PDO::FETCH_ASSOC);

    $mysql->beginTransaction();
    $mysql->exec("DELETE FROM `$table`");

    if ($rows) {
        $colSql = '`' . implode('`, `', $cols) . '`';
        $placeholders = ':' . implode(', :', $cols);
        $stmt = $mysql->prepare("INSERT INTO `$table` ($colSql) VALUES ($placeholders)");

        foreach ($rows as $row) {
            $bind = [];
            foreach ($cols as $c) {
                $v = $row[$c];
                if ($v === null) {
                    $bind[$c] = [null, PDO::PARAM_NULL];
                } elseif (is_int($v) || is_float($v)) {
                    $bind[$c] = [(string) $v, PDO::PARAM_STR];
                } else {
                    $v = (string) $v;
                    if ($v === '' && in_array($c, $dateCols, true)) {
                        $v = null;
                    }
                    $bind[$c] = [$v, $v === null ? PDO::PARAM_NULL : PDO::PARAM_STR];
                }
            }
            foreach ($bind as $k => [$val, $type]) {
                $stmt->bindValue(':' . $k, $val, $type);
            }
            $stmt->execute();
        }
    }

    $mysql->commit();
    $count = count($rows);
    $grandTotal += $count;
    echo str_pad($table, 30) . "$count rows\n";
}

$mysql->exec('SET UNIQUE_CHECKS=1');
$mysql->exec('SET FOREIGN_KEY_CHECKS=1');

echo "\nTotal rows copied: $grandTotal\n";

if ($problems) {
    echo "\nCOLUMN DIFFERENCES:\n  " . implode("\n  ", $problems) . "\n";
}

// Reset auto-increment counters to max(id) + 1.
foreach ($sqliteTables as $table) {
    $hasId = false;
    foreach ($mysql->query("SHOW COLUMNS FROM `$table`")->fetchAll(PDO::FETCH_ASSOC) as $c) {
        if ($c['Field'] === 'id' && $c['Extra'] === 'auto_increment') {
            $hasId = true;
        }
    }
    if ($hasId) {
        $mysql->exec("ALTER TABLE `$table` AUTO_INCREMENT = 1");
    }
}

echo "Done.\n";

<?php

declare(strict_types=1);

/**
 * Migration runner — runs all .sql files in order.
 * Usage: php database/migrations/migrate.php
 */

define('BASE_PATH', dirname(__DIR__, 2));

require_once BASE_PATH . '/vendor/autoload.php';

use Dotenv\Dotenv;

if (is_file(BASE_PATH . '/.env')) {
    Dotenv::createImmutable(BASE_PATH)->safeLoad();
}

$host     = $_ENV['DB_HOST']     ?? '127.0.0.1';
$port     = $_ENV['DB_PORT']     ?? '3306';
$database = $_ENV['DB_DATABASE'] ?? 'faith_fitness';
$username = $_ENV['DB_USERNAME'] ?? 'root';
$password = $_ENV['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (\PDOException $e) {
    echo "ERROR: Cannot connect to database: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

// Track applied migrations so re-runs are idempotent and ALTER migrations are safe.
$pdo->exec(
    'CREATE TABLE IF NOT EXISTS schema_migrations (
        migration VARCHAR(191) NOT NULL PRIMARY KEY,
        applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$applied = $pdo->query('SELECT migration FROM schema_migrations')->fetchAll(PDO::FETCH_COLUMN);
$applied = array_flip($applied);

$migrationDir = __DIR__;
$sqlFiles     = glob($migrationDir . '/[0-9]*.sql');
sort($sqlFiles);

if (empty($sqlFiles)) {
    echo "No migration files found.\n";
    exit(0);
}

echo "Running migrations...\n";
$ran     = 0;
$skipped = 0;
$record  = $pdo->prepare('INSERT INTO schema_migrations (migration) VALUES (?)');

foreach ($sqlFiles as $file) {
    $name = basename($file);

    if (isset($applied[$name])) {
        $skipped++;
        continue;
    }

    $sql = file_get_contents($file);

    if ($sql === false) {
        echo "  [SKIP] Cannot read {$name}\n";
        continue;
    }

    try {
        $pdo->exec($sql);
        $record->execute([$name]);
        echo "  [OK]   {$name}\n";
        $ran++;
    } catch (\PDOException $e) {
        echo "  [FAIL] {$name}: " . $e->getMessage() . "\n";
        exit(1);
    }
}

echo "Done. {$ran} migration(s) applied, {$skipped} already up to date.\n";

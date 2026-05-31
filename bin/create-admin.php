#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Bootstrap script — create the first admin user.
 * Usage: php bin/create-admin.php
 */

define('BASE_PATH', dirname(__DIR__));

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
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (\PDOException $e) {
    echo "ERROR: Cannot connect to database: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

echo "Create Admin User\n";
echo "-----------------\n";

$name  = readline("Name: ");
$email = strtolower(trim(readline("Email: ")));
$pass  = readline("Password (min 8 chars): ");
$roles = ['super_admin', 'event_manager', 'checkin_staff'];
echo "Roles: " . implode(', ', $roles) . "\n";
$role = trim(readline("Role [super_admin]: ") ?: 'super_admin');

if (! in_array($role, $roles, true)) {
    echo "Invalid role. Defaulting to super_admin.\n";
    $role = 'super_admin';
}

if (strlen($pass) < 8) {
    echo "ERROR: Password must be at least 8 characters.\n";
    exit(1);
}

$existing = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$existing->execute([$email]);
if ($existing->fetch()) {
    echo "ERROR: A user with email '{$email}' already exists.\n";
    exit(1);
}

$hash = password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]);
$stmt = $pdo->prepare(
    'INSERT INTO users (name, email, password_hash, role, status, created_at, updated_at)
     VALUES (?, ?, ?, ?, ?, NOW(), NOW())'
);
$stmt->execute([$name, $email, $hash, $role, 'active']);

echo "\n✓ Admin user created successfully.\n";
echo "  Email: {$email}\n";
echo "  Role:  {$role}\n";
echo "\nYou can now log in at /admin/login\n";

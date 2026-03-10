<?php
// Create database from .env DB_* settings if it doesn't exist
$root = dirname(__DIR__);
$envFile = $root . DIRECTORY_SEPARATOR . '.env';
if (!file_exists($envFile)) {
    echo "No .env file found\n";
    exit(1);
}
$env = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$conf = [];
foreach ($env as $line) {
    if (strpos(trim($line), '#') === 0) continue;
    if (!str_contains($line, '=')) continue;
    [$k, $v] = explode('=', $line, 2);
    $conf[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
}
$host = $conf['DB_HOST'] ?? '127.0.0.1';
$port = $conf['DB_PORT'] ?? '3306';
$user = $conf['DB_USERNAME'] ?? $conf['DB_USER'] ?? 'root';
$pass = $conf['DB_PASSWORD'] ?? '';
$dbname = $conf['DB_DATABASE'] ?? 'laravel';
try {
    $dsn = "mysql:host={$host};port={$port}";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $sql = "CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $pdo->exec($sql);
    echo "Database '{$dbname}' ensured.\n";
    exit(0);
} catch (PDOException $e) {
    echo "Failed to create database: " . $e->getMessage() . "\n";
    exit(1);
}

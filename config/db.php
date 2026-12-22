<?php
/**
 * Database settings, read by app/lib/db.php.
 *
 * The password never lives in the repository. It comes from the DB_PASSWORD
 * environment variable if the host sets one, otherwise from config/db.local.php
 * (gitignored, and skipped by the deploy so it survives). Copy
 * config/db.local.php.example to start one.
 *
 * For local development, set DB_DSN to a SQLite file instead (see README,
 * "Running locally"); then no password is needed.
 */
$dsn = getenv('DB_DSN') ?: null;
$dbServer = getenv('DB_SERVER') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: 'badadmin_users';
$dbUser = getenv('DB_USER') ?: 'badadmin_admin';
$dbPassword = getenv('DB_PASSWORD') ?: null;

if ($dsn === null && $dbPassword === null && is_file(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
}

if ($dsn === null && empty($dbPassword)) {
    throw new RuntimeException('Database password missing: set DB_PASSWORD or create config/db.local.php (see config/db.local.php.example).');
}

return [
    'dsn'      => $dsn ?? "mysql:host=$dbServer;dbname=$dbName;charset=utf8mb4",
    'user'     => $dsn === null ? $dbUser : null,
    'password' => $dsn === null ? $dbPassword : null,
];

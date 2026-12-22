<?php
/**
 * The database connection, opened on first use.
 *
 * Settings come from config/db.php, which reads the password from real
 * environment variables or from the gitignored config/db.local.php.
 */

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $config = require ROOT_DIR . '/config/db.php';
        $pdo = db_connect($config['dsn'], $config['user'], $config['password']);
    }

    return $pdo;
}

function db_connect(string $dsn, ?string $user = null, ?string $password = null): PDO
{
    return new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}

/** The tables of database/schema.sql in SQLite's dialect, for bin/dev-db.php and the tests. */
function create_sqlite_schema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE category (
            id   INTEGER PRIMARY KEY,
            name TEXT NOT NULL UNIQUE,
            slug TEXT NOT NULL UNIQUE
        );
        INSERT INTO category (id, name, slug) VALUES
            (1, '一般消息', 'newest'),
            (2, '比賽成果', 'gameResult'),
            (3, '競賽資訊', 'competition'),
            (4, '球隊活動', 'activity');
        CREATE TABLE article (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            category_id INTEGER NOT NULL REFERENCES category (id),
            heading     TEXT NOT NULL,
            content     TEXT NOT NULL,
            date        TEXT NOT NULL,
            created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
    ");
}

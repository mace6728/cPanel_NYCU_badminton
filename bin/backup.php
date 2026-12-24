<?php
/**
 * Daily backup, run on the server by a cPanel cron job (see README, "Backups"):
 *
 *   php bin/backup.php /home/badadmin
 *
 * Writes to <home>/backups/, outside the web root:
 *   db/<date>.sql.gz   every table; kept 60 days, and the 1st of each month for good
 *   files/...          files in public_html/uploads and public_html/img that git doesn't
 *                      have. Only ever added to, so a photo deleted from the site stays here.
 *
 * Prints nothing when all is well, so cron only sends mail about problems.
 */
if (PHP_SAPI !== 'cli') {
    exit;
}

$home = rtrim($argv[1] ?? '', '/');
if (!is_file("$home/config/db.php")) {
    fwrite(STDERR, "Usage: php bin/backup.php <account home, e.g. /home/badadmin>\n");
    exit(1);
}
// Turn warnings (disk full, unreadable file) into errors, so the job fails loudly.
set_error_handler(function (int $level, string $message): void {
    throw new RuntimeException($message);
});
date_default_timezone_set('Asia/Taipei');
umask(0077);

$db = require "$home/config/db.php";
backup_database(new PDO($db['dsn'], $db['user'], $db['password']), "$home/backups/db");
foreach (['uploads', 'img'] as $folder) {
    backup_files("$home/public_html/$folder", __DIR__ . "/../public/$folder", "$home/backups/files/$folder");
}

/** Dump every table to $dir/<today>.sql.gz and delete dumps that are too old. */
function backup_database(PDO $pdo, string $dir): void
{
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    if (!is_dir($dir)) {
        mkdir($dir, 0700, true);
    }

    $sql = "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n";
    foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $table) {
        $create = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_NUM)[1];
        $sql .= "\nDROP TABLE IF EXISTS `$table`;\n$create;\n";
        foreach ($pdo->query("SELECT * FROM `$table`", PDO::FETCH_NUM) as $row) {
            $values = array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), $row);
            $sql .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
        }
    }
    $sql .= "\nSET FOREIGN_KEY_CHECKS = 1;\n";

    // Write under another name first: a half-written file never looks like a backup.
    $file = "$dir/" . date('Y-m-d') . '.sql.gz';
    file_put_contents("$file.part", gzencode($sql));
    rename("$file.part", $file);

    $oldest = date('Y-m-d', strtotime('-60 days'));
    foreach (glob("$dir/*.sql.gz") as $old) {
        $day = basename($old, '.sql.gz');
        if ($day < $oldest && !str_ends_with($day, '-01')) {
            unlink($old);
        }
    }
}

/** Copy the files of $source that are not in $git, and not already saved, to $target. */
function backup_files(string $source, string $git, string $target): void
{
    if (!is_dir($source)) {
        return;
    }
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        $path = substr($file->getPathname(), strlen($source));
        foreach ([$git, $target] as $have) {
            if (is_file($have . $path) && filesize($have . $path) === $file->getSize()) {
                continue 2;
            }
        }
        if (!is_dir(dirname($target . $path))) {
            mkdir(dirname($target . $path), 0700, true);
        }
        copy($file->getPathname(), $target . $path);
        touch($target . $path, $file->getMTime());
    }
}

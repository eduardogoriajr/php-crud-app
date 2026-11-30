<?php
declare(strict_types=1);

/**
 * Shared PDO connection (SQLite). The database file and its tables are
 * created automatically the first time the app runs.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    global $config;

    if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
        http_response_code(500);
        exit('The PHP "pdo_sqlite" extension is not enabled. In php.ini, remove the ";" before extension=pdo_sqlite and restart.');
    }

    $path = $config['db_path'];
    try {
        $pdo = new PDO('sqlite:' . $path, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON'); // needed for ON DELETE CASCADE

        $hasTables = $pdo->query(
            "SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = 'cs_account'"
        )->fetchColumn();
        if (!$hasTables) {
            $pdo->exec(file_get_contents(__DIR__ . '/../database/schema.sql'));
        }
    } catch (PDOException $e) {
        http_response_code(500);
        exit('Could not open the database. Make sure the "database" folder is writable.');
    }
    return $pdo;
}

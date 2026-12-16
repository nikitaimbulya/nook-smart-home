<?php
require_once __DIR__ . '/app.php';

$dbDriver = strtolower(trim((string)(getenv('DB_DRIVER') ?: 'mysql')));

try {
    if ($dbDriver === 'pgsql') {
        $databaseUrl = getenv('DATABASE_URL');
        if (!$databaseUrl) {
            throw new RuntimeException('DATABASE_URL is not configured.');
        }

        $parts = parse_url($databaseUrl);
        if (!is_array($parts) || empty($parts['host']) || empty($parts['path'])) {
            throw new RuntimeException('DATABASE_URL has an invalid format.');
        }

        $dbHost = $parts['host'];
        $dbPort = $parts['port'] ?? 5432;
        $dbName = ltrim($parts['path'], '/');
        $dbUser = rawurldecode($parts['user'] ?? '');
        $dbPass = rawurldecode($parts['pass'] ?? '');
        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s;sslmode=require;connect_timeout=10',
            $dbHost,
            $dbPort,
            $dbName
        );
    } elseif ($dbDriver === 'mysql') {
        $dbHost = getenv('DB_HOST') ?: '127.0.0.1';
        $dbPort = getenv('DB_PORT') ?: '3306';
        $dbName = getenv('DB_NAME') ?: 'shop_db';
        $dbUser = getenv('DB_USER') ?: 'root';
        $dbPass = getenv('DB_PASSWORD');
        if ($dbPass === false) {
            $dbPass = '';
        }
        $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
    } else {
        throw new RuntimeException('Unsupported DB_DRIVER. Use mysql or pgsql.');
    }

    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (Throwable $exception) {
    error_log('[NOOK database] ' . $exception->getMessage());
    http_response_code(500);
    exit('Не удалось подключиться к базе данных. Проверьте настройки DB_* или DATABASE_URL и доступность базы данных.');
}

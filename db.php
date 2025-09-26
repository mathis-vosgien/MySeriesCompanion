<?php
$config = require __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        $config['db_dsn'],
        $config['db_user'],
        $config['db_pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo '<h1>Erreur base de données</h1><pre>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
    exit;
}

function h(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

function redirect(string $path): void {
    $cfg = require __DIR__ . '/config.php';
    $base = $cfg['base_url'] ?? '';
    $url = ($base === '' ? ltrim($path, '/') : rtrim($base, '/') . '/' . ltrim($path, '/'));
    header('Location: ' . $url);
    exit;
}

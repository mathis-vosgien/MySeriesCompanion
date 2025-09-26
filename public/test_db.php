<?php
$config = require __DIR__ . '/../config.php';
try {
  $pdo = new PDO($config['db_dsn'], $config['db_user'], $config['db_pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  ]);
  echo "OK: connexion réussie ✅";
} catch (PDOException $e) {
  echo "Erreur: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}

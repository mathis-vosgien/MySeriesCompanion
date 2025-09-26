<?php
require __DIR__ . '/../auth.php'; require_login(); $user = current_user();
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><title>Profil</title><link rel="stylesheet" href="assets/style.css"></head><body>
<main class="container">
  <h2 class="gradient-text">Profil utilisateur</h2>
  <div class="card">
    <p><strong>Nom d'utilisateur :</strong> <?= h($user['username']) ?></p>
  </div>
  <p><a href="index.php" class="secondary">← Retour à Mes séries</a></p>
</main></body></html>

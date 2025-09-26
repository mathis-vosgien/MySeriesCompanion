<?php
require __DIR__ . '/../auth.php';
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Series Companion - Séries</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <nav class="container-fluid">
    <ul>
      <li><a href="./" class="brand">My Series Companion</a></li>
    </ul>
    <ul>
      <?php if (current_user()): ?>
        <li><a href="index.php">Mes séries</a></li>
        <li><a href="add_series.php">Ajouter</a></li>
        <li><a href="profile.php">Profil</a></li>
        <li><a href="logout.php">Déconnexion</a></li>
      <?php else: ?>
        <li><a href="login.php">Connexion</a></li>
        <li><a href="register.php">Inscription</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <main class="container">
    <h2 class="gradient-text">Liste des séries</h2>
    <?php
      $stmt = $pdo->query("SELECT * FROM series ORDER BY release_date DESC, name ASC");
      $series = $stmt->fetchAll();
      if (!$series):
    ?>
      <div class="card"><p class="muted">Aucune série pour l'instant. <a href="add_series.php">Ajoutez-en une</a> !</p></div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($series as $s): ?>
          <article class="card">
            <header>
              <h3><?= h($s['name']) ?></h3>
              <small>Sortie le <?= h($s['release_date']) ?></small>
            </header>
            <?php if (!empty($s['thumbnail'])): ?>
              <img class="thumb" src="<?= h($s['thumbnail']) ?>" alt="Vignette de <?= h($s['name']) ?>">
            <?php endif; ?>
            <?php if (!empty($s['summary'])): ?>
              <p><?= nl2br(h($s['summary'])) ?></p>
            <?php endif; ?>
            <footer>
              <a class="btn" href="series.php?id=<?= (int)$s['id'] ?>">Détails de la série</a>
            </footer>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>

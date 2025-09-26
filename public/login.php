<?php
require __DIR__ . '/../auth.php';
$error = null; $username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? ''); $password = $_POST['password'] ?? '';
  $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u"); $stmt->execute([':u'=>$username]); $user = $stmt->fetch();
  if ($user && password_verify($password, $user['password_hash'])) { $_SESSION['user'] = $user; redirect('index.php'); } else { $error = "Identifiants invalides."; }
}
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><title>Connexion</title><link rel="stylesheet" href="assets/style.css"></head><body>
<main class="container">
  <h2 class="gradient-text">Connexion</h2>
  <?php if ($error): ?><div class="card"><p style="color:#ff9e9e"><?= h($error) ?></p></div><?php endif; ?>
  <form method="post">
    <label>Nom d'utilisateur<input type="text" name="username" required value="<?= h($username) ?>"></label>
    <label>Mot de passe<input type="password" name="password" required></label>
    <button type="submit">Se connecter</button>
  </form>
  <p class="muted">Pas encore de compte ? <a href="register.php">Inscription</a></p>
</main></body></html>

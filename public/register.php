<?php
require __DIR__ . '/../auth.php';
$errors=[]; $username='';
if ($_SERVER['REQUEST_METHOD']==='POST'){ $username=trim($_POST['username']??''); $password=$_POST['password']??''; $confirm=$_POST['confirm']??'';
 if($username==='')$errors[]="Nom d'utilisateur requis."; if($password==='')$errors[]="Mot de passe requis."; if($password!==$confirm)$errors[]="Les mots de passe ne correspondent pas.";
 if(!$errors){ try{ $stmt=$pdo->prepare("INSERT INTO users (username,password_hash) VALUES (:u,:h)"); $stmt->execute([':u'=>$username, ':h'=>password_hash($password,PASSWORD_DEFAULT)]); redirect('login.php'); } catch(PDOException $e){ $errors[]="Nom d'utilisateur déjà utilisé."; } } }
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><title>Inscription</title><link rel="stylesheet" href="assets/style.css"></head><body>
<main class="container">
  <h2 class="gradient-text">Inscription</h2>
  <?php if ($errors): ?><div class="card"><ul><?php foreach($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <form method="post">
    <label>Nom d'utilisateur<input type="text" name="username" required value="<?= h($username) ?>"></label>
    <label>Mot de passe<input type="password" name="password" required></label>
    <label>Confirmer mot de passe<input type="password" name="confirm" required></label>
    <button type="submit">S'inscrire</button>
  </form>
  <p class="muted">Déjà un compte ? <a href="login.php">Connexion</a></p>
</main></body></html>

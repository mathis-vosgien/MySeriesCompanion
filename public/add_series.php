<?php
require __DIR__ . '/../auth.php'; require_login();

$errors = [];
$name = $summary = $thumbnail = $release_date = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $thumbnail = trim($_POST['thumbnail'] ?? '');
    $release_date = trim($_POST['release_date'] ?? '');

    if ($name === '') $errors[] = "Le nom est obligatoire.";
    if ($release_date === '') $errors[] = "La date de sortie est obligatoire.";

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO series (name, summary, thumbnail, release_date) VALUES (:name, :summary, :thumbnail, :release_date)");
        $stmt->execute([':name'=>$name, ':summary'=>$summary?:null, ':thumbnail'=>$thumbnail?:null, ':release_date'=>$release_date]);
        $id = (int)$pdo->lastInsertId();
        redirect("series.php?id=" . $id);
    }
}
?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Ajouter une série</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <main class="container">
    <h2 class="gradient-text">Ajouter une série</h2>
    <?php if ($errors): ?><div class="card"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post">
      <label>Nom*<input type="text" name="name" required value="<?= h($name) ?>"></label>
      <label>Résumé<textarea name="summary" rows="5"><?= h($summary) ?></textarea></label>
      <label>Vignette (URL)<input type="url" name="thumbnail" value="<?= h($thumbnail) ?>"></label>
      <label>Date de sortie*<input type="date" name="release_date" required value="<?= h($release_date) ?>"></label>
      <button type="submit">Créer la série</button>
      <a href="index.php" class="secondary">Annuler</a>
    </form>
  </main>
</body>
</html>

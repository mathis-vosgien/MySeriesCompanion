<?php
require __DIR__ . '/../auth.php'; require_login();

$series_id = (int)($_GET['id'] ?? 0);
if ($series_id <= 0) { http_response_code(404); echo "Série introuvable"; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $thumbnail = trim($_POST['thumbnail'] ?? '');
    $release_date = trim($_POST['release_date'] ?? '');

    $errors = [];
    if ($name === '') $errors[] = "Le nom de la saison est obligatoire.";
    if ($release_date === '') $errors[] = "La date de sortie est obligatoire.";

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO seasons (series_id, name, summary, thumbnail, release_date) VALUES (:series_id, :name, :summary, :thumbnail, :release_date)");
        $stmt->execute([':series_id'=>$series_id, ':name'=>$name, ':summary'=>$summary?:null, ':thumbnail'=>$thumbnail?:null, ':release_date'=>$release_date]);
        $season_id = (int)$pdo->lastInsertId();
        redirect("season.php?id=" . $season_id);
    }
}

$stmt = $pdo->prepare("SELECT * FROM series WHERE id = :id");
$stmt->execute([':id'=>$series_id]);
$series = $stmt->fetch();
if (!$series) { http_response_code(404); echo "Série introuvable"; exit; }

$stmt = $pdo->prepare("SELECT * FROM seasons WHERE series_id = :sid ORDER BY release_date ASC, name ASC");
$stmt->execute([':sid'=>$series_id]);
$seasons = $stmt->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= h($series['name']) ?> - Détail</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <main class="container">
    <a href="index.php" class="secondary">← Retour aux séries</a>
    <header class="section">
      <h2 class="gradient-text"><?= h($series['name']) ?></h2>
      <small>Sortie le <?= h($series['release_date']) ?></small>
    </header>
    <?php if (!empty($series['thumbnail'])): ?><img class="thumb" src="<?= h($series['thumbnail']) ?>" alt="Vignette de <?= h($series['name']) ?>"><?php endif; ?>
    <?php if (!empty($series['summary'])): ?><div class="card"><p><?= nl2br(h($series['summary'])) ?></p></div><?php endif; ?>

    <h3>Saisons</h3>
    <?php if (!$seasons): ?>
      <div class="card"><p class="muted">Aucune saison pour l'instant.</p></div>
    <?php else: ?>
      <ul>
        <?php foreach ($seasons as $s): ?>
          <li><a href="season.php?id=<?= (int)$s['id'] ?>"><?= h($s['name']) ?></a> — <small>Sortie le <?= h($s['release_date']) ?></small></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <hr style="border:0;height:1px;background:linear-gradient(90deg, rgba(183,33,255,.4), rgba(33,212,253,.4));margin:1rem 0">
    <h3 class="gradient-text">Ajouter une saison</h3>
    <?php if (!empty($errors)): ?><div class="card"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post">
      <label>Nom*<input type="text" name="name" required></label>
      <label>Résumé<textarea name="summary" rows="4"></textarea></label>
      <label>Vignette (URL)<input type="url" name="thumbnail"></label>
      <label>Date de sortie*<input type="date" name="release_date" required></label>
      <button type="submit">Créer la saison</button>
    </form>
  </main>
</body>
</html>

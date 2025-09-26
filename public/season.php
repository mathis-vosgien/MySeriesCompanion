<?php
require __DIR__ . '/../auth.php'; require_login();

$season_id = (int)($_GET['id'] ?? 0);
if ($season_id <= 0) { http_response_code(404); echo "Saison introuvable"; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $thumbnail = trim($_POST['thumbnail'] ?? '');
    $release_date = trim($_POST['release_date'] ?? '');
    $duration_minutes = trim($_POST['duration_minutes'] ?? '');
    $duration_minutes = ($duration_minutes === '' ? null : (int)$duration_minutes);

    $errors = [];
    if ($name === '') $errors[] = "Le nom de l'épisode est obligatoire.";
    if ($release_date === '') $errors[] = "La date de sortie est obligatoire.";

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO episodes (season_id, name, summary, thumbnail, release_date, duration_minutes) VALUES (:season_id, :name, :summary, :thumbnail, :release_date, :duration_minutes)");
        $stmt->execute([':season_id'=>$season_id, ':name'=>$name, ':summary'=>$summary?:null, ':thumbnail'=>$thumbnail?:null, ':release_date'=>$release_date, ':duration_minutes'=>$duration_minutes]);
        redirect("season.php?id=" . $season_id);
    }
}

$stmt = $pdo->prepare("SELECT s.*, se.name AS series_name FROM seasons s JOIN series se ON se.id = s.series_id WHERE s.id = :id");
$stmt->execute([':id'=>$season_id]);
$season = $stmt->fetch();
if (!$season) { http_response_code(404); echo "Saison introuvable"; exit; }

$stmt = $pdo->prepare("SELECT * FROM episodes WHERE season_id = :sid ORDER BY release_date ASC, name ASC");
$stmt->execute([':sid'=>$season_id]);
$episodes = $stmt->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= h($season['name']) ?> - <?= h($season['series_name']) ?></title><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <main class="container">
    <a href="series.php?id=<?= (int)$season['series_id'] ?>" class="secondary">← Retour à la série</a>
    <header class="section">
      <h2 class="gradient-text"><?= h($season['series_name']) ?> — <?= h($season['name']) ?></h2>
      <small>Sortie le <?= h($season['release_date']) ?></small>
    </header>
    <?php if (!empty($season['thumbnail'])): ?><img class="thumb" src="<?= h($season['thumbnail']) ?>" alt="Vignette de <?= h($season['name']) ?>"><?php endif; ?>
    <?php if (!empty($season['summary'])): ?><div class="card"><p><?= nl2br(h($season['summary'])) ?></p></div><?php endif; ?>

    <h3>Épisodes</h3>
    <?php if (!$episodes): ?>
      <div class="card"><p class="muted">Aucun épisode pour cette saison.</p></div>
    <?php else: ?>
      <ul>
        <?php foreach ($episodes as $e): ?>
          <li><strong><?= h($e['name']) ?></strong> — <small>Sortie le <?= h($e['release_date']) ?></small><?php if ($e['duration_minutes']): ?> — <small><?= (int)$e['duration_minutes'] ?> min</small><?php endif; ?></li>
          <?php if (!empty($e['thumbnail'])): ?><img class="thumb" src="<?= h($e['thumbnail']) ?>" alt="Vignette de <?= h($e['name']) ?>"><?php endif; ?>
          <?php if (!empty($e['summary'])): ?><p><?= nl2br(h($e['summary'])) ?></p><?php endif; ?>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <hr style="border:0;height:1px;background:linear-gradient(90deg, rgba(183,33,255,.4), rgba(33,212,253,.4));margin:1rem 0">
    <h3 class="gradient-text">Ajouter un épisode</h3>
    <?php if (!empty($errors)): ?><div class="card"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post">
      <label>Nom*<input type="text" name="name" required></label>
      <label>Résumé<textarea name="summary" rows="4"></textarea></label>
      <label>Vignette (URL)<input type="url" name="thumbnail"></label>
      <label>Date de sortie*<input type="date" name="release_date" required></label>
      <label>Durée (minutes)<input type="number" name="duration_minutes" min="0"></label>
      <button type="submit">Créer l'épisode</button>
    </form>
  </main>
</body>
</html>

<?php
declare(strict_types=1);

require __DIR__.'/../config.php';
require __DIR__.'/../inc/categories.php';
require __DIR__ . '/../inc/image.php';
require __DIR__ . '/../signalement.php';

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Déjà trouvés (<?= count($signalements) ?>)</h1>
  <div class="objets">
    <?php foreach ($signalements as $signalement): ?>
      <article class="objet">
        <a href="/photos/<?= e($signalement['fichier']) ?>"><img src="/photos/<?= e($objet['miniature']) ?>" alt="<?= e($objet['description']) ?>"></a>
        <h3><?= e($signalement['description']) ?></h3>
        <p><?= e($signalement['lieu']) ?> · <?= date('d/m/Y', strtotime($objet['trouve_le'])) ?></p>
      </article>
    <?php endforeach; ?>
</body>
</html>

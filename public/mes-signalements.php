<?php
declare(strict_types=1);

require __DIR__.'/../inc/config.php';
require __DIR__.'/../inc/categories.php';
require __DIR__ . '/../inc/image.php';
require __DIR__.'/../inc/auth.php';
$membre = connectionExiger(); 
  // pour avoir son id
if($_SERVER['REQUEST_METHOD']==="POST"){
  verficationCsrf();
  $requete = $pdo->prepare('DELETE FROM signalement WHERE id = :id AND membre_id = :membre_id');
  $requete->execute(['id'=>$_POST['id'], 'membre_id'=>$membre['id']]);
  header('Location:/mes-signalements.php');
  exit;
}

$requete = $pdo->prepare('SELECT * FROM signalement WHERE membre_id= :membre_id ORDER BY cree_le DESC');
$requete->execute(['membre_id' => $membre['id']]);
$signalements = $requete->fetchAll();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes signalement</title>
     <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="menu">
      <a href="index.php">Accueil</a>
    </div>
    <h1>Vos signalements</h1>
  <div>
    <?php foreach ($signalements as $signalement): ?>
      <article class="signalements">
      <div class="conteneur">
        <a><img src="/photos/<?= e($signalement['photo']) ?>" alt="<?= e($signalement['description']) ?>"></a>
        <h3 class="description"><?= e($signalement['description']) ?></h3>
       </div>
        <h3 class="statut"><?= e($signalement['statut']) ?></h3>
        <p class="lieu"><strong><?= e($signalement['lieu']) ?> · <?= date('d/m/Y', strtotime($signalement['cree_le'])) ?></strong></p>
        <form method="post">
          <?= champsCsrf() ?>
          <input type="hidden" name="id" value="<?= (int) $signalement['id'] ?>">
          <button class="delete">Supprimer le signalement</button>
      </form>
      </article>
    <?php endforeach; ?>
</body>
</html>

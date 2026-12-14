<?php
declare(strict_types=1);

require __DIR__.'/../inc/config.php';
require __DIR__.'/../inc/categories.php';
require __DIR__ . '/../inc/image.php';
require __DIR__.'/../inc/auth.php';
$membre = connectionExiger(); 
  // pour avoir son id et s'il est connecté

if($_SERVER['REQUEST_METHOD']==="POST"){ //post pour suppression
  verificationCsrf();
  $requete = $pdo->prepare('DELETE FROM signalement WHERE id = :id AND membre_id = :membre_id');
  //on prépare une requête où l'id du signalement est l'id et pareil mais pour l'id du membre, pour supprimer son signalement
  $requete->execute(['id'=>$_POST['id'], 'membre_id'=>$membre['id']]);
  //on exécute avec l'id du post (signalement) et l'id du membre connecté
  header('Location:/mes-signalements.php');
  exit;
}

$requete = $pdo->prepare('SELECT * FROM signalement WHERE membre_id= :membre_id ORDER BY cree_le DESC');
//on prépare la requête qui sélectionne les signalements du membre, du plus récent au plus ancien
$requete->execute(['membre_id' => $membre['id']]); 
//on exécute avec l'id du membre
$signalements = $requete->fetchAll(); //on récupère tous ces signalements

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes signalements</title>
     <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="menu">
      <a href="index.php">Accueil</a>
    </div>
    <h1>Vos signalements</h1>
  <div>
    <!--pour chaque signalement de signalements on affiche toutes les informations-->
    <?php foreach ($signalements as $signalement): ?>
      <article class="signalements">
          <h2 class="titre"><?= e($signalement['titre']) ?></h2>
      <div class="conteneur">
        <a><img src="/photos/<?= e($signalement['photo']) ?>" alt="<?= e($signalement['description']) ?>"></a>
        <h3 class="description"><?= e($signalement['description']) ?></h3>
       </div>
        <h3 class="statut"><?= e($signalement['statut']) ?></h3>
        <p class="lieu"><strong><?= e($signalement['lieu']) ?> · <?= e($signalement['categorie']) ?></strong></p>
        <p class="date"><strong> <?= date('d/m/Y', strtotime($signalement['cree_le'])) ?></strong></p>
        <form method="post">
          <!--Formulaire post pour la suppression avec un champ caché qui renvoie l'id du signalement pour les requêtes préparées-->
          <?= champsCsrf() ?>
          <input type="hidden" name="id" value="<?= (int) $signalement['id'] ?>">
          <button class="delete">Supprimer le signalement</button>
      </form>
      </article>
    <?php endforeach; ?>
  </div>
</body>
</html>
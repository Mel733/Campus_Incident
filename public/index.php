<?php
declare(strict_types=1);

require __DIR__ . '/../inc/config.php';   // la session, e(), le jeton CSRF et $pdo, la connexion à la base
require __DIR__ . '/../inc/auth.php';     // exigerConnexion(), deconnecter()

connectionExiger();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Campus Incident</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header id="menu">
        <h1 id="bienvenue">Bienvenue sur Campus Incident</h1>
        <form method="post" action="/deconnexion.php">
             <?= champsCsrf() ?>
          <button>Se déconnecter</button>
        </form>
    </header>
    <div id="conteneurMenu">
        <h2>Un incident dans votre campus ? <a href="signalement.php">Remplissez le formulaire</a></h2>
        <h2>Consultez vos signalements <a href="mes-signalements.php">juste ici</a></h2>
    </div>
</body>
</html>
<?php
declare(strict_types=1);

require __DIR__ . '/../inc/config.php';   
require __DIR__ . '/../inc/auth.php';     

connectionExiger(); //on exige la connexion si l'user n'est pas connecté
$flash =$_SESSION['flash'] ?? null; //récupère dans une variable le message flash s'il existe sinon null
unset($_SESSION['flash']); //on l'enlève après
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
    <?php if ($flash !== null): ?><p class="flash"><?= e($flash) ?></p><?php endif; ?>
    <header id="menu">
        <h1 id="bienvenue">Bienvenue sur Campus Incident</h1>
        <form method="post" action="/deconnexion.php">
            <!--Champ caché du csrf-->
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
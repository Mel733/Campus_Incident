<?php
declare(strict_types=1);

require __DIR__.'/../inc/config.php';
require __DIR__.'/../inc/auth.php';

if(membreConnecter()!==null){
    header('Location:/index.php');
    exit;
}

$email = "";
$erreur ="";

if($_SERVER['REQUEST_METHOD']==='POST'){
    verficationCsrf();
    $email = trim($_POST["email"]??'');
    $mdp = $_POST['mdp'] ?? '';

    $requete =$pdo->prepare('SELECT id, prenom, mot_de_passe FROM membre WHERE email = :email');
    $requete->execute(['email'=>$email]);
    $membre = $requete->fetch();


    if($membre !==false && password_verify($mdp, $membre['mot_de_passe'])){
        seConnecter($membre);
        $_SESSION['flash'] = "Bienvenue, {$membre['prenom']}";
        header('Location:/index.php');
        exit;
    }

    $erreur = "Votre mot de passe ou email est incorrect";
    http_response_code(422);

}

$flash =$_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!doctype html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>Connexion à votre compte</title>
        <link rel="stylesheet" href="/style.css">
    </head>
    <body>
        <h1 id="titreConnexion">Bienvenue sur Campus Incident, pour signaler veuillez vous connecter</h1>
          <?php if ($flash !== null): ?><p class="flash"><?= e($flash) ?></p><?php endif; ?>
        <form method="post" class="formulaire connexion">
            <?= champsCsrf() ?>
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email">
            
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" autocomplete="current-password">
            <?php if($erreur !== ''): ?> <p class="erreur"><?= e($erreur) ?></p><?php endif;?>
                <button>Connexion</button>
        </form>    
        <p>Pas encore de compte ? <a href="/inscription.php">Créer votre compte ici</a></p>
    </body>
</html>
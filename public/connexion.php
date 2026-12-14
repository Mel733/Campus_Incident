<?php
declare(strict_types=1);

require __DIR__.'/../inc/config.php';
require __DIR__.'/../inc/auth.php';
//on indique qu'on a besoin de ces deux fichiers

if(membreConnecter()!==null){ //si le résultat n'est pas null, donc connecté
    header('Location:/index.php'); //on le renvoie à la page d'accueil
    exit; 
}

$email = ""; //variable vide
$erreur ="";

if($_SERVER['REQUEST_METHOD']==='POST'){ //si la méthode est un post
    verificationCsrf(); //on appelle la fonction qui vérifie le csrf
    $email = trim($_POST["email"]??''); //on nettoie l'email
    $mdp = $_POST['mdp'] ?? '';

    $requete =$pdo->prepare('SELECT id, prenom, mot_de_passe FROM membre WHERE email = :email');
    //requête sql préparée qui sélectionne les colonnes de la table membre où l'email correspond à l'email entré
    $requete->execute(['email'=>$email]); //on exécute avec la variable email
    $membre = $requete->fetch(); //on récupère la ligne trouvée et on l'affecte dans une variable membre


    if($membre !==false && password_verify($mdp, $membre['mot_de_passe'])){ //si le membre n'est pas false et que le mdp rentré correspond avec le mdp dans la bdd
        seConnecter($membre); //on appelle la fonction seConnecter
        $_SESSION['flash'] = "Bienvenue, {$membre['prenom']}"; //message flash
        header('Location:/index.php'); //on dirige l'user dans l'index.php
        exit; //fin script
    }

    $erreur = "Votre mot de passe ou email est incorrect"; //sinon message erreur
    http_response_code(422); //erreur 422

}

$flash =$_SESSION['flash'] ?? null; //récupère dans une variable le message flash s'il existe sinon null
unset($_SESSION['flash']); //on l'enlève après
?>

<!doctype html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>Connexion à votre compte</title>
        <link rel="stylesheet" href="/style.css">
    </head>
    <body>
         <!--toutes les valeurs ont la fonction e() pour qu'elles soient comprises comme du texte -->
        <h1 id="titreConnexion">Bienvenue sur Campus Incident, pour signaler, veuillez vous connecter</h1>
         <!--Si c'est pas nul on affiche le message-->
          <?php if ($flash !== null): ?><p class="flash"><?= e($flash) ?></p><?php endif; ?>
        <form method="post" class="formulaire connexion">
         <!--Affiche le champ caché avec la fonction champsCsrf-->
            <?= champsCsrf() ?>
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email">
            
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" autocomplete="current-password">
            <!--Affiche l'erreur-->
            <?php if($erreur !== ''): ?> <p class="erreur"><?= e($erreur) ?></p><?php endif;?>
                <button>Connexion</button>
        </form>    
        <p>Pas encore de compte ? <a href="/inscription.php">Créez votre compte ici</a></p>
    </body>
</html>
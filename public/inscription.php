<?php
declare(strict_types=1);

require __DIR__.'/../inc/config.php';

$saisie = ['prenom'=>'', 'email'=>'']; //tableau associatif avec valeurs vide
$erreurs = [];//tableau vide

if($_SERVER['REQUEST_METHOD']==='POST'){
    verificationCsrf();

    $saisie = [
        'prenom' => trim($_POST['prenom'] ?? ''),//on remplit le tableau avec les valeurs entrées
        'email'=> trim($_POST['email']??''),
    ];

    $mdp = $_POST['mdp'] ??''; //les deux mdp qui doivent correspondre
    $confirmationMDP = $_POST['confirmationMDP'] ?? '';

    if($saisie['prenom']===''|| mb_strlen($saisie['prenom'])>60){ //si c'est vide ou > 60 caractères
        $erreurs['prenom'] ="Vous devez indiquer un prénom avec maximum de 60 caractères"; //on l'ajoute dans le tableau erreur
    }

    if(filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)===false ||mb_strlen($saisie['email'])>180){
        //pareil mais si l'email est invalide ou >180 caractères
        $erreurs['email']="Email invalide, votre email doit contenir maximum 180 caractères";
    }

    if(mb_strlen($mdp)<12){
        //si le mdp est <12 caractères
        $erreurs['mdp'] = "Votre mot de passe doit contenir minimum 12 caractères";
    } elseif(strlen($mdp)>72){
        //si > 72 octets
        $erreurs['mdp'] = "Trop long, votre mot de passe ne doit pas dépasser 72 octets";
    } elseif($confirmationMDP !== $mdp){
        //si les deux mdp ne correspondent pas
        $erreurs['confirmationMDP'] = 'Les deux mots de passe ne correspondent pas';
    }


    if(!isset($erreurs['email'])){
        //Si pas d'erreur niveau mail
        $requete =$pdo->prepare('SELECT id FROM membre WHERE email = :email ');
        //on fait une requête sql où on cherche une ligne avec l'email
        $requete->execute(['email'=> $saisie['email']]); //On l'exécute avec l'email saisi
        if($requete->fetch()!== false){ //si c'est pas false
            $erreurs['email'] = "Cette adresse est déjà liée à un compte"; //erreur, un compte déjà lié
        }
    }
    if($erreurs === []){ //si le tableau est vide
    $hachage = password_hash($mdp, PASSWORD_DEFAULT);
    //on hache le mdp et on range dans une variable
    $requete = $pdo->prepare('INSERT INTO membre(prenom, email, mot_de_passe) VALUES(:prenom, :email, :mdp)');
    //on prépare une requête pour ajouter le nouveau compte
    $requete->execute(['prenom'=>$saisie['prenom'], 'email'=> $saisie['email'], 'mdp'=>$hachage]);
    //on l'exécute avec les données saisies et le hachage
    $_SESSION['flash'] = 'Votre compte a été créé : Vous pouvez vous connecter';
    //message flash
    header('Location:/connexion.php');
    //redirection pour se connecter
    exit;
}
http_response_code(422); //sinon erreur 422
}



?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer votre compte</title>
     <link rel="stylesheet" href="/style.css">
</head>
<body>
    <h1 id="titreInscription">Création de votre compte Campus Incident</h1>
    <form method="post" class="formulaire inscription">
      <?= champsCsrf() ?>
      <label for="prenom">Votre prénom</label>
      <input id="prenom" name="prenom" value="<?= e($saisie['prenom']) ?>"autocomplete="given-name">
      <?php if(isset($erreurs['prenom'])): ?><p class="erreur"><?=  e($erreurs['prenom']) ?></p><?php endif; ?>

       <label for="email">Votre email</label>
       <input id="email" name="email" value="<?= e($saisie['email']) ?>" autocomplete="email">
       <?php if(isset($erreurs['email'])): ?><p class="erreur"><?= e($erreurs['email']) ?></p> <?php endif; ?>
        
        <label for="mdp">Votre mot de passe (12 caractères minimum)</label>
        <input type="password" id="mdp" name="mdp" autocomplete="new-password">
        <?php if(isset($erreurs['mdp'])) : ?><p class="erreur"><?= e($erreurs['mdp']) ?></p><?php endif; ?>

        <label for="confirmationMDP">Veuillez confirmer votre mot de passe</label>
        <input type="password" id="confirmationMDP" name="confirmationMDP" autocomplete="new-password">
         <?php if(isset($erreurs['confirmationMDP'])) : ?><p class="erreur"><?= e($erreurs['confirmationMDP']) ?></p><?php endif; ?>
         
            <button>Créer votre compte</button>
    </form>
    <p>Vous avez déjà un compte ? <a href="connexion.php">Connectez-vous</a></p>
</body>
</html>
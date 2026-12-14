<?php
declare(strict_types=1);

require __DIR__.'/../inc/config.php';

$saisie = ['prenom'=>'', 'email'=>''];
$erreurs = [];

if($_SERVER['REQUEST_METHOD']==='POST'){
    verficationCsrf();

    $saisie = [
        'prenom' => trim($_POST['prenom'] ?? ''),
        'email'=> trim($_POST['email']??''),
    ];

    $mdp = $_POST['mdp'] ??'';
    $confirmationMDP = $_POST['confirmationMDP'] ?? '';

    if($saisie['prenom']===''|| mb_strlen($saisie['prenom'])>60){
        $erreurs['prenom'] ="Vous devez indiquez avec maximum de 60 caractères";
    }

    if(filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)===false ||mb_strlen($saisie['email'])>180){
        $erreurs['email']="Email invalide, votre email doit contenir maximum 180 caracteres";
    }

    if(mb_strlen($mdp)<12){
        $erreurs['mdp'] = "Votre mot de passe doit contenir minimum 12 caracteres";
    } elseif(strlen($mdp)>72){
        $erreurs['mdp'] = "Trop long, votre mot de passe ne doit pas dépasser 72 octects";
    } elseif($confirmationMDP !== $mdp){
        $erreurs['confirmationMDP'] = 'Les deux mots de passes ne correspondent pas';
    }


    if(!isset($erreurs['email'])){
        $requete =$pdo->prepare('SELECT id FROM membre WHERE email = :email ');
        $requete->execute(['email'=> $saisie['email']]);
        if($requete->fetch()!== false){
            $erreurs['email'] = "Cette adress a déja lié a un compte";
        }
    }
    if($erreurs === []){
    $hachage = password_hash($mdp, PASSWORD_DEFAULT);
    $requete = $pdo->prepare('INSERT INTO membre(prenom, email, mot_de_passe) VALUES(:prenom, :email, :mdp)');
    $requete->execute(['prenom'=>$saisie['prenom'], 'email'=> $saisie['email'], 'mdp'=>$hachage]);
    $_SESSION['flash'] = 'Votre compte a été créer : Vous pouvez vous connecter';
    header('Location:/connexion.php');
    exit;
}
http_response_code(422);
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
    <h1 id="titreInscription">Création de votre compte campus Incident</h1>
    <form method="post" class="formulaire inscription">
      <?= champsCsrf() ?>
      <label for="prenom">Votre Prénom</label>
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
    <p>Vous avez déjà un compte ? <a href="connexion.php">Connectez vous</a></p>
</body>
</html>
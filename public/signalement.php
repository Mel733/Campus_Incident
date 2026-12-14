<?php
declare(strict_types=1);

require __DIR__.'/../inc/config.php';
require __DIR__.'/../inc/auth.php';
require __DIR__.'/../inc/categories.php';
require __DIR__ . '/../inc/image.php';
require __DIR__ . '/../inc/mail.php';
$membre = connectionExiger();


$saisie = ['titre'=>'', 'lieu'=>'', 'categorie'=>'','description'=> '']; //tableau associatif avec valeurs vides
$erreurs = [];

if($_SERVER['REQUEST_METHOD']==='POST'){
    verificationCsrf();

    $saisie = [ //nettoyage saisie
        'titre' => trim($_POST['titre'] ?? ''),
        'description'=> trim($_POST['description']??''),
        'lieu'=>trim($_POST['lieu']??''),
        'categorie'=>trim($_POST['categorie']?? ''),
    ];
     $fichier = $_FILES['photo'] ?? null; // la variable reçoit les informations de la photo

    if($saisie['titre']===''|| mb_strlen($saisie['titre'])>100){
        //si le titre est vide ou dépasse les 100 caractères
        $erreurs['titre'] ="Vous devez indiquer un titre avec maximum de 100 caractères";
    }

    if($saisie['lieu']===''){
        $erreurs['lieu'] ="Vous devez indiquer un lieu";
    }

    if($saisie['categorie']===''){
        $erreurs['categorie'] ="Vous devez indiquer une catégorie";
    }

    if($saisie['description']==='' || mb_strlen($saisie['description'])<50){
        $erreurs['description'] ="Vous devez indiquer une description, d'un minimum de 50 caractères";
    }

     // Le visiteur peut modifier la liste avec l'inspecteur du navigateur : on revérifie toujours.
    if (!in_array($saisie['lieu'], lieux, true)) {
        //doit choisir un lieu dans la liste d'options
        $erreurs['lieu'] = 'Choisissez un lieu dans la liste';
    }
    if (!in_array($saisie['categorie'], categories, true)) {
        //pareil mais pour catégorie
        $erreurs['categorie'] = 'Choisissez une catégorie dans la liste';
    }

    $erreurPhoto = verifierImage($fichier);   // '' si l'image est acceptable
    if ($erreurPhoto !== '') {
        $erreurs['photo'] = $erreurPhoto;
    }
    

    if($erreurs === []){


     $nom = stockerImage($fichier, __DIR__ . '/photos');                // ex. 3f9a1c07b2e4d685.jpg

        // La miniature porte le même nom, précédé de « mini- », et toujours en .jpg.
        // pathinfo: le nom sans son extension (3f9a1c07b2e4d685).
        $mini = 'mini-' . pathinfo($nom, PATHINFO_FILENAME) . '.jpg';      // ex. mini-3f9a1c07b2e4d685.jpg
        // 400 : la largeur de la miniature, en pixels
        miniature(__DIR__ . '/photos/' . $nom, __DIR__ . '/photos/' . $mini, 400);

  
    $requete = $pdo->prepare('INSERT INTO signalement(titre, lieu, categorie, description, photo, membre_id) VALUES(:titre, :lieu, :categorie, :description, :photo, :membre_id)');
    //on prépare l'ajout d'un signalement
    $signalement = [ //on donne toutes les valeurs pour l'email
    'titre' => $saisie['titre'],
    'lieu' => $saisie['lieu'],
    'cree_le' => date('d/m/Y'),
    'categorie' => $saisie['categorie'],
    'description' => $saisie['description'],
    'photo'=>$mini,
   
];
    $requete->execute(['titre'=>$saisie['titre'], 'lieu'=> $saisie['lieu'], 'categorie'=>$saisie['categorie'], 'description'=>$saisie['description'], 'photo'=>$mini, 'membre_id'=>$membre['id']]);
    //on exécute
    ob_start(); //on commence à capturer l'affichage
    require __DIR__ . '/../inc/modele-mail.php';
    $html = ob_get_clean(); //récupère ce qui a été capturé
    envoyerMailHTML('service.technique@campus.com', 'Un nouveau signalement', $html);
    //on envoie le mail
    $_SESSION['flash'] = 'Votre signalement a bien été créé';
    //flash
    header('Location:/mes-signalements.php');
    //redirection
    exit;
}
 http_response_code(422);
}

$flash =$_SESSION['flash'] ?? null; //récupère dans une variable le message flash s'il existe sinon null
unset($_SESSION['flash']); //on l'enlève après

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déclarer l'incident</title>
     <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="menu">
      <a href="index.php">Accueil</a>
    </div>
    <h1>Déclarer l'incident rencontré</h1>
      <?php if ($flash !== null): ?><p class="flash"><?= e($flash) ?></p><?php endif; ?>
    <form method="post" class="formulaire" enctype="multipart/form-data">
      <?= champsCsrf() ?>
      <label for="titre">Titre</label>
      <input id="titre" name="titre" value="<?= e($saisie['titre']) ?>"autocomplete="given-titre">
      <?php if(isset($erreurs['titre'])): ?><p class="erreur"><?=  e($erreurs['titre']) ?></p><?php endif; ?>
       
         <label for="lieu">Trouvé où ?</label>
    <select id="lieu" name="lieu">
      <option value="">Choisir…</option>
      <!--pour chaque lieu du tableau lieux dans categories.php-->
      <?php foreach (lieux as $lieu): ?>
        <option <?= $lieu === $saisie['lieu'] ? 'selected' : '' ?>><?= e($lieu) ?></option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($erreurs['lieu'])): ?><p class="erreur"><?= e($erreurs['lieu']) ?></p><?php endif; ?>
     

            
         <label for="categorie"> Catégorie</label>
    <select id="categorie" name="categorie">
      <option value="">Choisir…</option>
        <?php foreach (categories as $categorie): ?>
        <option <?= $categorie === $saisie['categorie'] ? 'selected' : '' ?>><?= e($categorie) ?></option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($erreurs['categorie'])): ?><p class="erreur"><?= e($erreurs['categorie']) ?></p><?php endif; ?>
     
           <label for="photo">Photo (JPEG ou PNG, 2 Mo maximum)</label>
    <input type="file" id="photo" name="photo" accept="image/jpeg, image/png">
    <?php if (isset($erreurs['photo'])): ?><p class="erreur"><?= e($erreurs['photo']) ?></p><?php endif; ?>
     
        <label for="description">Description</label>
    <textarea id="description" name="description" ><?= e($saisie['description']) ?></textarea>
     <?php if(isset($erreurs['description'])): ?><p class="erreur"><?=  e($erreurs['description']) ?></p><?php endif; ?>
       
            <button>Créer le signalement</button>
    </form>
</body>
</html>
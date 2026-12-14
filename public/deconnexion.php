<?php
declare(strict_types=1);

require __DIR__.'/../inc/outils.php';
require __DIR__.'/../inc/auth.php';
//on dit que ce fichier va avoir besoin de ces deux fichiers

verificationCsrf(); //on appelle la fonction pour vérifier le csrf

deconnecter(); //on appelle la fonction deconnecter

$_SESSION['flash'] = "Vous êtes déconnecté"; //message flash
header ('Location: /connexion.php'); // on redirige l'user
exit; // fin script
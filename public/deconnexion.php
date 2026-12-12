<?php
declare(strict_types=1);

require __DIR__.'/../inc/outils.php';
require __DIR__.'/../inc/auth.php';

verficationCsrf();

deconnecter();

$_SESSION['flash'] = "Vous êtes déconnecté";
header ('Location : /connexion.php');
exit;

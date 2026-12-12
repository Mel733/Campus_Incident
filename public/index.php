<?php
declare(strict_types=1);

require __DIR__ . '/../inc/config.php';   // la session, e(), le jeton CSRF et $pdo, la connexion à la base
require __DIR__ . '/../inc/auth.php';     // exigerConnexion(), deconnecter()

header('Location'.(membreConnecter() !== null ? '/mes-signalements.php' : '/connexion.php'));
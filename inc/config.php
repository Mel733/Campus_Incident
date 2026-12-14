<?php 
declare(strict_types=1);

require __DIR__. '/outils.php';
//le fichier a besoin de l'outils.php

$fichierEnv = parse_ini_file(dirname(__DIR__). '/.env', false, INI_SCANNER_RAW);
//la variable recois le contenu du ficher .env

if($fichierEnv===false){
    //s'il est introuvable ou mal écrit
    throw new RuntimeException("Fichier .env mal écrit ou introuvable"); //erreur
}

foreach(["DB_HOST", "DB_PORT", "DB_NAME", "DB_USER", "DB_PASS"] as $cle){ //on parcourt le tableau des clé attendues
    if(!isset($fichierEnv[$cle])){ //si la clé n'est pas dans le fichier
        throw new RuntimeException("La clé $cle est manquante dans le fichier .env"); //erreur
    }
}

//on récupère les valeurs des variables pour établir la communication avec la BDD
$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $fichierEnv['DB_HOST'], $fichierEnv['DB_PORT'], $fichierEnv['DB_NAME']);
$pdo = new PDO($dsn, $fichierEnv["DB_USER"], $fichierEnv["DB_PASS"],[
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
]);
//on crée un objet PDO : les erreurs lancent des exceptions, les résultats sont des tableaux associatifs
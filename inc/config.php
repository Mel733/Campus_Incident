<?php 
declare(strict_types=1);

require __DIR__. '/outils.php';

$fichierEnv = parse_ini_file(dirname(__DIR__). '/.env', false, INI_SCANNER_RAW);

if($fichierEnv===false){
    throw new RuntimeException("Fichier .env mal écrit ou introuvable");
}

foreach(["DB_HOST", "DB_PORT", "DB_NAME", "DB_USER", "DB_PASS"] as $cle){
    if(!isset($fichierEnv[$cle])){
        throw new RuntimeException("La clé $cle est manquante dans le fichier .env");
    }
}

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $fichierEnv['DB_HOST'], $fichierEnv['DB_PORT'], $fichierEnv['DB_NAME']);
$pdo = new PDO($dsn, $fichierEnv["DB_USER"], $fichierEnv["DB_PASS"],[
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
]);
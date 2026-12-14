<?php
declare(strict_types=1);

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
//la session commence avec un cookie, ce cookie n'est pas envoyé avec un formulaire post d'un autre site


function e(?string $texte):string{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
    // on retourne le texte qui n'est pas compris comme du html, pour éviter les failles XSS
}

if(empty($_SESSION['csrf'])){
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    //si le csrf est vide on le crée dans la session
}

function champsCsrf():string{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
    //on retourne un champ de formulaire caché avec le csrf
}

function verificationCsrf():void{
    $recu = $_POST["csrf"] ?? '';
    //on reçoit le csrf ou une chaîne vide
    if(!is_string($recu)||!hash_equals($_SESSION['csrf'], $recu)){
        //si le reçu n'est pas un string ou que le csrf et le reçu ne correspondent pas
        http_response_code(403); //erreur 403
        exit("Requête refusée"); //fin script et requête refusée
    }
}
<?php
declare(strict_types=1);

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);


function e(?string $texte):string{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');

}

if(empty($_SESSION['csrf'])){
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function champsCsrf():string{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function verficationCsrf():void{
    $recu = $_POST["csrf"] ?? '';
    if(!is_string($recu)||!hash_equals($_SESSION['csrf'], $recu)){
        http_response_code(403);
        exit("Requête refusée");
    }
}
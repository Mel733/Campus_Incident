<?php
declare(strict_types=1);

use FontLib\Table\Type\head;

function membreConnecter(): ?array{
    return $_SESSION['membre'] ?? null;
}

function seConnecter(array $membre){
    session_regenerate_id(true);
    $_SESSION['membre'] = ["id"=>$membre['id'], 'prenom'=>$membre['prenom']];
}

function deconnecter():void{
  $_SESSION = [];
  session_regenerate_id(true);
}


function connectionExiger():array{
    $membre = membreConnecter();
    if($membre === null){
        $_SESSION['flash'] = "Vous devez vous connecter pour accéder au autres pages";
        header('Location: /connexion.php');
        exit;
    }
    return $membre;
}
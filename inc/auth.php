<?php
declare(strict_types=1);


function membreConnecter(): ?array{
    return $_SESSION['membre'] ?? null;
    //retourne le membre de la session s'il est connecté sinon null
}

function seConnecter(array $membre){
    session_regenerate_id(true);
    //on génère un nouvelle identifiant de session
    $_SESSION['membre'] = ["id"=>$membre['id'], 'prenom'=>$membre['prenom']];
    //le membre de la session, dans la table membre on lui affecte un id et prénom dans la table membre
}

function deconnecter():void{
  $_SESSION = [];
  //on vide la session
  session_regenerate_id(true);
   //on génère un nouvelle identifiant de session
}


function connectionExiger():array{
    $membre = membreConnecter();
    //la variable membre est affectée avec le résultat de la fonction
    if($membre === null){
        //si le membre n'est pas connecté
        $_SESSION['flash'] = "Vous devez vous connecter pour accéder aux autres pages";
        //message flash
        header('Location: /connexion.php');
        //on redirige l'user
        exit;
        //on arrête le script
    }
    return $membre;
    //on retourne le membre
}
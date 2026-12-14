<?php
declare(strict_types=1);

const nom_expediteur = 'Campus Incident'; //on affecte un nom d'expéditeur
const adresse_expediteur = 'ne-pas-repondre@campus.com'; //une adresse mail factice pour les test.

function envoyerMailHTML(string $a, string $sujet, string $html):bool{
    $entete = ["From"=>mb_encode_mimeheader(nom_expediteur, "UTF-8"). "<". adresse_expediteur.">",
    //on déclare l'entête avec les constantes précédentes
    'MIME-Version'=> '1.0', //on indique que le mail suit la norme MIME 1.0(MIME sert pour permettre d'envoyer du HTML et images)
    'Content-Type'=>'text/html; charset=UTF-8',]; //on indique que le texte sera du html avec un encodage pour les accents

    return mail($a, mb_encode_mimeheader($sujet, 'UTF-8'), $html, $entete); //on envoie le mail avec toutes les infos
}
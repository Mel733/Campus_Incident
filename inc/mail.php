<?php
declare(strict_types=1);

const nom_expediteur = 'Service Technique du campus';
const adresse_expediteur = 'service.technique@campus.com';

function envoyerMailHTML(string $a, string $sujet, string $html):bool{
    $entete = ["From"=>mb_encode_mimeheader(nom_expediteur, "UTF-8"). "<". adresse_expediteur.">",
    'MIME_Version'=> '1.0',
    'Content-Type'=>'text/html; charset=UTF-8',];

    return mail($a, mb_encode_mimeheader($sujet, 'UTF-8'), $html, $entete);
}
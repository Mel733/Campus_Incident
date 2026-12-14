<?php
declare(strict_types=1);

const types_image = ['image/jpeg'=>'jpg', 'image/png'=>'png']; //type autorisé
const taill_Max = 2 * 1024 * 1024; //taille maximale

function verifierImage(?array $fichier): string{ 
    if($fichier === null || $fichier['error']===UPLOAD_ERR_NO_FILE){ //si aucun fichier n'a été envoyé
        return 'Choisissez une image';
    }

    if($fichier['error'] !== UPLOAD_ERR_OK){ //si l'envoi n'a pas marché
        return "L'envoi a échoué, peut-être votre image est trop lourde";

    }

    if($fichier['size']>taill_Max){ //si la taille dépasse la taille max
        return "L'image ne doit pas dépasser 2 Mo";
    }

    $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']); //on vérifie le type de l'image avec finfo

    if(!isset(types_image[$type])){ //si son type n'est pas dans la liste
        return 'Seuls les formats JPEG et PNG sont acceptés'; //format non autorisé
    }
    return ''; //on retourne une chaîne vide, pas d'erreur
}



function stockerImage(array $fichier, string $dossier) : string{
   $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);//on prend le type réel de l'image

   $nom = bin2hex(random_bytes(8)). '.'. types_image[$type];//on lui donne un nom aléatoire en octets puis en hexa

   if(!move_uploaded_file($fichier['tmp_name'], $dossier. '/'. $nom)){ //si on ne peut pas ranger le fichier dans le dossier
      throw new RuntimeException("Impossible de ranger l'image dans $dossier");//erreur
   }
   return $nom; //on retourne le nom du fichier
}


function miniature(string $source, string $cible, int $largeur): void{
    $image = imagecreatefromstring(file_get_contents($source)); //on charge l'image source en mémoire
    $mini = imagescale($image, $largeur); //on créer une copie rediensionné
    imagejpeg($mini, $cible, 80); //on enregistre $mini au format JPEG dans le fichier $cible, avec une qualité de 80(Plus elle est haute, plus l'image est nette et le fichier lourd.)
}
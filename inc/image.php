<?php
declare(strict_types=1);

const types_image = ['image/jpeg'=>'jpg', 'image/png'=>'png'];
const taill_Max = 2 * 1024 * 1024;

function verifierImage(?array $fichier): string{
    if($fichier === null || $fichier['error']===UPLOAD_ERR_NO_FILE){
        return 'Choisissez une image';
    }

    if($fichier['error'] !== UPLOAD_ERR_OK){
        return "L'envoie à échouer, peut etre votre image st trop lourde";

    }

    if($fichier['size']>taill_Max){
        return "L'image ne doit pas dépasser 2 Mo";
    }

    $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);

    if(!isset(types_image[$type])){
        return 'Seule les format JPEG et PNG sont acceptés';
    }
    return '';
}



function stockerImage(array $fichier, string $dossier) : string{
   $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);

   $nom = bin2hex(random_bytes(8)). '.'. types_image[$type];

   if(!move_uploaded_file($fichier['tmp_name'], $dossier. '/'. $nom)){
      throw new RuntimeException("Impossible de ranger l'image dans $dossier");
   }
   return $nom;
}


function miniature(string $source, string $cible, int $largeur): void{
    $image = imagecreatefromstring(file_get_contents($source));
    $mini = imagescale($image, $largeur);
    imagejpeg($mini, $cible, 80);
}
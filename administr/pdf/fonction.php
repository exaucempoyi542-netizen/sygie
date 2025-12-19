<?php


 function convertirEnPng($sourceImagePath, $destinationImagePath){

	   // Obtenez les informations sur l'image
    $imageInfo = getimagesize($sourceImagePath);
    $mimeType = $imageInfo['mime'];

    // Créez une image à partir du fichier source selon son type
    switch ($mimeType) {
        case 'image/jpeg':
            $sourceImage = imagecreatefromjpeg($sourceImagePath);
            break;
        case 'image/gif':
            $sourceImage = imagecreatefromgif($sourceImagePath);
            break;
        case 'image/png':
            $sourceImage = imagecreatefrompng($sourceImagePath);
            break;
        default:
            die('Format d\'image non supporté.');
    }

    // Convertir et sauvegarder l'image au format PNG
    imagepng($sourceImage, $destinationImagePath);

    // Libérer la mémoire
    imagedestroy($sourceImage);
}



function redimensionnerImage($fichierSource, $largeur, $hauteur, $fichierDestination) {
    // Charger l'image source
    $imageSource = imagecreatefrompng($fichierSource);
    
    // Obtenir les dimensions de l'image source
    list($largeurSource, $hauteurSource) = getimagesize($fichierSource);
    
    // Créer une nouvelle image avec les dimensions souhaitées
    $imageDestination = imagecreatetruecolor($largeur, $hauteur);
    
    // Redimensionner l'image
    imagecopyresampled($imageDestination, $imageSource, 0, 0, 0, 0, $largeur, $hauteur, $largeurSource, $hauteurSource);
    
    // Sauvegarder l'image redimensionnée
    imagepng($imageDestination, $fichierDestination);
    
    // Libérer la mémoire
    imagedestroy($imageSource);
    imagedestroy($imageDestination);
}



  function setCookieValue($name, $value, $expire = 360000, $path = "/") {
    // $expire est en secondes, ici 3600 secondes = 1 heure
    setcookie($name, $value, time() + $expire, $path);
}



function getCookieValue($name) {
    if (isset($_COOKIE[$name])) {
        return $_COOKIE[$name];
    } else {
        return null;
    }
}


function retirerAccents($varMaChaine)
    {
      $search  = array('À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'à', 'á', 'â', 'ã', 'ä', 'å', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ð', 'ò', 'ó', 'ô', 'õ', 'ö', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ');
      //Préférez str_replace à strtr car strtr travaille directement sur les octets, ce qui pose problème en UTF-8
      $replace = array('A', 'A', 'A', 'A', 'A', 'A', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 'a', 'a', 'a', 'a', 'a', 'a', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y');

      $varMaChaine = str_replace($search, $replace, $varMaChaine);
      $maj=strtoupper($varMaChaine);
      return $maj; //On retourne le résultat
    }
    function retirerAccents2($varMaChaine)
    {
      $search  = array('À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'à', 'á', 'â', 'ã', 'ä', 'å', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ð', 'ò', 'ó', 'ô', 'õ', 'ö', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ');
      //Préférez str_replace à strtr car strtr travaille directement sur les octets, ce qui pose problème en UTF-8
      $replace = array('A', 'A', 'A', 'A', 'A', 'A', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 'a', 'a', 'a', 'a', 'a', 'a', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y');

      $varMaChaine = str_replace($search, $replace, $varMaChaine);
      $maj=strtoupper($varMaChaine);
      return $varMaChaine; //On retourne le résultat
    }

    
?>
<?php
require 'base.php';
require 'fonction.php';
$modele=$_GET['modele'];
$cycle=$_GET['cycle'];
$classe=$_GET['classe'];
$options=$_GET['options'];
$ecole=getLib($_GET['ecole'], "ecole");
$eleve="Chadrack MAYALA";
$matricule="MAY15487";
$detail="";
$sexe="M";
if ($options=="Aucune") {
	$detail=utf8_decode(strtoupper($cycle));
}else{
	$detail=utf8_decode(strtoupper($options));
}
$classe_str=utf8_decode($classe." ".$detail);
$lieu_date="Kinshasa 10 / 08 / 2008";
$annee_scolaire=date("Y")."-".date("Y")+1;
$nom_du_fichier="qrcode.png";
$donnee_a_coder=$matricule;
unlink($nom_du_fichier);// Suppression de l'ancien fichier qrcode 
require 'phpqrcode.php';
QRcode::png($donnee_a_coder, $nom_du_fichier);
if ($modele=="1") {
	
	echo '
	<style>
	.carte {
  width: 380px;
  background: white;
  border: 4px solid #006cbf;
  position: relative;
  #padding: 15px;
  margin: 30px auto;
  box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

.entete {
  background-color: #007bff;
      color: white;
      text-align: center;
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 270px;
  padding-bottom: 20px;
  padding-top: 20px;
}

.entete h1 {
  font-size: 18px;
   color: white;
  text-align: center;
  flex-grow: 1;
  margin: 0;

}

.logo-gauche, .logo-droite {
  width: 50px;
  height: 50px;
}

.photo {
  display: flex;
  justify-content: center;
  margin-top: 10px;
}

.photo img {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  border: 3px solid #006cbf;
}

h2 {
  text-align: center;
  margin: 10px 0 0 0;
  font-size: 20px;
}

.id {
  background: red;
  color: white;
  text-align: center;
  font-weight: bold;
  margin: 5px 0 10px;
  padding: 5px;
  font-size: 16px;
  width: 250px;
  border-top-left-radius: 0;
  border-top-right-radius: 20px ;
}

.infos p {
  margin: 4px 0;
  font-size: 14px;
  padding-left: 35px;
  padding-right: 5px;
}

.numero {
  text-align: center;
  border: 2px dashed black;
  margin: 15px 0;
  font-weight: bold;
  padding: 5px;
  width: 300px;
}

.qr {
  display: flex;
  justify-content: center;
  margin-top: 10px;
}

.qr img {
  width: 100px;
  height: 100px;
}

.vertical {
  #position: absolute;
  #left: -60px;
  top: 50%;
  transform: rotate(-90deg);
transform-origin: left top;
  font-size: 16px;
  font-weight: bold;
  color: white;
  background: #006cbf;
  padding: 5px 10px;
}

.img-entete {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  border: 3px solid #006cbf;
}
.ligne{
  width: 100%;
  }
	</style>

	<div class="col-md-4">

      <div class="carte">
    <center>
      <div style="display:flex;">
  <img class="img-entete" src="min.jfif" class="logo-gauche" />
    <div class="entete">
    
      <h1>COLLEGE IMMACULE</h1>
     
    </div>
    <img class="img-entete" src="ecole.jpeg" class="logo-droite" />
  </div>
</center>
    <div class="photo">
      <img src="sujet.jpg" alt="Élève">
    </div>

    <h2>KALALA ORNELLA</h2>
    <center>
    <div class="id">ID: KAO7608</div>
    </center>

    <div class="infos">

      <p><strong>Classe :</strong> 3<sup>ème</sup> Maternelle A</p>
      <p><strong>Adresse :</strong>  45, avenue Kimwenza, Kinshasa - Mont-ngafula</p>
      <p><strong>Téléphone :</strong> +<sup>243</sup> 81 20 98 654</p>
    </div>

<center>
    <div class="numero">
      CARTE D’ÉLÈVE N°00001
    </div>
</center>
    <div class="qr">
      <img src="qrcode.png" alt="QR Code">
    </div>

    <div class="vertical">
      CARTE D\'ÉLÈVE 2025-2026
    </div>
<img class="ligne" src="lignecouleur.png">
  </div>

    </div>';
}
if ($modele=="2") {
        echo '
    <style>
    .photo {
      width: 80px;
      height: 80px;

border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
    }
    .card-elev {
      width: 480px;
     #height: auto;
      border-radius: 15px;
      overflow: hidden;
      color: #fff;
      font-weight: bold;
      margin-bottom:0px;

      

    }
.bg-pattern {
      
   background: 
    linear-gradient(to bottom right, rgba(25, 204, 64, 0.6), rgba(54, 9, 214, 0.6)),
    url(\'filigran.png\');
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center;

    }
     .qrcode {
      width: 60px;
      height: 60px;
    }
    </style>

    <div class="col-md-4">
      <div class="card card-elev bg-pattern text-left p-3">
      <div style="display:flex;">
        <img src="logo_min.jfif" class="photo mx-auto mb-3">
        <p class="text-center">MINISTERE DE L\'ENSEIGNEMENT <br> PRIMAIRE, SECONDAIRE ET  <br> TECHNIQUE</p>
        <img src="logo_ecole.png" class="photo mx-auto mb-3">
        </div>
        <div style="display:flex;">
        <p class="mb-1">NOMS : '.$eleve.' </p>
        <p class="mb-1" style="margin-left: 155px;"  class="text-right"> SEXE: '.$sexe.'</p>
        </div>
        <p class="mb-1">LIEU ET DATE: '.$lieu_date.'</p>
        <p class="mb-1">CLASSE : '.$classe_str.'</p>
<div style="display:flex;">
        <img src="'.$nom_du_fichier.'" class="qrcode">
        <p style=" margin-bottom:0px; text-align: left; margin-left: 5px;" class="text-left">Carte d\'élève N°: 001545 <br> Validité: '.$annee_scolaire.'</p>
        
 </div>
 <p style="margin-bottom:0px; font-size: 10px" class="text-center">'.strtoupper($ecole).'</p>
      </div>
    </div>';
}


if ($modele=="3") {
        echo '
    <style>
    .photo {
      width: 80px;
      height: 80px;

border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
    }
    .card-elev {
      width: 480px;
     #height: auto;
      border-radius: 15px;
      overflow: hidden;
      color: #fff;
      font-weight: bold;
      margin-bottom:0px;

      

    }
.bg-pattern {
      
   background: linear-gradient(135deg, #6f42c1, #b39ddb);

    }
     .qrcode {
      width: 60px;
      height: 60px;
    }
    </style>

    <div class="col-md-4">
      <div class="card card-elev bg-pattern text-left p-3">
      <div style="display:flex;">
        <img src="logo_min.jfif" class="photo mx-auto mb-3">
        <p class="text-center">MINISTERE DE L\'ENSEIGNEMENT <br> PRIMAIRE, SECONDAIRE ET  <br> TECHNIQUE</p>
        <img src="logo_ecole.png" class="photo mx-auto mb-3">
        </div>
        <div style="display:flex;">
        <p class="mb-1">NOMS : '.$eleve.' </p>
        <p class="mb-1" style="margin-left: 155px;"  class="text-right"> SEXE: '.$sexe.'</p>
        </div>
        <p class="mb-1">LIEU ET DATE: '.$lieu_date.'</p>
        <p class="mb-1">CLASSE : '.$classe_str.'</p>
<div style="display:flex;">
        <img src="'.$nom_du_fichier.'" class="qrcode">
        <p style=" margin-bottom:0px; text-align: left; margin-left: 5px;" class="text-left">Carte d\'élève N°: 001545 <br> Validité: '.$annee_scolaire.'</p>
        
 </div>
 <p style="margin-bottom:0px; font-size: 10px" class="text-center">'.strtoupper($ecole).'</p>
      </div>
    </div>';
}

if ($modele=="4") {
        echo '
    <style>
    .photo {
      width: 80px;
      height: 80px;

border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
    }
    .card-elev {
      width: 480px;
     #height: auto;
      border-radius: 15px;
      overflow: hidden;
      color: #fff;
      font-weight: bold;
      margin-bottom:0px;

      

    }
.bg-pattern {
      
   background: linear-gradient(135deg, #28a745, #a8e063);

    }
     .qrcode {
      width: 60px;
      height: 60px;
    }
    </style>

    <div class="col-md-4">
      <div class="card card-elev bg-pattern text-left p-3">
      <div style="display:flex;">
        <img src="logo_min.jfif" class="photo mx-auto mb-3">
        <p class="text-center">MINISTERE DE L\'ENSEIGNEMENT <br> PRIMAIRE, SECONDAIRE ET  <br> TECHNIQUE</p>
        <img src="logo_ecole.png" class="photo mx-auto mb-3">
        </div>
        <div style="display:flex;">
        <p class="mb-1">NOMS : '.$eleve.' </p>
        <p class="mb-1" style="margin-left: 155px;"  class="text-right"> SEXE: '.$sexe.'</p>
        </div>
        <p class="mb-1">LIEU ET DATE: '.$lieu_date.'</p>
        <p class="mb-1">CLASSE : '.$classe_str.'</p>
<div style="display:flex;">
        <img src="'.$nom_du_fichier.'" class="qrcode">
        <p style=" margin-bottom:0px; text-align: left; margin-left: 5px;" class="text-left">Carte d\'élève N°: 001545 <br> Validité: '.$annee_scolaire.'</p>
        
 </div>
 <p style="margin-bottom:0px; font-size: 10px" class="text-center">'.strtoupper($ecole).'</p>
      </div>
    </div>';
}


if ($modele=="5") {
        echo '
    <style>
    .photo {
      width: 80px;
      height: 80px;

border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
    }
    .card-elev {
      width: 480px;
     #height: auto;
      border-radius: 15px;
      overflow: hidden;
      color: #fff;
      font-weight: bold;
      margin-bottom:0px;

      

    }
.bg-pattern {
      
   background: linear-gradient(45deg, #1d3557, #457b9d);

    }
     .qrcode {
      width: 60px;
      height: 60px;
    }
    </style>

    <div class="col-md-4">
      <div class="card card-elev bg-pattern text-left p-3">
      <div style="display:flex;">
        <img src="logo_min.jfif" class="photo mx-auto mb-3">
        <p class="text-center">MINISTERE DE L\'ENSEIGNEMENT <br> PRIMAIRE, SECONDAIRE ET  <br> TECHNIQUE</p>
        <img src="logo_ecole.png" class="photo mx-auto mb-3">
        </div>
        <div style="display:flex;">
        <p class="mb-1">NOMS : '.$eleve.' </p>
        <p class="mb-1" style="margin-left: 155px;"  class="text-right"> SEXE: '.$sexe.'</p>
        </div>
        <p class="mb-1">LIEU ET DATE: '.$lieu_date.'</p>
        <p class="mb-1">CLASSE : '.$classe_str.'</p>
<div style="display:flex;">
        <img src="'.$nom_du_fichier.'" class="qrcode">
        <p style=" margin-bottom:0px; text-align: left; margin-left: 5px;" class="text-left">Carte d\'élève N°: 001545 <br> Validité: '.$annee_scolaire.'</p>
        
 </div>
 <p style="margin-bottom:0px; font-size: 10px" class="text-center">'.strtoupper($ecole).'</p>
      </div>
    </div>';
}

if ($modele=="6") {
        echo '
    <style>
    .photo {
      width: 80px;
      height: 80px;

border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
    }
    .card-elev {
      width: 480px;
     #height: auto;
      border-radius: 15px;
      overflow: hidden;
      color: #fff;
      font-weight: bold;
      margin-bottom:0px;

      

    }
.bg-pattern {
      
   background: linear-gradient(45deg, #e63946, #f1faee);

    }
     .qrcode {
      width: 60px;
      height: 60px;
    }
    </style>

    <div class="col-md-4">
      <div class="card card-elev bg-pattern text-left p-3">
      <div style="display:flex;">
        <img src="logo_min.jfif" class="photo mx-auto mb-3">
        <p class="text-center">MINISTERE DE L\'ENSEIGNEMENT <br> PRIMAIRE, SECONDAIRE ET  <br> TECHNIQUE</p>
        <img src="logo_ecole.png" class="photo mx-auto mb-3">
        </div>
        <div style="display:flex;">
        <p class="mb-1">NOMS : '.$eleve.' </p>
        <p class="mb-1" style="margin-left: 155px;"  class="text-right"> SEXE: '.$sexe.'</p>
        </div>
        <p class="mb-1">LIEU ET DATE: '.$lieu_date.'</p>
        <p class="mb-1">CLASSE : '.$classe_str.'</p>
<div style="display:flex;">
        <img src="'.$nom_du_fichier.'" class="qrcode">
        <p style=" margin-bottom:0px; text-align: left; margin-left: 5px;" class="text-left">Carte d\'élève N°: 001545 <br> Validité: '.$annee_scolaire.'</p>
        
 </div>
 <p style="margin-bottom:0px; font-size: 10px" class="text-center">'.strtoupper($ecole).'</p>
      </div>
    </div>';
}

if ($modele=="7") {
        echo '
    <style>
    .photo {
      width: 80px;
      height: 80px;

border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
    }
    .card-elev {
      width: 480px;
     #height: auto;
      border-radius: 15px;
      overflow: hidden;
      color: #fff;
      font-weight: bold;
      margin-bottom:0px;

      

    }
.bg-pattern {
      
   background: radial-gradient(circle at top left, #06d6a0, #118ab2);

    }
     .qrcode {
      width: 60px;
      height: 60px;
    }
    </style>

    <div class="col-md-4">
      <div class="card card-elev bg-pattern text-left p-3">
      <div style="display:flex;">
        <img src="logo_min.jfif" class="photo mx-auto mb-3">
        <p class="text-center">MINISTERE DE L\'ENSEIGNEMENT <br> PRIMAIRE, SECONDAIRE ET  <br> TECHNIQUE</p>
        <img src="logo_ecole.png" class="photo mx-auto mb-3">
        </div>
        <div style="display:flex;">
        <p class="mb-1">NOMS : '.$eleve.' </p>
        <p class="mb-1" style="margin-left: 155px;"  class="text-right"> SEXE: '.$sexe.'</p>
        </div>
        <p class="mb-1">LIEU ET DATE: '.$lieu_date.'</p>
        <p class="mb-1">CLASSE : '.$classe_str.'</p>
<div style="display:flex;">
        <img src="'.$nom_du_fichier.'" class="qrcode">
        <p style=" margin-bottom:0px; text-align: left; margin-left: 5px;" class="text-left">Carte d\'élève N°: 001545 <br> Validité: '.$annee_scolaire.'</p>
        
 </div>
 <p style="margin-bottom:0px; font-size: 10px" class="text-center">'.strtoupper($ecole).'</p>
      </div>
    </div>';
}

if ($modele=="8") {
        echo '
    <style>
    .photo {
      width: 80px;
      height: 80px;

border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
    }
    .card-elev {
      width: 480px;
     #height: auto;
      border-radius: 15px;
      overflow: hidden;
      color: #fff;
      font-weight: bold;
      margin-bottom:0px;

      

    }
.bg-pattern {
      
   background: repeating-linear-gradient(45deg, #2c3e50, #2c3e50 10px, #34495e 10px, #34495e 20px);

    }
     .qrcode {
      width: 60px;
      height: 60px;
    }
    </style>

    <div class="col-md-4">
      <div class="card card-elev bg-pattern text-left p-3">
      <div style="display:flex;">
        <img src="logo_min.jfif" class="photo mx-auto mb-3">
        <p class="text-center">MINISTERE DE L\'ENSEIGNEMENT <br> PRIMAIRE, SECONDAIRE ET  <br> TECHNIQUE</p>
        <img src="logo_ecole.png" class="photo mx-auto mb-3">
        </div>
        <div style="display:flex;">
        <p class="mb-1">NOMS : '.$eleve.' </p>
        <p class="mb-1" style="margin-left: 155px;"  class="text-right"> SEXE: '.$sexe.'</p>
        </div>
        <p class="mb-1">LIEU ET DATE: '.$lieu_date.'</p>
        <p class="mb-1">CLASSE : '.$classe_str.'</p>
<div style="display:flex;">
        <img src="'.$nom_du_fichier.'" class="qrcode">
        <p style=" margin-bottom:0px; text-align: left; margin-left: 5px;" class="text-left">Carte d\'élève N°: 001545 <br> Validité: '.$annee_scolaire.'</p>
        
 </div>
 <p style="margin-bottom:0px; font-size: 10px" class="text-center">'.strtoupper($ecole).'</p>
      </div>
    </div>';
}


if ($modele=="9") {
        echo '
    <style>
    .photo {
      width: 80px;
      height: 80px;

border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
    }
    .card-elev {
      width: 480px;
     #height: auto;
      border-radius: 15px;
      overflow: hidden;
      color: #fff;
      font-weight: bold;
      margin-bottom:0px;

      

    }
.bg-pattern {
      
   background: radial-gradient(circle at top left, #1f4037, #99f2c8);

    }
     .qrcode {
      width: 60px;
      height: 60px;
    }
    </style>

    <div class="col-md-4">
      <div class="card card-elev bg-pattern text-left p-3">
      <div style="display:flex;">
        <img src="logo_min.jfif" class="photo mx-auto mb-3">
        <p class="text-center">MINISTERE DE L\'ENSEIGNEMENT <br> PRIMAIRE, SECONDAIRE ET  <br> TECHNIQUE</p>
        <img src="logo_ecole.png" class="photo mx-auto mb-3">
        </div>
        <div style="display:flex;">
        <p class="mb-1">NOMS : '.$eleve.' </p>
        <p class="mb-1" style="margin-left: 155px;"  class="text-right"> SEXE: '.$sexe.'</p>
        </div>
        <p class="mb-1">LIEU ET DATE: '.$lieu_date.'</p>
        <p class="mb-1">CLASSE : '.$classe_str.'</p>
<div style="display:flex;">
        <img src="'.$nom_du_fichier.'" class="qrcode">
        <p style=" margin-bottom:0px; text-align: left; margin-left: 5px;" class="text-left">Carte d\'élève N°: 001545 <br> Validité: '.$annee_scolaire.'</p>
        
 </div>
 <p style="margin-bottom:0px; font-size: 10px" class="text-center">'.strtoupper($ecole).'</p>
      </div>
    </div>';
}

if ($modele=="10") {
        echo '
    <style>
    .photo {
      width: 80px;
      height: 80px;

border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
    }
    .card-elev {
      width: 480px;
     #height: auto;
      border-radius: 15px;
      overflow: hidden;
      color: #fff;
      font-weight: bold;
      margin-bottom:0px;

      

    }
.bg-pattern {
      
    background: linear-gradient(120deg, #f6d365 0%, #fda085 100%);

    }
     .qrcode {
      width: 60px;
      height: 60px;
    }
    </style>

    <div class="col-md-4">
      <div class="card card-elev bg-pattern text-left p-3">
      <div style="display:flex;">
        <img src="logo_min.jfif" class="photo mx-auto mb-3">
        <p class="text-center">MINISTERE DE L\'ENSEIGNEMENT <br> PRIMAIRE, SECONDAIRE ET  <br> TECHNIQUE</p>
        <img src="logo_ecole.png" class="photo mx-auto mb-3">
        </div>
        <div style="display:flex;">
        <p class="mb-1">NOMS : '.$eleve.' </p>
        <p class="mb-1" style="margin-left: 155px;"  class="text-right"> SEXE: '.$sexe.'</p>
        </div>
        <p class="mb-1">LIEU ET DATE: '.$lieu_date.'</p>
        <p class="mb-1">CLASSE : '.$classe_str.'</p>
<div style="display:flex;">
        <img src="'.$nom_du_fichier.'" class="qrcode">
        <p style=" margin-bottom:0px; text-align: left; margin-left: 5px;" class="text-left">Carte d\'élève N°: 001545 <br> Validité: '.$annee_scolaire.'</p>
        
 </div>
 <p style="margin-bottom:0px; font-size: 10px" class="text-center">'.strtoupper($ecole).'</p>
      </div>
    </div>';
}

if ($modele=="11") {
    
    echo '
    <style>
    .photo {
      width: 80px;
      height: 80px;

border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
    }
    .card-elev {
      width: 480px;
     #height: auto;
      border-radius: 15px;
      overflow: hidden;
      color: #fff;
      font-weight: bold;
      margin-bottom:0px;

      

    }
.bg-pattern {
      
    background: repeating-linear-gradient(45deg, #0077b6, #0077b6 10px, #0096c7 10px, #0096c7 20px);

    }
     .qrcode {
      width: 60px;
      height: 60px;
    }
    </style>

    <div class="col-md-4">
      <div class="card card-elev bg-pattern text-left p-3">
      <div style="display:flex;">
        <img src="logo_min.jfif" class="photo mx-auto mb-3">
        <p class="text-center">MINISTERE DE L\'ENSEIGNEMENT <br> PRIMAIRE, SECONDAIRE ET  <br> TECHNIQUE</p>
        <img src="logo_ecole.png" class="photo mx-auto mb-3">
        </div>
        <div style="display:flex;">
        <p class="mb-1">NOMS : '.$eleve.' </p>
        <p class="mb-1" style="margin-left: 155px;"  class="text-right"> SEXE: '.$sexe.'</p>
        </div>
        <p class="mb-1">LIEU ET DATE: '.$lieu_date.'</p>
        <p class="mb-1">CLASSE : '.$classe_str.'</p>
<div style="display:flex;">
        <img src="'.$nom_du_fichier.'" class="qrcode">
        <p style=" margin-bottom:0px; text-align: left; margin-left: 5px;" class="text-left">Carte d\'élève N°: 001545 <br> Validité: '.$annee_scolaire.'</p>
        
 </div>
 <p style="margin-bottom:0px; font-size: 10px" class="text-center">'.strtoupper($ecole).'</p>
      </div>
    </div>';
}
 ?>
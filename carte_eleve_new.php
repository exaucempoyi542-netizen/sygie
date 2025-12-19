<?php 
require 'base.php';
$cycle=$_GET['cycle_ecole'];
$options=$_GET['option_ecole'];
$section=$_GET['section_ecole'];
$classe=$_GET['classe_ecole'];
$ecole=$_GET['ecole'];
require 'fonction.php';
//require 'phpqrcode.php';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Cartes d'Élèves</title>
 <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
 <link href="print_carte.css" rel="stylesheet"> 
  
<link media="print" href="print_carte.css" rel="stylesheet">
</head>
<body>
 <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>-->
  <div class="a4-page">
    <div class="container-fluid">
      <div class="row">
        <!-- Carte 1 -->


        <?php
        $lib_options=$options;
        if ($options=="Aucune") {
          $lib_options="";
        }
$num=0;
         $req=$con->query("SELECT * FROM eleve WHERE ecole='$ecole' AND cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$options'");
        while ($data=$req->fetch_assoc()) {
          $num++;
$id_eleve=$data['id'];
/*$nom_du_fichier=$id_eleve.".png";          
QRcode::png($id_eleve, $nom_du_fichier);*/
$req_info=$con->query("SELECT * FROM info_elev WHERE id='$id_eleve'");
$req_photo_ecole=$con->query("SELECT * FROM photo WHERE id='$ecole'");
$photo_ecole=$req_photo_ecole->fetch_assoc();
$info=$req_info->fetch_assoc(); 

$adresse=$info['adresse']??"";
$tel=$info['tel']??"";
$file_ecole=$photo_ecole['logo']??"sf_sygie.png";
$url_file_ecole="sf_sygie.png";
if ($file_ecole!="sf_sygie.png") {
 $url_file_ecole="logo_ecole/".$file_ecole;
}

$req_photo_eleve=$con->query("SELECT * FROM photo WHERE id='$id_eleve'");
$photo_eleve=$req_photo_eleve->fetch_assoc();
$file_eleve=$photo_eleve['logo']??"sf_sygie.png";
$url_file_eleve="sf_sygie.png";
if ($file_eleve!="sf_sygie.png") {
 $url_file_eleve="photo_eleve/".$file_eleve;

}

$req_annee=$con->query("SELECT * FROM annee WHERE ecole='$ecole' AND statut='on'");
 $annee=$req_annee->fetch_assoc();

          ?>
        <div class="col-md-6 d-flex">
          <div  class="student-card">


      <div class="en-tete">
      <img src="filigran.png" class="logo-rdc">
      <div class="titre">
        <h3><?php echo strtoupper("Ministere de l’Education Nationale et ") ; ?><br><?php echo strtoupper("Nouvelle Citoyennete “EDU-NC”") ; ?></h3>
        <h2><?php echo strtoupper(getLib($ecole, 'ecole')) ; ?></h2>
      </div>
      <img src="<?php echo $url_file_ecole; ?>" class="logo-ecole">

    </div>

<strong class="id-eleve">ID: <?php echo $id_eleve; ?></strong>

    <div class="corps">
      <div class="photo">
        <img src="<?php echo $url_file_eleve; ?>" alt="Élève">
        <div class="info">
        <p class="numero">Carte d’élève N° 00<?php echo $num; ?></p>
        <p class="annee">Année: <?php echo $annee['lib'];?><br> Délivré le <?php echo date("d m Y"); ?></p>
        
      </div>
      </div>
      <div class="infos">
        <p><strong>Nom/Post-nom/Prénom:  </strong><br> <?php echo strtoupper($data['nom']); ?>  <?php echo strtoupper($data['post']); ?>  <?php echo strtoupper($data['prenom']); ?></p>
        
        <p><strong>Lieu et date de naissance:</strong><br> <?php echo strtoupper($data['lienais']); ?>  <?php echo formatDate($data['datnais']); ?></p>
       
        <p><strong>Classe/Option:</strong><br> <?php echo utf8_decode($classe); ?> <?php echo strtoupper($cycle); ?> <?php echo strtoupper($lib_options); ?></p>
        <p><strong>Adresse physique:</strong><br> <?php echo $tel; ?></p>
        <p><strong>Tél:</strong> <?php echo strtoupper($adresse); ?></p>
      </div>

      <div class="qrx">
        <img src="https://api.qrserver.com/v1/create-qr-code/?data=<?php echo $id_eleve; ?>&size=150x150" alt="QR Code">
      </div>
    </div>

    

    
            
          </div>
          
        </div>

       <?php
       
       //unlink('tr_'.$nom_du_fichier);
        }

       /* $req=$con->query("SELECT * FROM eleve WHERE ecole='$ecole' AND cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$options'");
        while ($data=$req->fetch_assoc()) {
          $id_eleve=$data['id'];
$nom_du_fichier=$id_eleve.".png";
unlink($nom_du_fichier);

}*/


         ?>

       


      </div>

      <!-- Tu peux dupliquer ce bloc row pour ajouter plus de cartes -->
    </div>
  </div>

<script>
  function generatePDF() {
    const element = document.querySelector('.a4-page'); // ton conteneur principal
    const options = {
      margin:       0,
      filename:     'cartes-eleves.pdf',
      image:        { type: 'jpeg', quality: 0.98},
      html2canvas:  { scale: 2},
      jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait'}
};
    html2pdf().set(options).from(element).save();
}
/*
function exportPDF(button) {
    const card = button.closest('.student-card');
    const options = {
      margin: 0,
      filename: 'carte-eleve.pdf',
      image: { type: 'jpeg', quality: 0.98},
      html2canvas: { scale: 1},
      jsPDF: { unit: 'mm', format: [100, 60], orientation: 'landscape'}
};
    html2pdf().set(options).from(card).save();
}*/
</script>
<!--<center>
  <button onclick="generatePDF()" class="btn btn-primary mb-3">Télécharger en PDF</button>
  </center>-->
</body>
</html>
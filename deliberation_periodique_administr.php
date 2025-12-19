
<?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
  require("base.php");
require("variable_administratif.php");
require 'fonction.php';
$cycle=addslashes($_GET['cycle']); 
  $classe=addslashes($_GET['classe']);
  $section=addslashes($_GET['section']);
  $options=addslashes($_GET['options']);
  $periode=addslashes($_GET['periode']);
  $periode_x=getP($periode);
$tb=getTrimestrex($periode, $cycle);


  ?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Déliberation périodique</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
   <style>
    /* Preloader full screen */
    #preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: #ffffff;
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
}

.spinner-border {
      width: 3rem;
      height: 3rem;
}

.preloader-text {
      margin-top: 1rem;
      font-weight: bold;
      color: #0d6efd;
      font-size: 1.2rem;
}

    body.loaded #preloader {
      display: none;
}
  </style>
</head>
<body>
  <!-- Preloader -->
  <div id="preloader">
    <div class="spinner-border text-primary" role="status">
      <span class="visually-hidden">Chargement...</span>
    </div>
    <div class="preloader-text">Chargement en cours...</div>
  </div>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="ecole_smenu_del_periode.php">TERMINER</a>
    </div>
  </nav>
  <h4 class="text-center mt-3">Déliberation périodique <?php //echo strtoupper(getTrimestre($periode, $cycle)) ; ?> <?php echo strtoupper(getPeriodeLib($periode)) ; ?></h4>


  <div style="overflow-x:auto;" class="w-100">

 
      
<table class="table table-striped table-bordered table-hover align-middle mt-4">
                    <thead>
                      <tr>
                        <th scope="col">Sous domaine</th>
                        <?php $req_sd=$con->query("SELECT DISTINCT sousdomaine FROM cours WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                        while ($sd=$req_sd->fetch_assoc()) {
                         $lib_sd=$sd['sousdomaine'];
                         $req_cforsd=$con->query("SELECT * FROM cours WHERE sousdomaine='$lib_sd' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                         $numc=0;
                         while ($cforsd=$req_cforsd->fetch_assoc()) {
                           $numc++;
                         }
                         if ($numc=="0") {
                          $numc="";
                         }
                       
                         ?>
                        <th colspan="<?php echo $numc;?>" scope="col"><?php
                        if ($sd['sousdomaine']=="Aucun") {
                          // code...
                        }else{



                         echo getLib($sd['sousdomaine'],"cours_sousdomaine");} ?>  </th>
                        
<?php  } ?>
                        <th scope="col"></th> 
                      </tr>
                    </thead>
                    <tbody>
                     
                       <tr>
                        
                        <td>Cours</td>
                           <?php $req_sd=$con->query("SELECT DISTINCT sousdomaine FROM cours WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                        while ($sd=$req_sd->fetch_assoc()) {
                         $lib_sd=$sd['sousdomaine'];
                         $req_cforsd=$con->query("SELECT * FROM cours WHERE sousdomaine='$lib_sd' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                         
                         while ($cforsd=$req_cforsd->fetch_assoc()) {
                           
                           ?>

                           <td style="transform: rotate(180deg); writing-mode: vertical-rl; text-align: center;" scope="col"><?php echo utf8_decode($cforsd['lib']); ?>  </td>
                           <?php
                         }
                         
                       
                         ?>
                        
                        
<?php  } ?>
                      
                        

                      </tr>


                      <tr>
                        
                        <td style="transform: rotate(180deg); writing-mode: vertical-rl; text-align: center;">Max</td>
                           <?php $req_sd=$con->query("SELECT DISTINCT sousdomaine FROM cours WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                        while ($sd=$req_sd->fetch_assoc()) {
                         $lib_sd=$sd['sousdomaine'];
                         $req_cforsd=$con->query("SELECT * FROM cours WHERE sousdomaine='$lib_sd' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                         
                         while ($cforsd=$req_cforsd->fetch_assoc()) {
                           
                           ?>

                           <td class="text-center" scope="col"><?php echo utf8_decode($cforsd['points']); ?>  </td>
                           <?php
                         }
                         
                       
                         ?>
                        
                        
<?php  } ?>
                      
                        

                      </tr>


<?php $req_eleve=$con->query("SELECT * FROM eleve WHERE  classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole' AND annee='$annee_encours'");
while ($eleve=$req_eleve->fetch_assoc()) {
  // code...

 ?>
                       <tr>
                        
                        <td ><?php echo $eleve['nom']; ?> <?php echo $eleve['post']; ?></td>
                           <?php $req_sd=$con->query("SELECT DISTINCT sousdomaine FROM cours WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                        while ($sd=$req_sd->fetch_assoc()) {
                         $lib_sd=$sd['sousdomaine'];
                         $req_cforsd=$con->query("SELECT * FROM cours WHERE sousdomaine='$lib_sd' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                         
                         while ($cforsd=$req_cforsd->fetch_assoc()) {
                           $id_cours=$cforsd['id'];
                           ?>

                        
                         <td class="text-center" scope="col">
                         
                           <input oninput="cote(this.value, '<?php echo $eleve["id"]; ?>', '<?php echo $periode_x; ?>', '<?php echo $tb; ?>', '<?php echo $id_cours; ?>')" value="<?php echo getPointObtenu($eleve["id"], $id_cours, $periode_x, $tb);?>" title="<?php echo $eleve['nom']; ?> <?php echo $eleve['post']; ?>" type="number" class="form-control"  style="width: 92px;"> </td>
                           <?php
                         }
                         
                       
                         ?>
                        
                        
<?php  } ?>
                      
                        

                      </tr>
                     
                   <?php } ?>  
                    </tbody>
                  </table>


</div>
    
<script>
  function cote(value, eleve, periode, table,cours) {
   

   var xhr = new XMLHttpRequest();
  xhr.open("POST", "script_cote.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.send("table=" + encodeURIComponent(table) + "&valeur=" + encodeURIComponent(value)+ "&eleve=" + encodeURIComponent(eleve)+ "&periode=" + encodeURIComponent(periode)+ "&cours=" + encodeURIComponent(cours));
 xhr.onload = function() {
    if (xhr.status === 200) {
      //alert("Réponse : " + xhr.responseText);
      // window.location.href='';
    }
  };


  }
</script>

  <footer class="bg-dark text-white text-center py-3">
    &copy; <?php echo date("Y"); ?> SYGIE. Tous droits réservés.
  </footer>

  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    // Attendre que tout soit chargé
    window.addEventListener("load", function () {
      document.body.classList.add("loaded");
});
  </script>
</body>
</html>

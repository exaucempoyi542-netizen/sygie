
<?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
  require("base.php");
require("variable_ecole.php");
$periode=!empty($_GET['periode']) ? trim($_GET['periode']) : '';
$trimestre=!empty($_GET['trimestre']) ? trim($_GET['trimestre']) : '';
$section=addslashes(!empty($_GET['section']) ? trim($_GET['section']) : '');
$cours=addslashes(!empty($_GET['cours']) ? trim($_GET['cours']) : '');
$classe=addslashes(!empty($_GET['classe']) ? trim($_GET['classe']) : '');
$option=addslashes(!empty($_GET['option']) ? trim($_GET['option']) : '');
$cycle=addslashes(!empty($_GET['cycle']) ? trim($_GET['cycle']) : '');
  ?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      Sygie
    </title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="rapport/assets/css/invoice.css" />
  </head>
  <body style="overflow-x:auto;" onload="window.print()">
    <section class="wrapper-invoice">
      <!-- switch mode rtl by adding class rtl on invoice class -->
      <div class="invoice">
        <div class="invoice-information">
          <p><b> Cycle</b> : <?php echo strtoupper($cycle);?> </p>
          <p><b>Classe </b>: <?php echo strtoupper($classe);?></p>
          <p><b>Trimestre / Semestre </b> :<?php //echo strtoupper($periode);?> <?php 
          $search= array('_','-');
          $replace=array(' ',' ');
          $build=str_replace($search, $replace, $trimestre);
          echo strtoupper($build);?></p>
          <p><b>Date </b> : Le <?php echo date("d m Y");?> </p>
        </div>
        <!-- logo brand invoice -->
        <div class="invoice-logo-brand">
          <!-- <h2>Tampsh.</h2> -->
          <img src="../logo_ecole/<?php echo $ecole_logo;?>" style="height: 80px; width: 80px; border-radius: 80px;" alt="" />
        </div>
        <!-- invoice head -->
        <div class="invoice-head">
          <div class="head client-info">
            <p><?php echo $nom_ecole;?></p>
            <p><?php echo $ecole_adresse;?></p>
            <p><?php echo $ecole_tel;?></p>
            <p><?php echo $ecole_artmin;?></p>
          </div>
          <div class="head client-data">
         
            <p>
               </p>
            <p><?php // echo $data_titulaire_classe['post']??"";?></p>
            
          </div>
        </div>
        <style>
       
        .vertical-text {
          padding: 17px;
          height: 90px;
            writing-mode: vertical-rl; /* Écrit de haut en bas */
            transform: rotate(180deg); /* Inverse le texte pour le rendre lisible */
        }
    </style>
        <!-- invoice body-->
       <center> <h4>
        GRILLE DE DELIBERATION  <i>N* <?php echo $id_ecole;?>/<?php echo date("Y");?>/<?php echo date("si");?></i>
        </h4></center>
        <div class="invoice-body">
          <center>
          <table class="table">
            <thead>
              
            
                <tr>
                <th></th>
                <th class="vertical-text">Noms</th>
                <?php $req_all_cours=$con->query("SELECT * FROM cours WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND ecole='$id_ecole' ORDER BY lib ASC ");
                        while ($data_all_cours=$req_all_cours->fetch_assoc()) {
                          # code...
                        
                         ?>

<th class="vertical-text"><?php echo $data_all_cours['lib']; ?></th>
                         <?php } ?>
               
            
</tr>
                 
                
            </thead>
            <tbody>
                
        
               
                 <tr>
                       
                      <td style="border-right: none;">
                        <strong>MAXIMA</strong>
                      </td>
                      <td style="border-left: none;"></td>
                        <?php $req_all_cours=$con->query("SELECT * FROM cours WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND ecole='$id_ecole' ORDER BY lib ASC ");
                        while ($data_all_cours=$req_all_cours->fetch_assoc()) {
                          # code...
                        
                         ?>
                        <td>
                        <strong>
                        <?php 
                        if ($periode=="examen") {
                          # code...
                          echo $data_all_cours['points']*2;
                        }else{
                          echo $data_all_cours['points'];
                        }
                         ?> </strong></td>
                        <?php } ?>
              </tr>
             <?php  
                      $req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND ecole='$id_ecole' ORDER BY nom ASC");
                      $num=1;
                      while ($data_all_users=$req_all_users->fetch_assoc()) {
                        // code...
                $id_eleve=addslashes($data_all_users['id']);

                      ?>

                      <tr>

                      <td><?php echo $num;?></td>
                      <td><?php echo $data_all_users['nom']; ?> <?php echo $data_all_users['post']; ?></td>
                  
                      <?php $req_all_cours=$con->query("SELECT * FROM cours WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND ecole='$id_ecole' ORDER BY lib ASC ");
                        while ($data_all_cours=$req_all_cours->fetch_assoc()) {
                          # code...
                          $id_cours=addslashes($data_all_cours["id"]);

                          $req_data=$con->query("SELECT * FROM $trimestre WHERE cours='$id_cours' AND eleve='$id_eleve' AND ecole='$id_ecole' AND annee='$annee_encours'");
                          $data=$req_data->fetch_assoc();
                        
                         ?>
                        <td>
                        <?php echo $data[$periode]??'0'; ?>
                         </td>

                        <?php } ?>
                        

                      </tr>
                      <?php $num++; }  ?>

            </tbody>
          </table></center>

          
         
           
        
        </div>
       

        

      </div>
    </section>

    <div class="copyright">
      <p>   </p>
    </div>

  </body>
</html>

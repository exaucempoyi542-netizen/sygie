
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
$datdeb=!empty($_GET['datdeb']) ? trim($_GET['datdeb']) : '';
$datfin=!empty($_GET['datfin']) ? trim($_GET['datfin']) : '';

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
  <body style="overflow-x:auto;" >
    <section class="wrapper-invoice">
      <!-- switch mode rtl by adding class rtl on invoice class -->
      <div class="invoice">
        <div class="invoice-information">
          <p><b> #</b> : <?php echo date("is");?> </p>
          <p><b>Type </b>: Caisse</p>
          <p><b>Date </b> :Le <?php echo date("d m Y");?> </p>
          <p><b>Période</b> :  <?php echo $datdeb;?> - <?php echo $datfin;?> </p>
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
        RAPPORT CAISSE <i>N* <?php echo $id_ecole;?>/<?php echo date("Y");?>/<?php echo date("si");?></i>
        </h4></center>
        <div class="invoice-body">
          <center>
          <table class="table">
            <thead>
              
            
                <tr>
                <th>#</th>
                <th>Noms</th>
                <th>Type</th>
                <th>Montant</th>
                <th>Motif</th>
                <th>Caisse</th>
                <th>Date</th>
               
            
</tr>
                 
                
            </thead>
            <tbody>
                
        
               <?php
               $cdf_entre=0;
               $cdf_sortie=0;
               $usd_entre=0;
               $usd_sortie=0;
               $req=$con->query("SELECT * FROM caisse WHERE  ecole='$id_ecole' AND dat BETWEEN '$datdeb' AND '$datfin' ORDER BY dat");
               $num=1;
               while ($data=$req->fetch_assoc()) {
                 # code...
                if ($data['devise']=='CDF' && $data['type']=='entré') {
                  # code...
                  $cdf_entre=$cdf_entre+$data['montant'];
                }
                if ($data['devise']=='CDF' && $data['type']=='sortie') {
                  # code...
                  $cdf_sortie=$cdf_sortie+$data['montant'];
                }
                if ($data['devise']=='USD' && $data['type']=='sortie') {
                  # code...
                  $usd_sortie=$usd_sortie+$data['montant'];
                }
                if ($data['devise']=='USD' && $data['type']=='entré') {
                  # code...
                  $usd_entre=$usd_entre+$data['montant'];
                }
              
                ?>
                 <tr>
                       <td>
                        <?php echo number_format($num);  ?>
                      </td>
                      <td>
                       <?php echo strtoupper($data['beneficiaire']);  ?>
                      </td>
                      <td>
                       <?php echo strtoupper($data['type']);  ?>
                      </td>
                      <td>
                       <?php echo $data['montant'];  ?> <?php echo $data['devise'];  ?>
                      </td>
                      <td>
                       <?php echo $data['motif'];  ?>
                      </td>
                      <td>
                       <?php echo $data['users'];  ?>
                      </td>
                      <td>
                       <?php echo $data['dat'];  ?> à <?php echo $data['heure'];  ?>
                      </td>
                     
                      </tr>
                         <?php  $num++; } ?>

            </tbody>
          </table></center>
<div style="display:flex;">
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                <tr>
                    <td><strong>ENTRE</strong></td>
                   <td></td>
                  </tr>
                  <tr>
                    <td>CDF</td>
                    <td><?php echo $cdf_entre;  ?></td>
                  </tr>
                  <tr>
                    <td>USD</td>
                    <td><?php echo $usd_entre;  ?></td>
                  </tr>
                 
                </tbody>
              </table>
            </div>
          </div>
         
         <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                <tr>
                    <td><strong>SORTIE</strong></td>
                   <td></td>
                  </tr>
                  <tr>
                    <td>CDF</td>
                    <td><?php echo $cdf_sortie;  ?></td>
                  </tr>
                  <tr>
                    <td>USD</td>
                    <td><?php echo $usd_sortie;  ?></td>
                  </tr>
                 
                </tbody>
              </table>
            </div>
          </div>

          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                <tr>
                    <td><strong>SOLDE</strong></td>
                   <td></td>
                  </tr>
                  <tr>
                    <td>CDF</td>
                    <td><?php echo $cdf_entre-$cdf_sortie;  ?></td>
                  </tr>
                  <tr>
                    <td>USD</td>
                    <td><?php echo $usd_entre-$usd_sortie;  ?></td>
                  </tr>
                 
                </tbody>
              </table>
            </div>
          </div>

          </div>
           
        
        </div>
       

        

      </div>
    </section>

    <div class="copyright">
      <p>   </p>
    </div>

  </body>
</html>

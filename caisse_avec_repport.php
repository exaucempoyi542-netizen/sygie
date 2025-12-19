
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
        <?php
try {
     $dat_table=$con->query("CREATE TABLE IF NOT EXISTS dat (dat varchar(255) not null primary key)");
   } catch (Exception $e) {
     
   }
 
$start_date = date_create($datdeb);
$end_date   = date_create($datfin); 

$interval = DateInterval::createFromDateString('1 day');
$daterange = new DatePeriod($start_date, $interval ,$end_date);
$TRUNCATE=$con->query("TRUNCATE TABLE dat");
$dtf=$con->query("INSERT INTO dat VALUES('$datfin')");
 foreach($daterange as $date1){
   $dt=$date1->format('Y-m-d');
       // echo $date1->format('Y-m-d').'<br>';
   $re=$con->query("INSERT INTO dat VALUES('$dt')");
   
    }

    $all_entre_cdf=0;
    $all_entre_usd=0;
    $all_sortie_cdf=0;
    $all_sortie_usd=0; 
               
?>
       <center> <h4>
        RAPPORT CAISSE <i>N* <?php echo $id_ecole;?>/<?php echo date("Y");?>/<?php echo date("si");?></i>
        </h4></center>
        <div class="invoice-body">
          <center>
          <table class="table">
            <thead>
              
            
                <tr>
                <th>#</th>
                <th>Date</th>
                <th colspan="2">Entrés</th>
                <th colspan="2">Sorties</th>
                <th colspan="2">Solde</th>
               
            
</tr>
                 
                
            </thead>
            <tbody>
            <!--
               <tr>
                 <td>Solde Antérieur</td>
                 <td></td>
                 <td></td>
                 <td></td>
                 <td></td>
                 <td></td>
                 <td></td>
               </tr> -->
        
               <?php
              
               $num=1;

               $req_dat=$con->query("SELECT * FROM dat WHERE dat BETWEEN '$datdeb' AND '$datfin'");
               while ($data_dat=$req_dat->fetch_assoc()) {
                 # code...
                $dat=$data_dat['dat'];
                #debut solde anterieur
                $req_anterieur=$con->query("SELECT * FROM caisse WHERE  ecole='$id_ecole' AND dat<'$dat' ORDER BY dat");
               
              $cdf_entre_anterieur=0;
               $cdf_sortie_anterieur=0;
               $usd_entre_anterieur=0;
               $usd_sortie_anterieur=0;
               while ($data_anterieur=$req_anterieur->fetch_assoc()) {
                 # code...
                if ($data_anterieur['devise']=='CDF' && $data_anterieur['type']=='entré') {
                  # code...
                  $cdf_entre_anterieur=$cdf_entre_anterieur+$data_anterieur['montant'];
                }
                if ($data_anterieur['devise']=='CDF' && $data_anterieur['type']=='sortie') {
                  # code...
                  $cdf_sortie_anterieur=$cdf_sortie_anterieur+$data_anterieur['montant'];
                }
                if ($data_anterieur['devise']=='USD' && $data_anterieur['type']=='sortie') {
                  # code...
                  $usd_sortie_anterieur=$usd_sortie_anterieur+$data_anterieur['montant'];
                }
                if ($data_anterieur['devise']=='USD' && $data_anterieur['type']=='entré') {
                  # code...
                  $usd_entre_anterieur=$usd_entre_anterieur+$data_anterieur['montant'];
                }
                
               }
               $solde_anterieur_cdf=$cdf_entre_anterieur-$cdf_sortie_anterieur;
               $solde_anterieur_usd=$usd_entre_anterieur-$usd_sortie_anterieur;
               # fin solde anterieur
               $req=$con->query("SELECT * FROM caisse WHERE  ecole='$id_ecole' AND dat='$dat' ORDER BY dat");
               
              $cdf_entre=0;
               $cdf_sortie=0;
               $usd_entre=0;
               $usd_sortie=0;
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
                
               }
               if ($cdf_entre=="0" && $usd_entre=="0" && $cdf_sortie=="0" && $usd_sortie=="0") {
                 # code...
               }else{
                 # code...
               
                ?>
                 <tr>
                       <td>
                        <?php echo number_format($num);  ?>
                      </td>
                      <td>
                       <?php echo $dat;  ?>
                      </td>
                      
                      <td>
                       <?php echo $cdf_entre;  ?> CDF 
                      </td>
                      <td>
                       <?php echo $usd_entre;  ?> USD 
                      </td>
                      <td>
                       <?php echo $cdf_sortie;  ?> CDF 
                      </td>
                      <td>
                       <?php echo $usd_sortie;  ?> USD 
                      </td>
                       <td>
                       <?php echo $cdf_entre-$cdf_sortie+$solde_anterieur_cdf;

                       ?> CDF 
                      </td>
                      <td>
                       <?php echo $usd_entre-$usd_sortie+$solde_anterieur_usd;  ?> USD 
                      </td>
                      
                     
                      </tr>
                         <?php
                         $all_entre_cdf=$all_entre_cdf+$cdf_entre;
                         $all_entre_usd=$all_entre_usd+$usd_entre;
                         $all_sortie_cdf=$all_sortie_cdf+$cdf_sortie;
                         $all_sortie_usd=$all_sortie_usd+$usd_sortie;
                         $num++;
                         } 

                
                         
                          

                         } ?>

            </tbody>
          </table></center>

          <?php 
$req_anterieur=$con->query("SELECT * FROM caisse WHERE  ecole='$id_ecole' AND dat<'$datdeb' ORDER BY dat");
               
              $cdf_entre_anterieur=0;
               $cdf_sortie_anterieur=0;
               $usd_entre_anterieur=0;
               $usd_sortie_anterieur=0;
               while ($data_anterieur=$req_anterieur->fetch_assoc()) {
                 # code...
                if ($data_anterieur['devise']=='CDF' && $data_anterieur['type']=='entré') {
                  # code...
                  $cdf_entre_anterieur=$cdf_entre_anterieur+$data_anterieur['montant'];
                }
                if ($data_anterieur['devise']=='CDF' && $data_anterieur['type']=='sortie') {
                  # code...
                  $cdf_sortie_anterieur=$cdf_sortie_anterieur+$data_anterieur['montant'];
                }
                if ($data_anterieur['devise']=='USD' && $data_anterieur['type']=='sortie') {
                  # code...
                  $usd_sortie_anterieur=$usd_sortie_anterieur+$data_anterieur['montant'];
                }
                if ($data_anterieur['devise']=='USD' && $data_anterieur['type']=='entré') {
                  # code...
                  $usd_entre_anterieur=$usd_entre_anterieur+$data_anterieur['montant'];
                }
                
               }
               $solde_anterieur_cdf=$cdf_entre_anterieur-$cdf_sortie_anterieur;
               $solde_anterieur_usd=$usd_entre_anterieur-$usd_sortie_anterieur;



          ?>
<div style="display:flex;">
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                <tr>
                    <td><strong>SOLDE ANTERIEUR</strong></td>
                   <td></td>
                  </tr>
                  <tr>
                    <td>CDF</td>
                    <td><?php echo $solde_anterieur_cdf;  ?></td>
                  </tr>
                  <tr>
                    <td>USD</td>
                    <td><?php echo $solde_anterieur_usd;  ?></td>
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
                    <td><strong>ENTRE</strong><br>   </td>
                   <td></td>
                  </tr>
                  <tr>
                    <td>CDF</td>
                    <td><?php echo $all_entre_cdf;  ?></td>
                  </tr>
                  <tr>
                    <td>USD</td>
                    <td><?php echo $all_entre_usd;  ?></td>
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
                    <td><?php echo $all_sortie_cdf;  ?></td>
                  </tr>
                  <tr>
                    <td>USD</td>
                    <td><?php echo $all_sortie_usd;  ?></td>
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
                    <td><?php echo $all_entre_cdf-$all_sortie_cdf+$solde_anterieur_cdf;  ?></td>
                  </tr>
                  <tr>
                    <td>USD</td>
                    <td><?php echo $all_entre_usd-$all_sortie_usd+$solde_anterieur_usd;  ?></td>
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

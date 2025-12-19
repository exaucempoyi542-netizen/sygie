
<?php

require '../vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;
ob_start();
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
  $id_aff=addslashes($_SESSION['username']);
 
  require("../base.php");
require("../variable_administratif.php");
$classe=$_POST['classe'];
$cycle=$_POST['cycle'];
$section=$_POST['section'];
$periode=$_POST['periode'];
$options=$_POST['options'];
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
   <!-- <link rel="stylesheet" href="assets/css/invoice.css" />-->
  </head>
  <body>
    <style>
      @import "https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap";
* {
  margin: 0 auto;
  padding: 0 auto;
  user-select: none;
}

body {
  padding: 20px;
  font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
  -webkit-font-smoothing: antialiased;
  
}

.wrapper-invoice {
  display: flex;
  justify-content: center;
}
.wrapper-invoice .invoice {
  height: auto;
  background: #fff;
  padding: 5vh;
  margin-top: 5vh;
  max-width: 110vh;
  width: 100%;
  box-sizing: border-box;
  #border: 1px solid #dcdcdc;
}
.wrapper-invoice .invoice .invoice-information {
  float: right;
  text-align: right;
}
.wrapper-invoice .invoice .invoice-information b {
  color: "#0F172A";
}
.wrapper-invoice .invoice .invoice-information p {
  font-size: 2vh;
  color: gray;
}
.wrapper-invoice .invoice .invoice-logo-brand h2 {
  text-transform: uppercase;
  font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
  font-size: 2.9vh;
  color: "#0F172A";
}
.wrapper-invoice .invoice .invoice-logo-brand img {
  max-width: 100px;
  width: 100%;
  object-fit: fill;
}
.wrapper-invoice .invoice .invoice-head {
  display: flex;
  margin-top: 8vh;
}
.wrapper-invoice .invoice .invoice-head .head {
  width: 100%;
  box-sizing: border-box;
}
.wrapper-invoice .invoice .invoice-head .client-info {
  text-align: left;
}
.wrapper-invoice .invoice .invoice-head .client-info h2 {
  font-weight: 500;
  letter-spacing: 0.3px;
  font-size: 2vh;
  color: "#0F172A";
}
.wrapper-invoice .invoice .invoice-head .client-info p {
  font-size: 2vh;
  color: gray;
}
.wrapper-invoice .invoice .invoice-head .client-data {
  text-align: right;
}
.wrapper-invoice .invoice .invoice-head .client-data h2 {
  font-weight: 500;
  letter-spacing: 0.3px;
  font-size: 2vh;
  color: "#0F172A";
}
.wrapper-invoice .invoice .invoice-head .client-data p {
  font-size: 2vh;
  color: gray;
}
.wrapper-invoice .invoice .invoice-body {
  margin-top: 8vh;
}
.wrapper-invoice .invoice .invoice-body .table {
  border-collapse: collapse;
  width: 100%;
}
.wrapper-invoice .invoice .invoice-body .table thead tr th {
  font-size: 2vh;
  border: 1px solid #dcdcdc;
  text-align: center;
  padding: 1vh;
  background-color: #eeeeee;
}
.wrapper-invoice .invoice .invoice-body .table tbody tr td {
  font-size: 2vh;
  border: 1px solid #dcdcdc;
  text-align: center;
  padding: 1vh;
  background-color: #fff;
}
.wrapper-invoice .invoice .invoice-body .table tbody tr td:nth-child(2) {
  text-align: left;
}
.wrapper-invoice .invoice .invoice-body .flex-table {
  display: flex;
}
.wrapper-invoice .invoice .invoice-body .flex-table .flex-column {
  width: 100%;
  box-sizing: border-box;
}
.wrapper-invoice .invoice .invoice-body .flex-table .flex-column .table-subtotal {
  border-collapse: collapse;
  box-sizing: border-box;
  width: 100%;
  margin-top: 2vh;
}
.wrapper-invoice .invoice .invoice-body .flex-table .flex-column .table-subtotal tbody tr td {
  font-size: 2vh;
  border-bottom: 1px solid #dcdcdc;
  text-align: center;
  padding: 1vh;
  background-color: #fff;
}
.wrapper-invoice .invoice .invoice-body .flex-table .flex-column .table-subtotal tbody tr td:nth-child(2) {
  text-align: center;
}
.wrapper-invoice .invoice .invoice-body .invoice-total-amount {
  margin-top: 1rem;
}
.wrapper-invoice .invoice .invoice-body .invoice-total-amount p {
  font-weight: bold;
  color: "#0F172A";
  text-align: right;
  font-size: 2vh;
}
.wrapper-invoice .invoice .invoice-footer {
  margin-top: 4vh;
}
.wrapper-invoice .invoice .invoice-footer p {
  font-size: 1.7vh;
  color: gray;
}

.copyright {
  margin-top: 2rem;
  text-align: center;
}
.copyright p {
  color: gray;
  font-size: 1.8vh;
}

@media print {
  .table thead tr th {
    -webkit-print-color-adjust: exact;
    background-color: #eeeeee !important;
  }

  .copyright {
    display: none;
  }
}
.rtl {
  direction: rtl;
  font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
}
.rtl .invoice-information {
  float: left !important;
  text-align: left !important;
}
.rtl .invoice-head .client-info {
  text-align: right !important;
}
.rtl .invoice-head .client-data {
  text-align: left !important;
}
.rtl .invoice-body .table thead tr th {
  text-align: center !important;
}
.rtl .invoice-body .table tbody tr td {
  text-align: center !important;
}
.rtl .invoice-body .table tbody tr td:nth-child(2) {
  text-align: center !important;
}
.rtl .invoice-body .flex-table .flex-column .table-subtotal tbody tr td {
  text-align: center !important;
}
.rtl .invoice-body .flex-table .flex-column .table-subtotal tbody tr td:nth-child(2) {
  text-align: center !important;
}
.rtl .invoice-body .invoice-total-amount p {
  text-align: left !important;
}

/*# sourceMappingURL=invoice.css.map */

    </style>
    <section class="wrapper-invoice">
      <!-- switch mode rtl by adding class rtl on invoice class -->
      <div class="invoice">
        <div class="invoice-information">
          <p><b>Classe</b> :  <?php echo $classe;?></p>
          <p><b>Cycle </b>: <?php echo $cycle;?></p>
          <p><b>Section </b> : <?php
          if ($section!="Aucune") {
            echo $section;
          }
           ?></p>
           <p><b>Option </b> : <?php 
           if ($options!="Aucune") {
             echo $options;
           }
           ?></p>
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
         <!-- <div class="head client-data">
            <p><?php 

            $req_titulaire=$con->query("SELECT * FROM titulaire WHERE classe='$classe'");
            $data_titulaire=$req_titulaire->fetch_assoc();

             ?></p>
            <p><?php $id_titulaire=$data_titulaire['enseignant'];
            $req_titulaire_classe=$con->query("SELECT * FROM enseignant WHERE id='$id_titulaire'");
            $data_titulaire_classe=$req_titulaire_classe->fetch_assoc();
            echo $data_titulaire_classe['nom'];
            ?></p>
            <p><?php echo $data_titulaire_classe['post'];?></p>
            <p>Titulaire de la classe</p>
          </div>-->
        </div>
         <?php 
                $lib='';
                 $p1=0; $p2=0;$p3=0;
$p4=0;$p5=0;$p6=0;
$p7=0;
$ex1=0;$ex2=0;$ex3=0;
$req_ponderation=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND cycle='$cycle' AND section='$section' AND options='$options' AND classe='$classe'");
while ($data_pond=$req_ponderation->fetch_assoc()) {
  # code...
  $p1=$p1+$data_pond['points'];
   $p2=$p2+$data_pond['points'];
   $p3=$p3+$data_pond['points'];
   $p4=$p4+$data_pond['points'];
   $p5=$p5+$data_pond['points'];
   $p6=$p6+$data_pond['points'];
   $p7=$p7+$data_pond['points'];
$ex1=$ex1+$data_pond['points'];
$ex2=$ex2+$data_pond['points'];
$ex3=$ex3+$data_pond['points'];
}
$ex1=$ex1*2;
$ex2=$ex2*2;
$ex3=$ex3*2;
$tt=$ex3+$ex2+$ex1;
if ($periode=='p1') {
  # code...
  $ponderation=$p1;
  $lib="Première période";
}
if ($periode=='p2') {
  # code...
  $ponderation=$p2;
  $lib="Deuxième période";
}
if ($periode=='p3') {
  # code...
  $ponderation=$p3;
  $lib="Troisième période";
}
if ($periode=='p4') {
  # code...
  $ponderation=$p4;
  $lib="Quatrième période";
}
if ($periode=='p5') {
  # code...
  $ponderation=$p5;
  $lib="Cinquième période";
}
if ($periode=='p6') {
  # code...
  $ponderation=$p6;
  $lib="Sixième période";
}
if ($periode=='ex1') {
  # code...
  $ponderation=$ex1;
  $lib="Premier (trimestre/semestre)";
}
if ($periode=='ex2') {
  # code...
  $ponderation=$ex2;
  $lib="Deuxième (trimestre/semestre)";
}
if ($periode=='ex3') {
  # code...
  $ponderation=$ex3;
  $lib="Troisième (trimestre/semestre)";
}
if ($periode=='tt') {
  # code...
  $ponderation=$tt;
  $lib="Toute l'année";
}
    ?>
        <!-- invoice body-->
       <center> <h4>PALMARES <?php echo strtoupper($lib); ?></h4></center>
        <div class="invoice-body">
          <center>
          <table class="table">
            <thead>
              

                <tr>
                
                <th>N°</th>
                <th>ELEVE</th>
                <th>POINTS OBTENUS</th>
                <th>POURCENTAGE</th>
                <th>PLACE</th>
                <th>MENTION</th>
                
              </tr>


             


                        
                
            </thead>
            <tbody>
               <?php
              
               require("palmares_generateur.php");
               $num=1;
               $req_all_palmares=$con->query("SELECT * FROM palmares AND cycle='$cycle' AND section='$section' AND classe='$classe' AND options='$options' AND ecole='$id_ecole' AND periode='$periode' ");
               while ($data_all_palmares=$req_all_palmares->fetch_assoc()) {
                 # code...
               
              


                ?>


                

                 
            <tr>
               <td><?php echo $num;?></td>
                <td><?php 
                $eleve=$data_all_palmares['eleve'];
                $select=$con->query("SELECT * FROM eleve WHERE id='$eleve'");
                $data_eleve=$select->fetch_assoc();


                ?> <?php echo strtoupper($data_eleve['nom']); ?> <?php echo strtoupper($data_eleve['post']); ?></td>
                <td><?php echo $data_all_palmares[$periode]; ?> / <?php echo $ponderation; ?></td>
                <td><?php
                $pourc=round($data_all_palmares[$periode]*100/$ponderation, 1);
                 echo  $pourc;?> %</td>
                <td><?php 
                if($num==1){
                  echo $num."ère"; 
                }else{
                  echo $num."ère"; 
                }
                 ?></td>

                <td><?php 
                
                if($pourc >=90){
                  echo "Doué";
                }elseif($pourc>=80){
                  echo "Trop excellent";
                }elseif($pourc>=70){
                  echo "Excellent";

                }elseif($pourc>=60){
                  echo "Bon";
                }elseif($pourc>=50){
                  echo "Moyen";
                }elseif($pourc>=40){
                  echo "Echec";

                }elseif($pourc>=30){
                  echo "Réfus";



}else{
  echo "Réfus";
}


                  
                 ?></td>
               
              </tr>
                       

                            <?php
                     $num++;   }
                        ?> 



















            </tbody>
          </table></center>

          <br>
          <div class="invoice-total-amount">
          <?php  
          $req_agent=$con->query("SELECT * FROM administratif WHERE id='$id_aff'");
  $data_titulaire=$req_agent->fetch_assoc();
 $agent= $data_titulaire['nom']??"Administrateur école";
 $postnom= $data_titulaire['post']??"";
 $prenom= $data_titulaire['prenom']??"";
  $req_tache=$con->query("SELECT * FROM role_agent WHERE id='$id_aff' AND id_ets='$id_ecole'");
  $data_tache=$req_tache->fetch_assoc();
  $tache=$data_tache['lib']??"";

   ?>
  
            

            <p>  <?php  echo $ecole_province?>, <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?> </p><br>
            <p> <?php echo $agent." ".$postnom." ".$prenom;?><br> <?php echo $tache?></p>
			          
          </div>
        </div>
       

        <div class="invoice-footer">
          <center>
            <hr>
    <p><?php  echo $ecole_province?> – <?php  echo $ecole_commune?> |<?php  echo $ecole_tel?></p>
    <p><?php  echo $ecole_adresse?> | </p></center>
        </div>

        <footer>

  </footer>
      </div>
    </section>
<!--
    <div class="copyright">
      <p>Created by  sygie</p>
    </div>
                -->
  </body>
</html>

<?php
$html=ob_get_clean();
$options=new Options();
$options->set('defaultFont', 'Arial');
$dompdf= new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("palmares.pdf", ["Attachment" => false]);


 ?>

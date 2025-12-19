<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
    $id_aff=addslashes($_SESSION['username']);
    require("variable_ecole.php");
    $datdeb=addslashes($_POST['datdeb']);
    $datfin=addslashes($_POST['datfin']);

?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      <?php echo $_SESSION["username"]; ?>
    </title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/css/invoice.css" />
  </head>
  <body>
    
  <section class="wrapper-invoice">
      <!-- switch mode rtl by adding class rtl on invoice class -->
       
      <div class="invoice">
     
          <div class="invoice-information">
          <!--<p><b> #</b> : <?php echo date("hi");?> </p>
          <p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>
          <p><b>Cycle </b> <?php echo $id_cycle;?></p>-->
          <img src="logo_ecole/<?php echo $ecole_logo;?>" style="height: 80px; width: 80px; border-radius: 80px;" alt="" />
          <p><?php //echo $nom_ecole;?></p>
         </div>
        
           <div>
               <center> <div> <h5>République Democratique du Congo</h5>
                 <h5 style="color: blue;">Ministère de l'Education  Nationale et Nouvelle Citoyenneté</h5>
                <h5>Sous Province Educationnelle de <?php echo $id_sous_prov_ecole;?></h5>
              <!-- <center> <img src="../logo_ecole/<?php echo $ecole_logo;?>" style="height: 80px; width: 80px; border-radius: 80px;" alt="" /></center>-->
                <center><h5><?php echo $nom_ecole;?></h5></center>
                <p><?php echo $ecole_artmin;?> </p>
            </div></center>

           
      </div>

        <!-- logo brand invoice -->
       <div class="invoice-logo-brand">
          <!-- <h2>Tampsh.</h2> -->
        <!-- <img src="../logo_ecole/<?php echo $ecole_logo;?>" style="height: 80px; width: 80px; border-radius: 80px;" alt="" />
          
        </div>-->
        <hr>
        
        <!-- invoice head -->
       

       <div class="invoice-head">
          <div class="head client-info">
          <p><b> Année scolaire</b> : <?php echo $annee_encours;?> </p>
            <p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>
            <p><b> <?php echo   $harriv=date("H:i:s");?></p>
      
        <!--<p> <b>Cycle  :</b>  <?php echo $cycle;?></p>-->
       
           <!-- <p><?php echo $ecole_adresse;?></p>
            <p><?php echo $ecole_tel;?></p>
            <p><?php echo $ecole_artmin;?></p>-->
          </div>
          
          <div class="head client-data">
          <p><b> #</b> : <?php echo date("hi"); ?></p>
            <p>
                  
                <?php 

          $req_titulaire=$con->query("SELECT * FROM administratif WHERE id='$id_aff'");
            $data_titulaire=$req_titulaire->fetch_assoc();

             ?></p>
            <p>Par: <?php echo $data_titulaire['nom']??"Administrateur école";
           
           
          ?></p>
            <p><?php // echo $data_titulaire_classe['post']??"";?></p>
            
          </div>
        </div>
        <!-- invoice body-->
        <center> <h4>
        RAPPORT CAISSE <br>Du <span style="color: blue;"> <?php echo $datdeb;?></span> Au <span style="color: blue;">  <?php echo $datdeb;?>
									
							</span> 
        <?php /*
       $total=0;
       $req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
       $data_cours=$req_cours->fetch_assoc();
        echo $data_cours['lib']; */?></h4></center>    <?php
try {
     $dat_table=$con->query("CREATE TABLE IF NOT EXISTS dat (dat varchar(255) not null primary key)");
   } catch (Exception $e) {
     
   }
 $datdeb=$_POST['datdeb'];
$datfin=$_POST['datfin'];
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
?>
        <!-- invoice body-->
        <div class="invoice-body">
          <table class="table">
            <thead>
             <tr>
								<th scope="col">N*</th>
								<th scope="col">Date</th>
								<th scope="col">Réf.</th>
								<th scope="col" >Entré </th>
								<th scope="col" >Sortie</th>
								<th scope="col" >Solde</th>
								
							</tr>
            </thead>
            <tbody>
            	<?php  
           $entre_fc=0;
              $entre_usd=0;
              $sortie_fc=0;
              $sortie_usd=0;
              $montant_fc=0;
              $montant_usd=0;
              $t=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
              $taux=$t->fetch_assoc();
              $tx=(int)$taux['montant'];
                  
              
           $rf=$con->query("SELECT * FROM caisse WHERE dat<'$datdeb' AND ecole='$id_ecole'");
               
                while ($fac=$rf->fetch_assoc()) {
                  // code...
               
              
              
              if ($fac['devise']=='CDF') {
                // code...
                $montant_fc=$fac['montant'];
                $montant_usd=(int)$fac['montant']/$tx;
              }else{
                 $montant_fc=$fac['montant']*$tx;
                $montant_usd=(int)$fac['montant'];
              }
             if ($fac['type']=='entré') {
               // code...
             
             
              $entre_fc=$entre_fc+$montant_fc;
             $entre_usd=$entre_usd+$montant_usd;
                 }  else{
                 $sortie_fc=$sortie_fc+$montant_fc;
                 $sortie_usd=$sortie_usd+$montant_usd;
                
               }  } ?>
               <tr style="background-color: lawngreen;">  
        <td>REPPORT</td>
               <td><?php //echo number_format($entre_fc-$sortie_fc); ?> </td>
                
                <td></td>
                <td></td>
                <td></td>
                <td><?php 

                $report=$entre_usd-$sortie_usd;

                echo number_format(round($entre_usd-$sortie_usd, 1)); ?> USD</td>
              </tr>

              <?php 
               $finusd=0;
              $fincdf=0;
              $entre_fc=0;
              $entre_usd=0;
              $sortie_fc=0;
              $sortie_usd=0;
              $montant_fc=0;
              $montant_usd=0;
              $r=0;
              $t=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
              $taux=$t->fetch_assoc();
              $tx=(int)$taux['montant'];

              $rd=$con->query("SELECT * FROM dat WHERE dat BETWEEN '$datdeb' AND '$datfin'");
              while ($dat=$rd->fetch_assoc()) {
                 // code...
                $cdat=$dat['dat'];

               $rfr=$con->query("SELECT * FROM caisse WHERE dat='$cdat' ");
               
                while ($facr=$rfr->fetch_assoc()) {
                  $r++;
                }
               
               $rf=$con->query("SELECT * FROM caisse WHERE dat='$cdat' ");
               $num=1;
                while ($fac=$rf->fetch_assoc()) {
                  // code...
               
                ?>
             <tr>  
               <td> <?php echo number_format($num); ?></td>
                <td><?php echo $fac['dat']; ?></td>
             <td><?php echo $fac['ref']; ?></td>
             <?php 
              if ($fac['devise']=='CDF') {
                // code...
                $montant_fc=$fac['montant'];
                $montant_usd=(int)$fac['montant']/$tx;
              }else{
                 $montant_fc=$fac['montant']*$tx;
                $montant_usd=(int)$fac['montant'];
              }
             if ($fac['type']=='entré') {
               // code...
             
             
             ?>
               
               <td><?php $entre_usd=$entre_usd+$montant_usd;
                echo number_format(round($montant_usd, 1)); ?> USD</td>
               <td><?php $entre_fc=$entre_fc+$montant_fc;
               // echo number_format($montant_fc); ?>0 USD</td>
                <td><?php
                $report=$report+$montant_usd;
                 echo $report; ?> USD</td>
               <?php }  else{
                ?>
              
                <td><?php $sortie_fc=$sortie_fc+$montant_fc;
                //echo number_format($montant_fc); ?>0 USD </td>
               <td><?php $sortie_usd=$sortie_usd+$montant_usd;
                echo number_format(round($montant_usd, 1)); ?> USD</td>
               
                <td><?php
                $report=$report-$montant_usd;
                 echo $report; ?> USD</td>
                <?php
               } ?>
              
               </tr>
<?php if ($num==$r) { ?>
  <tr style="background-color: skyblue;">  
        <td>SOLDE ANTERIEURE</td>
               <td><?php // echo number_format($entre_fc-$sortie_fc); ?> </td>
                 <td></td>
                <td></td>
                <td></td>
                <td><?php echo number_format(round($entre_usd-$sortie_usd, 1)); ?> USD</td>
              </tr>
  <?php 
} ?>


<?php $num++; 
$finusd=$entre_usd-$sortie_usd;
$fincdf=$entre_fc-$sortie_fc;



}
           ?>
 <!--<tr style="background-color: lawngreen;">  
        <td>REPPORT</td>
               <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td> 200 FC</td>
              </tr>-->
              <?php  } ?>


              <tr style="background-color: lawngreen;">  
        <td>TOTAL</td>
               <td><?php //echo number_format($fincdf); ?> </td>
                 <td></td>
                <td></td>
                <td></td>
                <td><?php echo number_format(round($finusd, 1)); ?> USD</td>
              </tr>
              
            </tbody>
          </table>
          
            

            <br>
          <div class="invoice-total-amount">
            
            

            <p>Fait à  <?php  echo $ecole_province?>, <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?> </p><br>
            <p><?php echo $data_titulaire['nom']??"Administrateur école"?> <?php // echo $ecole_province?>, <?php //echo date("d");?> <?php //echo date("M");?> <?php //echo date("Y");?> </p>
            
          </div>
          
          <!-- invoice total  -->
          
        </div>
        <!-- invoice footer -->
        <div class="invoice-footer">
          <center>
            <hr>
    <p><?php  echo $ecole_province?> – <?php  echo $ecole_commune?> |<?php  echo $ecole_tel?></p>
    <p><?php  echo $ecole_adresse?> | </p></center>
        </div>
      </div>
    </section>
    
  </body>
</html>
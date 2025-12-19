
<?php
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
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);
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
          <img src="../logo_ecole/<?php echo $ecole_logo;?>" style="height: 80px; width: 80px; border-radius: 80px;" alt="" />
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
             <p> <b>Cycle  :</b>  <?php echo $cycle;?></p>
        <p> <b>Classe  :</b>  <?php echo $classe;?></p>
        <p> <b>Section  :</b>  <?php echo $section;?></p>
       
           <!-- <p><?php echo $ecole_adresse;?></p>
            <p><?php echo $ecole_tel;?></p>
            <p><?php echo $ecole_artmin;?></p>-->
          </div>
          
          <div class="head client-data">
          <p><b> #</b> : <?php echo date("hi");?></p>
           <p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>
      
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
        
        <div class="invoice-body">
        <center> <h4>
        RAPPORT DES PAIEMENTS  <?php echo $classe." ".$cycle;?>
      </h4></center><br>
          <center>
          <table class="table">
            <thead>
              
                
            <tr>
            <th scope="col">N*</th>
											<th scope="col">Matricule</th>
								<th scope="col">Noms</th>
								<th scope="col">Total Frais</th>
								<th scope="col">Montant Payé</th>
								<th scope="col">Reste Payé</th>
								<th scope="col">%</th>
												
											</tr>
										</thead>
   <tbody>
                    <?php
							$cat="";
							$all_ttm=0;
							$all_ttp=0;
							$devise="";

							 $reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole' ORDER BY lib ASC");
								while ($cat=$reqcat->fetch_assoc()) {
									// code...
									$libcat=addslashes($cat['lib']);
									$cat=$libcat;
									?>
									<tr>
	<td scope="col" style="border: none;">Catégorie: <b><?php echo $libcat; ?></b></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	
	
</tr>
									<?php
									$req=$con->query("SELECT * FROM eleve WHERE categorie='$libcat' AND  cycle='$cycle' AND classe='$classe' AND section='$section' AND annee='$annee_encours' AND ecole='$id_ecole' ORDER BY nom ASC");
										$ord=1;
									while ($dataeleve=$req->fetch_assoc()) {
										// code...
										$matricule=addslashes($dataeleve['id']);
										$cateleve=addslashes($dataeleve['categorie']);
										$nom=addslashes($dataeleve['nom']);
										$post=addslashes($dataeleve['post']);
										$prenom=addslashes($dataeleve['prenom']);
										?>
								<tr>
					<td scope="col"><?php echo $ord; ?></td>
					<td scope="col"><?php echo $matricule; ?></td>	
					<td scope="col"><?php echo $nom." ".$post." ".$prenom; ?></td>

					<?php 
					ini_set('display_errors', '0');
					$reqfrais=$con->query("SELECT * FROM frais WHERE categorie='$cateleve' AND  cycle='$cycle' AND classe='$classe' AND section='$section' AND annee='$annee_encours' OR categorie='$cateleve' AND  cycle='$cycle' AND classe='toutes les classes' AND section='$section'AND ecole='$id_ecole'");
					// load data frais
					$datafrais=$reqfrais->fetch_assoc();
					$premiere=$datafrais['premiere'];
					$deuxieme=$datafrais['deuxieme'];
					$troisieme=$datafrais['troisieme'];
					$devise=$datafrais['devise'];
					
					// tranches 
					$reqpremiere=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='premiere' AND matricule='$matricule' AND ecole='$id_ecole'");
					$total_premiere=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {
						// code...
						$total_premiere=$total_premiere+$paypremiere['montantpercu'];
					}
					$reqdeuxieme=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='deuxieme' AND matricule='$matricule'AND ecole='$id_ecole'");
					$total_deuxieme=0;
					while ($paydeuxieme=$reqdeuxieme->fetch_assoc()) {
						// code...
						$total_deuxieme=$total_deuxieme+$paydeuxieme['montantpercu'];
					}
					$reqtroisieme=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='troisieme' AND matricule='$matricule' AND ecole='$id_ecole'");
					$total_troisieme=0;
					while ($paytroisieme=$reqtroisieme->fetch_assoc()) {
						// code...
						$total_troisieme=$total_troisieme+$paytroisieme['montantpercu'];
					}
					$ttpay=$total_premiere+$total_deuxieme+$total_troisieme;
					$ttfrais=$premiere+$deuxieme+$troisieme;
					  ?>
					<td scope="col"><?php echo $ttfrais." ".$devise; ?></td>
					<td scope="col"><?php echo $ttpay." ".$devise; ?></td>
					<td scope="col"><?php echo $ttfrais-$ttpay." ".$devise; ?></td>
					<td scope="col"><?php 
					$p=$ttpay*100/$ttfrais;
					echo round($ttpay*100/$ttfrais, 2); ?> %</td>
					

					
</tr>
<?php
$tt_premiere=$tt_premiere+$premiere;
$t_premiere=$t_premiere+$total_premiere;
$tt_deuxieme=$tt_deuxieme+$deuxieme;
$t_deuxieme=$t_deuxieme+$total_deuxieme;
$tt_troisieme=$tt_troisieme+$troisieme;
$t_troisieme=$t_troisieme+$total_troisieme;
$tt_ttfrais=$tt_ttfrais+$ttfrais;
$t_ttpay=$t_ttpay+$ttpay;
$pp=$pp+$p;
										 $ord++; }

?>





<?php 

								}?>

<tr>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	
</tr>
<tr>
<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"> </td>
	<td scope="col"style="border: none;">TOTAL GLOBAL</td>

	<td scope="col"><?php echo $tt_ttfrais??""." ".$devise; ?></td>
	<td scope="col"><?php echo $t_ttpay??""." ".$devise; ?></td>
	<td scope="col"><?php echo $tt_ttfrais-$t_ttpay." ".$devise; ?></td>
	<td scope="col"><?php echo round($t_ttpay*100/$tt_ttfrais, 1); ?>  %</td>
</tr>

            </tbody>
          </table></center>

          
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                 <!-- <tr>
                  <?php
                  $t=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
              $taux=$t->fetch_assoc();
              $tx=(int)$taux['montant'];
                  ?>
                    <td>Total</td>
                    <td><?php $conv=$total_cdf/$tx;
               $tt=$conv+$total_usd; ?></td>
                <td><strong><?php echo number_format($tt); ?> USD</strong></td>
                <td></td>
                <td></td>
                  </tr>-->
                 <!-- <tr>
                  
                    <td>Total Filles</td>
                    <td><?php  echo $nbr_ens;?></td>
                  </tr>
                  <tr>
                 <?php $total=$nbr_elev_M+$nbr_ens;?>
                    <td>Total Général</td>
                    <td><?php echo $total;?></td>
                  </tr>-->
                </tbody>
              </table>
            </div>
          </div>
           <br>
          <div class="invoice-total-amount">
            
            

            <p>Fait à  <?php  echo $ecole_province?>, <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?> </p><br>
            <p>Par <?php echo $data_titulaire['nom']??"Administrateur école"?> <?php // echo $ecole_province?>, <?php //echo date("d");?> <?php //echo date("M");?> <?php //echo date("Y");?> </p>
            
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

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
    $matricule=!empty($_GET['matricule']) ? trim($_GET['matricule']) : '';

    $req_eleve=$con->query("SELECT * FROM eleve WHERE id='$matricule' AND ecole='$id_ecole'");
		$data_elev=$req_eleve->fetch_assoc();
		$nom=addslashes($data_elev['nom']);
		$post=addslashes($data_elev['post']);
		$prenom=addslashes($data_elev['prenom']);
		$cycle=addslashes($data_elev['cycle']);
		$classe=addslashes($data_elev['classe']);
		$section=addslashes($data_elev['section']);
					

?> 
<!DOCTYPE html>
<html lang="fr">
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
          <p><b>RAPPORT PAIEMENT</b></p>
          <?php

        $cycle=addslashes($_POST['cycle']);
		$classe=addslashes($_POST['classe']);
		$section=addslashes($_POST['section']);
		
       ?>
          <p><b>Date </b>: <?php echo date("Y-m-d"); ?></p>
		  <p><b> <?php echo   $harriv=date("H:i:s");?></p>
        </div>
        <!-- logo brand invoice -->
        <div class="invoice-logo-brand">
          <!-- <h2>Tampsh.</h2> -->
          <img style="height: 60px; width: 60px; border-radius: 60px;" src="logo_ecole/<?php echo $ecole_logo; ?>" alt="" />
        </div>
        <!-- invoice head -->
        <div class="invoice-head">
          <div class="head client-info">
            <p><?php echo $nom_ecole; ?></p>
            <p><?php echo $ecole_adresse; ?></p>
            <p><?php echo $ecole_tel; ?></p>
			<p><?php echo $annee_encours; ?></p>
            <p> </p>
          </div>
          <div class="head client-data">
            <p>Cycle: <?php echo $cycle; ?></p>
            <p>Classe: <?php echo $classe; ?></p>
            <p>Section: <?php echo $section; ?></p>
          </div>
        </div>

        <!-- invoice body-->
		<center> <h4>
        RELEVE DES PAIEMENTS GLOBAL <?php echo $nom." ".$post." ".$prenom;?>
      </h4></center>
        <div class="invoice-body">
          <table class="table">
            <thead>
             <tr>
								<th scope="col">N*</th>
							
								
										<th scope="col" colspan="3">1 TRANCHE <br/>
										Montant total/payé/reste</th>	
										<th scope="col" colspan="3">2 TRANCHE <br/>
										Montant total/payé/reste</th>
										<th scope="col" colspan="3">3 TRANCHE <br/>
										Montant total/payé/reste</th>

								<th scope="col" colspan="4">Résultat<br/>
										Montant total/payé/reste</th>
										
								
							</tr>
            </thead>
            <tbody>
            	<?php
							$cat="";
							$all_ttm=0;
							$all_ttp=0;
							$devise="";

							 $reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole' OR lib='normal' ORDER BY lib ASC");
								while ($cat=$reqcat->fetch_assoc()) {
									// code...
									$libcat=addslashes($cat['lib']);
									$cat=$libcat;
									?>
									<tr>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col"style="border: none;"></td>
	<td scope="col" style="border: none;"><?php echo $libcat; ?></td>
</tr>
									<?php
									$req=$con->query("SELECT * FROM eleve WHERE categorie='$libcat' AND  id='$matricule'");
										$ord=1;
									while ($dataeleve=$req->fetch_assoc()) {
										// code...
										$matricule=addslashes($dataeleve['id']);
										$cateleve=addslashes($dataeleve['categorie']);


										?>
								<tr>
					<td scope="col"><?php echo $ord; ?></td>		
					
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
					<td scope="col"><?php echo $premiere." ".$devise; ?></td>
					<td scope="col"><?php echo $total_premiere." ".$devise; ?></td>
					<td scope="col"><?php echo $premiere-$total_premiere." ".$devise; ?></td>


					<td scope="col"><?php echo $deuxieme." ".$devise; ?></td>
					<td scope="col"><?php echo $total_deuxieme." ".$devise; ?></td>
					<td scope="col"><?php echo $deuxieme-$total_deuxieme." ".$devise; ?></td>


					<td scope="col"><?php echo $troisieme." ".$devise; ?></td>
					<td scope="col"><?php echo $total_troisieme." ".$devise; ?></td>
					<td scope="col"><?php echo $troisieme-$total_troisieme." ".$devise; ?></td>


					<td scope="col"><?php echo $ttfrais." ".$devise; ?></td>
					<td scope="col"><?php echo $ttpay." ".$devise; ?></td>
					<td scope="col"><?php echo $ttfrais-$ttpay." ".$devise; ?></td>
					<td scope="col"><?php 
					$p=$ttpay*100/$ttfrais;
					echo round($ttpay*100/$ttfrais, 1); ?> %</td>

					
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
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
	<td scope="col"style="border: none;"></td>
	<td scope="col" style="border: none;"></td>
</tr>
<tr>
	<td scope="col" style="border: none;"> </td>
	<td scope="col"style="border: none;">TOTAL</td>
	<td scope="col"><?php echo $tt_premiere??""." ".$devise ??""; ?></td>
	<td scope="col"><?php echo $t_premiere??""." ".$devise ??""; ?></td>
	<td scope="col"><?php echo $tt_premiere-$t_premiere??""." ".$devise??""; ?></td>
	<td scope="col"><?php echo $tt_deuxieme??""." ".$devise??""; ?></td>
	<td scope="col"><?php echo $t_deuxieme??""." ".$devise??""; ?></td>
	<td scope="col"><?php echo $tt_deuxieme-$t_deuxieme." ".$devise; ?></td>
	<td scope="col"><?php echo $tt_troisieme??""." ".$devise??""; ?></td>
	<td scope="col"><?php echo $t_troisieme??""." ".$devise??""; ?></td>
	<td scope="col"><?php echo $tt_troisieme-$t_troisieme." ".$devise; ?></td>
	<td scope="col"><?php echo $tt_ttfrais??""." ".$devise; ?></td>
	<td scope="col"><?php echo $t_ttpay??""." ".$devise; ?></td>
	<td scope="col"><?php echo $tt_ttfrais-$t_ttpay." ".$devise; ?></td>
	<td scope="col"><?php echo round($t_ttpay*100/$tt_ttfrais, 1); ?>  %</td>
</tr>

            </tbody>
          </table>
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                    <td>1ère Tranche </td>
                    <td><?php echo $t_premiere." ".$devise; ?></td>
                  </tr>
                  <tr>
                    <td>2ième Tranche </td>
                    <td><?php echo $t_deuxieme." ".$devise; ?></td>
                  </tr>
                  <tr>
                    <td>3ième Tranche </td>
                    <td><?php echo $t_troisieme." ".$devise; ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <!-- invoice total  -->
		  <br>
          <div class="invoice-total-amount">
            
            

            <p>Fait à  <?php  echo $ecole_province?>, <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?> </p><br>
            <p>Par <?php echo $data_titulaire['nom']??"Administrateur école"?> <?php // echo $ecole_province?>, <?php //echo date("d");?> <?php //echo date("M");?> <?php //echo date("Y");?> </p>
            
          </div>
          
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
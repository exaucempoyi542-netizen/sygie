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
    $id_aff=addslashes($_SESSION['username']);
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
		$annee=addslashes($_POST['annee']);
		
       ?>
          <p><b>Date </b>: <?php echo date("Y-m-d"); ?></p>
		  <p><b> <?php echo   $harriv=date("H:i:d");?></p>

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
            <p>Cycle: <?php echo $cycle; ?></p>
			<!--<p><?php echo $annee; ?></p>-->
          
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
           
           <!-- <p>Classe: <?php echo $classe; ?></p>-->
            <p>Année scolaire: <?php echo $annee_encours; ?></p>
          </div>
        </div>

        <!-- invoice body-->
		<center> <h4>
        RAPPORT DES PAIEMENTS  CYCLE <?php echo $cycle;?>
      </h4></center>
        <div class="invoice-body">
          <table   class="table">
            <thead>
             <tr border="2">
								<th scope="col">N*</th>
							
								<th scope="col">Noms</th>
								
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
							$classe="";
							$all_ttm=0;
							$all_ttp=0;
							$devise="";

							 $reqclasse=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle' ORDER BY lib ASC");
								while ($class=$reqclasse->fetch_assoc()) {
									// code...
									$libclasse=addslashes($class['lib']);
									$classe=$libclasse;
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
	<td scope="col" style="border: none;"><?php echo $libclasse; ?></td>
</tr>
									<?php
									$req=$con->query("SELECT * FROM eleve WHERE  cycle='$cycle' AND classe='$classe' AND annee='$annee_encours' AND ecole='$id_ecole' ORDER BY nom ASC");
										$ord=1;
									while ($dataeleve=$req->fetch_assoc()) {
										// code...
										$matricule=addslashes($dataeleve['id']);
										$classeeleve=addslashes($dataeleve['classe']);


										?>
								<tr>
					<td scope="col"><?php echo $ord; ?></td>		
					<td scope="col"><?php echo $dataeleve['nom']; ?>  <?php echo $dataeleve['post']; ?>  <?php echo $dataeleve['prenom']; ?></td>

					<?php 
					ini_set('display_errors', '0');
					$reqfrais=$con->query("SELECT * FROM frais WHERE  cycle='$cycle' AND classe='$classe'  AND annee='$annee_encours'  AND ecole='$id_ecole'");
					// load data frais
					$datafrais=$reqfrais->fetch_assoc();
					$premiere=$datafrais['premiere'];
					$deuxieme=$datafrais['deuxieme'];
					$troisieme=$datafrais['troisieme'];
					$devise=$datafrais['devise'];
					
					// tranches 
					$reqpremiere=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='premiere' AND classe='$classeeleve' AND matricule='$matricule' AND ecole='$id_ecole'");
					$total_premiere=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {
						// code...
						$total_premiere=$total_premiere+$paypremiere['montantpercu'];
					}
					$reqdeuxieme=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='deuxieme' AND classe='$classeeleve'  AND matricule='$matricule'AND ecole='$id_ecole'");
					$total_deuxieme=0;
					while ($paydeuxieme=$reqdeuxieme->fetch_assoc()) {
						// code...
						$total_deuxieme=$total_deuxieme+$paydeuxieme['montantpercu'];
					}
					$reqtroisieme=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='troisieme' AND classe='$classeeleve'  AND matricule='$matricule' AND ecole='$id_ecole'");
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
										 $ord++;
                                      
                                         
                                        
                                        
                                        
                                        }

?>
<?php
$tt_premierecla=$tt_premiere;
$t_premierecla=$t_premiere+$total_premiere;
$tt_deuxiemecla=$tt_deuxieme+$deuxieme;
$t_deuxiemecla=$t_deuxieme+$total_deuxieme;
$tt_troisiemecla=$tt_troisieme+$troisieme;
$t_troisiemecla=$t_troisieme+$total_troisieme;
$tt_ttfraiscla=$tt_ttfrais+$ttfrais;
$t_ttpaycla=$t_ttpay+$ttpay;
$ppcla=$pp+$p;
?>

<!--<tr>
    total par classe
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
    <td scope="col" style="border: none;"></td>
	<td scope="col"style="border: none;">TOTAL <?php echo $classe;?></td>
	<td scope="col"><?php echo $tt_premierecla??""." ".$devise ??""; ?></td>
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
</tr>-->

	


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
<td scope="col" style="border: none;"></td>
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
	<td scope="col"><?php echo round($t_ttpay*100/$tt_ttfrais, 2); ?>  %</td>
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
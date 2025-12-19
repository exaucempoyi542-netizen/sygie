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



?> <!DOCTYPE html>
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
          <p><b>RAPPORT PAIEMENT GLOBAL</b></p>
          <?php
$annee=$_POST['annee'];

        
		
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
            
			<p><?php echo $annee; ?></p>
           
          </div>
          <div class="head client-data">
            <p>Contacts:</p>
            <p><?php echo $ecole_tel; ?></p>
            <p><?php //echo $email; ?></p>
          </div>
        </div>

        <!-- invoice body-->
        <div class="invoice-body">
          <table class="table">
            <thead>
             <tr>
							
								<th scope="col">Cycle</th>
								<th scope="col">Nombre d'élève</th>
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
				<?php $req_cycle=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
				
while ($data_cycle=$req_cycle->fetch_assoc()) {
				$lib_cycle=$data_cycle['lib']??"";


				
}?>
            								
<tr>
	<?php
	ini_set('display_errors', '0');
	$devise="";
	$premiere=0;
	$deuxieme=0;
	$troisieme=0;
	$nbr=0;
	/*$reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole'");
	while ($cat=$reqcat->fetch_assoc()) {
		// code...
		$categorie=addslashes($cat['lib']);*/
		
	$req=$con->query("SELECT * FROM eleve WHERE cycle='$lib_cycle' AND annee='$annee'  AND ecole='$id_ecole'");
	
	while ($data=$req->fetch_assoc()) {
		// code...
		$nbr++;
	}


	


	$reqfrais=$con->query("SELECT * FROM frais WHERE cycle='$lib_cycle' AND annee='$annee' AND ecole='$id_ecole'");
	while ($datafrais=$reqfrais->fetch_assoc()) {
		// code...
		$premiere=$premiere+$datafrais['premiere']*$nbr;
		$deuxieme=$deuxieme+$datafrais['deuxieme']*$nbr;
		$troisieme=$troisieme+$datafrais['troisieme']*$nbr;
		$devise=$datafrais['devise'];
	}

	//}
					// tranches 
					$reqpremiere=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='premiere' AND cycle='$lib_cycle' AND ecole='$id_ecole'");
					$total_premiere=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {
						// code...
						$total_premiere=$total_premiere+$paypremiere['montantpercu'];
					}
					$reqdeuxieme=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='deuxieme' AND cycle='$lib_cycle' AND ecole='$id_ecole'");
					$total_deuxieme=0;
					while ($paydeuxieme=$reqdeuxieme->fetch_assoc()) {
						// code...
						$total_deuxieme=$total_deuxieme+$paydeuxieme['montantpercu'];
					}
					$reqtroisieme=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='troisieme' AND cycle='$lib_cycle' AND ecole='$id_ecole'");
					$total_troisieme=0;
					while ($paytroisieme=$reqtroisieme->fetch_assoc()) {
						// code...
						$total_troisieme=$total_troisieme+$paytroisieme['montantpercu'];
					}
					$ttpay=$total_premiere+$total_deuxieme+$total_troisieme;
					$ttfrais=$premiere+$deuxieme+$troisieme;
					$tt_premiere=$tt_premiere+$premiere;
$t_premiere=$t_premiere+$total_premiere;
$tt_deuxieme=$tt_deuxieme+$deuxieme;
$t_deuxieme=$t_deuxieme+$total_deuxieme;
$tt_troisieme=$tt_troisieme+$troisieme;
$t_troisieme=$t_troisieme+$total_troisieme;
$tt_ttfrais=$tt_ttfrais+$ttfrais;
$t_ttpay=$t_ttpay+$ttpay;	


										?>
					<td scope="col"><?php echo $lib_cycle?></td>

					
					<td scope="col"><?php echo $nbr; ?></td>

					<td scope="col"><?php echo number_format(round($premiere,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_premiere,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$finpremiere=$premiere;
					$finttpremiere=$total_premiere;
					echo number_format(round($finpremiere-$finttpremiere, 1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php echo number_format(round($deuxieme,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_deuxieme,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$findeuxieme=$deuxieme;
					$finttdeuxieme=$total_deuxieme;
					echo number_format(round($findeuxieme-$finttdeuxieme, 1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php echo number_format(round($troisieme,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_troisieme,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$fintroisieme=$troisieme;
					$fintttroisieme=$total_troisieme;
					echo number_format(round($fintroisieme-$fintttroisieme, 1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttfrais,1))." ".$devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttpay,1))." ".$devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttfrais-$ttpay,1))." ".$devise; ?></td>
					<td scope="col"><?php 
					$p=$ttpay*100/$ttfrais;
					echo number_format(round($ttpay*100/$ttfrais, 1)); ?> %</td>

					
</tr>



<tr>
	<?php
	$devise="";
	$premiere=0;
	$deuxieme=0;
	$troisieme=0;
	$nbr=0;
	$reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole'");
	while ($cat=$reqcat->fetch_assoc()) {
		// code...
		$categorie=addslashes($cat['lib']);
		
	$req=$con->query("SELECT * FROM eleve WHERE cycle='PRIMAIRE' AND annee='$annee' AND ecole='$id_ecole'");
	
	while ($data=$req->fetch_assoc()) {
		// code...
		$nbr++;
	}


	


	$reqfrais=$con->query("SELECT * FROM frais WHERE cycle='PRIMAIRE' AND annee='$annee' AND categorie='$categorie' AND ecole='$id_ecole'");
	while ($datafrais=$reqfrais->fetch_assoc()) {
		// code...
		$premiere=$premiere+$datafrais['premiere']*$nbr;
		$deuxieme=$deuxieme+$datafrais['deuxieme']*$nbr;
		$troisieme=$troisieme+$datafrais['troisieme']*$nbr;
		$devise=$datafrais['devise'];
	}

	}
					// tranches 
					$reqpremiere=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='premiere' AND cycle='PRIMAIRE' AND ecole='$id_ecole'");
					$total_premiere=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {
						// code...
						$total_premiere=$total_premiere+$paypremiere['montantpercu'];
					}
					$reqdeuxieme=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='deuxieme' AND cycle='PRIMAIRE' AND ecole='$id_ecole'");
					$total_deuxieme=0;
					while ($paydeuxieme=$reqdeuxieme->fetch_assoc()) {
						// code...
						$total_deuxieme=$total_deuxieme+$paydeuxieme['montantpercu'];
					}
					$reqtroisieme=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='troisieme' AND cycle='PRIMAIRE' AND ecole='$id_ecole'");
					$total_troisieme=0;
					while ($paytroisieme=$reqtroisieme->fetch_assoc()) {
						// code...
						$total_troisieme=$total_troisieme+$paytroisieme['montantpercu'];
					}
					$ttpay=$total_premiere+$total_deuxieme+$total_troisieme;
					$ttfrais=$premiere+$deuxieme+$troisieme;
					$tt_premiere=$tt_premiere+$premiere;
$t_premiere=$t_premiere+$total_premiere;
$tt_deuxieme=$tt_deuxieme+$deuxieme;
$t_deuxieme=$t_deuxieme+$total_deuxieme;
$tt_troisieme=$tt_troisieme+$troisieme;
$t_troisieme=$t_troisieme+$total_troisieme;
$tt_ttfrais=$tt_ttfrais+$ttfrais;
$t_ttpay=$t_ttpay+$ttpay;	


										?>
					<td scope="col">Primaire</td>

					
					<td scope="col"><?php echo $nbr; ?></td>

					<td scope="col"><?php echo number_format(round($premiere,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_premiere,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$finpremiere=$premiere;
					$finttpremiere=$total_premiere;
					echo number_format(round($finpremiere-$finttpremiere, 1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php echo number_format(round($deuxieme,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_deuxieme,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$findeuxieme=$deuxieme;
					$finttdeuxieme=$total_deuxieme;
					echo number_format(round($findeuxieme-$finttdeuxieme, 1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php echo number_format(round($troisieme,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_troisieme,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$fintroisieme=$troisieme;
					$fintttroisieme=$total_troisieme;
					echo number_format(round($fintroisieme-$fintttroisieme, 1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttfrais,1))." ".$devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttpay,1))." ".$devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttfrais-$ttpay,1))." ".$devise; ?></td>
					<td scope="col"><?php 
					$p=$ttpay*100/$ttfrais;
					echo number_format(round($ttpay*100/$ttfrais, 1)); ?> %</td>

					
</tr>


<tr>
	<?php
	$devise="";
	$premiere=0;
	$deuxieme=0;
	$troisieme=0;
	$nbr=0;
	$reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole'");
	while ($cat=$reqcat->fetch_assoc()) {
		// code...
		$categorie=addslashes($cat['lib']);
		
	$req=$con->query("SELECT * FROM eleve WHERE cycle='EDUCATION DE BASE' AND annee='$annee' AND categorie='$categorie' AND ecole='$id_ecole'");
	
	while ($data=$req->fetch_assoc()) {
		// code...
		$nbr++;
	}


	


	$reqfrais=$con->query("SELECT * FROM frais WHERE cycle='EDUCATION DE BASE' AND annee='$annee' AND categorie='$categorie' AND ecole='$id_ecole'");
	while ($datafrais=$reqfrais->fetch_assoc()) {
		// code...
		$premiere=$premiere+$datafrais['premiere']*$nbr;
		$deuxieme=$deuxieme+$datafrais['deuxieme']*$nbr;
		$troisieme=$troisieme+$datafrais['troisieme']*$nbr;
		$devise=$datafrais['devise'];
	}

	}
					// tranches 
					$reqpremiere=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='premiere' AND cycle='éducation de base'");
					$total_premiere=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {
						// code...
						$total_premiere=$total_premiere+$paypremiere['montantpercu'];
					}
					$reqdeuxieme=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='deuxieme' AND cycle='éducation de base'");
					$total_deuxieme=0;
					while ($paydeuxieme=$reqdeuxieme->fetch_assoc()) {
						// code...
						$total_deuxieme=$total_deuxieme+$paydeuxieme['montantpercu'];
					}
					$reqtroisieme=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='troisieme' AND cycle='éducation de base'");
					$total_troisieme=0;
					while ($paytroisieme=$reqtroisieme->fetch_assoc()) {
						// code...
						$total_troisieme=$total_troisieme+$paytroisieme['montantpercu'];
					}
					$ttpay=$total_premiere+$total_deuxieme+$total_troisieme;
					$ttfrais=$premiere+$deuxieme+$troisieme;
					$tt_premiere=$tt_premiere+$premiere;
$t_premiere=$t_premiere+$total_premiere;
$tt_deuxieme=$tt_deuxieme+$deuxieme;
$t_deuxieme=$t_deuxieme+$total_deuxieme;
$tt_troisieme=$tt_troisieme+$troisieme;
$t_troisieme=$t_troisieme+$total_troisieme;
$tt_ttfrais=$tt_ttfrais+$ttfrais;
$t_ttpay=$t_ttpay+$ttpay;	


										?>
					<td scope="col">Education de base</td>

					
					<td scope="col"><?php echo $nbr; ?></td>

					<td scope="col"><?php echo number_format(round($premiere,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_premiere,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$finpremiere=$premiere;
					$finttpremiere=$total_premiere;
					echo number_format(round($finpremiere-$finttpremiere, 1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php echo number_format(round($deuxieme,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_deuxieme,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$findeuxieme=$deuxieme;
					$finttdeuxieme=$total_deuxieme;
					echo number_format(round($findeuxieme-$finttdeuxieme, 1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php echo number_format(round($troisieme,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_troisieme,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$fintroisieme=$troisieme;
					$fintttroisieme=$total_troisieme;
					echo number_format(round($fintroisieme-$fintttroisieme, 1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttfrais,1))." ".$devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttpay,1))." ".$devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttfrais-$ttpay,1))." ".$devise; ?></td>
					<td scope="col"><?php 
					$p=$ttpay*100/$ttfrais;
					echo number_format(round($ttpay*100/$ttfrais, 1)); ?> %</td>

					
</tr>

<tr>
	<?php
	$devise="";
	$premiere=0;
	$deuxieme=0;
	$troisieme=0;
	$nbr=0;
	$reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole'");
	while ($cat=$reqcat->fetch_assoc()) {
		// code...
		$categorie=addslashes($cat['lib']);
		
	$req=$con->query("SELECT * FROM eleve WHERE cycle='HUMANITE' AND annee='$annee' AND categorie='$categorie' AND ecole='$id_ecole'");
	
	while ($data=$req->fetch_assoc()) {
		// code...
		$nbr++;
	}


	


	$reqfrais=$con->query("SELECT * FROM frais WHERE cycle='HUMANITE' AND annee='$annee' AND categorie='$categorie'");
	while ($datafrais=$reqfrais->fetch_assoc()) {
		// code...
		$premiere=$premiere+$datafrais['premiere']*$nbr;
		$deuxieme=$deuxieme+$datafrais['deuxieme']*$nbr;
		$troisieme=$troisieme+$datafrais['troisieme']*$nbr;
		$devise=$datafrais['devise'];
	}

	}
					// tranches 
					$reqpremiere=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='premiere' AND cycle='HUMANITE' AND ecole='$id_ecole'");
					$total_premiere=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {
						// code...
						$total_premiere=$total_premiere+$paypremiere['montantpercu'];
					}
					$reqdeuxieme=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='deuxieme' AND cycle='humanité'");
					$total_deuxieme=0;
					while ($paydeuxieme=$reqdeuxieme->fetch_assoc()) {
						// code...
						$total_deuxieme=$total_deuxieme+$paydeuxieme['montantpercu'];
					}
					$reqtroisieme=$con->query("SELECT * FROM recu WHERE annee='$annee' AND tranche='troisieme' AND cycle='humanité'");
					$total_troisieme=0;
					while ($paytroisieme=$reqtroisieme->fetch_assoc()) {
						// code...
						$total_troisieme=$total_troisieme+$paytroisieme['montantpercu'];
					}
					$ttpay=$total_premiere+$total_deuxieme+$total_troisieme;
					$ttfrais=$premiere+$deuxieme+$troisieme;	
					$tt_premiere=$tt_premiere+$premiere;
					$t_premiere=$t_premiere+$total_premiere;
					$tt_deuxieme=$tt_deuxieme+$deuxieme;
					$t_deuxieme=$t_deuxieme+$total_deuxieme;
					$tt_troisieme=$tt_troisieme+$troisieme;
					$t_troisieme=$t_troisieme+$total_troisieme;
					$tt_ttfrais=$tt_ttfrais+$ttfrais;
					$t_ttpay=$t_ttpay+$ttpay;


										?>
					<td scope="col">Humanité</td>

					
					<td scope="col"><?php echo $nbr; ?></td>

					<td scope="col"><?php echo number_format(round($premiere,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_premiere,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$finpremiere=$premiere;
					$finttpremiere=$total_premiere;
					echo number_format(round($finpremiere-$finttpremiere, 1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php echo number_format(round($deuxieme,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_deuxieme,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$findeuxieme=$deuxieme;
					$finttdeuxieme=$total_deuxieme;
					echo number_format(round($findeuxieme-$finttdeuxieme, 1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php echo number_format(round($troisieme,1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($total_troisieme,1)); ?> <?php echo $devise; ?></td>


					<td scope="col"><?php 
					$fintroisieme=$troisieme;
					$fintttroisieme=$total_troisieme;
					echo number_format(round($fintroisieme-$fintttroisieme, 1)); ?> <?php echo $devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttfrais,1))." ".$devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttpay,1))." ".$devise; ?></td>
					<td scope="col"><?php echo number_format(round($ttfrais-$ttpay,1))." ".$devise; ?></td>
					<td scope="col"><?php 
					$p=$ttpay*100/$ttfrais;
					echo number_format(round($ttpay*100/$ttfrais, 1)); ?> %</td>

					
</tr>						
				
<tr>
	<td scope="col"></td>
	<td scope="col"></td>
	<td scope="col"><?php echo $tt_premiere." ".$devise; ?></td>
	<td scope="col"><?php echo $t_premiere." ".$devise; ?></td>
	<td scope="col"><?php echo $tt_premiere-$t_premiere." ".$devise; ?></td>
	<td scope="col"><?php echo $tt_deuxieme." ".$devise; ?></td>
	<td scope="col"><?php echo $t_deuxieme." ".$devise; ?></td>
	<td scope="col"><?php echo $tt_deuxieme-$t_deuxieme." ".$devise; ?></td>
	<td scope="col"><?php echo $tt_troisieme." ".$devise; ?></td>
	<td scope="col"><?php echo $t_troisieme." ".$devise; ?></td>
	<td scope="col"><?php echo $tt_troisieme-$t_troisieme." ".$devise; ?></td>
	<td scope="col"><?php echo $tt_ttfrais." ".$devise; ?></td>
	<td scope="col"><?php echo $t_ttpay." ".$devise; ?></td>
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
          
        </div>
        <!-- invoice footer -->
       
      </div>
    </section>
    
  </body>
</html>
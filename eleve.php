<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
require("variable_eleve.php");

$dat=date('Y-m-d');
$req_ab=$con->query("SELECT * FROM abonnement WHERE ecole='$id_ecole' AND dat>'$dat' AND statut LIKE'%valide%' ORDER BY id DESC");
$rep=$req_ab->fetch_assoc();
if (!isset($rep['dat'])) {
  // code...
  header("Location: ecole_abonnement_eleve.php");
}
	?>
<!DOCTYPE html>
<html lang="fr"><!--ici-->
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title><?php echo $nom_ecole;?></title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="logo_ecole/<?php echo $ecole_logo;?>"/>

	<!-- Fonts and icons -->
	<script src="assets/js/plugin/webfont/webfont.min.js"></script>

	<!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/atlantis.min.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">
	<!--   Core JS Files   -->
	<script src="assets/js/core/jquery.3.2.1.min.js"></script>
	<script src="assets/js/core/popper.min.js"></script>
	<script src="assets/js/core/bootstrap.min.js"></script>

	<!-- jQuery UI -->
	<script src="assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
	<script src="assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>

	<!-- jQuery Scrollbar -->
	<script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>


	<!-- Chart JS -->
	<script src="assets/js/plugin/chart.js/chart.min.js"></script>

	<!-- jQuery Sparkline -->
	<script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

	<!-- Chart Circle -->
	<script src="assets/js/plugin/chart-circle/circles.min.js"></script>

	<!-- Datatables -->
	<script src="assets/js/plugin/datatables/datatables.min.js"></script>

	<!-- Bootstrap Notify -->
	<script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

	<!-- jQuery Vector Maps -->
	<script src="assets/js/plugin/jqvmap/jquery.vmap.min.js"></script>
	<script src="assets/js/plugin/jqvmap/maps/jquery.vmap.world.js"></script>

	<!-- Sweet Alert -->
	<script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

	<!-- Atlantis JS -->
	<script src="assets/js/atlantis.min.js"></script>

	<!-- Atlantis DEMO methods, don't include it in your project! 
	<script src="assets/js/setting-demo.js"></script>
	<script src="assets/js/demo.js"></script>
	-->

</head>
<body>
	<div class="loader-bg">
      <div class="loader-bar">
      </div>
   </div>
	<div class="wrapper">
		<div class="main-header">
			<!-- Logo Header -->
			<div class="logo-header" data-background-color="blue">
				
				<a href="" class="logo">
					<img src="logo_ecole/<?php echo $ecole_logo;?>" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">

				</a>
				<button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon">
						<i class="icon-menu"></i>
					</span>
				</button>
				<button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
				<div class="nav-toggle">
					<button class="btn btn-toggle toggle-sidebar">
						<i class="icon-menu"></i>
					</button>
				</div>
			</div>
			<!-- End Logo Header -->

			<!-- Navbar Header -->
			<nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">
				
				<div class="container-fluid">
					<div class="collapse" id="search-nav">
						<form class="navbar-left navbar-form nav-search mr-md-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<button type="submit" class="btn btn-search pr-1">
										<i class="fa fa-search search-icon"></i>
									</button>
								</div>
								<input type="text" placeholder="Search ..." class="form-control">
							</div>
						</form>
					</div>
					<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
						<li class="nav-item toggle-nav-search hidden-caret">
							<a class="nav-link" data-toggle="collapse" href="#search-nav" role="button" aria-expanded="false" aria-controls="search-nav">
								<i class="fa fa-search"></i>
							</a>
						</li>


						

<?php require("raccourcis_eleve.php"); ?>
					
					



						

					</ul>
				</div>
			</nav>
			<!-- End Navbar -->
		</div>

		<!-- Sidebar -->
		<div class="sidebar sidebar-style-2">			
			<div class="sidebar-wrapper scrollbar scrollbar-inner">
				<div class="sidebar-content">
					
<!-- require menu -->

<?php require("menu_eleve.php"); ?>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">
				<div class="panel-header bg-primary-gradient">
					<div class="page-inner py-5">
						<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
							<div>
							<center><b><h4 class="text-white op-7 mb-2">République Démocratique du Congo</h4></b></center>
                            <center><b><h5 class="text-white op-7 mb-2">Ministère de <span>l'EDU-NC</span></h5></b></center>
                            <center><b><h5 class="text-white op-7 mb-2">Sous-province Educationnelle <span> <?php echo $id_sous_prov_ecole;?></span></h5></b></center>
						
							<h2 class="text-white pb-2 fw-bold"><?php echo $nom_ecole;?></h2>

							<h4 class="text-white op-7 mb-2">Année scolaire : <?php echo $annee_encours;?> <span > /Arreté Ministeriel : <?php echo $ecole_artmin;?></span> </h4>
							<h4 class="text-white op-7 mb-2"> </h4>
						</div>
							<div class="ml-md-auto py-2 py-md-0">
							<h2 class="text-white pb-2 fw-bold">SYGIE</h2>
							<marquee><h5 style="color:brown;"   class="text-white op-7 mb-2">SYstème de Gestion des Institutions Educationnelles</h5></marquee>
							<h5 class="text-white op-7 mb-2">BIENVENUE ELEVE</h5>
							<h5 class="text-white pb-2 fw-bold"><?php echo $nom_eleve."  ".$prenom_eleve;?></h5>
							<?php if ($statut=="on") {
								 echo '<h5 class="text-white op-7 mb-2">Compte Validé</h5>';
							}else{
								echo '<h5 class="text-white op-7 mb-2">Compte Non validé</h5>';
							}
							?>
								</div>
						</div>
					</div>
				</div>


				


		<?php $id=$id_eleve; ?>		




<br><br>






                        
<?php

                        $req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id' AND ecole='$id_ecole'");
		$data_elev=$req_eleve->fetch_assoc();
		$nom=addslashes($data_elev['nom']);
		$post=addslashes($data_elev['post']);
		$prenom=addslashes($data_elev['prenom']);
		$cycle=addslashes($data_elev['cycle']);
		$classe=addslashes($data_elev['classe']);
		$section=addslashes($data_elev['section']);
        $options=addslashes($data_elev['options']);
        $categorie=addslashes($data_elev['categorie']);
$lib_categorie=$categorie;

        $req_frais=$con->query("SELECT * FROM frais WHERE ecole='$id_ecole' AND annee='$annee_encours' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND categorie='$lib_categorie'");
$data_frais=$req_frais->fetch_assoc();
$devise="";
$premiere=0;
$deuxieme=0;
$troisieme=0;
if (isset($data_frais['id'])) {
  $devise=$data_frais['devise'];
  $devise_total=$devise;
$premiere=$data_frais['premiere'];
$deuxieme=$data_frais['deuxieme'];
$troisieme=$data_frais['troisieme'];
}

$matricule=$id;
 $req_recu=$con->query("SELECT * FROM recu WHERE matricule='$matricule' AND annee='$annee_encours'");
    $premiere_paye=0;
    $deuxieme_paye=0;
    $troisieme_paye=0;
    while ($recu=$req_recu->fetch_assoc()) {
      if ($recu['tranche']=="premiere") {
        $premiere_paye=$premiere_paye+(int)$recu['montantpercu'];
      }
      if ($recu['tranche']=="deuxieme") {
        $deuxieme_paye=$deuxieme+(int)$recu['montantpercu'];
      }
      if ($recu['tranche']=="troisieme") {
        $troisieme_paye=$troisieme_paye+(int)$recu['montantpercu'];
      }
      
    }
					?>



					<div class="col-12 col-md-8" style="overflow-x:auto;">
						<h4 style="font-weight: bold; color: black;">Frais scolaire</h4>
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            
								<th colspan="2" scope="col">Première tranche</th>
								<th colspan="2" scope="col">Deuxième tranche</th>
								<th colspan="2" scope="col">Troisième tranche</th>
								
								
											</tr>
										</thead>
										<tbody>
                                
							<tr>
								<th>Payé </th>
								<th>Reste </th>
								<th>Payé </th>
								<th>Reste </th>
								<th>Payé </th>
								<th>Reste </th>
							</tr>


							<tr>
								<th><?php
								$reste=0;
								 echo $premiere_paye." ".$devise; ?></th>
								<th><?php echo (int)$premiere-(int)$premiere_paye." ".$devise;
								$reste=$reste+(int)$premiere-(int)$premiere_paye; 

							?></th>
								<th><?php echo $deuxieme_paye." ".$devise; ?></th>
								<th><?php echo (int)$deuxieme-(int)$deuxieme_paye." ".$devise; 

								$reste=$reste+(int)$deuxieme-(int)$deuxieme_paye;

							?></th>
								<th><?php echo $troisieme_paye." ".$devise; ?></th>
								<th><?php echo (int)$troisieme-(int)$troisieme_paye." ".$devise; 
								$reste=$reste+(int)$troisieme-(int)$troisieme_paye;
							?></th>
							</tr>

							
							
							 
										</tbody>

										
									</table>

									<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            
								<th  scope="col">Total payé</th>
								<th  scope="col">Total reste</th>
								
								
											</tr>
										</thead>
										<tbody>

											<tr>
								<th><?php

								$total_reste=$reste;
								if ($reste<0) {
									$total_reste=0;
								}


								 echo (int)$premiere_paye+(int)$deuxieme_paye+(int)$troisieme_paye." ".$devise; ?> </th>
								<th><?php echo $total_reste." ".$devise; ?></th>
								
							</tr>

										</tbody>
									</table>
					
</div>

<div class="col-12 col-md-8" style="overflow-x:auto;">
						<h4 style="font-weight: bold; color: black;">Autres frais</h4>

					<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            
								<th  scope="col">Type</th>
								<th  scope="col">Montant payé</th>
								<th  scope="col">Reste à payer</th>
								
								
											</tr>
										</thead>
										<tbody>
		<?php $req_autre=$con->query("SELECT * FROM autres_frais WHERE ecole='$id_ecole' AND cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$options' AND annee='$annee_encours' ");
		$montant=0;
		$devise="";
		$total_paye=0;
		$total_reste=0;
		$devise_x="";
				while ($autre=$req_autre->fetch_assoc()) {
						$id_autre=$autre['id'];
						$montant=(int)$autre['montant'];
						$devise=$autre['devise'];
						$devise_x=$devise;
						$req_p=$con->query("SELECT * FROM recu_autre WHERE lib='$id_autre' AND matricule='$id'");
						$paye=0;
						$devise_paye="";
						while ($dp=$req_p->fetch_assoc()) {
							$paye=$paye+(int)$dp['montantpercu'];
							$devise_paye=$dp['devise'];
						}
											 ?>
                                
							<tr>
								<th><?php echo $autre['type_frais'];?></th>
								<th><?php echo $paye." ".$devise_paye;?> </th>
								<th><?php echo $montant-$paye." ".$devise_paye;?> </th>
								
							</tr>
							<?php 
							$total_reste=$total_reste+$montant-$paye;
							$total_paye=$total_paye+$paye;
							 } ?>


							
							
							 
										</tbody>

										
									</table>

									<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            
								<th  scope="col"><?php echo $total_paye." ".$devise_x;?></th>
								<th  scope="col"><?php echo $total_reste." ".$devise_x;?></th>
								
								
											</tr>
										</thead>
										<tbody>

											<tr>
								<th> </th>
								<th></th>
								
							</tr>

										</tbody>
									</table>
					
</div>


        <?php 



$mois=date("m");
// $id=$_POST['id'];
     $mois_converti="";
     if($mois=="05"){
         $mois_converti="MAI";
     }else if($mois=="01"){
             $mois_converti="JANVIER";
     }else if(	$mois=="02"){
             $mois_converti="FEVRIER";
         }else if($mois=="O3"){
                 $mois_converti="MARS";
         }else if($mois=="04"){
                 $mois_converti="AVRIL";
         }else if($mois=="06"){
             $mois_converti="JUIN";
         }else if($mois=="07"){
             $mois_converti="JUILLET";
         }else if($mois=="08"){
             $mois_converti="AOUT";
         }else if($mois=="09"){
             $mois_converti="SEPTEMBRE";
         }else if($mois=="10"){
             $mois_converti="OCTOBRE";
         }else if($mois=="11"){
             $mois_converti="NOVEMBRE";
         }else if($mois=="12"){
             $mois_converti="DECEMBRE";
         }

       

$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id'");
$data=$req_eleve->fetch_assoc();
            $nom=addslashes($data['nom']);
            $post=addslashes($data['post']);
            $prenom=addslashes($data['prenom']);
            $cycle=addslashes($data['cycle']);
            $classe=addslashes($data['classe']);
            $section=addslashes($data['section']);
            $option=addslashes($data['options']);


?>


    
<div style="overflow-x:auto;">
	<h4 style="font-weight: bold; color: black;">Preuves des peiements</h4>
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            <th scope="col">N*</th>
								
								<th scope="col">Libelle Paiement</th>
								<th scope="col">Montant</th>
								<th scope="col">Date paiement</th>
								<th scope="col">Reçu</th>
											</tr>
										</thead>
										<tbody>
                                        <?php 
							$total_cdf=0;
							$total_usd=0; 



							
						$req=$con->query("SELECT * FROM recu WHERE matricule='$id'");
							$n=1;
							while ($data=$req->fetch_assoc()) {
							
								$total_usd=$total_usd+$data['montantpercu'];
							?>
							<tr>
								<th><?php echo $n; ?> </th>
								
								<th><?php echo $data['lib']; ?> </th>
								
								<th><?php echo $data['montantpercu']; ?> <?php echo $data['devise']; ?></th>
								<th><?php echo $data['dat']; ?> </th>
								<th><a href="recu_revoir/scan_recu.php?id=<?php echo $data['ref']; ?>"><button style="margin-right: 20px;" type="button" class="btn btn-info btn-border btn-round btn-sms" data-bgcolor="royalblue" data-color="white"><i class="fa fa-print"></i> Voir reçu</button></a></th>
						
							</tr>
							<?php $n++; } 

//index_reimpr_eleve

							?>
							 <tr style="background-color: lawngreen;">  
        <th>TOTAL</th>

               <?php
			   
			   $reqfrais=$con->query("SELECT * FROM frais WHERE  cycle='$cycle' AND classe='$classe'  AND section='$section' AND annee='$annee_encours'  AND  ecole='$id_ecole'");
			   // load data frais
			   $datafrais=$reqfrais->fetch_assoc();
			   $premiere=$datafrais['premiere'];
			   $deuxieme=$datafrais['deuxieme'];
			   $troisieme=$datafrais['troisieme'];
			   $devise=$datafrais['devise'];
			 
			   $ttfrais=$premiere+$deuxieme+$troisieme;

			   //$conv=$total_cdf/$tx;
			   
               //$tt=$conv+$total_usd; ?> 
                <th>Frais à payer :<?php echo $ttfrais." ".$devise; ?></th>
                
                <th>Montant payé : <strong><?php echo round($total_usd,2)." ".$devise; ?> </strong></th>
                <th>Reste à payé : <?php echo round($ttfrais,2)-$total_usd." ".$devise; ?></th>
				<th> <?php 
					$p=$total_usd*100/$ttfrais;
					echo round($total_usd*100/$ttfrais, 1); ?> %</th>
              
			</tr>
										</tbody>
									</table>
					
</div>






<div style="overflow-x:auto;">
	<h4 style="font-weight: bold; color: black;">Registre des présences</h4>
					<table class="table table-head-bg-primary mt-4">
										<thead>
                                        <tr>
                                        <th  style="text-align: center;"  colspan="5" scope="col"> JOURS DU MOIS  <?php echo $mois_converti;?> </th>
      
								
							</tr>
										</thead>
										
											
						<tbody>
                        <tr>
								<?php 
									$dat=date('Y-').$mois."-01";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
                                                                     $statut="";
																	 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										
									}elseif($ordreprs['statut']=="Malade"){

										$couleur="green";
										$couleurtext="white";
										$statut="M";
									 }
									



									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 1 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-02";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 2 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-03";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 3 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-04";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 4 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-05";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 5 <?php echo $statut;?></span></th>
								</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-06";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 6 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-07";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }  


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 7 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-08";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 8 <?php echo $statut;?></span></th>
							<?php 
									$dat=date('Y-').$mois."-09";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 9 <?php echo $statut;?></span></th>
							<?php 
									$dat=date('Y-').$mois."-10";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 10 <?php echo $statut;?></span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-11";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 11 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-12";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 12 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-13";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 13 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-14";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 14 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-15";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 15 <?php echo $statut;?></span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-16";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 16 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-17";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 17 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-18";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 18 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-19";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 19 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-20";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 20 <?php echo $statut;?></span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-21";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 21 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-22";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 22 <?php echo $statut;?></span></th>
							<?php 
									$dat=date('Y-').$mois."-23";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 23 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-24";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 24 <?php echo $statut;?></span></th>
						
								<?php 
									$dat=date('Y-').$mois."-25";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 25 <?php echo $statut;?></span></th>
						</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-26";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 26 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-27";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 27 <?php echo $statut;?></span></th>
									<?php 
									$dat=date('Y-').$mois."-28";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 28 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-29";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 29 <?php echo $statut;?></span></th>
						<?php 
								if ($mois=="02") {
									
								}else {
									
							
						
									$dat=date('Y-').$mois."-30";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 30 <?php echo $statut;?></span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-31";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 31 <?php echo $statut;?></span></th>
								<th> </th>
								<th></th>
								<th></th>
								<th></th>
							<?php }?>
							</tr>
						<?php

							$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='$mois'");
				$nbr_present=0;
				$nbr_absent=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
					}else{
						// code...
						$nbr_absent++;
					}
				}


					

							
							?> 		 
										
													 
										
										
								


							


							<tr>
								<th colspan="3" scope="col">TOTAL</th>

								<th>
										<?php echo $nbr_present; ?>	jour(s)/Présent

												 </th>
												 <th>
												 <?php echo $nbr_absent; ?>	jour(s)/Absent
												 </th>
								
							</tr>
							<tr>
								<th colspan="3" scope="col">MOYENNE</th>

								<th>
										<?php echo $nbr_present; ?>	

												 </th>
												 <th> Statut : 
												 <?php //echo $nbr_absent; ?>	Regulier
												 </th>
								
							</tr>						
						
										</tbody>
									</table></div>
















					
					
					
				
							

						</div>
					</div>
 


<br><br>

				</div>

				</center>
				
			</div>













			</div>

			<?php// require("footer.php"); ?>


		</div>
		
	
	</div>
	
	<script type="text/javascript">
		

		function partager() {
		// body...
	window.navigator.share({
  title: document.title,
  text: "Hello World",
  url: "https://developer.mozilla.org",
}); 
	}
	WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['assets/css/fonts.min.css']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});

	

	</script>
</body>
</html>
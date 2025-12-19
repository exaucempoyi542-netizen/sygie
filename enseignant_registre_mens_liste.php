<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>SYGIE</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="assets/img/grise.jpg"/>

	<!-- Fonts and icons -->
	<script src="assets/js/plugin/webfont/webfont.min.js"></script>
	
<?php 
require("base.php");
require("variable.php");
require("variable_enseignant.php");
//$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
?>
	<!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/atlantis.min.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">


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


						

<?php require("raccourcis_enseignant.php"); ?>
					
					



						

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

<?php require("menu_enseignant.php"); ?>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">
				
				<div class="page-inner mt--5">
					<br><br>

<div class="page-header">
						<h4 class="page-title">Presence</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="enseignant.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="enseignant_registre.php">Menu présence</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="enseignant_registre_mens.php">Mensuel</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Elève</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
						</ul>
					</div>
				  
                                               							         
<br>
<?php 
$cycle=addslashes($_GET['cycle']);
$classe=addslashes($_GET['classe']);
$section=addslashes($_GET['section']); ?>
<?php $mois=$_GET['mois'];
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

                              
						?>



<div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;">REGISTRE PRESENCE : <?php echo $mois_converti;?></span><br><hr>
Cycle: <span style="color:brown;"><?php echo $cycle; ?></span><br>
Classe:<span style="color:brown;"><?php echo utf8_decode($classe); ?></span><br>
                <?php if ($cycle=="HUMANITE") {
                    ?>
                  Section:<span style="color:brown;"><?php echo $section; ?></span><br>
                    Option:<span style="color:brown;"><?php echo $option; ?></span><br>'
               <?php     
                }        
                ?>
    </h4>
														
														
														</div>
										<div class="card-tools">
                                        
											<!--<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label">
													<i class="fa fa-pencil"></i>
												</span>
												Exporter
											</a>

											<a href="rapport/liste_eleve_classe.php" class="btn btn-info btn-border btn-round btn-sm">
												<span class="btn-label">
													<i class="fa fa-print"></i>
												</span>
												Imprimer
											</a>-->

											<form method="POST" action="">
					
						
							<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
							<input name="classe" value="<?php echo $classe;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">
							<input name="option" value="<?php echo $option;?>" type="hidden">
							<input name="mois" value="<?php echo $mois;?>" type="hidden">
							
							
								
								
									
									<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-print"></i>
											</span> Imprimer</button>
									<!--<button class="btn btn-info btn-border btn-round btn-sm mr-2" onclick="javascript:window.location.href=''"><i class="fa fa-pencil">Exporter</i></button>
														-->
				</form>


				<h4 > <b><span style="color:blue;">P: </span></b> Présent <br> <b><span style="color:red;">A:</span></b> Absent<br> <b><span style="color:green;">M:</span></b> Malade <br><b><span>OFF: </span></b> Jour off</h4>
										</div>
									</div>
								</div>
								</div>


						<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
                                        <tr>
								<th scope="col">N*</th>
								<th scope="col">Matricule</th>
								<th scope="col">Noms</th>
								<th scope="col">Sexe</th>
								<th scope="col">1</th>
								<th scope="col">2</th>
								<th scope="col">3</th>
								<th scope="col">4</th>
								<th scope="col">5</th>
								<th scope="col">6</th>
								<th scope="col">7</th>
								<th scope="col">8</th>
								<th scope="col">9</th>
								<th scope="col">10</th>
								<th scope="col">11</th>
								<th scope="col">12</th>
								<th scope="col">13</th>
								<th scope="col">14</th>
								<th scope="col">15</th>
								<th scope="col">16</th>
								<th scope="col">17</th>
								<th scope="col">18</th>
								<th scope="col">19</th>
								<th scope="col">20</th>
								<th scope="col">21</th>
								<th scope="col">22</th>
								<th scope="col">23</th>
								<th scope="col">24</th>
								<th scope="col">25</th>
								<th scope="col">26</th>
								<th scope="col">27</th>
								<th scope="col">28</th>
								<th scope="col">29</th>
								<?php if($mois_converti=="FEVRIER") {
									
								}else{

									?>
									<th scope="col">30</th>
									<th scope="col">31</th>
							<?php	}?>
								
								<th scope="col">Total P</th>
								<th scope="col">Total A</th>
								<th scope="col">Total M</th>
								
							</tr>
										</thead>
										<tbody>
											
						<tbody>
							<?php  
							//$dat=date("Y-m-d");
							$harriv=date("H:i:s");
							$jour=date("D");
							
							$req=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND cycle='$cycle' AND classe='$classe' AND ecole='$id_ecole' ORDER BY nom ASC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								$cycle=addslashes($data['cycle']);
								$classe=addslashes($data['classe']);
								$section=addslashes($data['section']??"");
								$id_eleve=addslashes($data['id']??"");
								
							?>
							<tr>
								<th><?php echo $n; ?> </th>
								<th><?php echo $data['id']; ?></th>
								<th><?php echo $data['nom']; ?> <?php echo $data['post']; ?> <br/> 
									</th>
									<th><?php echo $data['sexe']; ?></th>
									
									<?php 
											
									$dat=date('Y-').$mois."-01";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
                                                                     $statut="";
																	 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");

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
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
							
						
									<?php 
											
									$dat=date('Y-').$mois."-02";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
                                                                     $statut="";
																	 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");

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
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
											
								<?php 
											
											$dat=date('Y-').$mois."-03";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
											
										<?php 
											
											$dat=date('Y-').$mois."-04";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
								
			
										<?php 
											
											$dat=date('Y-').$mois."-05";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
											
										<?php 
											
											$dat=date('Y-').$mois."-06";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
												
										<?php 
											
											$dat=date('Y-').$mois."-07";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-08";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-09";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-10";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-11";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-12";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-13";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-14";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-15";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-16";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-17";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 

											
											$dat=date('Y-').$mois."-18";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-19";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										 
																			 }								?>
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-20";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
		 
											 }								?>
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-21";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-22";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-23";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-24";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-25";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-26";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-27";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-28";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-29";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
										<?php if($mois_converti=="FEVRIER") {
									
								}else{

									?>
										<?php 
											
											$dat=date('Y-').$mois."-30";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
		 
											 }								?>
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-31";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND dat='$dat' ");
		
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
										<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></th>
									
																																																								
								
								<?php } ?>











										<th style="color:blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND mois='$mois'");
				$nbr_present=0;
				$nbr_absent=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
					}elseif($dispo['statut']=="Absent"){
						// code...
						$nbr_absent++;
					}elseif($dispo['statut']=="Malade"){
						$nbr_malade++;
					}
				}	

							
							?>



										<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color:red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
												 <th style="color:green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
										
										
								


							</tr>
							<?php $n++; }  ?>
						
										</tbody>
									</table></div>



					
					
				</div>
			</div>

			<?php require("footer.php"); ?>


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
</body>
</html>
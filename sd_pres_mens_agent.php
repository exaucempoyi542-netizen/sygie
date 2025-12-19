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
require("variable_agent.php");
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
					<img src="assets/img/logo.png" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">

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


						

<?php require("sd_raccourci_agent.php"); ?>
					
					



						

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

<?php require("menu_agent_sd.php"); ?>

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
						<h4 class="page-title">Présence</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="agent.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="sd_smenu_pres_agent.php">Agent</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Mensuel</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
						</ul>
					</div>
				  
                    <?php $mois=$_POST['mois_tous'];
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

                                $req_agent=$con->query("SELECT * FROM agent WHERE id='$id_agent'");
                                $data_agent=$req_agent->fetch_assoc();
						?>
                                 							         
<br>
<h4 class="page-title">Présence <span style="color:blue;"> <?php echo $data_agent['nom']." ".$data_agent['prenom'];?></span> mois de :<span style="color:blue;"><?php echo $mois_converti;?></span></h4>
                                                      
                                                        <div class="card">
                                                        <div class="card-header">
									<div class="card-head-row">
                                    <!--<div class="card-title">TOTAL:<b><span style="color: green;"> 
                                                
                                                <?php $req_all_users=$con->query("SELECT * FROM communication  WHERE id_ets='$libelle_sd' ORDER BY id DESC");
                                             $nbr=0;
                                             while ($data_all_users=$req_all_users->fetch_assoc()) {
												$req_ecole=$data_all_users['id'];
                                                         $nbr++;
                                                        
 
                                                         }
                                                         echo $nbr;

                                                         ?></span> </b>

														 
														</div>-->
										<div class="card-tools">
                                        
											<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label">
													<i class="fa fa-pencil"></i>
												</span>
												Exporter
											</a>
											<a href="" class="btn btn-info btn-border btn-round btn-sm">
												<span class="btn-label">
													<i class="fa fa-print"></i>
												</span>
												Imprimer
											</a>
										</div>
									</div>
								</div>

				
<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
                                            <th  style="text-align: center;"  colspan="5" scope="col">JOURS</th>
      
											</tr>
										</thead>
										
							
							<tr>
								<?php 
									$dat=date('Y-').$mois."-01";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";//si on met point d'interrogation c'est pour que cela n'affiche pas le jour par defaut?>  1</span></th>

								<?php 
									$dat=date('Y-').$mois."-02";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 2 </span></th>
								<?php 
									$dat=date('Y-').$mois."-03";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>3 </span></th>
								<?php 
									$dat=date('Y-').$mois."-04";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>4 </span></th>
								<?php 
									$dat=date('Y-').$mois."-05";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>5 </span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-06";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 6</span></th>
								<?php 
									$dat=date('Y-').$mois."-07";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 7 </span></th>
								<?php 
									$dat=date('Y-').$mois."-08";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>8</span></th>
								<?php 
									$dat=date('Y-').$mois."-09";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>9 </span></th>
								<?php 
									$dat=date('Y-').$mois."-10";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>10 </span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-11";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 11</span></th>
								<?php 
									$dat=date('Y-').$mois."-12";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>12</span> </th>
								<?php 
									$dat=date('Y-').$mois."-13";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>13 </span></th>
								<?php 
									$dat=date('Y-').$mois."-14";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>14</span> </th>
								<?php 
									$dat=date('Y-').$mois."-15";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>15 </span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-16";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 16</span></th>
								<?php 
									$dat=date('Y-').$mois."-17";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 17</span></th>
								<?php 
									$dat=date('Y-').$mois."-18";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>18</span></th>
								<?php 
									$dat=date('Y-').$mois."-19";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>19</span></th>
								<?php 
									$dat=date('Y-').$mois."-20";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>20</span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-21";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 21</span></th>
								<?php 
									$dat=date('Y-').$mois."-22";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 22</span></th>
								<?php 
									$dat=date('Y-').$mois."-23";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>23</span></th>
								<?php 
									$dat=date('Y-').$mois."-24";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>24</span></th>

								<?php 
									$dat=date('Y-').$mois."-25";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");
																	
																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	// $affiche_jour=$ordreprs['jour'];
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 25</span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-26";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 26</span></th>
								<?php 
									$dat=date('Y-').$mois."-27";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 27</span></th>
								<?php 
									$dat=date('Y-').$mois."-28";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;">  <?php echo $ordreprs['jour']??"";?>28</span></th>
								<?php 
									$dat=date('Y-').$mois."-29";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;">   <?php echo $ordreprs['jour']??"";?>29</span></th>
								<?php 
									$dat=date('Y-').$mois."-30";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="blue";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?>30</span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-31";//pour compare avec ce qui se trouve dans la table

																	 $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND dat='$dat' ");

																	 	$ordreprs=$reqpres->fetch_assoc();
																	 	$couleur="";
																	 	if(isset($ordreprs['jour'])){//la condition qui verifie si le jour est identique
																	 		$couleur="bleu";
																	 	}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"><span style="color: white;"><?php echo $ordreprs['jour']??"";?> 31</span></th>
								<th> </th>
								<th></th>
								<th></th>
								<th></th>
							</tr>
						

							<tr>
								<th style="text-align: center;" colspan="3" scope="col">TOTAL JOURS PRESENT</th>

								<th   scope="col"><?php $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND mois='$mois' ");
									$n=0;
									while($reqtotal=$reqpres->fetch_assoc()){

										$n++;
									}
									echo $n;
								?>

 </th>
								
							</tr>								</tbody>
									</table>


					
					
					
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
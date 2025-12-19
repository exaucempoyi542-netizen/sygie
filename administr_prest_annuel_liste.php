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
require("variable_administratif.php");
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


						

<?php require("raccourcis_administratif.php"); ?>
					
					



						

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

<?php require("menu_administratif.php"); ?>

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
						<h4 class="page-title">Prestation</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="administratif.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="">Menu préstation</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="administr_prest_an.php">Rapport annuel</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow">Détail</i>
							</li>
							
						</ul>
					</div>
				  
                                               							         
<br>
<?php 
$cycle=addslashes($_GET['cycle']);
$annee=addslashes($_GET['annee']);

 ?>




<div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;">PRESTATION ENSEIGNANT : DE L'ANNEE SCOLAIRE <?php echo $annee;?></span><br><hr>
Ecole: <span style="color:brown;"><?php echo $cycle; ?></span><br>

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
								
							<input name="annee" value="<?php echo $annee;?>" type="hidden">
							
								
								
									
									<!--<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-print"></i>
											</span> Imprimer</button>
									<button class="btn btn-info btn-border btn-round btn-sm mr-2" onclick="javascript:window.location.href=''"><i class="fa fa-pencil">Exporter</i></button>
														-->
				</form>


				<h4 > <b><span style="color:blue;">P: </span></b> Présent <br> <b><span style="color:red;">A:</span></b> Absent : <br> <b><span style="color:green;">M:</span></b> Malade : <br><b><span>H: </span></b>Heure prestée</h4>
										</div>
									</div>
								</div>
								</div>


						<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
                                        <tr>
                                        <th  scope="col">N°</th>
      <th   scope="col">Matricule</th>
	  <th    scope="col">Noms</th>
      <th     scope="col">Sexe</th>
    
      <th style="text-align: center; "   colspan="4" scope="col">Septembre</th>
      <th style="text-align: center;"  colspan="4" scope="col">Octobre</th>
      <th style="text-align: center;"  colspan="4" scope="col">Novembre</th>
      <th style="text-align: center;"  colspan="4"  scope="col">Decembre</th>
      <th style="text-align: center;"  colspan="4" scope="col">Janvier</th>
      <th style="text-align: center;"  colspan="4"  scope="col">Février</th>
      <th style="text-align: center;"  colspan="4"   scope="col">Mars</th>
      <th style="text-align: center;"  colspan="4"  scope="col">Avril</th>
      <th style="text-align: center;"  colspan="4"  scope="col">Mai</th>
      <th style="text-align: center;"  colspan="4"   scope="col">Juin</th>
      <th style="text-align: center;"  colspan="4" scope="col">Juillet</th>
      <th style="text-align: center;"  colspan="4" scope="col">Total année</th>
								
								<!--<th scope="col">TOTAL MALADE</th>
								<th scope="col">TOTAL JOURS CONGES</th>-->
							</tr>
										</thead>
										<tbody>
								<tr>
                                <th style="background-color: blue;"  colspan="4" scope="col"></th>
                
                <th style="color: blue;" scope="col">P</th>
                <th style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>

                <th style="color: blue;" scope="col">P</th>
                <th style="color: red;"  scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>
                <th style="color: blue;"  scope="col">p</th>
                <th style="color: red;"  scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>
                <th  style="color: blue;"  scope="col">P</th>
                <th  style="color: red;"  scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>
                <th style="color: blue;"   scope="col">P</th>
                <th style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>
                <th style="color: blue;" scope="col">P</th>
                <th  style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>
                <th  style="color: blue;"  scope="col">P</th>
                <th  style="color: red;"  scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>
                <th style="color: blue;"   scope="col">P</th>
                <th style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>
                <th style="color: blue;" scope="col">P</th>
                <th style="color: red;"  scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>
                <th style="color: blue;"   scope="col">P</th>
                <th style="color: red;"   scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>
                <th  style="color: blue;"  scope="col">P</th>
                <th style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>
                <th style="color: blue;" style="color: blue;"  scope="col">P</th>
                <th style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                <th  scope="col">H</th>
                

                                </tr>			
						
							<?php  
							//$dat=date("Y-m-d");
							$harriv=date("H:i:s");
							$req=$con->query("SELECT * FROM affect_ecole WHERE annee='$annee_encours' AND cycle='$cycle' AND ecole='$id_ecole' ORDER BY id ASC");
							$n=1;
							while ($data_aff=$req->fetch_assoc()) {
								// code...
								$cycle=addslashes($data_aff['cycle']);
								
								$id_enseign=addslashes($data_aff['id_enseignant']??"");
								

                                
							
								
							?>
							<tr>
								<th><?php echo $n; ?> </th>
                                 <?php
                                $req=$con->query("SELECT * FROM enseignant WHERE id='$id_enseign' AND ecole='$id_ecole' ORDER BY nom ASC");
							
							$data=$req->fetch_assoc();
								// code...
								
								$id_enseignant=addslashes($data['id']??"");?>
								<th><?php echo $data['id']; ?></th>
                               
								<th><?php echo $data['nom']." ".$data['post']." ".$data['prenom']; ?> <br> 
									</th>
									<th><?php echo $data['sexe']; ?></th>
									
										<th style="color: blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND mois='09'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Absent"){
                        $nbr_absent++;
					}else{

                        $nbr_malade++;
                    }               
				}			
							?>
								<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color: red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
                                                 <th style="color: green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
                                                 <th>
												 <?php 
                                         
                                                 echo $nbr_heure; ?>H
												 </th>
                                                 
										<th style="color: blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND mois='10'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Absent"){
                        $nbr_absent++;
					}else{

                        $nbr_malade++;
                    }               
				}			
							?>
								<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color: red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
                                                 <th style="color: green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
                                                 <th>
												 <?php 
                                         
                                                 echo $nbr_heure; ?>H
												 </th>


                                                 
										<th style="color: blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND mois='11'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Absent"){
                        $nbr_absent++;
					}else{

                        $nbr_malade++;
                    }               
				}			
							?>
								<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color: red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
                                                 <th style="color: green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
                                                 <th>
												 <?php 
                                         
                                                 echo $nbr_heure; ?>H
												 </th>

                                                 
										<th style="color: blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND mois='12'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Absent"){
                        $nbr_absent++;
					}else{

                        $nbr_malade++;
                    }               
				}			
							?>
								<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color: red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
                                                 <th style="color: green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
                                                 <th>
												 <?php 
                                         
                                                 echo $nbr_heure; ?>H
												 </th>
                                                 
										<th style="color: blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND mois='01'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Absent"){
                        $nbr_absent++;
					}else{

                        $nbr_malade++;
                    }               
				}			
							?>
								<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color: red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
                                                 <th style="color: green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
                                                 <th>
												 <?php 
                                         
                                                 echo $nbr_heure; ?>H
												 </th>

                                                 
										<th style="color: blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND mois='02'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Absent"){
                        $nbr_absent++;
					}else{

                        $nbr_malade++;
                    }               
				}			
							?>
								<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color: red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
                                                 <th style="color: green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
                                                 <th>
												 <?php 
                                         
                                                 echo $nbr_heure; ?>H
												 </th>

                                                 
										<th style="color: blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND mois='03'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Absent"){
                        $nbr_absent++;
					}else{

                        $nbr_malade++;
                    }               
				}			
							?>
								<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color: red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
                                                 <th style="color: green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
                                                 <th>
												 <?php 
                                         
                                                 echo $nbr_heure; ?>H
												 </th>
                                                 
										<th style="color: blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND mois='04'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Absent"){
                        $nbr_absent++;
					}else{

                        $nbr_malade++;
                    }               
				}			
							?>
								<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color: red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
                                                 <th style="color: green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
                                                 <th>
												 <?php 
                                         
                                                 echo $nbr_heure; ?>H
												 </th>

                                                 
										<th style="color: blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND mois='05'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Absent"){
                        $nbr_absent++;
					}else{

                        $nbr_malade++;
                    }               
				}			
							?>
								<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color: red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
                                                 <th style="color: green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
                                                 <th>
												 <?php 
                                         
                                                 echo $nbr_heure; ?>H
												 </th>
                                                 
										<th style="color: blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND mois='06'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Absent"){
                        $nbr_absent++;
					}else{

                        $nbr_malade++;
                    }               
				}			
							?>
								<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color: red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
                                                 <th style="color: green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
                                                 <th>
												 <?php 
                                         
                                                 echo $nbr_heure; ?>H
												 </th>

                                                 
										<th style="color: blue;">
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND mois='07'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Absent"){
                        $nbr_absent++;
					}else{

                        $nbr_malade++;
                    }               
				}			
							?>
								<?php echo $nbr_present; ?>	j

												 </th>
												 <th style="color: red;">
												 <?php echo $nbr_absent; ?>	J
												 </th>
                                                 <th style="color: green;">
												 <?php echo $nbr_malade; ?>	J
												 </th>
                                                 <th>
												 <?php 
                                         
                                                 echo $nbr_heure; ?>H
												 </th>

                                                 <th  style="color: blue;"> 

                                                 <?php 
                                        $reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND annee='$annee'");
                                        $nbr_totalpresent=0;
                                        $nbr_totalabsent=0;
                                        $nbr_totalheure=0;
                                        $nbr_totalmalade=0;
                                        while ($dispo=$reqp->fetch_assoc()) {
                                          
                                            $nbr_totalheure=$nbr_totalheure+$dispo['nbr_heur'];
                                            // code...
                                            if ($dispo['statut']=="Présent") {
                                                // code...
                                                $nbr_totalpresent++;
                                                
                                            }elseif($dispo['statut']=="Absent"){
                                                $nbr_totalabsent++;
                                            }else{
                        
                                                $nbr_totalmalade++;
                                            }               
                                        }			
                                                
                                         echo $nbr_totalpresent; ?>J
                                                 </th>
                                                 <th  style="color: red;"> <?php echo $nbr_totalabsent; ?>J </th>
                                                 <th style="color: green;"> <?php echo $nbr_totalmalade; ?>J </th>
                                                 <th  style="color: blue;"> <?php echo $nbr_totalheure; ?>H </th>
						
							</tr>
							<?php $n++; } ?>
						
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
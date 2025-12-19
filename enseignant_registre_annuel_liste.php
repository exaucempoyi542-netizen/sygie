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
        <?php 
$cycle=addslashes($_GET['cycle']);
$classe=addslashes($_GET['classe']);
$section=addslashes($_GET['section']);
$annee=addslashes($_GET['annee']);
?>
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
								<a href="enseignant_registre.php">Menu</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="enseignant_registre_annuel.php"><?php echo $annee;?></a>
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




<div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;">RIGISTRE PRESENCE ANNEE : <?php echo $annee;?></span><br><hr>
Cycle: <span style="color:brown;"><?php echo $cycle; ?></span><br>
Classe:<span style="color:brown;"><?php echo $classe; ?></span><br>
Option:<span style="color:brown;"><?php echo $section; ?></span><br>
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

											<form method="POST" action="rapport/rap_regist_annuel.php">
					
						
							<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
							<input name="classe" value="<?php echo $classe;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">
							<input name="annee" value="<?php echo $annee;?>" type="hidden">	
							
								
								
									
									<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-print"></i>
											</span> Imprimer</button>
									<!--<button class="btn btn-info btn-border btn-round btn-sm mr-2" onclick="javascript:window.location.href=''"><i class="fa fa-pencil">Exporter</i></button>
														-->
														<h4 > <b><span style="color:blue;">P: </span></b> Présent <br> <b><span style="color:red;">A:</span></b> Absent : <br> <b><span style="color:green;">M:</span></b> Malade</h4>
				
				</form>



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
    
      <th style="text-align: center; "  colspan="3" scope="col">Septembre</th>
      <th style="text-align: center; " colspan="3" scope="col">Octobre</th>
      <th style="text-align: center; " colspan="3" scope="col">Novembre</th>
      <th style="text-align: center; " colspan="3"  scope="col">Decembre</th>
      <th style="text-align: center; " colspan="3" scope="col">Janvier</th>
      <th style="text-align: center; " colspan="3"  scope="col">Février</th>
      <th style="text-align: center; " colspan="3"   scope="col">Mars</th>
      <th style="text-align: center; " colspan="3"  scope="col">Avril</th>
      <th style="text-align: center; " colspan="3"  scope="col">Mai</th>
      <th style="text-align: center; " colspan="3"   scope="col">Juin</th>
      <th style="text-align: center; " colspan="3" scope="col">Juillet</th>
      <th style="text-align: center; " colspan="3" scope="col">Total année</th>
    </tr>
    
										</thead>
										
											
						<tbody>
                        
    <tr> 
    			
                <th style="background-color: blue;"  colspan="4" scope="col"></th>
                <th style="color: blue;" scope="col">P</th>
                <th style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
               

                <th style="color: blue;" scope="col">P</th>
                <th style="color: red;"  scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
               
                <th style="color: blue;"  scope="col">p</th>
                <th style="color: red;"  scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                
                <th  style="color: blue;"  scope="col">P</th>
                <th  style="color: red;"  scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                
                <th style="color: blue;"   scope="col">P</th>
                <th style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                
                <th style="color: blue;" scope="col">P</th>
                <th  style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
             
                <th  style="color: blue;"  scope="col">P</th>
                <th  style="color: red;"  scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                
                <th style="color: blue;"   scope="col">P</th>
                <th style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                
                <th style="color: blue;" scope="col">P</th>
                <th style="color: red;"  scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                
                <th style="color: blue;"   scope="col">P</th>
                <th style="color: red;"   scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                
                <th  style="color: blue;"  scope="col">P</th>
                <th style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                
                <th style="color: blue;" style="color: blue;"  scope="col">P</th>
                <th style="color: red;" scope="col">A</th>
                <th style="color: green;" scope="col">M</th>
                
                
              </tr>
							<?php  
							$dat=date("Y-m-d");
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
                                $nom=addslashes($data['nom']??"");
                                $post=addslashes($data['post']??"");
                                $prenom=addslashes($data['prenom']??"");
                                $sexe=addslashes($data['sexe']??"");
								$mtr=$data['id'];
							?>
							<tr>
								<th><?php echo $n; ?> </th>
								<th><?php echo $id_eleve;?></th>
								<th><?php echo $nom." ".$post." ".$prenom; ?></th>
                                <th><?php echo $sexe;?></th>  
									
									<?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='09'");
				$nbr_present9=0;
				$nbr_absent9=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present9++;
					}elseif($dispo['statut']=="Absent") {
						// code...
						$nbr_absent9++;
					}else{
						$nbr_malade++;	
					}
				}
						?> 		 
							<th style="color: blue;"><?php echo $nbr_present9;?></th>
							<th style="color: red;"><?php echo $nbr_absent9;?></th>
							<th style="color: green;"><?php echo $nbr_malade;?></th>


							<?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='10'");
				$nbr_present10=0;
				$nbr_absent10=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present10++;
					}elseif($dispo['statut']=="Absent") {
						// code...
						$nbr_absent10++;
					}else{
						$nbr_malade++;	
					}
				}
						?> 		 
							<th style="color: blue;"><?php echo $nbr_present10;?></th>
							<th style="color: red;"><?php echo $nbr_absent10;?></th>
							<th style="color: green;"><?php echo $nbr_malade;?></th>

            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='11'");
				$nbr_present11=0;
				$nbr_absent11=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present11++;
					}elseif($dispo['statut']=="Absent") {
						// code...
						$nbr_absent11++;
					}else{
						$nbr_malade++;	
					}
				}
						?> 		 
							<th style="color: blue;"><?php echo $nbr_present11;?></th>
							<th style="color: red;"><?php echo $nbr_absent11;?></th>
							<th style="color: green;"><?php echo $nbr_malade;?></th>

            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='12'");
				$nbr_present12=0;
				$nbr_absent12=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present12++;
					}elseif($dispo['statut']=="Absent") {
						// code...
						$nbr_absent12++;
					}else{
						$nbr_malade++;	
					}
				}
						?> 		 
							<th style="color: blue;"><?php echo $nbr_present12;?></th>
							<th style="color: red;"><?php echo $nbr_absent12;?></th>
							<th style="color: green;"><?php echo $nbr_malade;?></th>

            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='01'");
				$nbr_present1=0;
				$nbr_absent1=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present1++;
					}elseif($dispo['statut']=="Absent") {
						// code...
						$nbr_absent1++;
					}else{
						$nbr_malade++;	
					}
				}
						?> 		 
							<th style="color: blue;"><?php echo $nbr_present1;?></th>
							<th style="color: red;"><?php echo $nbr_absent1;?></th>
							<th style="color: green;"><?php echo $nbr_malade;?></th>

            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='02'");
				$nbr_present2=0;
				$nbr_absent2=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present2++;
					}elseif($dispo['statut']=="Absent") {
						// code...
						$nbr_absent2++;
					}else{
						$nbr_malade++;	
					}
				}
						?> 		 
							<th style="color: blue;"><?php echo $nbr_present2;?></th>
							<th style="color: red;"><?php echo $nbr_absent2;?></th>
							<th style="color: green;"><?php echo $nbr_malade;?></th>

            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='03'");
				$nbr_present3=0;
				$nbr_absent3=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present3++;
					}elseif($dispo['statut']=="Absent") {
						// code...
						$nbr_absent3++;
					}else{
						$nbr_malade++;	
					}
				}
						?> 		 
							<th style="color: blue;"><?php echo $nbr_present3;?></th>
							<th style="color: red;"><?php echo $nbr_absent3;?></th>
							<th style="color: green;"><?php echo $nbr_malade;?></th>

            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='04'");
				$nbr_present4=0;
				$nbr_absent4=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present4++;
					}elseif($dispo['statut']=="Absent") {
						// code...
						$nbr_absent4++;
					}else{
						$nbr_malade++;	
					}
				}
						?> 		 
							<th style="color: blue;"><?php echo $nbr_present4;?></th>
							<th style="color: red;"><?php echo $nbr_absent4;?></th>
							<th style="color: green;"><?php echo $nbr_malade;?></th>

            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='05'");
				$nbr_present5=0;
				$nbr_absent5=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present5++;
					}elseif($dispo['statut']=="Absent") {
						// code...
						$nbr_absent5++;
					}else{
						$nbr_malade++;	
					}
				}
						?> 		 
							<th style="color: blue;"><?php echo $nbr_present5;?></th>
							<th style="color: red;"><?php echo $nbr_absent5;?></th>
							<th style="color: green;"><?php echo $nbr_malade;?></th>

            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='06'");
				$nbr_present6=0;
				$nbr_absent6=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present6++;
					}elseif($dispo['statut']=="Absent") {
						// code...
						$nbr_absent6++;
					}else{
						$nbr_malade++;	
					}
				}
						?> 		 
							<th style="color: blue;"><?php echo $nbr_present6;?></th>
							<th style="color: red;"><?php echo $nbr_absent6;?></th>
							<th style="color: green;"><?php echo $nbr_malade;?></th>
            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='07'");
				$nbr_present7=0;
				$nbr_absent7=0;
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present5++;
					}elseif($dispo['statut']=="Absent") {
						// code...
						$nbr_absent5++;
					}else{
						$nbr_malade++;	
					}
				}
						?> 		 
							<th style="color: blue;"><?php echo $nbr_present5;?></th>
							<th style="color: red;"><?php echo $nbr_absent5;?></th>
							<th style="color: green;"><?php echo $nbr_malade;?></th>

                           <b> <th style="color: blue;"><?php $total_present=$nbr_present9+$nbr_present10+$nbr_present11+$nbr_present12+$nbr_present1+$nbr_present2+$nbr_present3+$nbr_present4+$nbr_present5+$nbr_present6+$nbr_present7;
                            
                            echo $total_present;?></th></b>
							<b><th  style="color: red;"><?php
                            $total_absent=$nbr_absent9+$nbr_absent10+$nbr_absent11+$nbr_absent12+$nbr_absent1+$nbr_absent2+$nbr_absent3+$nbr_absent4+$nbr_absent5+$nbr_absent6+$nbr_absent7;
                            echo $total_absent;?></th></b>
<th style="color:green;">
<?php 

$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND annee='$annee'");
				
				$nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					
						$nbr_malade++;	
					
				}
				echo $nbr_malade;
				?> 
				</th>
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
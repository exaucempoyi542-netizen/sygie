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
								<a href="">Annuel</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
						</ul>
					</div>
				  
                    <?php $annee=$_POST['annee_tous']; 
							//$id=$_POST['id'];
                            $req_agent=$con->query("SELECT * FROM agent WHERE id='$id_agent'");
                                    $data_agent=$req_agent->fetch_assoc();
						?>
                                 							         
<br>
<h4 class="page-title">Présence de <span style="color:blue;"> <?php echo $nom_agent." ".$prenom_agent;?></span> Année :<span style="color:brown;"><?php echo $annee;?></span> </h4>
                                                      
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
                                            <th scope="col">MOIS</th>
								<th scope="col">TOTAL JOURS PRESENT</th>
								<th scope="col">TOTAL JOURS ABSENT</th>
								<!--<th scope="col">TOTAL MALADE</th>
								<th scope="col">TOTAL JOURS CONGES</th>-->
											</tr>
										</thead>
										<tbody>
                                       
                            
  	

     
                                        <tr>
								<?php  
							
							$req_janv=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='01' ");
							$n_janv=0;
							$nombrejour="26";
							while ($data_janv=$req_janv->fetch_assoc()) {
								
							$n_janv++;

								}?>
								<th>Janvier</th>
								<?php $absence_janv=$nombrejour-$n_janv;?>
								<th> <?php echo $n_janv; ?> </th>
								<th><?php echo $absence_janv;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr>
								<?php  
							
							$req_fev=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='02' ");
							$n_fev=0;
							$nombrejour="26";
							while ($data_fev=$req_fev->fetch_assoc()) {
								
							$n_fev++;

								}?>
								<th>Février</th>
								<?php $absence_fev=$nombrejour-$n_fev;?>
								<th> <?php echo $n_fev; ?> </th>
								<th><?php echo $absence_fev;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr>
								<?php  
							
							$req_mars=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='03' ");
							$n_mars=0;
							$nombrejour="26";
							while ($data_mars=$req_mars->fetch_assoc()) {
								
							$n_mars++;

								}?>
								<th>Mars</th>
								<?php $absence_mars=$nombrejour-$n_mars;?>
								<th> <?php echo $n_mars; ?> </th>
								<th><?php echo $absence_mars;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr>
								<?php  
							
							$req_avril=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='04' ");
							$n_avril=0;
							$nombrejour="26";
							while ($data_avril=$req_avril->fetch_assoc()) {
								
							$n_avril++;

								}?>
								<th>Avril</th>
								<?php $absence_avril=$nombrejour-$n_avril;?>
								<th> <?php echo $n_avril; ?> </th>
								<th><?php echo $absence_avril;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr>
								<?php  
							
							$req_mai=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='05' ");
							$n_mai=0;
							$nombrejour="26";
							while ($data_mai=$req_mai->fetch_assoc()) {
								
							$n_mai++;

								}?>
								<th>Mai</th>
								<?php $absence_mai=$nombrejour-$n_mai;?>
								<th> <?php echo $n_mai; ?> </th>
								<th><?php echo $absence_mai;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr>
								<?php  
							
							$req_juin=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='06' ");
							$n_juin=0;
							$nombrejour="26";
							while ($data_juin=$req_juin->fetch_assoc()) {
								
							$n_juin++;

								}?>
								<th>Juin</th>
								<?php $absence_juin=$nombrejour-$n_juin;?>
								<th> <?php echo $n_juin; ?> </th>
								<th><?php echo $absence_juin;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr>
								<?php  
							
							$req_juillet=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='07' ");
							$n_juillet=0;
							$nombrejour="26";
							while ($data_juillet=$req_juillet->fetch_assoc()) {
								
							$n_juillet++;

								}?>
								<th>Juillet</th>
								<?php $absence_juillet=$nombrejour-$n_juillet;?>
								<th> <?php echo $n_juillet; ?> </th>
								<th><?php echo $absence_juillet;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr>
								<?php  
							
							$req_aout=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='08' ");
							$n_aout=0;
							$nombrejour="26";
							while ($data_aout=$req_aout->fetch_assoc()) {
								
							$n_aout++;

								}?>
								<th>Aout</th>
								<?php $absence_aout=$nombrejour-$n_aout;?>
								<th> <?php echo $n_aout; ?> </th>
								<th><?php echo $absence_aout;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr>
								<?php  
							
							$req_septembre=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='09' ");
							$n_septembre=0;
							$nombrejour="26";
							while ($data_septembre=$req_septembre->fetch_assoc()) {
								
							$n_septembre++;

								}?>
								<th>Septembre</th>
								<?php $absence_septembre=$nombrejour-$n_septembre;?>
								<th> <?php echo $n_septembre; ?> </th>
								<th><?php echo $absence_septembre;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr>
								<?php  
							
							$req_octobre=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='10' ");
							$n_octobre=0;
							$nombrejour="26";
							while ($data_octobre=$req_octobre->fetch_assoc()) {
								
							$n_octobre++;

								}?>
								<th>Octobre</th>
								<?php $absence_octobre=$nombrejour-$n_octobre;?>
								<th> <?php echo $n_octobre; ?> </th>
								<th><?php echo $absence_octobre;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr>
								<?php  
							
							$req_novembre=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='11' ");
							$n_novembre=0;
							$nombrejour="26";
							while ($data_novembre=$req_novembre->fetch_assoc()) {
								
							$n_novembre++;

								}?>
								<th>Novembre</th>
								<?php $absence_novembre=$nombrejour-$n_novembre;?>
								<th> <?php echo $n_novembre; ?> </th>
								<th><?php echo $absence_novembre;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr>
								<?php  
							
							$req_decembre=$con->query("SELECT * FROM presence_agent WHERE id_agent='$id_agent' AND annee='$annee' AND mois='12' ");
							$n_decembre=0;
							$nombrejour="26";
							while ($data_decembre=$req_decembre->fetch_assoc()) {
								
							$n_decembre++;

								}?>
								<th>Decembre</th>
								<?php $absence_decembre=$nombrejour-$n_decembre;?>
								<th> <?php echo $n_decembre; ?> </th>
								<th><?php echo $absence_decembre;?> </th>
								<!--<th><?php echo $total_presence;?> </th>
								<th><?php echo $total_presence;?> </th>-->
							</tr>
							<tr> 
									<th>TOTAL ANNUEL</th>
									<?php $total_presence=$n_janv+$n_fev+$n_mars+$n_avril+$n_mai+$n_juin+$n_juillet+$n_aout+$n_septembre+$n_octobre+$n_novembre+$n_decembre; ?>
									<th><?php echo $total_presence; ?></th>
									<?php $total_absence=$absence_janv+$absence_fev+$absence_mars+$absence_avril+$absence_mai+$absence_juin+$absence_juillet+$absence_aout+$absence_septembre+$absence_octobre+$absence_novembre+$absence_decembre; ?>
									<th><?php echo $total_absence; ?></th>
							</tr>
										</tbody>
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
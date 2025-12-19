<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
require("variable_ipp.php");
$table=!empty($_GET['table']) ? trim($_GET['table']) : '';
$ecole=!empty($_GET['ecole']) ? trim($_GET['ecole']) : '';
$data=!empty($_GET['data']) ? trim($_GET['data']) : '';
$frais=!empty($_GET['frais']) ? trim($_GET['frais']) : '';
$table_array=array("frais_", "'", ",", ".");
$table_paiement=str_replace($table_array, "paiement_", $frais);

	?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title><?php echo $data_ipp['lib'];?></title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href=""/>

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


						

<?php require("raccourcis_ecole.php"); ?>
					
					



						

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

<?php require("menu_ipp.php"); ?>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">

			<br><br><br>
				


				<div class="page-inner mt--5">

				
				
			
											<?php 
											$select=$con->query("SELECT * FROM $table_paiement WHERE ecole='$ecole'");
											$nbr_valide=0;
											$montant_paye=0;
											while ($data_row=$select->fetch_assoc()) {
												# code...
												$nbr_valide++;
												$montant_paye=$montant_paye+$data_row['montant'];
											}


											 	$nbr=0;
												

											$sous_prov=addslashes($data_ipp['sous_prov']);
											
												
												
												$req_primaire=$con->query("SELECT * FROM $data WHERE id_ecole='$ecole'");
							while ($data_primaire=$req_primaire->fetch_assoc()) {
													# code...
								$nbr++;
												}
												$montant=0;
												$devise="";
												$req_frais=$con->query("SELECT * FROM $frais");
												while ($data=$req_frais->fetch_assoc()) {
													# code...
													$montant=$montant+$data['montant'];
													$devise=$data['devise'];
												}
												
											?>
											
					<form method="POST" action="finaliste/index.php">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										<input type="hidden" name="ecole" value="<?php echo $ecole; ?>">
										<input type="hidden" name="frais" value="<?php echo $frais; ?>">
										<div class="col-12 col-md-8">
											<div class="form-group">
												<label for="email2">Nombre de finaliste</label>
												<input type="number" class="form-control"  value="<?php echo $nbr-$nbr_valide; ?>" name="nbr" required disabled>
												
											</div>
											<div class="form-group">
												<label for="email2">Montant par finaliste</label>
												<div style="display:flex;">
												<input type="number" class="form-control"  value="<?php echo $montant; ?>" name="m" required disabled>
												<input type="text" class="form-control"  value="<?php echo $devise; ?>" name="devise" required disabled>
												</div>
											</div>
												<div class="form-group">
												<label for="email2">Montant total</label>
												<div style="display:flex;">
												<input type="number" class="form-control"  value="<?php echo $montant*$nbr-$montant_paye; ?>" name="montant" required disabled>
												<input type="text" class="form-control"  value="<?php echo $devise; ?>" name="lib" required disabled>
												</div>
											</div>
											<input type="hidden" name="montant" value="<?php echo $montant*$nbr-$montant_paye; ?>">
										<input type="hidden" name="devise" value="<?php echo $devise; ?>">
										<input type="hidden" name="nbr" value="<?php echo $nbr-$nbr_valide; ?>">
										</div>


									</div>


								</div>
								<div class="card-action" <?php if ($nbr-$nbr_valide==0) {
									# code...
									echo 'style="display: none;"';
								} ?> >
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Enregistrer</button>
									
								</div>
							</div>
						</div>
					</div>
</form>

					
					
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
</body>
</html>
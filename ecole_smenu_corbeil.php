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
require("variable_ecole.php");
//$id_update=!empty($_GET['id']) ? trim($_GET['id']) : '';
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

<?php require("menu_ecole.php");

 $check_table_recu=$con->query("CREATE TABLE IF NOT EXISTS recu_del(ref VARCHAR(255) PRIMARY KEY, matricule VARCHAR(255), nom VARCHAR(255),annee VARCHAR(255), dat VARCHAR(255), heure VARCHAR(255), lib VARCHAR(255),tranche VARCHAR(255), montantpercu VARCHAR(255),rest VARCHAR(255), devise VARCHAR(255), users VARCHAR(255),  cycle VARCHAR(255), classe VARCHAR(255), ecole VARCHAR(255),dat_del VARCHAR(255), del VARCHAR(255)) ENGINE=INNODB DEFAULT CHARSET=utf8");
$check_table_recu_autre=$con->query("CREATE TABLE IF NOT EXISTS recu_autre__del(ref VARCHAR(255) PRIMARY KEY, matricule VARCHAR(255), nom VARCHAR(255),annee VARCHAR(255), dat VARCHAR(255), heure VARCHAR(255), lib VARCHAR(255), montantpercu VARCHAR(255), devise VARCHAR(255), users VARCHAR(255),  cycle VARCHAR(255), classe VARCHAR(255), ecole VARCHAR(255), section VARCHAR(255), options VARCHAR(255), dat_del VARCHAR(255), del VARCHAR(255)) ENGINE=INNODB DEFAULT CHARSET=utf8");


?>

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
						<h4 class="page-title">Ecole</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="ecole.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Corbeil</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>                         
                            
						</ul>
					</div>
                       <br><br> 

                     <h4  style="color: blue;"   class="page-title">Gestion corbeil</h4>
                    <div class="row">
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="fas fa-adjust
"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_corb_paie.php">Corbeil paiement<small></small></a></b></h5>
										<small class="text-muted">Frais scolaire</small>
									</div>
								</div>
							</div>
						</div>
                        <div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="flaticon-box-3"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_valide_eleve.php">Corbeil paiement autr <small></small></a></b></h5>
										<small class="text-muted">Autres frais</small>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="flaticon-box-3"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_valide_eleve.php">Corbeil caisse <small></small></a></b></h5>
										<small class="text-muted">Delete</small>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="fas fa-book"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_eleve_liste_info.php">Corbeil Elève<small></small></a></b></h5>
										<small class="text-muted">Delete</small>
									</div>
								</div>
							</div>
						</div>

                        <!--
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="fas fa-book"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_eleve_select_categorie.php">Attribution catégorie<small></small></a></b></h5>
										<small class="text-muted"></small>
									</div>
								</div>
							</div>
						</div>

						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="fas fa-graduation-cap"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_migr_menu.php">Migration  <small></small></a></b></h5>
										<small class="text-muted">Elève</small>
									</div>
								</div>
							</div>
						</div>

                    <div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="fas fa-graduation-cap"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_migr_elev_rech.php">Migration par élève <small></small></a></b></h5>
										<small class="text-muted">Recherche</small>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="fas fa-graduation-cap"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_carte.php">Carte d'élève  <small></small></a></b></h5>
										<small class="text-muted">Elève</small>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="fas fa-graduation-cap"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_eleve_maint_select.php">Maintenance<small></small></a></b></h5>
										<small class="text-muted">Recuperation élève</small>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="fas fa-graduation-cap"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_menu_list_eleve.php">Liste élèves<small></small></a></b></h5>
										<small class="text-muted">mise à jour</small>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="fas fa-graduation-cap"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="">Discipline/conduite<small></small></a></b></h5>
										<small class="text-muted">mise à jour</small>
									</div>
								</div>
							</div>
						</div>
-->
					</div>

                  

					<h4 style="color: green;" class="page-title">Historique opération</h4>


                    <div class="row">
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-success mr-3">
										<i class="flaticon-folder"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_menu_list_eleve_tous.php">Update élève<small></small></a></b></h5>
										<small class="text-muted">Elève</small>
									</div>
								</div>
							</div>
						
						</div>
				<!--	<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-success mr-3">
										<i class="flaticon-envelope-1"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_menu_eff_eleve_tous.php">Rapport effectif<small></small></a></b></h5>
										<small class="text-muted">Elève</small>
									</div>
								</div>
							</div>
						</div>-->
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-success mr-3">
										<i class="flaticon-inbox"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_hist_elev_menu_list.php">Historique effectif<small></small></a></b></h5>
										<small class="text-muted">Elèves</small>
									</div>
								</div>
							</div>
						</div>
						<!--<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-success mr-3">
										<i class="flaticon-inbox"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="">Statistique effectif<small></small></a></b></h5>
										<small class="text-muted">Elèves</small>
									</div>
								</div>
							</div>
						</div>-->
					</div>
                    
					
    
    
   
    



				
					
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
		
	<iframe src="publicite_body.html" style="width:100%; height:70px;">
-->
</body>
</html
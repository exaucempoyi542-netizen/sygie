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

<?php require("menu_ecole.php"); ?>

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
						<h4 class="page-title">Caisse</h4>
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
								<a href="ecole_smenu_caisse.php">Rapport</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
						</ul>
					</div>
				  
         
	<div class="col-md-6">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title">Rapport Caisse</h4>
								</div>
								<div class="card-body">
									<ul class="nav nav-pills nav-secondary  nav-pills-no-bd nav-pills-icons justify-content-center" id="pills-tab-with-icon" role="tablist">


										<li class="nav-item">
											<a class="nav-link active" id="pills-home-tab-icon" data-toggle="pill" href="#pills-home-icon" role="tab" aria-controls="pills-home-icon" aria-selected="true">
												<i class="flaticon-download"></i>
												Entrés
											</a>
										</li>



										<li class="nav-item">
											<a class="nav-link" id="pills-profile-tab-icon" data-toggle="pill" href="#sorties" role="tab" aria-controls="pills-profile-icon" aria-selected="false">
												<i class="flaticon-upward"></i>
												Sorties
											</a>
										</li>


										

										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab-icon" data-toggle="pill" href="#entresMotif" role="tab" aria-controls="pills-contact-icon" aria-selected="false">
												<i class="flaticon-down-arrow-3"></i>
												Entrés selon un motif
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab-icon" data-toggle="pill" href="#sortiesMotif" role="tab" aria-controls="pills-contact-icon" aria-selected="false">
												<i class="flaticon-up-arrow-2"></i>
												Sorties selon un motif
											</a>
										</li>

										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab-icon" data-toggle="pill" href="#caisse" role="tab" aria-controls="pills-contact-icon" aria-selected="false">
												<i class="flaticon-coins"></i>
												Caisse sans repport
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab-icon" data-toggle="pill" href="#caisseRepport" role="tab" aria-controls="pills-contact-icon" aria-selected="false">
												<i class="flaticon-database"></i>
												Caisse avec repport
											</a>
										</li>

										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab-icon" data-toggle="pill" href="#etatFin" role="tab" aria-controls="pills-contact-icon" aria-selected="false">
												<i class="flaticon-graph"></i>
												Etat financier
											</a>
										</li>



									</ul>
									<div class="tab-content mt-2 mb-3" id="pills-with-icon-tabContent">
										<div class="tab-pane fade show active" id="pills-home-icon" role="tabpanel" aria-labelledby="pills-home-tab-icon">

											<form method="POST" action="ecole_rap_caisse_entree.php">
												<div class="form-group">
												    <label for="email2">Date début </label>
												    <input type="date"   class="form-control" name="datdeb" required>
											    </div>
                                                <div class="form-group">
												    <label for="email2">Date fin </label>
												    <input type="date"   class="form-control" name="datfin" required>
											    </div>
											    <div class="card-action">
											    <button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="flaticon-interface-6"></i>
											</span> Parcourir</button>
											</div>

											 </form>

										</div>

										<div class="tab-pane fade" id="sorties" role="tabpanel" aria-labelledby="pills-profile-tab-icon">
												<form method="GET" action="caisse_sortie.php">
												<div class="form-group">
												    <label for="email2">Date début </label>
												    <input type="date"   class="form-control" name="datdeb" required>
											    </div>
                                                <div class="form-group">
												    <label for="email2">Date fin </label>
												    <input type="date"   class="form-control" name="datfin" required>
											    </div>
											    <div class="card-action">
											    <button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="flaticon-interface-6"></i>
											</span> Parcourir</button>
											</div>

											 </form>
										</div>
										<div class="tab-pane fade" id="entresMotif" role="tabpanel" aria-labelledby="pills-contact-tab-icon">
											<form method="GET" action="caisse_entre_motif.php">
											<div class="form-group">
												    <label for="email2">Motif </label>
												    <select class="form-control" name="motif">
												    <option value="paiement_frais" >Paiment Frais</option>
		<?php $req=$con->query("SELECT * FROM motif_entre WHERE ecole='$id_ecole'");
		$data=$req->fetch_assoc(); ?>
									<option value="<?php echo addslashes($data['lib']);?>"><?php echo $data['lib'];?></option>
												    	<?php ?>
												    </select>
												    
											    </div>
												<div class="form-group">
												    <label for="email2">Date début </label>
												    <input type="date"   class="form-control" name="datdeb" required>
											    </div>
                                                <div class="form-group">
												    <label for="email2">Date fin </label>
												    <input type="date"   class="form-control" name="datfin" required>
											    </div>
											    <div class="card-action">
											    <button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="flaticon-interface-6"></i>
											</span> Parcourir</button>
											</div>

											 </form>
										</div>

										<div class="tab-pane fade" id="sortiesMotif" role="tabpanel" aria-labelledby="pills-contact-tab-icon">
											<form method="GET" action="caisse_sortie_motif.php">
											<div class="form-group">
												    <label for="email2">Motif </label>
												    <select class="form-control" name="motif">
												    
		<?php $req=$con->query("SELECT * FROM motif_sortie WHERE ecole='$id_ecole'");
		$data=$req->fetch_assoc(); ?>
									<option value="<?php echo addslashes($data['lib']);?>"><?php echo $data['lib'];?></option>
												    	<?php ?>
												    </select>
												    
											    </div>
												<div class="form-group">
												    <label for="email2">Date début </label>
												    <input type="date"   class="form-control" name="datdeb" required>
											    </div>
                                                <div class="form-group">
												    <label for="email2">Date fin </label>
												    <input type="date"   class="form-control" name="datfin" required>
											    </div>
											    <div class="card-action">
											    <button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="flaticon-interface-6"></i>
											</span> Parcourir</button>
											</div>

											 </form>
										</div>


										<div class="tab-pane fade" id="caisse" role="tabpanel" aria-labelledby="pills-contact-tab-icon">
											<form method="GET" action="caisse_sans_repport.php">
												<div class="form-group">
												    <label for="email2">Date début </label>
												    <input type="date"   class="form-control" name="datdeb" required>
											    </div>
                                                <div class="form-group">
												    <label for="email2">Date fin </label>
												    <input type="date"   class="form-control" name="datfin" required>
											    </div>
											    <div class="card-action">
											    <button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="flaticon-interface-6"></i>
											</span> Parcourir</button>
											</div>

											 </form>
										</div>

										<div class="tab-pane fade" id="caisseRepport" role="tabpanel" aria-labelledby="pills-contact-tab-icon">
											<form method="GET" action="caisse_avec_repport.php">
												<div class="form-group">
												    <label for="email2">Date début </label>
												    <input type="date"   class="form-control" name="datdeb" required>
											    </div>
                                                <div class="form-group">
												    <label for="email2">Date fin </label>
												    <input type="date"   class="form-control" name="datfin" required>
											    </div>
											    <div class="card-action">
											    <button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="flaticon-interface-6"></i>
											</span> Parcourir</button>
											</div>

											 </form>
										</div>

										<div class="tab-pane fade" id="etatFin" role="tabpanel" aria-labelledby="pills-contact-tab-icon">
											.....<br>
											.....<br>
											.....<br>


										</div>




									</div>
								</div>
							</div>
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
	-->	
</body>
</html>
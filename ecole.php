<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
require("variable_ecole.php");


$ecole=addslashes($_SESSION["username"]);
  $dat=date('Y-m-d');
  $req_ab=$con->query("SELECT * FROM abonnement WHERE ecole='$ecole' AND dat>'$dat' AND statut LIKE'%valide%' ORDER BY id DESC");
  $rep=$req_ab->fetch_assoc();
  if (!isset($rep['dat'])) {
    // code...
    header("Location: ecole_data_abonnement.php");
  }
	?>
<!DOCTYPE html>
<html lang="fr">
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

	<!-- code adsens pour les annonces-->
<script async src=https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874 crossorigin="anonymous"></script>
	
	<!-- code google set console pour diffusé les pages sur google-->
	<meta name="google-site-verification" content="dt_BkIuuHi-H1iQRfW4qVtbsRNXVatTKREzb2eLidxk" />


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
<?php $req_hist=$con->query("SELECT * FROM historique WHERE ecole='$ecole'");
			$data_hist=$req_hist->fetch_assoc();
			$nbrj=$data_hist['nbrjr'];
			$datdeb=$data_hist['datdeb'];
			$datfin=$data_hist['datfin'];
			$statut=$data_hist['statut'];
			?>
		<div class="main-panel">
			<div class="content">
				<div class="panel-header bg-primary-gradient">
					<div class="page-inner py-5">
						<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
							<div>
							<center><b><h4 class="text-white op-7 mb-2">République Démocratique du Congo</h4></b></center>
                            <center><b><h3 class="text-white op-7 mb-2">Ministère de<span>l'EDU-NC</span></h3></b></center>
							<center><b><h3 class="text-white op-7 mb-2">Province Educationnelle <span> <?php echo $lib_prov;?></span></h3></b></center>
						
                            <center><b><h3 class="text-white op-7 mb-2">Sous-province Educationnelle <span> <?php echo $id_sous_prov_ecole;?></span></h3></b></center>
						
							<h2 class="text-white pb-2 fw-bold"><?php echo $nom_ecole;?></h2>

<h4 class="text-white op-7 mb-2">Année scolaire :<?php echo $annee_encours;?> <span > /Arreté Ministeriel : <?php echo $ecole_artmin;?></span> </h4>
<h4 class="text-white op-7 mb-2"> </h4>
</div>
<?php
  $req_ab=$con->query("SELECT * FROM abonnement WHERE ecole='$id_ecole' ");
   $data=$req_ab->fetch_assoc();

   ?>
							<div class="ml-md-auto py-2 py-md-0">
							<h2 class="text-white pb-2 fw-bold">SYGIE</h2>
							<marquee><h5 style="color:brown;"   class="text-white op-7 mb-2">SYstème de Gestion des Institutions Educationnelles</h5></marquee>
							<h5 class="text-white op-7 mb-2">ABONNEMENT</h5>
							<?php 
							 echo "Activé jusqu'au ".$data['dat']??""." ".$data['statut']??""; ?>
							<h5 class="text-white op-7 mb-2"><?php echo $nbrj."Jours/ Du :".$datdeb." AU ".$datfin;?><br>Statut: <?php echo $statut;?></h5>
							<h5 class="text-white pb-2 fw-bold">Sous coordination provinciale: <span style="color: red;"><?php echo $coor_s_prov;?></span></h5>
							
						
						</div>
						</div>
					</div>
				</div>
				<div class="page-inner mt--5">
				<div class="row">
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-primary card-round">
								<div class="card-body">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="flaticon-users"></i>
											</div>
										</div>
										<div class="col-7 col-stats">
											<div class="numbers">
												<p class="card-category">ID: <?php echo $id_ecole; ?></p>
												<h4 class="card-title"> 
													
												<?php /* $req_all_users=$con->query("SELECT * FROM ecole  WHERE sous_prov='$libelle_sd'  ORDER BY lib ASC");
                                             $nbr=0;
                                             while ($data_all_users=$req_all_users->fetch_assoc()) {
												$req_ecole=$data_all_users['id'];
                                                         $nbr++;
                                                        
 
                                                         }
                                                        // echo $nbr;
*/
                                                         ?>
												
												
												
												</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-info card-round">
								<div class="card-body">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="flaticon-interface-6"></i>
											</div>
										</div>
										<div class="col-7 col-stats">
											<div class="numbers">
												<p class="card-category">Elèves <?php // echo; ?></p>
												<h4 class="card-title">
												<?php $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE ecole='$id_ecole' 	AND annee='$annee_encours' ");
                                             $nbr_elev=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?>
												
												</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-success card-round">
								<div class="card-body ">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="flaticon-analytics"></i>
											</div>
										</div>
										<div class="col-7 col-stats">
											<div class="numbers">
												<p class="card-category">Enseignants <?php //echo $libelle_sd; ?></p>
												<h4 class="card-title">

												
                                                <?php $req_all_ens=$con->query("SELECT * FROM enseignant  WHERE ecole='$id_ecole' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?>
														 
												</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-secondary card-round">
								<div class="card-body ">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="flaticon-success"></i>
											</div>
										</div>
										<div class="col-7 col-stats">
											<div class="numbers">
												<p class="card-category">Administratis <?php //echo $libelle_sd; ?></p>
												<h4 class="card-title"><?php $req_all_admin=$con->query("SELECT * FROM administratif  WHERE ecole='$id_ecole'  ");
                                             $nbr_adm=0;
                                             while ($data_all_users=$req_all_admin->fetch_assoc()) {
                                                         $nbr_adm++;
                                                        
 
                                                         }
                                                         echo $nbr_adm;

                                                         ?>



												</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				




<br>
<div class="row">
	<?php 

	$req_cycle=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
	while ($data_cycle=$req_cycle->fetch_assoc()) {
	 	// code...
	 	$id_cycle=$data_cycle['id'];
	 	$lib_cycle=$data_cycle['lib'];
	 	$nbr=0;
	 	$req_nbr_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole' AND cycle='$lib_cycle' AND annee='$annee_encours'");
	 	while ($data_eleve=$req_nbr_eleve->fetch_assoc()) {
	 		// code...
	 		$nbr++;
	 	}
	 	$pourcentage=$nbr*100/500;
	 ?>
						
						<div class="col-12 col-sm-6 col-md-3">
							<div class="card">
								<div class="card-body">
									<div class="d-flex justify-content-between">
										<div>
											<h5><b><?php echo $data_cycle['lib'];?> </b></h5>
											<p class="text-muted">Max: 500</p>
										</div>
										<h3 class="text-success fw-bold"><?php echo $nbr;?></h3>
									</div>
									<div class="progress progress-sm">
										<div style="background-color: lawngreen; width: <?php echo $pourcentage;?>%;" role="progressbar" aria-valuenow="<?php echo $pourcentage;?>" aria-valuemin="0" aria-valuemax="100"></div>
									</div>
									<div class="d-flex justify-content-between mt-2">
										<p class="text-muted mb-0">Utilisé</p>
										<p class="text-muted mb-0"><?php echo $pourcentage;?>%</p>
									</div>
								</div>
							</div>
						</div>
	<?php }  ?>

					
					</div>





<!--<div class="row">
						<div class="col-6 col-sm-4 col-lg-2">
							<div class="card">
								<div class="card-body p-3 text-center">
									<div class="text-right text-success">
										6%
										<i class="fa fa-chevron-up"></i>
									</div>
									<div class="h1 m-0">43</div>
									<div class="text-muted mb-3">New Tickets</div>
								</div>
							</div>
						</div>
						<div class="col-6 col-sm-4 col-lg-2">
							<div class="card">
								<div class="card-body p-3 text-center">
									<div class="text-right text-danger">
										-3%
										<i class="fa fa-chevron-down"></i>
									</div>
									<div class="h1 m-0">17</div>
									<div class="text-muted mb-3">Closed Today</div>
								</div>
							</div>
						</div>
						<div class="col-6 col-sm-4 col-lg-2">
							<div class="card">
								<div class="card-body p-3 text-center">
									<div class="text-right text-success">
										9%
										<i class="fa fa-chevron-up"></i>
									</div>
									<div class="h1 m-0">7</div>
									<div class="text-muted mb-3">New Replies</div>
								</div>
							</div>
						</div>
						<div class="col-6 col-sm-4 col-lg-2">
							<div class="card">
								<div class="card-body p-3 text-center">
									<div class="text-right text-success">
										3%
										<i class="fa fa-chevron-up"></i>
									</div>
									<div class="h1 m-0">27.3K</div>
									<div class="text-muted mb-3">Followers</div>
								</div>
							</div>
						</div>
						<div class="col-6 col-sm-4 col-lg-2">
							<div class="card">
								<div class="card-body p-3 text-center">
									<div class="text-right text-danger">
										-2%
										<i class="fa fa-chevron-down"></i>
									</div>
									<div class="h1 m-0">$95</div>
									<div class="text-muted mb-3">Daily Earnings</div>
								</div>
							</div>
						</div>
						<div class="col-6 col-sm-4 col-lg-2">
							<div class="card">
								<div class="card-body p-3 text-center">
									<div class="text-right text-danger">
										-1%
										<i class="fa fa-chevron-down"></i>
									</div>
									<div class="h1 m-0">621</div>
									<div class="text-muted mb-3">Products</div>
								</div>
							</div>
						</div>
					</div>
	-->










					
					
					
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
	<!--annonce adsens -->

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874"
     crossorigin="anonymous"></script>
<!-- SYGIE -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-4214754254543874"
     data-ad-slot="1894645601"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>

</body>
</html>
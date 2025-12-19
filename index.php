<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>SYGIE</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="assets/img/grise.jpg"/>

	<!-- Fonts and icons -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

	<script src="assets/js/plugin/webfont/webfont.min.js">



WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['assets/css/fonts.min.css']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});

	</script>
	
<?php 
require("base.php");
require("variable.php");
?>
	<!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/atlantis.min.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">
	<link rel="stylesheet" href="assets/css/bacground.css">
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
	
	<!-- code google search console pour diffusé les pages sur google-->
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
						<form class="navbar-left navbar-form nav-search mr-md-3" method="POST" action="recherche.php">
							<div class="input-group">
								<div class="input-group-prepend">
									<button type="submit" class="btn btn-search pr-1">
										<i class="fa fa-search search-icon"></i>
									</button>
								</div>
								<input name="recherche" type="text" placeholder="Rechercher  ..." class="form-control">
							</div>
						</form>
					</div>
					<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
						<li class="nav-item toggle-nav-search hidden-caret">
							<a class="nav-link" data-toggle="collapse" href="#search-nav" role="button" aria-expanded="false" aria-controls="search-nav">
								<i class="fa fa-search"></i>
							</a>
						</li>


						

<?php require("raccourcis_externe.php"); ?>
					
					



						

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

			<?php require("menu_externe.php"); ?>

			<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
    <div class="content">
        <div class="panel-header">
            <div class="overlay"></div> 
					<div class="page-inner py-5">
						<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
							<div>
							<center><b><h3 class="text-white op-7 mb-2">République Démocratique du Congo</h3></b></center>
							<center><b><h3 class="text-white op-7 mb-2">Ministère de l'Education  Nationale et Nouvelle Citoyenneté<br><span>(EDU-NC)</span></h3></b></center>
							
								<h2 class="text-white pb-2 fw-bold">SYGIE</h2>
								<marquee><h5 class="text-white op-7 mb-2">SYstème de Gestion des Institutions Educationnelles </h5></marquee>
							</div>
							<div class="ml-md-auto py-2 py-md-0">
								<a href="scanner.php" class="btn btn-white btn-border btn-round mr-2">Scanner une carte</a>
	<a href="auth_login.php" class="btn btn-secondary btn-round"> Se connecter</a>
								<!--<a href="recherche.php" class="btn btn-white btn-border btn-round mr-2">Rechercher</a>
	-->
							
							</div>
						</div>
					</div>
						</div>
			
				<div class="page-inner mt--5">
					<div class="row mt--2">
						<div class="col-md-6">
							<div class="card full-height">
								<div class="card-body">
									<div class="card-title">STATISTIQUE RDC </div>
									<div class="card-category">Ecoles de la rdc par province</div>
									<div class="d-flex flex-wrap justify-content-around pb-2 pt-4">
										<div class="px-2 pb-2 pb-md-0 text-center">
											<div id="circles-1">6.005 </div>
											<h6 class="fw-bold mt-3 mb-0">KINSHASA</h6>
										</div>
										<div class="px-2 pb-2 pb-md-0 text-center">
											<div id="circles-2">5000</div>
											<h6 class="fw-bold mt-3 mb-0">KONGO CENTRAL</h6>
										</div>
										<div class="px-2 pb-2 pb-md-0 text-center">
											<div id="circles-3">570</div>
											<h6 class="fw-bold mt-3 mb-0">KWANGO</h6>
										</div>
									</div>
								</div>
								<!--<a href="" class="btn btn-primary btn-rounded btn-sm">Voir toutes les provinces </a>
	-->
							</div>
						</div>
						<!-- debut stat total rdc-->
						<div class="col-md-6">
							<div class="card full-height">
								<div class="card-body">
									<div class="card-title">Effectif global RDC 2024-2025</div>
									<div class="row py-3">
										<div class="col-md-4 d-flex flex-column justify-content-around">
											<div>
												<h6 class="fw-bold text-uppercase text-success op-8">Ecoles RDC</h6>
												<h3 class="fw-bold">12.870</h3>
											</div>
											<div>
												<h6 class="fw-bold text-uppercase text-danger op-8">Elèves RDC </h6>
												<h3 class="fw-bold">120.456</h3>
											</div>
										</div>
										<div class="col-md-8">
											<div id="chart-container">
												<div>
													<h6 class="fw-bold text-uppercase text-danger op-8">Enseignants RDC </h6>
													<h3 class="fw-bold">12.456</h3>
												</div>
												<div>
													<h6 class="fw-bold text-uppercase text-success op-8">Administratifs RDC</h6>
													<h3 class="fw-bold">2.870</h3>
											    </div>
											
													<!--	<canvas id="totalIncomeChart"></canvas>-->
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					
							<!-- fin stat total rdc-->
					
					
				
							

						


					<!-- debut affichage-->		
					<div class="row">

<!--liste écoles -->
<div class="col-md-4">
					<div class="card">
								<div class="card-body">
									<div class="card-title fw-mediumbold">5 dernières écoles</div>
									<?php $req=$con->query("SELECT * FROM ecole ORDER BY lib ASC LIMIT 0,4 ");
while ($data=$req->fetch_assoc()) {
  	// code...
 $id_ecole=addslashes($data['id']);
$req_info=$con->query("SELECT * FROM info_ecole WHERE id='$id_ecole'");
$data_info=$req_info->fetch_assoc();
$ecole_province_id=addslashes($data_info['province']??"");
$ecole_territoire=addslashes($data_info['territoire']??"");
$ecole_commune_id=addslashes($data_info['commune']??"");
$ecole_adresse=addslashes($data_info['adresse']??"");
$ecole_tel=addslashes($data_info['tel']??"");
$ecole_artmin=addslashes($data_info['artmin']??"");

$ecole_logo=addslashes($data_info['logo']??"sygie.jpg");

$req_photo=$con->query("SELECT * FROM photo WHERE id='$id_ecole'");
$data_photo=$req_photo->fetch_assoc();
$ecole_logo=addslashes($data_photo['logo']??"sygie.jpg");

$req_province=$con->query("SELECT * FROM prov WHERE id='$ecole_province_id'");
$data_province=$req_province->fetch_assoc();
$ecole_province=addslashes($data_province['lib']??"");


$nombre_section=0;
$req_section=$con->query("SELECT * FROM section WHERE ecole='$id_ecole'");
while ($data_section=$req_section->fetch_assoc()) {
	// code...
	$nombre_section++;
}
$nombre_cycle=0;
$req_cycle=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
while ($data_cycle=$req_cycle->fetch_assoc()) {
	// code...
	$nombre_cycle++;
}
$nombre_eleve=0;
$req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole'");
while ($data_eleve=$req_eleve->fetch_assoc()) {
	// code...
	$nombre_eleve++;
}

 ?>
									<div class="card-list">
										<div class="item-list">
											<div class="avatar">
												<img src="logo_ecole/<?php echo $ecole_logo??'sygie.jpg';?>" alt="..." class="avatar-img rounded-circle">
											</div>
											<div class="info-user ml-3">
												<div class="username"><?php echo $data['lib'];?></div>
												<div class="status">
												<span style="color: blue;">Province:</span><?php echo $ecole_province_id;?></span> 
												<span style="color: blue;">Territoire/ville:</span><span> <span> <?php echo $ecole_territoire;?></span> 
												<span style="color: blue;">Commune/cheferie :  </span><span> <?php echo $ecole_commune_id;?></span>  <span style="color: blue;">Arreté Ministerie.: </span><span><?php echo $ecole_artmin;?></span> <br>
												<span style="color: blue;">Adresse:</span> <b><span><?php echo $ecole_adresse;?></span></b> <span style="color: blue;">Tél:</span> <b><span><?php echo $ecole_tel;?></span></b></span>
											
												<br><span>Cycles:<b><span><?php echo $nombre_cycle;?> </span></b>/<span>Section :<b><span><?php echo $nombre_section;?> </span></b>/<span>Eleves :<b><span><?php echo $nombre_eleve;?> </span></b>
											
											
											
											<br><br>
											<a href="inscription_ecole.php?ecole=<?php echo $id_ecole;?>" class="btn btn-primary btn-rounded btn-sm">S'inscrire</a>
							
												</div>
											</div>
											<!--<a href="ecole_tous.php?ecole=<?php echo $id_ecole;?>"> <button class="btn btn-icon btn-primary btn-round btn-xs">
												<i class="fa fa-plus"></i>
											</button></a>-->
										</div>
										
									</div>
									<?php  }    ?>
								</div>
								<!--<a href="" class="btn btn-primary btn-rounded btn-sm">Voir toutes les écoles </a>
-->
							</div>
							
							</div><!-- FIN ECOLE -->

						<div class="col-md-4">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Sous Provinces Ed.</div>
								</div>
								<div class="card-body pb-0">
<?php $req_sp=$con->query("SELECT * FROM sous_division ORDER BY lib DESC LIMIT 0,5");
					while ($data_sp=$req_sp->fetch_assoc()) {
						$nom_sd=$data_sp['lib']??"";
						$id_sp=$data_sp['province'];

						?>
					
									<div class="d-flex">
										<div class="avatar">
											<img src="assets/img/EDUNC.jpg" alt="..." class="avatar-img rounded-circle">
										</div>
										<div class="flex-1 pt-1 ml-2">
											<h6 class="fw-bold mb-1"><?php echo $nom_sd;?> </h6>
												<?php  $req_prov=$con->query("SELECT * FROM provincial WHERE id='$id_sp' ");
												$data_prov=$req_prov->fetch_assoc();
												$lib_prov=$data_prov['lib'];
												?>
											<small class="text-muted">Prove Ed.: <?php echo $lib_prov;?> <br>Adresse:</small>
										</div>
										<div class="d-flex ml-auto align-items-center">
										<a href="accueil_ecole_sd.php?sd=<?php echo $nom_sd;?>"> <h3 class="text-info fw-bold">Voir ecoles</h3></a>
										</div>
									</div>
								
									<?php $req_ecole=$con->query("SELECT * FROM ecole WHERE sous_prov='$lib_prov'");
									$nbr_ecole=0;
											while ($data_ecole=$req_ecole->fetch_assoc()) {

												$nbr_ecole++;
											}?>

									<div class="separator-dashed">Total Ecoles : <?php echo $nbr_ecole;?></div>
									<?php } ?>
									<div class="pull-in">
										<canvas id="topProductsChart"></canvas>
									</div>
								</div>
								<!--<a href="accueil_sd.php" class="btn btn-primary btn-rounded btn-sm">Voir toutes les écoles </a>
										-->
							</div>
							
						</div>
						

<!--
						<div class="col-md-4">
							<div class="card">
								<div class="card-body">
									<div class="card-title fw-mediumbold">Suggested People</div>
									<div class="card-list">
										<div class="item-list">
											<div class="avatar">
												<img src="../assets/img/jm_denis.jpg" alt="..." class="avatar-img rounded-circle">
											</div>
											<div class="info-user ml-3">
												<div class="username">Jimmy Denis</div>
												<div class="status">Graphic Designer</div>
											</div>
											<button class="btn btn-icon btn-primary btn-round btn-xs">
												<i class="fa fa-plus"></i>
											</button>
										</div>
										<div class="item-list">
											<div class="avatar">
												<img src="../assets/img/chadengle.jpg" alt="..." class="avatar-img rounded-circle">
											</div>
											<div class="info-user ml-3">
												<div class="username">Chad</div>
												<div class="status">CEO Zeleaf</div>
											</div>
											<button class="btn btn-icon btn-primary btn-round btn-xs">
												<i class="fa fa-plus"></i>
											</button>
										</div>
										<div class="item-list">
											<div class="avatar">
												<img src="../assets/img/talha.jpg" alt="..." class="avatar-img rounded-circle">
											</div>
											<div class="info-user ml-3">
												<div class="username">Talha</div>
												<div class="status">Front End Designer</div>
											</div>
											<button class="btn btn-icon btn-primary btn-round btn-xs">
												<i class="fa fa-plus"></i>
											</button>
										</div>
										<div class="item-list">
											<div class="avatar">
												<img src="../assets/img/mlane.jpg" alt="..." class="avatar-img rounded-circle">
											</div>
											<div class="info-user ml-3">
												<div class="username">John Doe</div>
												<div class="status">Back End Developer</div>
											</div>
											<button class="btn btn-icon btn-primary btn-round btn-xs">
												<i class="fa fa-plus"></i>
											</button>
										</div>
										<div class="item-list">
											<div class="avatar">
												<img src="../assets/img/talha.jpg" alt="..." class="avatar-img rounded-circle">
											</div>
											<div class="info-user ml-3">
												<div class="username">Talha</div>
												<div class="status">Front End Designer</div>
											</div>
											<button class="btn btn-icon btn-primary btn-round btn-xs">
												<i class="fa fa-plus"></i>
											</button>
										</div>
										<div class="item-list">
											<div class="avatar">
												<img src="../assets/img/jm_denis.jpg" alt="..." class="avatar-img rounded-circle">
											</div>
											<div class="info-user ml-3">
												<div class="username">Jimmy Denis</div>
												<div class="status">Graphic Designer</div>
											</div>
											<button class="btn btn-icon btn-primary btn-round btn-xs">
												<i class="fa fa-plus"></i>
											</button>
										</div>
									</div>
								</div>
							</div>
						</div>-->

<?php $req_prov=$con->query("SELECT * FROM provincial");
$nbr_prov=0;
		while ($data_prov=$req_prov->fetch_assoc()) {
			$nbr_prov++;
			
		}?>
						<div class="col-md-4">
							<div class="card card-primary bg-primary-gradient">
								<div class="card-body">
									<h4 class="mt-3 b-b1 pb-2 mb-4 fw-bold">Provinces éducationnelles RDC</h4>
									<h1 class="mb-4 fw-bold">Total : <?php echo $nbr_prov;?></h1>
									<h4 class="mt-3 b-b1 pb-2 mb-5 fw-bold">De toutes provinces</h4>
									<div id="activeUsersChart"></div>
									<!--<h4 class="mt-5 pb-3 mb-0 fw-bold">Voir les provinces Ed. RDC</h4>-->
									<ul class="list-unstyled">
										<!--<li class="d-flex justify-content-between pb-1 pt-1"><small>/product/readypro/index.html</small> <span>7</span></li>
										<li class="d-flex justify-content-between pb-1 pt-1"><small>/product/atlantis/demo.html</small> <span>10</span></li>
	--></ul>
								</div>
							</div>
						</div>
					</div>
<!---end blog ecoles et sd-->
							<section id="spot-publicitaire" class="video-section py-5">
							    <div class="container">
							        <div class="row">
							            <div class="col-md-12 text-center">
							                <h2 class="section-title">Découvrez notre Spot Publicitaire</h2>
							                <p class="section-subtitle">Plongez dans notre univers à travers cette vidéo inspirante qui met en lumière nos activités et nos objectifs.</p>
							            </div>
							        </div>
							        <div class="row justify-content-center">
							            <div class="col-md-8">
							                <div class="video-container">
							                 <!-- <video  controls autoplay="fals" src="assets/videos/spot-publicitaire.mp4" style=" height: 150px; width: 300px;"></video>-->
							                      <video controls autoplay="fals"   controls poster="assets/img/logoS.jpg" class="w-100">
							                        <source src="assets/videos/spot-publicitaire.mp4" type="video/mp4">
							                        Votre navigateur ne supporte pas la lecture des vidéos HTML5.
							                    </video>
							                </div>
							            </div>
							        </div>
							    </div>
							</section>

			<!-- abonnement-->
				<h4 class="page-title">Abonnement</h4>
					<div class="row justify-content-center align-items-center mb-5">
						<div class="col-md-3 pl-md-0">
							<div class="card-pricing2 card-success">
								<div class="pricing-header">
									<h3 class="fw-bold">Free</h3>
									<span class="sub-title">Version Test</span>
								</div>
								<div class="price-value">
									<div class="value">
										<span class="currency">$</span>
										<span class="amount">00.<span>0</span></span>
										<span class="month">/14jours</span>
									</div>
								</div>
								<ul class="pricing-content">
									<li>1GB Disk Space</li>
									<li>1 Email Accounts</li>
									<li>1GB Monthly Bandwidth</li>
									<li class="disable">1 Subdomains</li>
									<li class="disable">1 Domains</li>
								</ul>
								<!--<a href="creation_ecole.php" class="btn btn-success btn-border btn-lg w-75 fw-bold mb-3">Sign up</a>
	--></div>
						</div>
						<div class="col-md-3 pl-md-0 pr-md-0">
							<div class="card-pricing2 card-primary">
								<div class="pricing-header">
									<h3 class="fw-bold">Mensuel</h3>
									<span class="sub-title">Pour 30 jours</span>
								</div>
								<div class="price-value">
									<div class="value">
										<span class="currency">$</span>
										<span class="amount">.<span>00</span></span>
										<span class="month">1/mois</span>
									</div>
								</div>
								<ul class="pricing-content">
									<li>20GB Disk Space</li>
									<li>5 Email pro</li>
									<li>1 serveur messagerie</li>
									<li>serveur whtasap</li>
									<li class="disable">serveur sms</li>
								</ul>
								<!--<a href="creation_ecole.php" class="btn btn-primary btn-border btn-lg w-75 fw-bold mb-3">Sign up</a>
	--></div>
						</div>
						<div class="col-md-3 pr-md-0">
							<div class="card-pricing2 card-secondary">
								<div class="pricing-header">
									<h3 class="fw-bold">Annuel</h3>
									<span class="sub-title">Pour 12mois</span>
								</div>
								<div class="price-value">
									<div class="value">
										<span class="currency">$</span>
										<span class="amount"><span>0</span></span>
										<span class="month">/année</span>
									</div>
								</div>
								<ul class="pricing-content">
								<li>20GB Disk Space</li>
									<li>5 Email pro</li>
									<li>1 serveur messagerie</li>
									<li>serveur whtasap</li>
									<li class="disable">serveur sms</li>
								</ul>
								<!--<a href="creation_ecole.php" class="btn btn-secondary btn-border btn-lg w-75 fw-bold mb-3">Sign up</a>
	--></div>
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
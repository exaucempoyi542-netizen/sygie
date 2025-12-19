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
$sd=!empty($_GET['sd']) ? trim($_GET['sd']) : '';

?>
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
<meta name="google-site-verification" content="61Y_HfR106npyJidVrc1etwPrytg8YwAkCb-Y34GL_M" />
		
	<div class="loader-bg">
      <div class="loader-bar">
      </div>
   </div>
	<div class="wrapper">
		<div class="main-header">
			<!-- Logo Header -->
			<div class="logo-header" data-background-color="blue">
				
				<a href="" class="logo">
					<img src="assets/img/EDUNC.jpg" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">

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
				
				<div class="page-inner mt--5">
					<br><br>

					<div class="page-header">
						<h4 class="page-title">Sous-division </h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="index.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
                                <?php /* $req_sd=$con->query("SELECT * FROM sous_division WHERE id='$sd'");
                                $data_sd=$req_sd->fetch_assoc();
                                $nom=$data_sd['lib'];*/
                                ?>
								<a >Ecoles: <?php echo $sd;?></a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>



					<div class="card">
								<div class="card-body">
									<div class="card-title fw-mediumbold">Les écoles sous-province de : <?php echo $sd;?></div>
									
									<?php $req=$con->query("SELECT * FROM ecole WHERE sous_prov='$sd' ");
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
												<span style="color: blue;">Province:</span><?php echo $ecole_province_id;?></span><span>/ <?php echo $ecole_territoire;?></span> / <span> <?php echo $ecole_commune_id;?></span> / <span style="color: blue;">Arreté Ministerie.: </span><span><?php echo $ecole_artmin;?></span> <br>
												<span style="color: blue;">Adresse:</span> <b><span><?php echo $ecole_adresse;?></span></b> Tél: <b><span><?php echo $ecole_tel;?></span></b></span>
											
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
							</div>
						


<!--
<div class="row">

<?php $req=$con->query("SELECT * FROM ecole WHERE lib LIKE'%$recherche%'");
while ($data=$req->fetch_assoc()) {
  	// code...
 $id_ecole=addslashes($data['id']);
$req_info=$con->query("SELECT * FROM info_ecole WHERE id='$id_ecole'");
$data_info=$req_info->fetch_assoc();
$ecole_province_id=addslashes($data_info['province']??"");
$ecole_commune_id=addslashes($data_info['commune']??"");
$ecole_adresse=addslashes($data_info['adresse']??"");
$ecole_tel=addslashes($data_info['tel']??"");
$ecole_artmin=addslashes($data_info['artmin']??"");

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
						<div class="col-md-4">
							<div class="card card-post card-round">
								<img class="card-img-top" src="logo_ecole/<?php echo $ecole_logo??'sygie.jpg';?>" style="height:220px; width: 100%;" >
								<div class="card-body">
									<div class="d-flex">
										<div class="avatar">
											<img src="../assets/img/profile2.jpg" alt="..." class="avatar-img rounded-circle">
										</div>
										<div class="info-post ml-2">
											<p class="username"><?php echo $data['lib'];?></p>
											<p class="date text-muted"><?php echo $ecole_province_id;?>  <?php echo $ecole_commune_id;?></p>
										</div>
									</div>
									<div class="separator-solid"></div>
									
									<p class="card-text"><?php echo $ecole_adresse;?></p>
									<a href="inscription_ecole.php?ecole=<?php echo $id_ecole;?>" class="btn btn-primary btn-rounded btn-sm">S'inscrire</a>
								</div>
							</div>
						</div>

<?php  }    ?>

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
</body>
</html>
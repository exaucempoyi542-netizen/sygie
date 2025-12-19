<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
require("variable_eleve.php");
require 'fonction.php';

$dat=date('Y-m-d');
$req_ab=$con->query("SELECT * FROM abonnement WHERE ecole='$id_ecole' AND dat>'$dat' AND statut LIKE'%valide%' ORDER BY id DESC");
$rep=$req_ab->fetch_assoc();
if (!isset($rep['dat'])) {
  // code...
  header("Location: ecole_abonnement_enseignant.php");


  }
  $cours=!empty($_GET['cours']) ? trim($_GET['cours']) : '';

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

<?php require("menu_eleve.php"); ?>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">
				
				<div class="page-inner mt--5">
					
<br><br>

<?php 

$table_reponse_devoir=$con->query("CREATE TABLE IF NOT EXISTS reponse_devoir (id varchar(555) primary key, eleve varchar(255), cours varchar(255),devoir varchar(255), reponse varchar(555), fichier varchar(255), dat varchar(255), heure varchar(255))");
if (isset($_POST['btn'])) {
	// code...

	$devoir=addslashes($_POST['id_devoir']);
	$eleve=$id_eleve;
	$reponse=addslashes($_POST['reponse']);
  $fichier="#";
 if (!is_dir('fichier-devoir')) {
    if (mkdir('fichier-devoir', 0755, true)) {
      // code...
    }
  }

if (isset($_FILES['logo'])) {
	// code...
	  $logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/fichier-devoir/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $fichier=$nomDestination;

} 
if (file_exists('fichier-devoir/'.$fichier)) {
	// code...
	$fichier=$nomDestination;
}else{
	$fichier="#";
}
$id="TRAV".date("isi");
$dat=date("Y-m-d");
$heure=date("h:i");
$req=$con->query("INSERT INTO reponse_devoir VALUES ('$id', '$eleve', '$cours','$devoir', '$reponse', '$fichier','$dat', '$heure')");


echo "<script> alert('Envoyée avec succès'); </script>";

}
$req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
$data_cours=$req_cours->fetch_assoc();
 ?>
	<div class="col-12 col-md-8">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title"><center><?php echo $data_cours['lib'];?> </center></h4>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-5 col-md-4">
											<div class="nav flex-column nav-pills nav-secondary" id="v-pills-tab" role="tablist" aria-orientation="vertical">
												<?php
												$req_first=$con->query("SELECT * FROM travail WHERE cours='$cours' ");
												$data_first=$req_first->fetch_assoc();

												 ?>

												<a class="nav-link active" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true">Sélectionner une date</a>
												<?php
												$req_note=$con->query("SELECT * FROM travail   WHERE cours='$cours' ");
												while ($data_note=$req_note->fetch_assoc()) {
													// code...
												
												 ?>


												<a class="nav-link" id="v-pills-profile-tab" data-toggle="pill" href="#<?php echo $data_note['id']??'';?>" role="tab" aria-controls="v-pills-profile" aria-selected="false"><?php echo formatDate($data_note['dat']??'');?></a>
												<?php } ?>


												
											</div>
										</div>
										<div class="col-7 col-md-8">
											<div class="tab-content" id="v-pills-tabContent">
												<div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
													

												</div>

												<?php
												$req_note_all=$con->query("SELECT * FROM travail  WHERE cours='$cours' ");
												while ($data_note_all=$req_note_all->fetch_assoc()) {
													// code...
													
												
												 ?>
												<div class="tab-pane fade" id="<?php echo $data_note_all['id']??'';?>" role="tabpanel" aria-labelledby="v-pills-profile-tab">
													<?php 
													$id_devoir=$data_note_all['id'];
													$req_reponse=$con->query("SELECT * FROM reponse_devoir WHERE devoir='$id_devoir' AND eleve='$id_eleve'");
													$data_rep=$req_reponse->fetch_assoc();
													if (isset($data_rep['id'])) {
														echo "<hr><h3 class='mt-2 mb-2 text-center'> Travail déjà répondu!</h3><hr></div>";

														


													}else{



?>
<h4><strong><?php echo $data_note_all['titre']??'';?> N°<?php echo $data_note_all['id']??'';?> <?php echo getP($data_note_all['periode']??'');?> période</strong></h4>
													<hr>
<p><?php 
													echo $data_note_all['contenu']??'';?>
													</p>
															<?php
													if ($data_note_all['fichier']!="#") {
														?>
														<a href="documents/<?php echo $data_note_all['fichier']??'';?>">

														<i style="font-size: 50px;" class="fas fa-file-pdf  text-success"></i>
														</a>


														<?php
													}

													 ?>
													<hr>
													<form method="POST" action="" enctype="multipart/form-data">
													<label>Réponse(*)</label>
													<input type="hidden" name="id_devoir" value="<?php echo $data_note_all['id']??'';?>">
													<textarea name="reponse" class="form-control mt-2 mb-2"></textarea>
													<label>Joindre un fichier</label>
													<input type="file" name="logo" class="form-control mt-2 mb-2">
													<input type="submit" name="btn" class="btn btn-success mt-4">
													</form>
												</div>
												<?php } } ?>


												


											</div>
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
</body>
</html>
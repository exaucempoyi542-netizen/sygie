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
$ecole=!empty($_GET['ecole']) ? trim($_GET['ecole']) : '';
$req_annee=$con->query("SELECT * FROM annee WHERE ecole='$ecole' AND statut='on'");
$data_annee=$req_annee->fetch_assoc();
$annee_encours=addslashes($data_annee['lib']??"");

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
	<?php
	 session_start();
if (isset($_POST['btn'])) {
	// code...
	$nom=addslashes($_POST['nom']);
	//$id=substr($nom, 0,3).date("is");
	//$id_majuscule=strtoupper($id);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lienais=addslashes($_POST['lienais']);
	$datnais=addslashes($_POST['datnais']);
	$dat=date("Y-m-d");
	$pswrd="1234";
	$section=addslashes($_POST['section']);
	$classe=addslashes($_POST['classe']);
	$cycle=addslashes($_POST['cycle']);
	$option=addslashes($_POST['options']);

	$id_majuscule=substr($nom, 0, 2)."".substr($post, 0, 1)."".substr($prenom, 0, 1).rand(1, 1000)."".rand(1, 100);
	
	$req_eleve=$con->query("SELECT * FROM eleve WHERE nom='$nom' AND post='$post' AND prenom='$prenom' AND ecole='$ecole' AND cycle='$cycle' AND section='$section' AND options='$options' AND datnais='$datnais'");
$data_eleve=$req_eleve->fetch_assoc();
if (isset($data_eleve['datnais'])) {
	
	echo "<script type='text/javascript'>
	swal(' Eleve'.$nom.' '.$post.' '.$prenom.' existe déjà dans cette école !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
}else{
	$req_insert_user=$con->query("INSERT INTO users VALUES ('$id_majuscule', '$pswrd', 'eleve')");
    $req_insert=$con->query("INSERT INTO eleve (id,nom, post, prenom, sexe,lienais, datnais, cycle,classe,section, options, ecole,dat,annee,statut, categorie)  VALUES ('$id_majuscule','$nom','$post','$prenom','$sexe','$lienais','$datnais','$cycle','$classe','$section','$option','$ecole','$dat', '$annee_encours', 'off', 'normal')");



						
 		$_SESSION["username"]=$id_majuscule;
		header("location: eleve.php");
       

	}  
}

if (isset($_POST['btn_enseignant'])) {
	// code...
	$nom=addslashes($_POST['nom']);
	$id=substr($nom, 0,3).date("is");
	$id_majuscule=strtoupper($id);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lienais=addslashes($_POST['lienais']);
	$datnais=addslashes($_POST['datnais']);
	$dat=date("Y-m-d");
	$pswrd="1234";
	$req_eleve=$con->query("SELECT * FROM enseignant WHERE nom='$nom' AND post='$post' AND prenom='$prenom' AND ecole='$ecole' AND sexe='$sexe' AND lienais='$lienais' AND datnais='$datnais'");
$data_eleve=$req_eleve->fetch_assoc();
if (isset($data_eleve['datnais'])) {
	
	echo "<script type='text/javascript'>
	swal(' Enseignant $nom.' '.$post.' '.$prenom.' existe déjà dans cette école !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
}else{
	$req_insert_user=$con->query("INSERT INTO users VALUES ('$id_majuscule', '$pswrd', 'enseignant')");
    $req_insert=$con->query("INSERT INTO enseignant VALUES ('$id_majuscule','$nom','$post','$prenom','$sexe','$lienais','$datnais','$ecole','$dat', 'off')");


   $_SESSION["username"]=$id_majuscule;
	header("location: enseignant.php");
       
}

    
}

if (isset($_POST['btn_admin'])) {
	// code...
	$nom=addslashes($_POST['nom']);
	$id=substr($nom, 0,3).date("is");
	$id_majuscule=strtoupper($id);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lienais=addslashes($_POST['lienais']);
	$datnais=addslashes($_POST['datnais']);
	$fonct=addslashes($_POST['fonct']);
	$dat=date("Y-m-d");
	$pswrd="1234";
	$req_eleve=$con->query("SELECT * FROM administratif WHERE nom='$nom' AND post='$post' AND prenom='$prenom' AND ecole='$ecole' AND sexe='$sexe' AND lienais='$lienais' AND datnais='$datnais'");
	$data_eleve=$req_eleve->fetch_assoc();
	if (isset($data_eleve['datnais'])) {
		
		echo "<script type='text/javascript'>
		swal(' Administratif $nom.' '.$post.' '.$prenom.' existe déjà dans cette école !', {
							icon : 'success',
							buttons: {        			
								confirm: {
									className : 'btn btn-success'
								}
							},
						});
	
	</script>";
	}else{
	$req_insert_user=$con->query("INSERT INTO users VALUES ('$id_majuscule', '$pswrd', 'administratif')");
    $req_insert=$con->query("INSERT INTO administratif VALUES ('$id_majuscule','$nom','$post','$prenom','$sexe','$lienais','$datnais','$ecole','$dat', 'off','$fonct')");


   
$_SESSION["username"]=$id_majuscule;
	header("location: administratif.php");
       

}   
}

?>	
	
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
				
				<div class="page-inner mt--5">
					<br><br>

<div class="page-header">
						<h4 class="page-title">Formulaire </h4>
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
								<a >d'inscription</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>


<div class="col-12 col-md-8">
							<div class="card">
								<div class="card-header">
									<?php $req_ecole=$con->query("SELECT * FROM ecole WHERE id='$ecole'");
									$data_ecole=$req_ecole->fetch_assoc();
									$nom_ecole=addslashes($data_ecole['lib']);
									?>
									<h4 class="card-title">Séléctionnez le type d'inscription au <?php echo $nom_ecole;?></h4>
								</div>
								<div class="card-body">
									<ul class="nav nav-pills nav-secondary  nav-pills-no-bd nav-pills-icons justify-content-center" id="pills-tab-with-icon" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" id="pills-home-tab-icon" data-toggle="pill" href="#pills-home-icon" role="tab" aria-controls="pills-home-icon" aria-selected="true">
												<i class="flaticon-user"></i>
												Elève
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-profile-tab-icon" data-toggle="pill" href="#pills-profile-icon" role="tab" aria-controls="pills-profile-icon" aria-selected="false">
												<i class="flaticon-user-2"></i>
												Enseignant
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab-icon" data-toggle="pill" href="#pills-contact-icon" role="tab" aria-controls="pills-contact-icon" aria-selected="false">
												<i class="flaticon-user-5"></i>
												Administratif
											</a>
										</li>
									</ul>
									<div class="tab-content mt-2 mb-3" id="pills-with-icon-tabContent">
										<div class="tab-pane fade show active" id="pills-home-icon" role="tabpanel" aria-labelledby="pills-home-tab-icon">
												<form method="POST" action="">
					
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
											<div class="form-group">
												<label for="email2">Nom</label>
												<input type="text" class="form-control"  placeholder="" name="nom" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Post-nom</label>
												<input type="text" class="form-control"  placeholder="" name="post" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Prénom</label>
												<input type="text" class="form-control"  placeholder="" name="prenom" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Sexe</label>
												<select class="form-control" name="sexe">
													<option value="M">M</option>
													<option value="F">F</option>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Lieu de naissance </label>
												<input type="text" class="form-control"  placeholder="" name="lienais" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Date de naissance </label>
												<input type="date" class="form-control"  placeholder="" name="datnais" required>
												
											</div>

											
						


											<div class="form-group">
												<label for="email2">Cycle </label>
												<select class="form-control" name="cycle">
													<?php $req=$con->query("SELECT * FROM cycle WHERE ecole='$ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Classe </label>
												<select class="form-control" name="classe">
													<?php $req=$con->query("SELECT * FROM classe WHERE ecole='$ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?> / <?php echo $data['cycle'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Section </label>
												<select class="form-control" name="section">
													<option value="Aucune">Aucune</option>
													<?php $req=$con->query("SELECT * FROM section WHERE ecole='$ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
												<div class="form-group">
												<label for="email2">Option </label>
												<select class="form-control" name="options">
												<option value="Aucune">Aucune</option>
													<?php $req=$con->query("SELECT * FROM options WHERE ecole='$ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											
												
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter </button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='index.php'">Annuler</button>
								</div>
							</div>
						
</form>

										</div>
										<div class="tab-pane fade" id="pills-profile-icon" role="tabpanel" aria-labelledby="pills-profile-tab-icon">
											<form method="POST" action="">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
											<div class="form-group">
												<label for="email2">Nom</label>
												<input type="text" class="form-control"  placeholder="" name="nom" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Post-nom</label>
												<input type="text" class="form-control"  placeholder="" name="post" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Prénom</label>
												<input type="text" class="form-control"  placeholder="" name="prenom" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Sexe</label>
												<select class="form-control" name="sexe">
													<option value="M">M</option>
													<option value="F">F</option>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Lieu de naissance </label>
												<input type="text" class="form-control"  placeholder="" name="lienais" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Date de naissance </label>
												<input type="date" class="form-control"  placeholder="" name="datnais" required>
												
											</div>
											
												
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn_enseignant" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter </button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='index.php'">Annuler</button>
								</div>
							</div>
						</div>
					</div>
</form>
										</div>
										<div class="tab-pane fade" id="pills-contact-icon" role="tabpanel" aria-labelledby="pills-contact-tab-icon">
											<form method="POST" action="">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
											<div class="form-group">
												<label for="email2">Nom</label>
												<input type="text" class="form-control"  placeholder="" name="nom" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Post-nom</label>
												<input type="text" class="form-control"  placeholder="" name="post" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Prénom</label>
												<input type="text" class="form-control"  placeholder="" name="prenom" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Sexe</label>
												<select class="form-control" name="sexe">
													<option value="M">M</option>
													<option value="F">F</option>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Lieu de naissance </label>
												<input type="text" class="form-control"  placeholder="" name="lienais" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Date de naissance </label>
												<input type="date" class="form-control"  placeholder="" name="datnais" required>
												
											</div>
											
											<div class="form-group">
												<label for="email2">Fonction </label>
												<select class="form-control" name="fonct">
													<?php $req=$con->query("SELECT * FROM fonct WHERE etablissement='$ecole' ");
													while ($data=$req->fetch_assoc()) {
													 	$lib=$data['lib'];
													 ?>
													<option value="<?php echo $lib; ?>">
														<?php echo $lib; ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>	
												
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn_admin" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter </button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='index.php'">Annuler</button>
								</div>
							</div>
						</div>
					</div>
</form>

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
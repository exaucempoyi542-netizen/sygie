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
require("variable_eleve.php");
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


						

<?php require("raccourcis_eleve.php"); ?>
					
					



						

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
$id_eleve=addslashes($_POST['id_eleve']);?>
<div class="page-header">
						<h4 class="page-title">Exetat</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="eleve.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="eleve_exetat_E02.php">FICHE INSCRIPTION </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                    <br>
					<?php 
					$req_all_users=$con->query("SELECT * FROM finaliste_humanite  WHERE id_ecole='$id_ecole' AND id_eleve='$id_eleve' ORDER BY nom ASC");
											
											$data_all_users=$req_all_users->fetch_assoc();
											$nom=addslashes($data_all_users['nom']??"Aucune info");
								$post=addslashes($data_all_users['post']??"Aucune info");
								$prenom=addslashes($data_all_users['nom']??"Aucune info");
								$prenom=addslashes($data_all_users['nom']??"Aucune info");
								$photo=addslashes($data_all_users['photo']??"Aucune info");
								$lieunais=addslashes($data_all_users['lieunais']??"Aucune info");
								$sexe=addslashes($data_all_users['sexe']??"Aucune info");
								$type_gestion=addslashes($data_all_users['type_gestion']??"Aucune info");
								$tel_ecole=addslashes($data_all_users['tel_ecole']??"Aucune info");
								$adresse_ecole=addslashes($data_all_users['adresse_ecole']??"Aucune info");
								$nom_ecole=addslashes($data_all_users['nom_ecole']??"Aucune info");
								$code_option=addslashes($data_all_users['code_option']??"Aucune info");
								$option_suivie=addslashes($data_all_users['option_suivie']??"Aucune info");
								$code_province=addslashes($data_all_users['code_province']??"Aucune info");
								$province=addslashes($data_all_users['province']??"");
								$datnais=addslashes($data_all_users['datnais']??"");
								$nom_pere=addslashes($data_all_users['nom_pere']??"Aucune info");
								$nom_mere=addslashes($data_all_users['nom_mere']??"Aucune info");
								$nationalite=addslashes($data_all_users['nationalite']??"Aucune info");

								$avenue=addslashes($data_all_users['avenue']??"Aucune info");

								$quartier=addslashes($data_all_users['quartier']??"Aucune info");

								$commune=addslashes($data_all_users['commune']??"Aucune info");

								$tel=addslashes($data_all_users['tel']??"Aucune info");

								$code_eleve=addslashes($data_all_users['code_eleve']??"Aucune info");
								$statut_ecole=addslashes($data_all_users['statut_ecole']??"Aucune info");
								$statut_pool=addslashes($data_all_users['statut_pool']??"Aucune info");
								$id_ecole=addslashes($data_all_users['id_ecole']??"Aucune info");
								$sous_prov=addslashes($data_all_users['sous_prov']??"Aucune info");
								$id_eleve=addslashes($data_all_users['id_eleve']??"Aucune info");
								$souche=addslashes($data_all_users['souche']??"Aucune info");
								


												// code...
											?>
                    <h4   style="color:blue;" class="page-title">FICHE D'INSCRIPTION E.01/8000 : <span style="color:red;"><?php 
								// code...
								
					
					echo $nom." ".$post." ".$prenom; ?></h4>
					
					


<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">
											<a href="logo_ecole/<?php echo $photo;?>">  <img src="logo_ecole/<?php echo $photo;?>" alt="..." class="avatar-img rounded-circle"> </a>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="user-profile text-left">
										<div class="name">NOM  :               <span style="color:blue;"><?php echo $nom;?></span> <br>POST-NOM  : <span style="color:blue;"><?php echo $post;?></span><br>
										PRENOM  : <span style="color:blue;"><?php echo $prenom;?></span><br>
										
										LIEU DE NAISSANCE  : <span style="color:blue;"><?php echo $lieunais;?></span><br>
										DATE NAISSANCE  : <span style="color:blue;"><?php echo $datnais;?></span><br>
										SEXE  : <span style="color:blue;"><?php echo $sexe;?></span><br>
										NOM DU PERE  : <span style="color:blue;"><?php echo $nom_pere;?></span><br>
										NOM DE LA MERE  : <span style="color:blue;"><?php echo $nom_mere;?></span><br>
										NATIONALITE  : <span style="color:blue;"><?php echo $nationalite;?></span><br>
									
									</div>
										<!--<div class="job"><?php echo "Né à ".$lieunais."  ".$datnais;?></div>
										<div class="job"><?php echo "Sexe: ".$sexe_agent." identifiant: ".$id_agent." Mot de passe:".$pswrd_agent;?></div>
										
										<div class="social-media">
											
										</div>-->
										<div class="view-profile">
											<a href="" class="btn btn-secondary btn-block">CODE : <?php echo $code_eleve;?> </a>
										</div>
									</div>
								</div> <Ccenter><h5 style="color:bleu;" > <span >ADRESSE DOMICILAIRE</span></h5></center>
								<div class="card-footer">
								
									<div class="row user-stats text-center">
										<div class="col">
											<div class="title">ADRESSE : <?php echo $avenue;?></div>
											
											<div class="title">QAURTIER : <?php echo $quartier;?> </div>
											
											
										</div>
										<div class="col">
											<div class="title">COMMUNE : <?php echo $commune;?> </div>
										
											<div class="title">TEL : <?php echo $tel;?> </div>
										

										
											
										</div>
										<div class="col">
											<div class="title">ID ELEVE : <?php echo $id_eleve;?></div>
											<div class="title">SD : <?php echo $sous_prov;?></div>
									
										</div>
									</div>
								</div>
							</div>
						</div>


<!-- TimeLine -->
<h4 class="page-title">Information établissement</h4>





<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">
											<a href="logo_ecole/<?php echo $ecole_logo;?>">  <img src="logo_ecole/<?php echo $ecole_logo;?>" alt="..." class="avatar-img rounded-circle"> </a>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="user-profile text-left">
										<div class="name">PROVINCE  :               <span style="color:blue;"><?php echo $province;?></span> <br>CODE PROVINCE  : <span style="color:blue;"><?php echo $code_province;?></span><br>
										OPTION  : <span style="color:blue;"><?php echo $option_suivie;?></span><br>
										
										CODE OPTION : <span style="color:blue;"><?php echo $code_option;?></span><br>
										DENOMINATION : <span style="color:blue;"><?php echo $nom_ecole;?></span><br>
										ADRESSE LOCALE  : <span style="color:blue;"><?php echo $adresse_ecole;?></span><br>
										REGIME DE GESTION  : <span style="color:blue;"><?php echo $type_gestion;?></span><br>
										TELEPHONE  : <span style="color:blue;"><?php echo $tel_ecole;?></span><br>
										
									</div>
										<!--<div class="job"><?php echo "Né à ".$lieunais."  ".$datnais;?></div>
										<div class="job"><?php echo "Sexe: ".$sexe_agent." identifiant: ".$id_agent." Mot de passe:".$pswrd_agent;?></div>
										
										<div class="social-media">
											
										</div>-->
										<div class="view-profile">
											<a href="logo_ecole/<?php echo $souche;?>" class="btn btn-secondary btn-block"> Voir Souche maniscrite  </a>
											<a href="" class="btn btn-secondary btn-block">Statut Ecole: <?php echo $statut_ecole;?> </a>
											<a href="" class="btn btn-secondary btn-block">Statut IPP : <?php echo $statut_pool;?> </a>
									
										</div>
									</div>
								</div> <Ccenter>
								<div class="card-footer">
								
									<div class="row user-stats text-center">
										<div class="col">
											<div class="title">DECLATION MANUSCRITE DU CANDIDAT </div>
											
											<div class="title"> </div>
											
											
										</div>
										<div class="col">
											<div class="title"> </div>
										
											<div class="title"> </div>
										

										
											
										</div>
										<div class="col">
											<div class="title"></div>
											<div class="title"></div>
									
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
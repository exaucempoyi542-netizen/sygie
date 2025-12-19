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
						<h4 class="page-title">ecole</h4>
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
								<a href="">Profil </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                    <br>
                    <h4 class="page-title">INFORMATION DE L'ECOLE</h4>
					


<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">
											<a href="logo_ecole/<?php echo $ecole_logo;?>">  <img src="logo_ecole/<?php echo $ecole_logo;?>" alt="..." class="avatar-img rounded-circle"> </a>
										</div>
									</div>
								</div>

								 <?php $req=$con->query("SELECT * FROM users WHERE id='$id_ecole'");

                                                $data_pswrd=$req->fetch_assoc();
                                                $pswrd=$data_pswrd['pswrd'];
                                                ?>
								<div class="card-body">
									<div class="user-profile text-center">
										<div class="name"><?php echo utf8_decode($nom_ecole);?> </div>
										<div class="name"><?php echo utf8_decode("Regime de Gestion :".$regime);?></div>
											<div class="job"><?php echo " identifiant: ".$id_ecole." Mot de passe:".$pswrd;?></div>
										
										<div class="social-media">
											<a class="btn btn-info btn-twitter btn-sm btn-link" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-twitter"></i> </span>
											</a>
											<a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-google-plus"></i> </span> 
											</a>
											<a class="btn btn-primary btn-sm btn-link" rel="publisher" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-facebook"></i> </span> 
											</a>
											<a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-dribbble"></i> </span> 
											</a>
										</div>
										<div class="view-profile">
											<a href="" class="btn btn-secondary btn-block">ID ECOLE: <?php echo $id_ecole;?> </a>
										</div>
									</div>
								</div>
								<div class="card-footer">
									<div class="row user-stats text-center">
										<div class="col">
											<div class="number">ANNEE SCOLAIRE</div>
											<div class="title"><?php echo $annee_encours;?></div>
										</div>
										<div class="col">
											<div class="number">PROVINCE EDUCATIONNELLE</div>
											<div class="title"> <?php echo  utf8_decode($lib_prov);?></div>
										</div>
										<div class="col">
											<div class="number">SOUS-PROVINCE EDUCATIONNELLE</div>
											<div class="title"><?php echo utf8_decode($id_sous_prov_ecole);?></div>
										</div>
									</div>
								</div>
							</div>
						</div>


<!-- TimeLine -->
<h4 class="page-title">Autres informations</h4>
					<div class="row">
						<div class="col-md-12">
						
							<ul class="timeline">
								<li>
									<div class="timeline-badge"><i class="flaticon-message"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">SITUATION GEOGRAPHIE</h4>
											<p><small class="text-muted"><i class="flaticon-message"></i>Province</small></p>
										</div>
										<div class="timeline-body">
											<p><b><span style="color: blue;"> <?php echo utf8_decode($ecole_province);?></span> </b><br> 
											
											<!--Nom de la Mère:<span style="color:blue;"> <?php echo $data_sel['nom_mere']."";?>--></span>   </p>
										</div>
									</div>
								</li>

								<li class="timeline-inverted">
									<div class="timeline-badge warning"><i class="flaticon-alarm-1"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Térritoire <span style="color: blue;"> </span></h4>
										</div>
										<div class="timeline-body">
										<p>Territoire/Ville :<span style="color: blue;"> <?php echo utf8_decode($ecole_territoire);?> </span> 
										<br>         Secteur/Commune:<span style="color: blue;"> <?php echo utf8_decode($ecole_commune);?> </span> 
									<br>         Groupement/quartier:<span style="color: blue;"> <?php echo utf8_decode($ecole_quartier);?> </span>
									</p>
										</div>
									</div>
								</li>
								<li>
									<div class="timeline-badge danger"><i class="flaticon-error"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Coordonnées école</h4>
										</div>
										<div class="timeline-body">
										<p>Adresse: <span style="color: blue;"> <?php echo utf8_decode($ecole_adresse);?></span> <br>Tél:<span style="color:blue;"> <?php echo utf8_decode($ecole_tel);?></span> <br>Nom du responsable:<span style="color:blue;"> <?php echo utf8_decode($nom_resp);?></span>  </p>
										</div>
									</div>
								</li>
								<li class="timeline-inverted">
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Juridiction</h4>
										</div>
										<div class="timeline-body">
										<p>Arreté: <span style="color: blue;"> <?php echo utf8_decode($ecole_artmin);?></span><br> ID SECOPE(si NC OU CONV):  <span style="color:blue;"> <?php echo utf8_decode($idsecope);?></span> 
										</span>  </p>
										
									</div>
									</div>
								</li>

							<!--	<li>
									<div class="timeline-badge info"><i class="flaticon-price-tag"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Documents Administratif agent</h4>
										</div>
										<div class="timeline-body">
											<?php $req_doss=$con->query("SELECT * FROM doc_admin WHERE id_agent='$id_agent'");
														while($data_doss=$req_doss->fetch_assoc()){

														
															?>
											<p> <a href="doc_admin_agent/<?php echo $data_doss['doc_admin'];?>"><?php echo $data_doss['element'];?></a> </p>
											<?php }?>
											<hr>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
													<span class="btn-label">
														<i class="fa fa-cog"></i>
													</span>
												</button>
												<ul class="dropdown-menu" role="menu">
													<li>
														<a class="dropdown-item" href="sd_agent_info_dossier.php">Ajouter un document</a>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</li>
								<li>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Documents scolaire agent</h4>
										</div>
										<div class="timeline-body">
											<?php $req_doss=$con->query("SELECT * FROM doc_scol WHERE id_agent='$id_agent'");
														while($data_doss=$req_doss->fetch_assoc()){

														
															?>
											<p> <a href="doc_scol_agent/<?php echo $data_doss['doc_scol'];?>"><?php echo $data_doss['element'];?></a> </p>
											<?php }?>
											<hr>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
													<span class="btn-label">
														<i class="fa fa-cog"></i>
													</span>
												</button>
												<ul class="dropdown-menu" role="menu">
													<li>
														<a class="dropdown-item" href="sd_agent_info_dossier.php">Ajouter un document</a>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</li>
								<li class="timeline-inverted">
									<div class="timeline-badge success"><i class="flaticon-credit-card-1"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Mon archivage</h4>
										</div>

										<div class="timeline-body">
											<?php $req_doss=$con->query("SELECT * FROM archivage_document WHERE id_agent='$id_agent' ORDER BY id DESC LIMIT 3 ");
														while($data_doss=$req_doss->fetch_assoc()){

														
															?>
											<p> <a href="archivage_doc/<?php echo $data_doss['doc'];?>"><?php echo $data_doss['titre'];?></a> </p>
											<?php }?>
											<hr>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
													<span class="btn-label">
														<i class="fa fa-cog"></i>
													</span>
												</button>
												<ul class="dropdown-menu" role="menu">
													<li>
														<a class="dropdown-item" href="agent_archivage_document.php">Archivé un document</a>
														<a class="dropdown-item" href="agent_doc_rech.php">Rechercher un document</a>
												
													</li>
												</ul>
											</div>
										</div>

									</div>
								</li>-->
							</ul>
						</div>
					</div>



				<!--	
					<h4 class="page-title">Situation Familliale de l'agent</h4>
					<?php $req_conjoint=$con->query("SELECT * FROM agent_conjoint WHERE id='$id_agent' ");
					$data_conjoint=$req_conjoint->fetch_assoc(); 
					
					
					
					?>



<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">
											<a href="">  <img src="photo_conjoint/<?php echo $data_conjoint['photo'];?>" alt="..." class="avatar-img rounded-circle"> </a>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="user-profile text-center">
										<div class="name">Conjoint(e):  </div>
										<div class="job"><?php echo $data_conjoint['nom'];?></div>

										
										<div class="job">Nombre enfant: <?php echo $nbr;?></div>
										
										<div class="social-media">
											<a class="btn btn-info btn-twitter btn-sm btn-link" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-twitter"></i> </span>
											</a>
											<a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-google-plus"></i> </span> 
											</a>
											<a class="btn btn-primary btn-sm btn-link" rel="publisher" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-facebook"></i> </span> 
											</a>
											<a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-dribbble"></i> </span> 
											</a>
										</div>
										<div class="view-profile">
											<a href="acte_conjoint/<?php echo $data_conjoint['acte']??"";?>" class="btn btn-secondary btn-block">Voir l'acte de mariage </a>
										</div>
										<center><h4>Les enfants</h4></center>
									</div>
								</div>
								<div class="card-footer">
									<div class="row user-stats text-center">
										<?php $req_en=$con->query("SELECT * FROM agent_enfant WHERE id_agent='$id_agent'");
													$nbr=0;
													while($data_enf=$req_en->fetch_assoc()){
															$nbr++;
													?>
										<div class="col">
											<div class="title"> <?php echo $nbr.".".$data_enf['noms'];?></div>
											<div class="number">Lieu naissance : <?php echo $data_enf['lieunaiss']." ".$data_enf['dat_naiss'];?></div>
											<div class="number"><a href="acte_enfant/<?php echo $data_enf['acte_enfant']??"";?>">Voir l'acte de naissance</a></div>
										
										</div>
											<?php 	} ?>			
											
									</div>
									<center><h4>Total enfants: <b><span style="color:red;" ><?php echo $nbr;?></span></b></h4></center>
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
</body>
</html>
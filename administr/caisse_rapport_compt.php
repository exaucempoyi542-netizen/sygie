<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	 require("base.php");
			require("info_ese.php");
?>

<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title><?php echo $_SESSION["username"]; ?></title>

	<!-- Site favicon -->
	<link rel="apple-touch-icon" sizes="180x180" href="logo/<?php echo $logo; ?>">
	<link rel="icon" type="image/png" sizes="32x32" href="logo/<?php echo $logo; ?>">
	<link rel="icon" type="image/png" sizes="16x16" href="logo/<?php echo $logo; ?>">
	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="vendors/styles/core.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'UA-119386393-1');
	</script>
</head>
<body>
<?php require("nav_admin.php");?>
	<div class="left-side-bar">
		<div class="brand-logo">
			<a href="">
				<img src="logo/<?php echo $logo; ?>" alt="" class="dark-logo" style="height: 50px; width: 50px;">
				<img src="logo/<?php echo $logo; ?>" alt="" class="light-logo" style="height: 50px; width: 50px;">
			</a>
			<div class="close-sidebar" data-toggle="left-sidebar-close">
				<i class="ion-close-round"></i>
			</div>
		</div>
		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			

			<?php require("menu_admin.php");
			 ?>
			</div>
		</div>
	</div>
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20">
		<div class="min-height-200px">
				<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Caisse & comptabilité</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="users.php">Accueil</a></li>
									<li class="breadcrumb-item active" aria-current="page">Comptabilité</li>
								</ol>
							</nav>
						</div>

						<?php require("caisse_menu.php");?>

					</div>
				</div>

			<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 mb-30">
						<div class="card-box height-100-p overflow-hidden">
							<div class="profile-tab height-100-p">
								<div class="tab height-100-p">
									<ul class="nav nav-tabs customtab" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" data-toggle="tab" href="#timeline" role="tab">Actifs</a>
										</li>
										<!--<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#primaire" role="tab">Journal  Recettes</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#edbase" role="tab">Journal Dépenses</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#human" role="tab">Caisse sans repport</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#eg" role="tab">Actifs</a>
										</li>-->
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#sg" role="tab">Passifs</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#etatmensuel" role="tab">Etat financier mensuel</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#etat" role="tab">Etat financier annuel</a>
										</li>
										
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#detail" role="tab">Actif Détaillé</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#detail" role="tab">Passif Détaillé</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#detail" role="tab">Bilan</a>
										</li>
										
										
									</ul>
									<div class="tab-content">
										<!-- Timeline Tab start -->
										<div class="tab-pane fade show active" id="timeline" role="tabpanel">
											<div class="pd-20">
												<form method="POST" action="caisse_rap_glob.php">
							
							
								<label>Début</label>
							<div class="input-group custom">
								
								<input type="date" name="datdeb" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
													


								<label>Fin</label>
							<div class="input-group custom">
								
								<input type="date" name="datfin" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
									

							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input  class="btn btn-primary btn-lg btn-block" type="submit" name="btn_mat" value="Voir le rapport">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>
										<!-- Timeline Tab End -->
										<!-- Tasks Tab start -->





											<div class="tab-pane fade" id="etat" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="rapport_etat.php">
							<br/><br/><br/><br/><br/>
							
						
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir le rapport">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>




									


 

										<div class="tab-pane fade" id="sg" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="rapport_sortie_globale.php">
							
							
									<label>Début</label>
							<div class="input-group custom">
								
								<input type="date" name="datdeb" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
													


								<label>Fin</label>
							<div class="input-group custom">
								
								<input type="date" name="datfin" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
						
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir la liste">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>





										<div class="tab-pane fade" id="eg" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="rapport_entre_globale.php">
							
							
									<label>Début</label>
							<div class="input-group custom">
								
								<input type="date" name="datdeb" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
													


								<label>Fin</label>
							<div class="input-group custom">
								
								<input type="date" name="datfin" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
						
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir la liste">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>






										<div class="tab-pane fade" id="primaire" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="caisse_rap_entre.php">
							
							
									<label>Début</label>
							<div class="input-group custom">
								
								<input type="date" name="datdeb" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
													


								<label>Fin</label>
							<div class="input-group custom">
								
								<input type="date" name="datfin" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
						
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir la liste">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>




	<div class="tab-pane fade" id="human" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
															<form method="POST" action="rapport_caisse_no_repport.php">
							
							
								<label>Début</label>
							<div class="input-group custom">
								
								<input type="date" name="datdeb" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
													


								<label>Fin</label>
							<div class="input-group custom">
								
								<input type="date" name="datfin" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
									

							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input  class="btn btn-primary btn-lg btn-block" type="submit" name="btn_mat" value="Voir le rapport">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>

<div class="tab-pane fade" id="administratif" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="rapport_effectif_global.php">
							
							
								
						
						
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir la liste">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>



	<div class="tab-pane fade" id="edbase" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
															<form method="POST" action="rapport_sortie.php">
							
							
								<label>Début</label>
							<div class="input-group custom">
								
								<input type="date" name="datdeb" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
													


								<label>Fin</label>
							<div class="input-group custom">
								
								<input type="date" name="datfin" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
									

							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input  class="btn btn-primary btn-lg btn-block" type="submit" name="btn_mat" value="Voir le rapport">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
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
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="vendors/scripts/datatable-setting.js"></script>
</body>
</html>
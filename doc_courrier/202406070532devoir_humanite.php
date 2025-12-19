 <!DOCTYPE html>
<html>
<head>
	<?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  } 
require("base.php");
$email=$_SESSION["username"];
$req=$con->query("SELECT * FROM users WHERE email='$email'");
$user=$req->fetch_assoc();
$session=$user['type'];
$req_ph=$con->query("SELECT * FROM photo WHERE email='$email'");
$photo=$req_ph->fetch_assoc();
$d=$con->query("SELECT * FROM humanite WHERE id='$email'");
$data=$d->fetch_assoc();
$statut=$data['statut'];
$classe=$data['classe'];
$section=$data['section'];
if (!isset($photo['photo'])) {
	// code...
	header("location: photo.php"); 
}
if (isset($_POST['btn'])) {
	// code...
	$eleve=$_POST['eleve'];
	$lib=addslashes($_POST['lib']);
	$interro=$_POST['interro'];
	$fichier="null";
	if (isset($_FILES['logo'])) {
		// code...
			$logo=$_FILES['logo'];
			$dat=date("Y-m-d");
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/file/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
 if ($result==TRUE) {
      	// code...
      	$fichier=$nomDestination;
      }	}
	$req=$con->query("INSERT INTO `reponse_devoir_humanite` (interro, eleve,lib, fichier,dat) VALUES ('$interro', '$eleve','$lib', '$fichier','$dat')");
}

  ?>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title><?php echo $_SESSION['username'];?> </title>

	<!-- Site favicon -->
	<link rel="apple-touch-icon" sizes="180x180" href="img/logo.jpg">
	<link rel="icon" sizes="32x32" href="img/logo.jpg">
	<link rel="icon" sizes="16x16" href="img/logo.jpg">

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


	<div class="header">
		<div class="header-left">
			<div class="menu-icon dw dw-menu"></div>
			
		
		</div>
		<div class="header-right">
			<div class="dashboard-setting user-notification">
				<div class="dropdown">
					<a class="dropdown-toggle no-arrow" href="javascript:;" data-toggle="right-sidebar">
						<i class="dw dw-settings2"></i>
					</a>
				</div>
			</div>
			<div class="user-notification">
				<div class="dropdown">
					<a class="dropdown-toggle no-arrow" href="#" role="button" data-toggle="dropdown">
						<i class="icon-copy dw dw-notification"></i>
						<span class="badge notification-active"></span>
					</a>
					<div class="dropdown-menu dropdown-menu-right">
						<div class="notification-list mx-h-350 customscroll">
							<ul>
								<li>
									<a href="#">
										<img src="vendors/images/img.jpg" alt="">
										<h3>John Doe</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
								<li>
									<a href="#">
										<img src="vendors/images/photo1.jpg" alt="">
										<h3>Lea R. Frith</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
								<li>
									<a href="#">
										<img src="vendors/images/photo2.jpg" alt="">
										<h3>Erik L. Richards</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
								<li>
									<a href="#">
										<img src="vendors/images/photo3.jpg" alt="">
										<h3>John Doe</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
								<li>
									<a href="#">
										<img src="vendors/images/photo4.jpg" alt="">
										<h3>Renee I. Hansen</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
								<li>
									<a href="#">
										<img src="vendors/images/img.jpg" alt="">
										<h3>Vicki M. Coleman</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<div class="user-info-dropdown">
				<div class="dropdown">
					<a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
						<span class="user-icon">
							<img src="photo/<?php echo $photo['photo']; ?>" style="height: 50px; width: 110px;" alt="">
						</span>
						<span class="user-name"><?php echo $user['nom']; ?> </span>
					</a>
					<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
						<a class="dropdown-item" href="profil.php"><i class="dw dw-user1"></i> Profil</a>
						<a class="dropdown-item" href="deconnexion.php"><i class="dw dw-logout"></i> Deconnexion</a>
					</div>
				</div>
			</div>
			
		</div>
	</div>

<div class="right-sidebar">
		<div class="sidebar-title">
			<h3 class="weight-600 font-16 text-blue">
				Configuration
				<span class="btn-block font-weight-400 font-12">Interface utilisateur</span>
			</h3>
			<div class="close-sidebar" data-toggle="right-sidebar-close">
				<i class="icon-copy ion-close-round"></i>
			</div>
		</div>
		<div class="right-sidebar-body customscroll">
			<div class="right-sidebar-body-content">
				<h4 class="weight-600 font-18 pb-10">Thème Mode</h4>
				<div class="sidebar-btn-group pb-30 mb-10">
					<a href="javascript:void(0);" class="btn btn-outline-primary header-white active">Clair</a>
					<a href="javascript:void(0);" class="btn btn-outline-primary header-dark">Sombre</a>
				</div>

				<h4 class="weight-600 font-18 pb-10">Menu Mode</h4>
				<div class="sidebar-btn-group pb-30 mb-10">
					<a href="javascript:void(0);" class="btn btn-outline-primary sidebar-light ">Clair</a>
					<a href="javascript:void(0);" class="btn btn-outline-primary sidebar-dark active">Sombre</a>
				</div>

				<h4 class="weight-600 font-18 pb-10">Style icon pour menu</h4>
				<div class="sidebar-radio-group pb-10 mb-10">
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-1" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-1" checked="">
						<label class="custom-control-label" for="sidebaricon-1"><i class="fa fa-angle-down"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-2" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-2">
						<label class="custom-control-label" for="sidebaricon-2"><i class="ion-plus-round"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-3" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-3">
						<label class="custom-control-label" for="sidebaricon-3"><i class="fa fa-angle-double-right"></i></label>
					</div>
				</div>

				<h4 class="weight-600 font-18 pb-10">Style icon pour liste</h4>
				<div class="sidebar-radio-group pb-30 mb-10">
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-1" name="menu-list-icon" class="custom-control-input" value="icon-list-style-1" checked="">
						<label class="custom-control-label" for="sidebariconlist-1"><i class="ion-minus-round"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-2" name="menu-list-icon" class="custom-control-input" value="icon-list-style-2">
						<label class="custom-control-label" for="sidebariconlist-2"><i class="fa fa-circle-o" aria-hidden="true"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-3" name="menu-list-icon" class="custom-control-input" value="icon-list-style-3">
						<label class="custom-control-label" for="sidebariconlist-3"><i class="dw dw-check"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-4" name="menu-list-icon" class="custom-control-input" value="icon-list-style-4" checked="">
						<label class="custom-control-label" for="sidebariconlist-4"><i class="icon-copy dw dw-next-2"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-5" name="menu-list-icon" class="custom-control-input" value="icon-list-style-5">
						<label class="custom-control-label" for="sidebariconlist-5"><i class="dw dw-fast-forward-1"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-6" name="menu-list-icon" class="custom-control-input" value="icon-list-style-6">
						<label class="custom-control-label" for="sidebariconlist-6"><i class="dw dw-next"></i></label>
					</div>
				</div>

				<div class="reset-options pt-30 text-center">
					<button class="btn btn-danger" id="reset-settings">Par Defaut</button>
				</div>
			</div>
		</div>
	</div>
	<div class="left-side-bar">
		<div class="brand-logo">
			<a href="<?php echo $session.'.php'; ?>">
				<img src="img/logo.jpg" height="20" width="30" alt="" class="dark-logo">
				<img src="img/logo.jpg" height="20" width="30" alt="" class="light-logo">
			</a>
			<div class="close-sidebar" data-toggle="left-sidebar-close">
				<i class="ion-close-round"></i>
			</div>
		</div>
		<div class="menu-block customscroll">
			<div class="sidebar-menu">
				<ul id="accordion-menu">
					
				
				<?php require("menu_humanite.php"); ?>
				</ul>
			</div>
		</div>
	</div>
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20">

			<?php if ($statut!='valide') {
	// code...
 ?>
 <center>
			<div class="card-box pd-20 height-100-p mb-30">
				<div class="row align-items-center">
					<div class="col-md-8">

						<h4 class="font-20 weight-500 mb-10 text-capitalize">
							Salut,  <div class="weight-600 font-30 text-blue"><?php echo $user['nom']; ?> !</div>
						</h4>
						<p class="font-18 max-width-600">Nous sommes heureux de vous revoir. votre compte n'est pas validé</p>
					</div>
				</div>
			</div> </center>
	 		<?php } else{
	 			?>

<?php

$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
 $d=$con->query("SELECT * FROM devoir_humanite WHERE id='$id'");
 $data=$d->fetch_assoc();
  ?>
		 		
		<center>
			<div class="card-box pd-20 height-100-p mb-30">
				<div class="row align-items-center">
					<div class="col-md-8">

						<h4 class="font-20 weight-500 mb-10 text-capitalize">
							<div class="weight-600 font-30 text-blue"><?php echo $data['cours']; ?></div>
						</h4>
						<?php if ($data['fichier']=='null'){ 

      } else{  ?>
							<p><i style="margin-left: 60%;" class="icon-copy fa fa-file-pdf-o" aria-hidden="true"></i><a href="file/<?php echo $data['fichier']; ?>">   Voir le fichier joint</a></p>
							<?php
						} ?>
						<p class="font-18 max-width-600"><?php echo $data['lib']; ?></p>
						<div class="html-editor pd-20 card-box mb-30">
					<form method="POST"  enctype="multipart/form-data" action="">

					<textarea name="lib" class="textarea_editor form-control border-radius-0" placeholder=" ..."></textarea>
				</div>
	<input type="hidden" name="interro" value="<?php echo $data['id']; ?>">
	<input type="hidden" name="eleve" value="<?php echo $_SESSION['username']; ?>">
<div class="form-group">
		<label>Selectionnez un fichier</label>
		<div class="custom-file">
			<input type="file" name="logo" class="custom-file-input">
			<label class="custom-file-label">Parcourir les fichiers</label>
		</div>
	</div>
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input onclick="javascript:window.alert('Ajouté avec succès');"  class="btn btn-primary btn-lg btn-block" type="submit" name="btn" value="Ajouter">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
					</div>
				</div>
			</div> </center>

					


				</div>
	 			<?php
	 		} ?>


		</div>
	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/apexcharts/apexcharts.min.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<script src="vendors/scripts/dashboard.js"></script>
</body>
</html>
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
$id_update=!empty($_GET['id']) ? trim($_GET['id']) : '';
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
						<h4 class="page-title">Ecole</h4>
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
								<a href="">Message & communication</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>                         
                            
						</ul>
					</div>
					<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-success mr-3">
										<i class="flaticon-envelope-1"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ecole_com.php">gestion <small></small></a></b></h5>
										<small class="text-muted">Communication</small>
									</div>
								</div>
							</div>
						</div>
                       <br>
					   
<h4 class="page-title">1. Communications Sous-Division : <?php echo $id_sous_prov_ecole;?>  </h4>
<h5  style="color: blue;"   class="page-title"> Pour toutes les écoles</h5>


<div class="row">
<!--
	<div class="col-md-4">
		<div class="card card-info card-annoucement card-round">
			<div class="card-body text-center">
				<div class="card-opening">Welcome Rian,</div>
				<div class="card-desc">
					Congrats and best wishes for success in your brand new life!
					I knew that you would do this!
				</div>
				<div class="card-detail">
					<div class="btn btn-light btn-rounded">View Detail</div>
				</div>
			</div>
		</div>
		<div class="card card-round">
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
				</div>
			</div>
		</div>
	</div>-->
<?php $req_comm=$con->query("SELECT * FROM communication WHERE destination='ecole_tous' AND id_ets='$id_sous_prov_ecole' AND lecture='non lu' AND statut='valide' ORDER BY id DESC LIMIT 6");
	   while ($data_comm=$req_comm->fetch_assoc()) {
		$users=$data_comm['users']??"";

		
	   
?>
	<div class="col-md-4">
		<div class="card card-post card-round">
		<center><h3 class="card-title">
					<b><span><?php  echo $data_comm['categorie']??"";?></span> </b><span>n° 0<?php  echo $data_comm['id']??"";?></span>
				</h3></center>
				
				<div class="card-body">
				<div class="d-flex">
					<div class="avatar">
						<?php $req_photo=$con->query("SELECT * FROM photo_agent WHERE id='$users'");
								$data_photo=$req_photo->fetch_assoc();
								?>
						<a href="photo_agent/<?php echo $data_photo['fichier']??"";?>"><img src="photo_agent/<?php echo $data_photo['fichier']??"";?>" alt="..." class="avatar-img rounded-circle">
	   </a></div>

					<?php $req_enf=$con->query("SELECT * FROM agent WHERE id='$users'");
								$data_enf=$req_enf->fetch_assoc();
								$nom=$data_enf['nom']??"";
								$post=$data_enf['post_nom']??"";
								$prenom=$data_enf['prenom']??"";
								?>
					<div class="info-post ml-2">
						<p class="username">Par: <?php echo $nom." ".$post." ".$prenom;?></p>
						<p class="username">Fonction: <?php echo $data_enf['fonction'];?></p>
						<p class="date text-muted"><?php if ($data_comm['dat']==date("Y-m-d")) {
				// code...
				echo "Aujourd'hui";
			} else{
				echo $data_comm['dat'];
			} ?></p>
					</div>
				</div>
				<div class="separator-solid"></div>
				<p       class="icon-tag
"><a href="doc_comm/<?php echo $data_comm['fichier']??"";?>">Voir le fichier joint </a></p>
				<h3 class="card-title">
					<a href="#">
					Titre: <span style="color: blue;"><?php echo $data_comm['theme']??"";?></span>
					</a>
				</h3>
				<p class="card-text"> <?php echo substr($data_comm['descr'],0, 40);?>...</p>
				<a href="ecole_com_det.php?id=<?php echo $data_comm['id'];?> " class="btn btn-primary btn-rounded btn-sm">Voir détail...</a>
			</div>
		</div>
	</div>
<?php  }?>
	<!--<div class="col-md-4">
		<div class="card card-profile">
			<div class="card-header" style="background-image: url('../assets/img/blogpost.jpg')">
				<div class="profile-picture">
					<div class="avatar avatar-xl">
						<img src="../assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle">
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="user-profile text-center">
					<div class="name">Hizrian, 19</div>
					<div class="job">Frontend Developer</div>
					<div class="desc">A man who hates loneliness</div>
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
						<a href="#" class="btn btn-secondary btn-block">View Full Profile</a>
					</div>
				</div>
			</div>
			<div class="card-footer">
				<div class="row user-stats text-center">
					<div class="col">
						<div class="number">125</div>
						<div class="title">Post</div>
					</div>
					<div class="col">
						<div class="number">25K</div>
						<div class="title">Followers</div>
					</div>
					<div class="col">
						<div class="number">134</div>
						<div class="title">Following</div>
					</div>
				</div>
			</div>
		</div>
	</div>-->


</div>
					 

					   <h5  style="color: blue;"   class="page-title">Pour : <?php echo $nom_ecole;?></h5>


<div class="row">
<!--
	<div class="col-md-4">
		<div class="card card-info card-annoucement card-round">
			<div class="card-body text-center">
				<div class="card-opening">Welcome Rian,</div>
				<div class="card-desc">
					Congrats and best wishes for success in your brand new life!
					I knew that you would do this!
				</div>
				<div class="card-detail">
					<div class="btn btn-light btn-rounded">View Detail</div>
				</div>
			</div>
		</div>
		<div class="card card-round">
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
				</div>
			</div>
		</div>
	</div>-->
<?php $req_comm=$con->query("SELECT * FROM communication WHERE destination='$nom_ecole' AND lecture='non lu' AND id_ets='$id_sous_prov_ecole' AND statut='valide' ORDER BY id DESC LIMIT 6");
	   while ($data_comm=$req_comm->fetch_assoc()) {
		$users=$data_comm['users']??"";

		
	   
?>
	<div class="col-md-4">
		<div class="card card-post card-round">
		<center><h3 class="card-title">
					<b><span><?php  echo $data_comm['categorie']??"";?></span> </b><span>n° 0<?php  echo $data_comm['id']??"";?></span>
				</h3></center>
				
				<div class="card-body">
				<div class="d-flex">
				<div class="avatar">
						<?php $req_photo=$con->query("SELECT * FROM photo_agent WHERE id='$users'");
								$data_photo=$req_photo->fetch_assoc();
								?>
						<a href="photo_agent/<?php echo $data_photo['fichier']??"";?>"><img src="photo_agent/<?php echo $data_photo['fichier']??"";?>" alt="..." class="avatar-img rounded-circle">
	   </a></div>

					<?php $req_enf=$con->query("SELECT * FROM agent WHERE id='$users'");
								$data_enf=$req_enf->fetch_assoc();
								$nom=$data_enf['nom']??"";
								$post=$data_enf['post_nom']??"";
								$prenom=$data_enf['prenom']??"";
								?>
					<div class="info-post ml-2">
						<p class="username">Par: <?php echo $nom." ".$post." ".$prenom;?></p>
						<p class="username">Fonction: <?php echo $data_enf['fonction'];?></p>
						<p class="date text-muted"><?php if ($data_comm['dat']==date("Y-m-d")) {
				// code...
				echo "Aujourd'hui";
			} else{
				echo $data_comm['dat'];
			} ?></p>
					</div>
				</div>
				<div class="separator-solid"></div>
				<p       class="icon-tag
"><a href="doc_comm/<?php echo $data_comm['fichier']??"";?>">Voir le fichier joint </a></p>
				<h3 class="card-title">
					<a href="#">
					Titre: <span style="color: blue;"><?php echo $data_comm['theme']??"";?></span>
					</a>
				</h3>
				<p class="card-text"> <?php echo substr($data_comm['descr'],0, 40);?>...</p>
				<a href="ecole_com_det.php?id=<?php echo $data_comm['id'];?> " class="btn btn-primary btn-rounded btn-sm">Voir détail...</a>
			</div>
		</div>
	</div>
<?php  }?>
	<!--<div class="col-md-4">
		<div class="card card-profile">
			<div class="card-header" style="background-image: url('../assets/img/blogpost.jpg')">
				<div class="profile-picture">
					<div class="avatar avatar-xl">
						<img src="../assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle">
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="user-profile text-center">
					<div class="name">Hizrian, 19</div>
					<div class="job">Frontend Developer</div>
					<div class="desc">A man who hates loneliness</div>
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
						<a href="#" class="btn btn-secondary btn-block">View Full Profile</a>
					</div>
				</div>
			</div>
			<div class="card-footer">
				<div class="row user-stats text-center">
					<div class="col">
						<div class="number">125</div>
						<div class="title">Post</div>
					</div>
					<div class="col">
						<div class="number">25K</div>
						<div class="title">Followers</div>
					</div>
					<div class="col">
						<div class="number">134</div>
						<div class="title">Following</div>
					</div>
				</div>
			</div>
		</div>
	</div>-->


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
</html
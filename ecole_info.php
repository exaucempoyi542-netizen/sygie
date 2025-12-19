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

	?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title><?php echo $nom_ecole;?></title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="logo_ecole/<?php echo $ecole_logo;?>"/>

	<!-- Fonts and icons -->
	<script src="assets/js/plugin/webfont/webfont.min.js"></script>	<!-- CSS Files -->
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
	if (isset($_POST['btn_logo'])) {
		// code...
		  $release=$con->query("DELETE FROM photo WHERE id='$id_ecole'");
	$logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/logo_ecole/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $req_insert=$con->query("INSERT INTO photo  VALUES ('$id_ecole', '$nomDestination')");
      header("location: ecole_info.php");
	} ?>
	<!-- code adsens pour les annonces-->
	<script async src=https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874 crossorigin="anonymous"></script>
	
	<!-- code google set console pour diffusé les pages sur google-->
	<meta name="google-site-verification" content="dt_BkIuuHi-H1iQRfW4qVtbsRNXVatTKREzb2eLidxk" />

</head>
<body>
	
	<?php
if (isset($_POST['btn'])) {
	
	$province=addslashes($_POST['province']);
	$territoire=addslashes($_POST['territoire']);
		$commune=addslashes($_POST['commune']);
		$quartier=addslashes($_POST['quartier']);
		$adresse=addslashes($_POST['adresse']);
		$tel=addslashes($_POST['tel']);
		$nom=addslashes($_POST['nom']);
		$artmin=addslashes($_POST['artmin']);
		$idsecope=addslashes($_POST['idsecope']);
	  
      $release=$con->query("DELETE FROM info_ecole WHERE id='$id_ecole'");

	  
      $req_insert=$con->query("INSERT INTO info_ecole  VALUES ('$id_ecole', '$province', '$territoire', '$commune', '$quartier','$adresse', '$tel','$nom', '$artmin','$idsecope')");
   
echo "<script type='text/javascript'>
	swal(' ajoutée !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
       

    
}
?>	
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
								<a href="">Informations </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
						
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"> </div>
								</div>
								<div class="card-body">
									<div class="row">
										
											<div class="col-12 col-md-8">
												<center><img src="logo_ecole/<?php echo $ecole_logo;?>" alt="" id="image" style="height:140px; width: 140px; border-radius: 140px;" ><br></center>

											<div class="form-group">
												<label for="email2">Logo</label>
												<div class="input-group">
<form method="POST" action="" enctype="multipart/form-data">
													 <input accept="image/.png,.jpeg, .jpg" type="file" id="pic" name="logo" onchange="previewPicture(this)" required accept="image/*" class="form-control" placeholder="" aria-label="" aria-describedby="basic-addon1">
													
													<div class="input-group-prepend">
														
<script type="text/javascript" >
    // L'image img#image
    var image = document.getElementById("image");
     
    // La fonction previewPicture
    var previewPicture  = function (e) {

        // e.files contient un objet FileList
        const [picture] = e.files

        // "picture" est un objet File
        if (picture) {
            // On change l'URL de l'image
            image.src = URL.createObjectURL(picture)
        }
    } 
</script>
													</div>
												</div>
											</div>

											
											<div class="card-action">
									
									<button name="btn_logo" class="btn btn-success" name="btn">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Mettre à jour l'image
										</button>
								</div>
											</div>
										
										</form>
										
										<div class="col-12 col-md-8">
											
											<form method="POST" action="" enctype="multipart/form-data">
											<div class="form-group">
												<label for="email2">Province </label>
												<select class="form-control" name="province">
													<option value="<?php echo $ecole_province;?>">
														<?php echo $ecole_province;?>
													</option>
													<?php $req=$con->query("SELECT * FROM prov");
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
												<label for="email2">Teritoire/ville </label>
												<select class="form-control" name="territoire">
													<option value="<?php echo $ecole_territoire;?>">
														<?php echo $ecole_territoire;?>
													</option>
													<?php $req=$con->query("SELECT * FROM territoire");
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
												<label for="email2">Commune </label>
												<select class="form-control" name="commune">
													<option value="<?php echo $ecole_commune;?>">
														<?php echo $ecole_commune;?>
													</option>
													<?php $req=$con->query("SELECT * FROM commune");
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
												<label for="email2">Quartier/groupement</label>
												<input name="quartier" value="<?php echo $ecole_quartier;?>" type="text" class="form-control"  required>
												
											</div>
											<!--<div class="form-group">
												<label for="email2">Quartier/groupement </label>
												<select class="form-control" name="quartier">
													<?php $req=$con->query("SELECT * FROM quartier");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>-->
										
											<div class="form-group">
												<label for="password">Adresse</label>
												<textarea class="form-control" name="adresse"  required><?php echo $ecole_adresse;?></textarea>
												
											</div>
											
											<div class="form-group">
												<label for="email2">Nom chef établissement/Promoteur
												</label>
												<input name="nom" value="<?php echo $nom_resp;?>" type="text" class="form-control"  required>
												
											</div>
											<div class="form-group">
												<label for="email2">Téléphone</label>
												<input name="tel" value="<?php echo $ecole_tel;?>" type="text" class="form-control"  required>
												
											</div>
											<div class="form-group">
											<label for="email2">Arrêté ministériel</label>
											<textarea class="form-control" name="artmin"><?php echo $ecole_artmin;?></textarea>	
											</div>
											<div class="form-group">
												<label for="email2">ID SECOPE</label>
												<input name="idsecope" value="<?php echo $idsecope;?>" type="text" class="form-control">
												
											</div>
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button name="btn" class="btn btn-success" name="btn">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Ajouter
										</button>
								</div>
							</div>
						</div>
					</div>
</form>


<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">
											<img src="logo_ecole/<?php echo $ecole_logo;?>" alt="..." class="avatar-img rounded-circle">
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="user-profile text-center">
										<div class="name"><?php echo $nom_ecole;?> </div>
										<div class="job"><?php echo $ecole_artmin;?></div>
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
										<!--<div class="view-profile">
											<a href="#" class="btn btn-secondary btn-block">View Full Profile</a>
										</div>-->
									</div>
								</div>
								<div class="card-footer">
									<div class="row user-stats text-center">
										<div class="col">
											<div class="number"><?php echo $nombre_section;?></div>
											<div class="title">Sections</div>
										</div>
										<div class="col">
											<div class="number"><?php echo $nombre_cycle;?></div>
											<div class="title">Cycles</div>
										</div>
										<div class="col">
											<div class="number"><?php echo $nombre_eleve;?></div>
											<div class="title">Elèves</div>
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
	<iframe src="publicite_body.html" style="width:100%; height:70px;">




	</iframe>

 
</body>
</html>
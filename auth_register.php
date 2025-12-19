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

	<?php
if (isset($_POST['btn_register'])) {
	// code...
	$email=addslashes($_POST['email']);
	$pswrd=addslashes($_POST['pswrd']);
	$nom=addslashes($_POST['nom']);
	$prenom=addslashes($_POST['prenom']);
	$tel=addslashes($_POST['tel']);
	$dat=date("Y-m-d");
	$req_verification=$con->query("SELECT * FROM users WHERE id='$email'");
    $data_verification=$req_verification->fetch_assoc();

    if (isset($data_verification['id'])) {
        
echo "<script type='text/javascript'>
	swal('Ce compte existe!', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
        
    }
    
    else{
    	$num_carte="4023 "."2400 ".date('ih')." ".date('sm');
    	$cvv_carte=substr(date('ihs'), 0,3);
    	$expire=date('m')."/".substr(date('Y'), -2)+1;
    	$noms=$nom." ".$prenom;
$req_register=$con->query("INSERT INTO users VALUES('$email', '$nom', '$prenom', '$pswrd', '$tel', '$dat') ");
$req_visa=$con->query("INSERT INTO visa VALUES('$num_carte', '$noms', '$expire', '$cvv_carte', '1', '$email')");
$req_transaction=$con->query("INSERT INTO transaction (num, montant, type, dat,respo, motif) VALUES('$num_carte', '1', 'crédit', '$dat', 'EXPRESS ONE DAY', 'Dépot 001')");
		$_SESSION["username"]=$email;
		header("location: users_session.php");
       

    }
}
?>
	<div class="wrapper">
		<div class="main-header">
			<!-- Logo Header -->
			<div class="logo-header" data-background-color="blue">
				
				<a href="" class="logo">
					<img src="assets/img/logo.svg" style="height: 50px;" alt="navbar brand" class="navbar-brand">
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
						<h4 class="page-title">Inscription</h4>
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
								<a href="">Formulaire d'inscription</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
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
												<input type="text" class="form-control" id="nom"  name="nom" required>
												
											</div>
											<div class="form-group">
												<label for="password">Prénom</label>
												<input name="prenom" type="text" class="form-control" id="prenom"  required>
											</div>
											<div class="form-group">
												<label for="email2">Téléphone</label>
												<input name="tel" value="0" type="number" class="form-control" id="tel" placeholder="081 23 *** **" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Email </label>
												<input name="email" type="email" class="form-control" id="email" placeholder="Enter Email" required>
												<small id="emailHelp2" class="form-text text-muted">exemple@eod.com</small>
											</div>
											<div class="form-group">
												<label for="password">Password</label>
												<input type="text" class="form-control" id="pswrd" placeholder="*******" name="pswrd" required>
												<small id="emailHelp2" class="form-text text-muted">Au moins 6 caractères</small>
											</div>
											
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;" name="btn_register" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Valider</button>
									<button class="btn btn-danger"  onclick="javascript:window.location.href='index.php'">Annuler</button>
								</div>
							</div>
						</div>
					</div>
</form>











					

				</div>
			</div>

			<?php require("footer.php"); ?>


		</div>
		
	
	</div>
	
</body>
</html>
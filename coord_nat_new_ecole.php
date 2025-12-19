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
require("variable_coordination.php");
?>
	<!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/atlantis.min.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">


</head>
<body>
<meta name="google-site-verification" content="61Y_HfR106npyJidVrc1etwPrytg8YwAkCb-Y34GL_M" />
	<?php
if (isset($_POST['btn'])) {
	// code...
	$lib=addslashes($_POST['nom_ecole']);
	$sd=addslashes($_POST['sous_prov']);
	$regime=addslashes($_POST['regime']);
	$coord_sprov=addslashes($_POST['coord_sprov']);
	//$coord=addslashes($_POST['coord_sprov']);
	$pswrd="1234";
	$id=substr($lib, 0,3).date("is");
	$id_majuscule=strtoupper($id);
    $reqselct_matr=$con->query("SELECT * FROM ecole WHERE lib='$lib'  ");
		$ord_matr=$reqselct_matr->fetch_assoc();

if (isset($ord_matr['lib'])) {//pour verifie s'il y a une information qui conrneles champs de larequette selectionner 
	echo '<script type="text/javascript">
											window.alert("Ce nom existe déjà");
											</script>';
	// code...
}else{

	

$datdeb=date("Y-m-d");
$datfin=date('Y-m-d', strtotime("$datdeb +14 day"));;
//LIBERER L'ESPACE
$req_lib=$con->query("DELETE FROM abonnement WHERE ecole='$id_majuscule'");
//
$start_date = date_create($datdeb);
$end_date   = date_create($datfin); 
$interval = DateInterval::createFromDateString('1 day');
$daterange = new DatePeriod($start_date, $interval ,$end_date);
$nbrjr=0;
$valide=addslashes("valide en version d'essaie");
 foreach($daterange as $date1){
   $dt=$date1->format('Y-m-d');
       // echo $date1->format('Y-m-d').'<br>';
   $re=$con->query("INSERT INTO abonnement (ecole, dat, statut) VALUES ('$id_majuscule', '$dt', '$valide')");
   $nbrjr++;
    }
 $red=$con->query("INSERT INTO abonnement (ecole, dat, statut) VALUES ('$id_majuscule', '$datfin', '$valide')");

 $archive=$con->query("INSERT INTO historique (ecole, nbrjr, datdeb, datfin, statut) VALUES ('$id_majuscule', '$nbrjr', '$datdeb', '$datfin', '$valide')");

 $req_insert_user=$con->query("INSERT INTO users VALUES ('$id_majuscule', '$pswrd', 'ecole')");
 $req_insert_provlnce=$con->query("INSERT INTO ecole VALUES ('$id_majuscule','$lib', '$regime','$sd','$identifiant','$coord_sprov')");



 echo '<script type="text/javascript">
 window.alert("Ecole ajoutée avec succès!");
 </script>';
       
}
    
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


						

<?php require("racourci_coord_nat.php"); ?>
					
					



						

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

<?php require("menu_coord_nat.php"); ?>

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
						<h4 class="page-title">Création</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="coord_nat.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Ecole </a>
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
												<label for="email2">Nom de l'école </label>
												<input type="text" class="form-control" id="nom_ecole" placeholder="" name="nom_ecole" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Sous division </label>
												<select class="form-control" name="sous_prov">
													<?php $req=$con->query("SELECT * FROM sous_division");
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
												<label for="email2">Regime </label>
												<select class="form-control" name="regime">
													<?php $req=$con->query("SELECT * FROM regime ");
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
												<label for="email2">Sous coordination provinciale </label>
												<select class="form-control" name="coord_sprov">
												<option value="Aucune">
														Aucune
													</option>
													<?php $req=$con->query("SELECT * FROM coord_sprov WHERE nationale='$identifiant' ");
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
											</span> Ajouter</button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='coord_nat.php'">Annuler</button>
								</div>
							</div>
						</div>
					</div>
</form>


				<br><br>
				<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Identifiant </th>
												<th scope="col">Nom </th>
												<th scope="col">Sous-division  </th>
												<th scope="col">Sous-Coordination  </th>
												
												<th scope="col" colspan="3"></th>
											</tr>
										</thead>
										<tbody>
											<?php  
											 $nbr_ecole=0;
											 $nbr_prov=0;
											 $nbr_sprov=0;
											$req_prov=$con->query("SELECT * FROM coord_prov WHERE coord_nat='$identifiant'");
											while ($data_prov=$req_prov->fetch_assoc()) {
											$id_prov=$data_prov['id'];
											$nbr_prov++;
														$req_sprov=$con->query("SELECT * FROM coord_sprov WHERE prov='$id_prov'");
														while ($data_sprov=$req_sprov->fetch_assoc()) {
															
																$id_sprov=$data_sprov['lib'];
																$nbr_sprov++;

																$req_all_users=$con->query("SELECT * FROM ecole  WHERE coor_sprov='$id_sprov'  ORDER BY lib ASC");
										
										 while ($data_all_users=$req_all_users->fetch_assoc()) {
											$req_ecole=$data_all_users['id'];
													 $nbr_ecole++;
													?>
													 <tr>
													 <td><?php echo $nbr_ecole;?></td>
													 <td><?php echo $data_all_users['id'];?> </td>
													 <td><?php echo $data_all_users['lib'];?> </td>
													 <td><?php echo $data_all_users['sous_prov'];?> </td>
													 <td><?php echo $data_all_users['coor_sprov'];?> </td>
													 <td>
														 
															 <a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=ecole&return=coord_nat_new_ecole"><i class="fas fa-trash"></i></a>
		 
															 
														 
													  </td>
													  <td>
														 
															 <a href="admin_change_state.php?statut=on&users=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>
		 
															 
														 
													  </td>
		 
													  <td>
														 
															 <a href="admin_change_session.php?user=<?php echo $data_all_users['id'];?>&session=ecole"><i class="fas fa-user"></i></a>
		 
															 
														 
													  </td>
												 </tr>
		 
													<?php }?>
													 
											
														<?php }
										
											?>
											<?php $nbr_ecole++; }  ?>
										</tbody>
									</table></div>


					
						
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
</html>
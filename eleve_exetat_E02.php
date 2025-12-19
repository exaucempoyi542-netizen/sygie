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
	<?php
if (isset($_POST['btn'])) {
	// code...
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lienais=addslashes($_POST['lienais']);
	$datnais=addslashes($_POST['datnais']);
	$pere=addslashes($_POST['pere']);
	$option=addslashes($_POST['options']);
	$mere=addslashes($_POST['mere']);
	$tel=addslashes($_POST['tel']);
	
	$nationalite=addslashes($_POST['nationalite']);
	$avenue=addslashes($_POST['avenue']);
	$commune=addslashes($_POST['commune']);
	$quartier=addslashes($_POST['quartier']);
	$province=addslashes($_POST['province']);
	$code_eleve=addslashes($_POST['code_eleve']);
	$code_province=addslashes($_POST['code_province']);
	$code_option=addslashes($_POST['code_option']);
	$adresse_ecole=addslashes($_POST['adresse_ecole']);
	$tel_ecole=addslashes($_POST['tel_ecole']);
	$type_gestion=addslashes($_POST['type_gestion']);
$req_eleve=$con->query("SELECT * FROM finaliste_humanite WHERE id_eleve='$id_eleve' AND nom='$nom' AND post='$post' AND prenom='$prenom' AND id_ecole='$id_ecole' AND datnais='$datnais'");
$data_eleve=$req_eleve->fetch_assoc();
if (isset($data_eleve['datnais'])) {
	
	echo "<script type='text/javascript'>
	swal(' Eleve existe déjà dans cette école !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
}else{

		$dat=date("Y-m-d");
		$photo=$_FILES['photo'];
      $nomOrigine=$_FILES['photo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/logo_ecole/";
      $result=move_uploaded_file($_FILES["photo"]["tmp_name"],$repertoireDestination.$nomDestination);
	
	  $dat=date("Y-m-d");
		$souche=$_FILES['souche'];
      $nomOrigines=$_FILES['souche']['name'];
      $nomDestinations=date("Ydmhs").$nomOrigines;
      $repertoireDestinations=dirname(__FILE__)."/logo_ecole/";
      $results=move_uploaded_file($_FILES["souche"]["tmp_name"],$repertoireDestinations.$nomDestinations);
	
    $req_insert=$con->query("INSERT INTO finaliste_humanite(province, code_province, option_suivie, code_option, nom_ecole, adresse_ecole, tel_ecole, type_gestion, nom, post, prenom, sexe, lieunais, datnais, nom_pere, nom_mere, nationalite, avenue,commune, quartier, tel, code_eleve, photo, statut_ecole, statut_pool, id_ecole, sous_prov, dat,id_eleve,souche) VALUES ('$province', '$code_province', '$option', '$code_option', '$nom_ecole', '$adresse_ecole', '$tel_ecole', '$type_gestion', '$nom', '$post', '$prenom', '$sexe', '$lienais', '$datnais', '$pere', '$mere', '$nationalite', '$avenue','$commune', '$quartier', '$tel', '$code_eleve', '$nomDestination', 'en attente', 'en attente', '$id_ecole', '$id_sous_prov_ecole', '$dat','$id_eleve','$nomDestination')");


   
echo "<script type='text/javascript'>
	swal(' ".$nom." Ajouté !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
       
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

<div class="page-header">
						<h4 class="page-title">Eleve</h4>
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
								<a href="">Fianliste EXETAT </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
					<form method="POST" action="" enctype="multipart/form-data">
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
												<label for="email2">Option </label>
												<select class="form-control" name="options">
												
													<?php $req=$con->query("SELECT * FROM options WHERE ecole='$id_ecole'");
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
												<label for="email2">Nom du père</label>
												<input type="text" class="form-control"  placeholder="" name="pere" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Nom de la mère</label>
												<input type="text" class="form-control"  placeholder="" name="mere" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Tel. Tuteur </label>
												<input type="text" class="form-control"  placeholder="" name="tel" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Nationalité</label>
												<input type="text" class="form-control"  placeholder="" name="nationalite" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Avenue</label>
												<input type="text" class="form-control"  placeholder="" name="avenue" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Commune</label>
												<input type="text" class="form-control"  placeholder="" name="commune" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Quartier</label>
												<input type="text" class="form-control"  placeholder="" name="quartier" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Code élève</label>
												<input type="text" class="form-control"  placeholder="" name="code_eleve" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Province educationnelle</label>
												<input type="text" class="form-control"  placeholder="" name="province" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Code province</label>
												<input type="text" class="form-control"  placeholder="" name="code_province" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Code option</label>
												<input type="text" class="form-control"  placeholder="" name="code_option" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Adresse ecole</label>
												<input type="text" class="form-control"  placeholder="" name="adresse_ecole" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Tel. ecole</label>
												<input type="text" class="form-control"  placeholder="" name="tel_ecole" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Type de gestion</label>
												<input type="text" class="form-control"  placeholder="" name="type_gestion" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Photo élève</label>
												<input type="file" class="form-control"  placeholder="" name="photo" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Souche manuscrite</label>
												<input type="file" class="form-control"  placeholder="" name="souche" required>
												
											</div>
												
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter </button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='eleve.php'">Annuler</button>
								</div>
							</div>
						</div>
					</div>
</form>

		
<div style="overflow-x:auto;">
					
									<table class="table table-head-bg-primary mt-4">
						<thead>
						<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">Option</th>
												<th scope="col">souche</th>
												<th scope="col">Action </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM finaliste_humanite  WHERE id_ecole='$id_ecole' AND id_eleve='$id_eleve' ORDER BY nom ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lieunais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['option_suivie'];?> </td>
												<td>

										<form method="POST" action="eleve_exetat_souche.php">
													<input type="hidden" name="id_eleve" value="<?php echo $id_eleve;?>">
										

										<button  class="btn btn-danger" name="">
											<span class="btn-label">
												<i class="fas fa-eye-slash"></i>
											</span>
											Aperçu
										</button>

												</form>		
</td>

												<td>
													
									<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=finaliste_humanite&return=eleve_exetat_E02"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 <!--<td>
													
														<a href="admin_change_state.php?statut=on&users=<?php echo $data_all_users['lib'];?>"><i class="fas fa-edit"></i></a>

														
													
												 </td>-->
											</tr>
											<?php $num++; }  ?>
										</tbody>
									</table>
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
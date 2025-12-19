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
require 'fonction.php';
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

<?php require("menu_admin.php"); ?>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">
				<div class="panel-header bg-primary-gradient">
					<div class="page-inner py-5">
						<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
							<div>
								<h2 class="text-white pb-2 fw-bold">SYGIE</h2>
							<!--	<h5 class="text-white op-7 mb-2">Résultats le même jour </h5>-->
							</div>
							<div class="ml-md-auto py-2 py-md-0">
								<marquee><h5 class="text-white op-7 mb-2">Cours </h5></marquee>
							</div>
						</div>
					</div>
				</div>
				<div class="page-inner mt--5">
					
<?php 
$table=$con->query("CREATE TABLE IF NOT EXISTS cours_admin (id int(11) not null auto_increment primary key, lib varchar(555), cycle varchar(555), classe varchar(555), section varchar(255), options varchar(555), ecole varchar(555), points varchar(555), domaine varchar(255), sousdomaine varchar(555))");

if (isset($_POST['btn'])) {
	$lib=addslashes($_POST['lib']);
	$cycle=addslashes($_POST['cycle']);
	$domaine=addslashes($_POST['domaine']);
	$sousdomaine=addslashes($_POST['sousdomaine']);
	$classe=addslashes($_POST['classe']);
	$option=addslashes($_POST['option']);
	$section=addslashes($_POST['section']);
	$point=addslashes($_POST['point']);
	$insert=$con->query("INSERT INTO cours_admin (lib, cycle,classe, section, options, ecole, points, domaine,sousdomaine) VALUES ('$lib', '$cycle','$classe', '$section', '$option', 'all', '$point', '$domaine','$sousdomaine')");

	// code...
} ?>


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
												<label for="email2">Nom du cours</label>
												<input type="text" class="form-control" id="lib" placeholder="" name="lib" required>
												
											</div>

											<div class="form-group">
												<label for="email2">Cycle</label>
												<select onchange="domaineFX()" class="form-control" name="cycle" id="cycle" >
													<option>--- Sélectionnez ---</option>
													<option value="MATERNELLE">MATERNELLE</option>
													<option value="PRIMAIRE">PRIMAIRE</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>
												</select>
												
											</div>

											<div class="form-group">
												<label for="email2">Classe</label>
												<select class="form-control" name="classe" id="classe" >
													<option value="1">1</option>
													<option value="2">2</option>
													<option value="3">3</option>
													<option value="4">4</option>
													<option value="5">5</option>
													<option value="6">6</option>
													<option value="7">7</option>
													<option value="8">8</option>
												</select>
												
											</div>
											<script>
												function domaineFX() {
													var cycle=document.getElementById('cycle').value;
													if (cycle=="MATERNELLE") {


														document.getElementById('domaineForm').style.display='none';
														document.getElementById('sousdomaineForm').style.display='none';
														document.getElementById('groupeForm').style.display='block';
														document.getElementById('activiteForm').style.display='block';
														document.getElementById('sousdomaine').name="xyz";

														
													}else{

														document.getElementById('domaineForm').style.display='block';
														document.getElementById('sousdomaineForm').style.display='block';
														document.getElementById('groupeForm').style.display='none';
														document.getElementById('activiteForm').style.display='none';


													}
												}
	window.addEventListener('load', ()=>{
		domaineFX();
loadSousDomaine();
loadActivite();
	});
</script>
										

											<div class="form-group" id="domaineForm">
												<label for="email2">Domaine</label>
												<select onchange="loadSousDomaine()" class="form-control" id="domaine" name="domaine">
													<option value="Aucun">Aucun</option>
													<?php $req=$con->query("SELECT * FROM cours_domaine");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													 
													<option value="<?php echo $data['id']; ?>"><?php echo $data['lib']; ?></option>
													<?php } ?>
												</select>
												
											</div>
											<script>
												  function loadSousDomaine() {


            var type = document.getElementById("domaine").value;
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_sousdomaine.php?domaine=" + type, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("sousdomaine").innerHTML = xhr.responseText;
                }else{
                	 document.getElementById("sousdomaine").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }
											</script>
											<div class="form-group" id="sousdomaineForm">
												<label for="email2">Sous domaine</label>
												<select class="form-control" name="sousdomaine" id="sousdomaine" >
													<option value="Aucun">Aucun</option>
												</select>
												
											</div>

											
											

											

											



											<div class="form-group" id="groupeForm">
												<label for="email2">Groupe</label>
												<select onchange="loadActivite()" class="form-control" id="groupe" name="domaine">
													<option>--- Sélectionnez ---</option>
													<?php $req=$con->query("SELECT * FROM cours_groupe");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													 
													<option value="<?php echo $data['id']; ?>"><?php echo $data['lib']; ?></option>
													<?php } ?>
												</select>
												
											</div>
											<script>
												  function loadActivite() {


            var type = document.getElementById("groupe").value;
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_activite.php?groupe=" + type, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("activite").innerHTML = xhr.responseText;
                }else{
                	 document.getElementById("activite").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }
											</script>
											<div class="form-group" id="activiteForm">
												<label for="email2">Activité</label>
												<select class="form-control" name="sousdomaine" id="activite" >
													
												</select>
												
											</div>

											
										
											<div class="form-group">
												<label for="email2">Section</label>
												<select onchange="loadOption()" class="form-control" name="section" id="section" >
													<option value="Aucune">Aucune</option>
													<?php $req=$con->query("SELECT * FROM new_section");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>

													<option value="<?php echo $data['id']; ?>"><?php echo $data['lib']; ?></option>
													<?php }  ?>
												</select>
												
											</div>

											<script>
												function loadOption() {
													// body...

			var type = document.getElementById("section").value;
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_option.php?section=" + type, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("option").innerHTML = xhr.responseText;
                }else{
                	 document.getElementById("option").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
												}
												   
												

											</script>


											<div class="form-group">
												<label for="email2">Option</label>
												<select  class="form-control" name="option" id="option" >
													<option value="Aucune">Aucune</option>
													
												</select>
												
											</div>

											<div class="form-group">
												<label for="email2">Point</label>
												<input type="number" class="form-control" name="point" required>
											
												
											</div>
											
												
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter </button>
									<button class="btn btn-danger" onclick="javascript:window.location.href=''">Annuler</button>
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
												<th scope="col">Libellé </th>
												<th scope="col">Classe </th>
												<th scope="col">Point </th>
												<th scope="col">Domaine / Groupe </th>
												<th scope="col">Action </th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM cours_admin WHERE ecole='all'  ORDER BY id DESC LIMIT 0,10");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
												$cycle=$data_all_users['cycle'];
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['lib'];?> </td>
												<td><?php echo $data_all_users['classe'];?>  <?php echo strtolower($data_all_users['cycle']);?>   
													<?php 
													if ($data_all_users['options']=="Aucune") {
														// code...
													}else{


													echo $data_all_users['options'];
													}?>
												</td>
												<td><?php echo $data_all_users['points'];?> </td>


												<td><?php
												$id_domaine=$data_all_users['domaine'];


												if ($cycle!="MATERNELLE") {
													// code...
													echo getLib($id_domaine, 'cours_domaine');
												}else{

													echo getLib($id_domaine, 'cours_groupe');

												}
												
												?> </td>
												
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=cours_admin&return=admin_cours_add"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 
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
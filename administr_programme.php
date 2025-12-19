<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
require("variable_administratif.php");
require 'fonction.php';

$ecole=addslashes($_SESSION["username"]);
  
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

	<!-- code adsens pour les annonces-->
<script async src=https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874 crossorigin="anonymous"></script>
	
	<!-- code google set console pour diffusé les pages sur google-->
	<meta name="google-site-verification" content="dt_BkIuuHi-H1iQRfW4qVtbsRNXVatTKREzb2eLidxk" />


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


						

<?php require("raccourcis_administratif.php"); ?>
					
					



						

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

<?php require("menu_administratif.php"); ?>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">

				<div class="page-inner mt--5">
					<br><br><br>
					<div class="page-header">
						<h4 class="page-title">Cours et cotation</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="administratif.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="administr_smenu_cours.php">Menu</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Programme de cours</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
						</ul>
					</div>
					<br>
<h5 style="color:black;">Association des cours</h5>
<?php 
if (isset($_POST['btn'])) {
	/* Admin */
	$cycle=addslashes($_POST['cycle']);
	$classe=addslashes($_POST['classe']);
	$option=addslashes($_POST['option']);
	$section=addslashes($_POST['section']);
	/* Admin */

	/* Ecole */
	$cycle_ecole=addslashes($_POST['cycle_ecole']);
	$classe_ecole=addslashes($_POST['classe_ecole']);
	$section_ecole=addslashes($_POST['section_ecole']);
	$option_ecole=addslashes($_POST['option_ecole']);
	/* Ecole */
$delete=$con->query("DELETE FROM cours   WHERE cycle='$cycle_ecole' AND classe='$classe_ecole' AND ecole='$id_ecole' AND section='$section_ecole' AND options='$option_ecole'");



$delete=$con->query("DELETE FROM affectation   WHERE cycle='$cycle_ecole' AND classe='$classe_ecole' AND ecole='$id_ecole' AND section='$section_ecole' AND options='$option_ecole'");
	// Récuperation des cours
	$req_cours=$con->query("SELECT * FROM cours_admin WHERE cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$option'");

	while ($cours=$req_cours->fetch_assoc()) {

	$lib=addslashes($cours['lib']);
	$cycle=addslashes($cours['cycle']);
	$domaine=addslashes($cours['domaine']);
	$sousdomaine=addslashes($cours['sousdomaine']);
	$classe=addslashes($cours['classe']);
	$option=addslashes($cours['options']);
	$section=addslashes($cours['section']);
	$point=addslashes($cours['points']);

	/*$verifie=$con->query("SELECT * FROM cours WHERE lib='$lib' AND cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$option' AND ecole='$id_ecole' AND points='$point' AND domaine='$domaine' AND sousdomaine='$sousdomaine'");
	$data_verifie=$verifie->fetch_assoc();

	if (isset($data_verifie["id"])) {
		$id=$data_verifie["id"];
		$delete=$con->query("DELETE FROM cours WHERE id='$id'");
		$insert=$con->query("INSERT INTO cours (lib, cycle,classe, section, options, ecole, points, domaine,sousdomaine) VALUES ('$lib', '$cycle_ecole','$classe_ecole', '$section_ecole', '$option_ecole', '$id_ecole', '$point', '$domaine','$sousdomaine')");

	}else{
		$insert=$con->query("INSERT INTO cours (lib, cycle,classe, section, options, ecole, points, domaine,sousdomaine) VALUES ('$lib', '$cycle_ecole','$classe_ecole', '$section_ecole', '$option_ecole', '$id_ecole', '$point', '$domaine','$sousdomaine')");

	}*/

$insert=$con->query("INSERT INTO cours (lib, cycle,classe, section, options, ecole, points, domaine,sousdomaine) VALUES ('$lib', '$cycle_ecole','$classe_ecole', '$section_ecole', '$option_ecole', '$id_ecole', '$point', '$domaine','$sousdomaine')");

	
	}
	// Récuperation des cours




echo '<script> alert("Mise à jour effectuée");</script>';

	

	
}

  ?>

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

												<center> <h4>Selectionner un programme de cours</h4></center>

											<div class="form-group">
												<label for="email2">Cycle</label>
												<select onchange="domaineFX()" class="form-control" name="cycle" id="cycle" >
													<option value="MATERNELLE">MATERNELLE</option>
													<option value="PRIMAIRE">PRIMAIRE</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>
												</select>
												
											</div>

											<div class="form-group">
												<label for="email2">Classe</label>
												<select onchange="recupererCours()" class="form-control" name="classe" id="classe" >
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
													recupererCours();
													var cycle=document.getElementById('cycle').value;
													if (cycle=="MATERNELLE") {
														document.getElementById('domaineForm').style.display='none';
														document.getElementById('sousdomaineForm').style.display='none';
														document.getElementById('groupeForm').style.display='block';
														document.getElementById('activiteForm').style.display='block';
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

											<div class="form-group">
												<label for="email2">Option</label>
												<select onchange="recupererCours()"  class="form-control" name="option" id="option" >
													<option value="Aucune">Aucune</option>
													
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

            recupererCours();
												}

												function getclasse() {
													// body...
			var type = document.getElementById("cycle_ecole").value;
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_classe.php?cycle=" + type+"&ecole=<?php echo $id_ecole; ?>", true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("classe_ecole").innerHTML = xhr.responseText;
                }else{
                	 document.getElementById("classe_ecole").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
												}
												   
												window.load=()=>{
													getclasse();
												}

											</script>


											

											<hr>
											<center> <h4>Associer les cours à une Classe de l'école</h4></center>

											<div class="form-group">
												<label for="email2">Cycle</label>
												<select onchange="getclasse()" class="form-control" name="cycle_ecole" id="cycle_ecole" >
													<?php   
												if ($librole=="Prefet") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>

												<?php }elseif ($librole=="Directeur des Etudes") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>

												<?php
												 }elseif ($librole=="Directeur de Discipline") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>

												<?php
												} 	elseif ($librole=="Conseiller(e) Pédagogie") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>

												<?php
												} elseif ($librole=="Directeur Primaire") {
													?>
													<option value="Aucun">Aucun</option>
													<?php 
													if ($regime=="PRIVEE AGREEE") {
														# code...
														?>
													<option value="MATERNELLE">MATERNELLE</option>

													<?php }else {
														
													}
													?>
													
													<option value="PRIMAIRE">PRIMAIRE</option>
													
												<?php
												}  elseif ($librole=="Directrice Maternelle") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="MATERNELLE">MATERNELLE</option>
													
												<?php
												}  elseif ($librole=="Sirmeraire") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="MATERNELLE">MATERNELLE</option>
													<option value="PRIMAIRE">PRIMAIRE</option>
													
												<?php
												} else{
?>

													<option value="Aucune">Aucune</option>
													<?php
												 $req=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } 
												}
												?>
												
												</select>
												
											</div>


											<div class="form-group">
												<label for="email2">Classe</label>
												<select  class="form-control" name="classe_ecole" id="classe_ecole" >


													
													
												</select>
												
											</div>

											<script>
												function loadOptionEcole() {
													// body...

			var type = document.getElementById("section_ecole").value;
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_option_ecole.php?section=" + type+"&ecole=<?php echo $id_ecole; ?>", true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("option_ecole").innerHTML = xhr.responseText;
                }else{
                	 document.getElementById("option_ecole").innerHTML = xhr.responseText;
                }
            };
            xhr.send();


												}
												   
												

											</script>	
											<div class="form-group">
												<label for="email2">Section</label>
												<select onchange="loadOptionEcole()" class="form-control" name="section_ecole" id="section_ecole" >
													<option value="Aucune">Aucune</option>
													<?php $req=$con->query("SELECT * FROM section WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>

													<option value="<?php echo $data['lib']; ?>"><?php echo $data['lib']; ?></option>
													<?php }  ?>
												</select>
												
											</div>

											


											<div class="form-group">
												<label for="email2">Option</label>
												<select onchange="recupererCours()" class="form-control" name="option_ecole" id="option_ecole" >
													<option value="Aucune">Aucune</option>
													
												</select>
												
											</div>
											
											
												
											
										
										</div>


















									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Valider </button>
								</div>
							</div>
						</div>










<script>
		function recupererCours() {
		

		var classe = document.getElementById("classe").value;
		var cycle = document.getElementById("cycle").value;
		var section = document.getElementById("section").value;
		var option = document.getElementById("option").value;
  var ecole = '<?php echo $id_ecole;?>';
  const content = document.getElementById("table_cours_aff");
  content.innerHTML = "";
  const xhr = new XMLHttpRequest();
  xhr.open("GET", "get_cours_affect.php?options="+option+"&classe="+classe+"&cycle="+cycle+"&section="+section, true);
  xhr.onload = function () {
    if (xhr.status === 200) {
       
        content.innerHTML = xhr.responseText;
      
    }
  };
  xhr.send();
	}
</script>


					</div>
</form>
<script>
	window.load=()=>{
		recupererCours();
	}

</script>
<div style="overflow-x:auto;" id="table_cours_aff">




</div>
			<?php require("footer.php"); ?>


		</div>
		
	
	</div>
	
	



</body>
</html>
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
	$id=substr($nom, 0,3).date("is");
	$id_majuscule=strtoupper($id);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lienais=addslashes($_POST['lienais']);
	$datnais=addslashes($_POST['datnais']);
	$dat=date("Y-m-d");
	$pswrd="1234";
	$section=addslashes($_POST['section']);
	$option=addslashes($_POST['options']);
	$classe=addslashes($_POST['classe']);
	$cycle=addslashes($_POST['cycle']);
	
$req_eleve=$con->query("SELECT * FROM eleve WHERE nom='$nom' AND post='$post' AND prenom='$prenom' AND ecole='$id_ecole' AND datnais='$datnais'");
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



	$req_insert_user=$con->query("INSERT INTO users VALUES ('$id_majuscule', '$pswrd', 'eleve')");
    $req_insert=$con->query("INSERT INTO eleve VALUES ('$id_majuscule','$nom','$post','$prenom','$sexe','$lienais','$datnais','$cycle','$classe','$section','$option','$id_ecole','$dat', '$annee_encours', 'on', 'normal')");


   
echo "<script type='text/javascript'>
	swal(' Ajouté !', {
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
					<br><br>

<div class="page-header">
						<h4 class="page-title">Coupon</h4>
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
								<a href="administr_smenu_cours.php">Cours </a>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Selectionner </a>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
					<script>
						function getEleve() {
											
var ecole = '<?php echo $id_ecole;?>';
	var classe = document.getElementById("classe").value;
   var section = document.getElementById("section").value;
    var option = document.getElementById("options").value;
     var cycle = document.getElementById("cycle").value;
            var xhr = new XMLHttpRequest();
             xhr.open("GET", "get_eleve_x.php?options="+option+"&classe="+classe+"&cycle="+cycle+"&ecole="+ecole+"&section="+section, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("eleve").innerHTML = xhr.responseText;
                    
                }else{
                	 document.getElementById("eleve").innerHTML = xhr.responseText;
                	 
                }
            };
            xhr.send();
										}
					</script>
				
					<form method="GET" action="bulletin/build_palmares.php">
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
												<label for="email2">Cycle </label>
												<select onchange="getEleve()" class="form-control" id="cycle" name="cycle">
													<?php $req=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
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
												<label for="email2">Classe </label>
												<select onchange="getEleve()" class="form-control" id="classe" name="classe">
													<?php $req=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?> / <?php echo $data['cycle'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Section </label>
												<select id="section" onchange="getEleve()" class="form-control" name="section">
													<option value="Aucune">Aucune</option>
													<?php $req=$con->query("SELECT * FROM section WHERE ecole='$id_ecole'");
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
												<label for="email2">Option </label>
												<select id="options" onchange="getEleve()" class="form-control" name="options">
												<option value="Aucune">Aucune</option>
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

				<!--	<script>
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

											<div class="form-group">
												<label for="email2">Cycle</label>
												<select onchange="getclasse()" class="form-control" name="cycle" id="cycle_ecole" >
													<?php   
												if ($librole=="Prefet") {
													?>
													<option value="Aucun">Selectionner cycle</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>

												<?php }elseif ($librole=="Directeur des Etudes") {
													?>
													<option value="Aucun">Selectionner cycle</option>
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
													<option value="Aucun">Selectionner cycle</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>

												<?php
												} elseif ($librole=="Directeur Primaire") {
													?>
													<option value="Aucun">Selectionner cycle</option>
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
													<option value="Aucun">Selectionner cycle</option>
													<option value="MATERNELLE">MATERNELLE</option>
													
												<?php
												}  elseif ($librole=="Sirmeraire") {
													?>
													<option value="Aucun">Selectionner cycle</option>
													<option value="MATERNELLE">MATERNELLE</option>
													<option value="PRIMAIRE">PRIMAIRE</option>
													
												<?php
												} else{
?>

													<option value="Aucune">Selectionner cycle</option>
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
												?>		</select>
												
											</div>


											<div class="form-group">
												<label for="email2">Classe</label>
												<select onchange="getCours()"  class="form-control" name="classe" id="classe_ecole" >


													
													
												</select>
												
											</div>

												
											<div class="form-group">
												<label for="email2">Section</label>
												<select onchange="loadOptionEcole()" class="form-control" name="section" id="section_ecole" >
													<option value="Aucune">Aucune</option>
													<?php $req=$con->query("SELECT * FROM section WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>

													<option value="<?php echo $data['lib']; ?>"><?php echo $data['lib']; ?></option>
													<?php }  ?>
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
                    getCours();
                }else{
                	 document.getElementById("option_ecole").innerHTML = xhr.responseText;
                	 getCours();
                }
            };
            xhr.send();
												}
												   
												

											</script>


											<div class="form-group">
												<label for="email2">Option</label>
												<select   class="form-control" name="options" id="option_ecole" >
													<option value="Aucune">Aucune</option>
													
												</select>
												
											</div>	-->




											<div class="form-group">
												<label for="email2">Période</label>
												<select id="periode" class="form-control" name="periode">
												<option value="p1">1ère période</option>
												<option value="p2">2ième période</option>
												<option value="trim1">1ère trimestre/ semestre</option>
												<option value="p3">3ième période</option>
												<option value="p4">4ième période</option>
												<option value="trim2">2ième trimestre/ semestre</option>
												<option value="p5">5ième période</option>
												<option value="p6">6ième période</option>
												<option value="trim3">3ième trimestre</option>
													<!--<option value="all">Toute l'année</option>-->
												</select>
												
												
											</div>
											
												
											
										
										</div>
									</div>


								</div>
								
								<!--<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter </button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='ecole.php'">Annuler</button>
								</div>-->
							</div>
						</div>
					</div>
</form>



<script>
			function setEleveTout() {
			var ecole = '<?php echo $id_ecole;?>';
		var classe = document.getElementById("classe").value;
   var section = document.getElementById("section").value;
    var option = document.getElementById("options").value;
     var cycle = document.getElementById("cycle").value;
           var periode=document.getElementById('periode').value;
				

			window.location.href="set_eleve_xy_administr.php?cycle="+cycle+"&periode="+periode+"&classe="+classe+"&options="+option+"&section="+section;

			}
			function setEleve(id) {
				var periode=document.getElementById('periode').value;
				

			window.location.href="set_eleve_x_administr.php?id="+id+"&periode="+periode;	
			}
		</script>

<div id="eleve" style="overflow-x: auto;">
	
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
	
 <script>
    // Attendre que tout soit chargé
    window.addEventListener("load", function () {
      getEleve();
});
  </script>
</body>
</html>
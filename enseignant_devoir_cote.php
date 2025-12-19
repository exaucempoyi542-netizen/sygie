<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
require("variable_enseignant.php");
require("head_ecole.php");
$reponse=!empty($_GET['reponse']) ? trim($_GET['reponse']) : '';
	?>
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


						

<?php require("raccourcis_enseignant.php"); ?>
					
					



						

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

<?php require("menu_enseignant.php"); ?>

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
								<h2 class="text-white pb-2 fw-bold"><?php echo $nom_ecole;?></h2>
							<h5 class="text-white op-7 mb-2"><?php echo $annee_encours;?> </h5>
							</div>
							<div class="ml-md-auto py-2 py-md-0">
								<marquee><h5 class="text-white op-7 mb-2"><?php echo $ecole_artmin;?> </h5></marquee>
							</div>
						</div>
					</div>
				</div>
				<div class="page-inner mt--5">
					
<br><br>
<?php 
$req=$con->query("CREATE TABLE IF NOT EXISTS cote_devoir(id varchar(555) primary key, eleve varchar(255), reponse varchar(255), cote varchar(255))");
$req=$con->query("SELECT * FROM reponse_devoir WHERE id='$reponse'");
$data=$req->fetch_assoc();
$devoir=$data["devoir"]??"";
$eleve=$data["eleve"]??"";


$req_devoir=$con->query("SELECT * FROM travail WHERE id='$devoir'");
$data_devoir=$req_devoir->fetch_assoc();


if (isset($_POST['btn'])) {
	$cote=addslashes($_POST['cote']);
	$id="COT".date("isi");
	$req=$con->query("INSERT INTO cote_devoir VALUES ('$id', '$eleve', '$reponse', '$cote')");

	echo "<script> alert('Enregistré');</script>";
}

 ?>
<div style="overflow-x:auto;">

<h2>Questionnaire</h2>
<hr>

	<p style="text-align: justify;">
		<?php echo $data_devoir["contenu"]??""; 
		if ($data_devoir['fichier']!="#") {
			echo "<br> <a href='documents/".$data_devoir['fichier']."'> <i style='font-size: 50px;'' class='fas fa-file-pdf  text-success'></i></a>";
		}
		?>

	</p>
<hr>
<h2>Réponse</h2>
	<p style="text-align: justify;">
		<?php echo $data["reponse"]??"";
		if ($data['fichier']!="#") {
			echo "<br> <a href='documents/".$data['fichier']."'> <i style='font-size: 50px;'' class='fas fa-file-pdf  text-success'></i> </a>";
		}
		 ?>
	</p>
	<hr>

<?php //$req_ ?>
	<label>Sur <?php echo $data_devoir['points']; ?> point(s)</label>
<form method="POST" action="">
	<input type="number" name="cote" class="form-control mt-2 mb-2 w-50">
	<input type="submit" name="btn" value="Valider" class="btn btn-success mt-2 mb-3">
	</form>	
<?php ?>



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
	<iframe src="publicite_body.html" style="width:50%; height:70px;">

</body>
</html>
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
$cours=!empty($_GET['cours']) ? trim($_GET['cours']) : '';
require("head_ecole.php");
require 'fonction.php';
	?>
<body>
	<?php
	$table_travail=$con->query("CREATE TABLE IF NOT EXISTS travail (id varchar(555) primary key, cours varchar(555), titre varchar(555), periode varchar(555), contenu varchar(555), fichier varchar(555), points varchar(555), dat varchar(555), enseignant varchar(555), cycle varchar(555), classe varchar(555), section varchar(555), options varchar(555))");
if (isset($_POST['btn'])) {
	$points=addslashes($_POST['points']);
	$titre=addslashes($_POST['titre']);
	$periode=addslashes($_POST['periode']);
	$contenu=addslashes($_POST['contenu']);
	$fichier="#";

if (isset($_FILES['logo'])) {
	// code...
	  $logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/documents/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $fichier=$nomDestination;

} 
if (file_exists('documents/'.$fichier)) {
	// code...
	$fichier=$nomDestination;
}else{
	$fichier="#";
}

	$dat=date("Y-m-d");
	$req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
	$data_cours=$req_cours->fetch_assoc();
	$cycle=addslashes($data_cours['cycle']??'');
	$classe=addslashes($data_cours['classe']??'');
	$section=addslashes($data_cours['section']??'');
	$options=addslashes($data_cours['options']??'');

//$id="TRAVAIL".date("isi");
$id=lettresAleatoires().date("si")*2;
    $req_insert=$con->query("INSERT INTO travail VALUES ('$id','$cours','$titre','$periode','$contenu', '$fichier','$points', '$dat', '$id_enseignant','$cycle', '$classe', '$section', '$options')");


   
echo "<script type='text/javascript'>
	swal(' ajouté !', {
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
				
				<div class="page-inner mt--5">
					<br><br>
			<div class="page-header">
						<h4 class="page-title">Ecole</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="enseignant.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">TP</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>		
<br><br>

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
												<label for="email2">Titre</label>
												
												<select class="form-control" name="titre">
													<option value="Travail pratique">
														Travail pratique
													</option>
													<option value="Devoir">Devoir</option>
													<option value="Interrogation">Interrogation</option>
												</select>
												
											</div>
												<div class="form-group">
												<label for="email2">Période</label>
												<select class="form-control" name="periode">
												<option value="p1">1ère période</option>
												<option value="p2">2ième période</option>
												<option value="trim1">1ère trimestre/ semestre</option>
												<option value="p3">3ième période</option>
												<option value="p4">4ième période</option>
												<option value="trim2">2ième trimestre/ semestre</option>
												<option value="p5">5ième période</option>
												<option value="p6">6ième période</option>
												<option value="trim3">3ième trimestre</option>
												<option value="Pré-bulletin">Pré-bulletin</option>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Contenus</label>
												<textarea  class="form-control" name="contenu" required></textarea>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Joindre un fichier PDF (Pas obligatoire)</label>
												<input type="file" accept="application/pdf" class="form-control" placeholder="" name="logo" >
												
												
											</div>
												<div class="form-group">
												<label for="email2">Points</label>
												<input type="number" name="points" class="form-control">
												
												
											</div>
												
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter</button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='enseignant.php'">Annuler</button>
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

</body>
</html>
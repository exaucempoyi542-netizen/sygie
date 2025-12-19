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
$req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
$data_cours=$req_cours->fetch_assoc();
 ?>
	<div class="col-12 col-md-8">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title"><center><?php echo $data_cours['lib'];?> </center></h4>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-5 col-md-4">
											<div class="nav flex-column nav-pills nav-secondary" id="v-pills-tab" role="tablist" aria-orientation="vertical">
												<?php
												$req_first=$con->query("SELECT * FROM travail WHERE cours='$cours' AND enseignant='$id_enseignant' ");
												$data_first=$req_first->fetch_assoc();

												 ?>

												<a class="nav-link active" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true"><i class="fa fa-search"></i></a>
												<?php
												$req_note=$con->query("SELECT * FROM travail   WHERE cours='$cours' AND enseignant='$id_enseignant' ");
												while ($data_note=$req_note->fetch_assoc()) {
													// code...
												
												 ?>


												<a class="nav-link" id="v-pills-profile-tab" data-toggle="pill" href="#<?php echo $data_note['id']??'';?>" role="tab" aria-controls="v-pills-profile" aria-selected="false"><?php echo formatDate($data_note['dat']??'');?></a>
												<?php } ?>


												
											</div>
										</div>
										<div class="col-7 col-md-8">
											<div class="tab-content" id="v-pills-tabContent">
												<div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
													<p>Sélectionnez une date</p>
												</div>

												<?php
												$req_note_all=$con->query("SELECT * FROM travail  WHERE cours='$cours' AND enseignant='$id_enseignant' ");
												while ($data_note_all=$req_note_all->fetch_assoc()) {
													// code...
												
												 ?>
												<div class="tab-pane fade" id="<?php echo $data_note_all['id']??'';?>" role="tabpanel" aria-labelledby="v-pills-profile-tab">
													<h4><?php echo $data_note_all['titre']??'';?> N°<?php echo $data_note_all['id']??'';?> <?php echo getP($data_note_all['periode']??'');?> période</h4>
													<hr>
													<p style="text-align: justify;"><?php echo $data_note_all['contenu']??'';?>
													</p>
													<?php
													if ($data_note_all['fichier']!="#") {
														?>
														<a href="documents/<?php echo $data_note_all['fichier']??'';?>">

														<i style="font-size: 50px;" class="fas fa-file-pdf  text-success"></i>
														</a>


														<?php
													}

													 ?>
													 <hr><p>
															<button onclick="effacer('id', '<?php echo $data_note_all['id']??'';?>', 'travail')" class="btn btn-danger">Supprimer <i class="fa fa-archive"></i></button>
															
														</p>
													
												</div>
												<?php } ?>


												


											</div>
										</div>
									</div>
								</div>
							</div>
						</div>







<script>
  function effacer(champs, donnee, table) {
    if (confirm("Voulez-vous supprimer "+donnee+"?")) {
      var xhr = new XMLHttpRequest();
  xhr.open("POST", "effacer.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.send("table=" + encodeURIComponent(table) + "&champs=" + encodeURIComponent(champs)+ "&donnee=" + encodeURIComponent(donnee));
 xhr.onload = function() {
    if (xhr.status === 200) {
      //alert("Réponse : " + xhr.responseText);
       window.location.href='';
    }
  };
    
    }
  }


</script>
					
					
					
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
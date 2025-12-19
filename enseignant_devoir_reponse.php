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
$cours=!empty($_GET['cours']) ? trim($_GET['cours']) : '';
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
<link href="datatable/datatables.min.css" rel="stylesheet">
 
<script src="datatable/jquery-3.7.1.js"></script>
<script src="datatable/datatables.min.js"></script>
<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4" id="example">
															<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Noms </th>
												<th scope="col">Classe </th>
												<th scope="col">Coter</th>
												<th scope="col">Action</th>
												

												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req=$con->query("SELECT * FROM reponse_devoir  WHERE cours='$cours'  ORDER BY eleve ASC");
											$num=1;
											while ($data=$req->fetch_assoc()) {
												// code...
												$id_reponse=$data['id'];
											?>

											<tr>
												
												<td><?php echo $num;?></td>
												<td><?php $id_eleve=$data['eleve'];
												$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id_eleve'");
												$eleve=$req_eleve->fetch_assoc();
												 ?> 
												 <?php echo $eleve['nom']??""; ?>  <?php echo $eleve['post']??""; ?>  <?php echo $eleve['prenom']??""; ?>
												</td>
											
												<td><?php echo $eleve['classe']??""; ?> <?php echo $eleve['cycle']??""; ?></td>
												
										
												
												
												<td>
													<a title="Coter un travail" href="enseignant_devoir_cote.php?reponse=<?php echo $id_reponse;?>"><button type="button" class="btn btn-outline-primary">
														<i class="fas fa-edit"></i>
													</button></a>

														
													
												 </td>
												 <td>
													<button onclick="effacer('id','<?php echo $id_reponse ?>', 'reponse_devoir')" type="button" class="btn btn-outline-danger">
														<i class="fas fa-archive text-danger"></i>
													</button>

														
													
												 </td>
												

											</tr>
											<?php $num++; }  ?>
										</tbody>
									</table></div>



<script>
  new DataTable('#example');
</script>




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
	<iframe src="publicite_body.html" style="width:50%; height:70px;">

</body>
</html>
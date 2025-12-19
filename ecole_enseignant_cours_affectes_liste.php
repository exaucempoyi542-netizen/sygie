<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
require("variable_ecole.php");
require("head_ecole.php"); 
$classe=addslashes($_GET['classe']);
$section=addslashes($_GET['section']);
$option=addslashes($_GET['option']);
$cycle=addslashes($_GET['cycle']);
 $id_enseignant=!empty($_GET['id']) ? trim($_GET['id']) : '';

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


						

<?php require("raccourcis_ecole.php"); ?>
					
					



						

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

<?php require("menu_ecole.php"); ?>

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
						<h4 class="page-title">Cours </h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="ecole.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="ecole_enseignant_rech.php">Profil enseignant </a>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="ecole_enseignant_rech.php">Les cours  </a>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<?php $req=$con->query("SELECT * FROM enseignant WHERE id='$id_enseignant'");
                            $req_agent=$req->fetch_assoc();
                            $nom=$req_agent['nom']??"";
                            $post=$req_agent['post_nom']??"";
                            $prenom=$req_agent['prenom']??"";
                            ?>
							<li class="nav-item">
								<a href="">de l'enseignant  </a>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"><?php echo $req_agent['nom'];?></i>
							</li>
						</ul>
					</div>
                    <br>
                    <h4 class="page-title"><?php echo utf8_decode($classe)." ".$cycle." ".$section." ".$option;?></h4>
					

					
<br><br>

			
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Cours </th>
												
												<th scope="col">Section    </th>
												<th scope="col">Nbr points </th>
												<th scope="col" colspan="3">Trimestre / Semestre </th>
												
												<th scope="col">Fiche </th>

												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM affectation  WHERE enseignant='$id_enseignant' AND cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$option'  ORDER BY classe ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
												$cours_id=addslashes($data_all_users['cours']);

											?>

											<tr>
												
												<td><?php echo $num;?></td>
												<td><?php
												$nombre_trimestre=0; 
												$req_cours=$con->query("SELECT * FROM cours WHERE id='$cours_id'");
												$data_cours=$req_cours->fetch_assoc();
												$lib_cycle=addslashes($data_cours['cycle']);
								$req_cycle=$con->query("SELECT * FROM cycle WHERE lib='$lib_cycle' AND ecole='$id_ecole'");
								$data_cycle=$req_cycle->fetch_assoc();
												$nombre_trimestre=addslashes($data_cycle['trimestre']??"");
												echo $data_cours['lib']??""; 

												?> </td>
												
												<td><?php echo $data_all_users['section'];?> </td>
												<td><?php echo $data_cours['points'];?> </td>
												
												<?php
												if ($nombre_trimestre=="trimestre") {
													// code...
												
												?>
												<td>
													
														<a title="Remplir la grille du premier trimestre" href=""><i class="fas fa-edit"></i></a>

														
													
												 </td>
												 <td>
													
														<a title="Remplir la grille deuxième trimestre" href="enseignant_edit_grille.php?affectation=<?php echo $data_all_users['id'];?>&trimestre=deuxieme_trimestre"><i class="fas fa-edit"></i></a>

														
													
												 </td>
												 <td>
													
														<a title="Remplir la grille troisième trimestre" href="enseignant_edit_grille.php?affectation=<?php echo $data_all_users['id'];?>&trimestre=troisieme_trimestre"><i class="fas fa-edit"></i></a>

														
													
												 </td>
												 <?php }else{

												   ?>
												   	<td>
													
														<a title="Remplir la grille du premier semestre" href="enseignant_edit_grille.php?affectation=<?php echo $data_all_users['id'];?>&trimestre=premier_semestre"><i class="fas fa-edit"></i></a>

														
													
												 </td>
												 <td>
													
														

														
													
												 </td>
												 <td>
													
														<a title="Remplir la grille deuxième semestre" href="enseignant_edit_grille.php?affectation=<?php echo $data_all_users['id'];?>&trimestre=deuxieme_semestre"><i class="fas fa-edit"></i></a>

														
													
												 </td>
												 

												   <?php } ?>

												 <td>
													
														<a title="Générer la grille" href="bulletin/grille_cours.php?cours=<?php echo $cours_id;?>&classe=<?php echo $data_all_users['classe'];?>&cycle=<?php echo $data_all_users['cycle'];?>&section=<?php echo $data_all_users['section'];?>"><i class="fas fa-th"></i></a>

														
													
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
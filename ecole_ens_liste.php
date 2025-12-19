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
						<h4 class="page-title">Ecole</h4>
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
								<a href="ecole_smenu_enseignant.php">Menu </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Liste Enseignant </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
<br>
<h4 class="page-title">Liste Enseignant ecole: <?php echo $nom_ecole;?> </h4>

                
                            <div class="card">
                                <div class="card-header">
									<div class="card-head-row">
                                    <div class="card-title">Total Ens.:<b><span style="color: green;"> 
                                                
                                                <?php $req_all_users=$con->query("SELECT * FROM enseignant  WHERE ecole='$id_ecole' AND statut='on'");
                                             $nbr=0;
                                             while ($data_all_users=$req_all_users->fetch_assoc()) {
												$req_ecole=$data_all_users['id'];
                                                         $nbr++;
                                                        
 
                                                         }
                                                         echo $nbr;

                                                         ?></span> </b></div>


										<div class="card-tools">
                                        
											<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label">
													<i class="fa fa-pencil"></i>
												</span>
												Exporter
											</a>
											<a href="rapport/liste_enseignant_tous.php" class="btn btn-info btn-border btn-round btn-sm">
												<span class="btn-label">
													<i class="fa fa-print"></i>
												</span>
												Imprimer
											</a>
										</div>
									</div>
								</div>
                            </div>





<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Noms </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th style="text-align:center;" scope="col" colspan="5">Actions </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM enseignant  WHERE ecole='$id_ecole' ORDER BY nom ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?><br><?php echo $data_all_users['post'];?><br><?php echo $data_all_users['prenom'];?> </td>
												
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
												
												<td>
													
														<a onclick="javascript:confirm('voulez-vous supprimer?');"   href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=enseignant&return=ecole_enseignant"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												  <td>
													
														<a title="Connexion " href="admin_change_session.php?user=<?php echo $data_all_users['id'];?>&session=enseignant"><i class="fas fa-user"></i></a>

														
													
												 </td>
												 
							<td>



								<form method="GET" enctype="multipart/form-data" action="ecole_enseignant_info.php">
								<input type="hidden" name="id" value="<?php echo $data_all_users['id']; ?>">
								
	

	<div class="form-group row">
			<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_categorie" value="Editer profil">
										
										
									</div>
									
									
								</div>
			</div>
	
</form></td> <td>


									<form method="GET" action="ecole_enseignant_info_profil.php">
									<input type="hidden" name="id" value="<?php echo $data_all_users['id']; ?>">
										<button class="btn btn-warning" name="invalider">
											<span class="btn-label">
												<i class="fas fa-eye-slash"></i>
											</span>
											Voir profil
										</button>

												</form>	



							</td>
												 <?php  if ($data_all_users['statut']=='on') {
													 	// code...
													  ?>
													 
										<td>

											<form method="POST" action="">
													<input type="hidden" name="enseignant" value="<?php echo $data_all_users['id'];?>">
										

										<button class="btn btn-warning" name="invalider">
											<span class="btn-label">
												<i class="fas fa-eye-slash"></i>
											</span>
											Invalider
										</button>

												</form>		
													
												 </td>
										<?php } else{   ?>
											


												 <td>

												 	<form method="POST" action="">
													<input type="hidden" name="enseignant" value="<?php echo $data_all_users['id'];?>">
										
														<button class="btn btn-success" name="valider">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Valider
										</button>
									</form>
										</td>
										
										<?php }  ?>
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
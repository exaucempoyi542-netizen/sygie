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
require("variable_agent.php");
?>
	<!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/atlantis.min.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">


</head>
<body>
	<?php
if (isset($_POST['btn'])) {
	// code...
	$matricule=addslashes($_POST['matr']);
	$nom=addslashes($_POST['nom']);
	$post_nom=addslashes($_POST['pst']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$grade=addslashes($_POST['grade']);
	$fonction=addslashes($_POST['fonction']);
	$type_ets=addslashes($_POST['type_ets']);
	$id_ets=addslashes($_POST['id_sd']);

	$pswrd="1234";
	$id=substr($nom, 0,3).date("is");
	$id_majuscule=strtoupper($id);
	$req_insert_user=$con->query("INSERT INTO users VALUES ('$id_majuscule', '$pswrd', 'agent')");
    $req_insert_provlnce=$con->query("INSERT INTO agent VALUES ('$id_majuscule','$matricule', '$nom','$post_nom','$prenom','$sexe','$grade','$fonction','$type_ets','$id_ets','$pswrd')");


   
echo "<script type='text/javascript'>
	swal('Agent sd ajouté !', {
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


						

<?php require("sd_raccourci_agent.php"); ?>
					
					



						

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

<?php require("menu_agent_sd.php"); ?>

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
						<h4 class="page-title">Liste</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="agent.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="sd_menu_liste_ecole.php">Menu liste</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
                            <li class="nav-item">
								<a href="">Liste écoles SD: <?php echo $libelle_sd;?></a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
						</ul>
					</div>
				  
                                               							         
<br><br>
                                                      
                                                        <div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title">Ecoles:<b><span style="color: green;"> 
                                                
                                               							 <?php $req_all_users=$con->query("SELECT * FROM ecole  WHERE sous_prov='$libelle_sd' ORDER BY lib ASC");
                                           										  $nbr=0;
                                             																while ($data_all_users=$req_all_users->fetch_assoc()) {
																										$req_ecole=$data_all_users['id'];
                                                       														  $nbr++;
                                                        
 
                                                       																		  }
                                                        																	 echo $nbr;

                                                        																					 ?></span> </b>

														 <span>Elèves:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE ecole='$req_ecole' ");
                                             $nbr_elev=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>

														<span>Ens:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM enseignant  WHERE ecole='$req_ecole' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b>
														 <span>Admin:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_admin=$con->query("SELECT * FROM administratif  WHERE ecole='$req_ecole'  ");
                                             $nbr_adm=0;
                                             while ($data_all_users=$req_all_admin->fetch_assoc()) {
                                                         $nbr_adm++;
                                                        
 
                                                         }
                                                         echo $nbr_adm;

                                                         ?> </span></b>
														
														
														</div>
										<div class="card-tools">
                                        
											<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label">
													<i class="fa fa-pencil"></i>
												</span>
												Exporter
											</a>
											<a href="rapport/sd_all_ecole.php" class="btn btn-info btn-border btn-round btn-sm">
												<span class="btn-label">
													<i class="fa fa-print"></i>
												</span>
												Imprimer
											</a>
										</div>
									</div>
								</div>

				
<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Elèves   </th>
												<th scope="col">Enseignants</th>
												<th scope="col">Administratifs</th>
												<th scope="col" colspan="2"></th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM ecole  WHERE sous_prov='$libelle_sd'  ORDER BY lib ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
                                               
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['lib'];?> </td>

												<td><?php $id=$data_all_users['id'];
												$req=$con->query("SELECT * FROM eleve WHERE ecole ='$id'");
												$n=0;
									while($reqtotal=$req->fetch_assoc()){

										$n++;
									}
									echo $n;
                                   
								?>
                                 <a href="sd_ecole_all_eleve.php?id=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>

											 </td>
                                             <td><b></B><?php $id=$data_all_users['id'];
												$req=$con->query("SELECT * FROM enseignant WHERE ecole='$id'");
												$n_ens=0;
									while($reqtotal=$req->fetch_assoc()){

										$n_ens++;
									}
									echo $n_ens;
								?></b>

									<a href="sd_ecole_all_ens.php?id=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>

											 </td>
                                             <td><?php $id=$data_all_users['id'];
												$req=$con->query("SELECT * FROM administratif WHERE ecole   ='$id'");
												$n_admin=0;
									while($reqtotal=$req->fetch_assoc()){

										$n_admin++;
									}
									echo $n_admin;
								?>   <a href="sd_ecole_all_admin.php?id=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit">Détail</i></a>

											 </td>
												<!--<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=sous_prov&return=admin_conf_sous_prov_liste"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 <td>
													
														<a href="admin_change_state.php?statut=on&users=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>

														
													
												 </td>-->
											</tr>
											<?php $num++; }  ?>
										</tbody>
									</table>


					
					
					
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
</body>
</html>
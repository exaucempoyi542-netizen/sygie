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
						<h4 class="page-title">Présence</h4>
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
								<a href="">Liste présence annuel</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
						</ul>
					</div>
				  
                                               							         
<br>
					<div class="row">
						<div class="col-md-6">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title">Liste présence annuel</h4>
								</div>
								<div class="card-body">
									<ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Tous les agents</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Service ou cellule</a>
										</li>
										<!--<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">Contact</a>
										</li>-->
									</ul>
									<div class="tab-content mt-2 mb-3" id="pills-tabContent">
										<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
				<form method="POST" action="sd_list_pres_ann_agent.php">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
                                        		<input type="hidden" name="id_ets" value="<?php echo $libelle_sous_division; ?>">		
												<div class="form-group">
												<label for="email2">Selectionner l'année </label>
												<select class="form-control" name="annee_tous">
												<?php $req_annee=$con->query("SELECT * FROM annee_agent WHERE ets='$libelle_sd' AND statut='on' ");
                                                            $data_ann=$req_annee->fetch_assoc();
                                                            ?> 
												    <option value="<?php echo $data_ann['lib'];?>"> Année encours  </option> 
                                                   
                                                   <?php $req_an=$con->query("SELECT * FROM annee_agent WHERE ets='$libelle_sd' AND statut='off' ORDER BY lib DESC");
                                                          while($data_an=$req_an->fetch_assoc()){

                                                        
                                                            ?>
				 	<option value="<?php echo $data_an['lib']??"";?>"> <?php echo $data_an['lib']??"";?>  </option>
				 	
													
              <?php  }	?>
												</select>
												
												
											</div>
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Voir le rapport</button>
									<!--<button class="btn btn-danger" onclick="javascript:window.location.href='agent.php'">Annuler</button>
-->
								</div>
							</div>
						</div>
					</div>
				</form>
            </div>

										<div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
										<form method="POST" action="sd_list_pres_ann_serv.php">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
                                        		<input type="hidden" name="id_ets" value="<?php echo $libelle_sous_division; ?>">		
											
												<div class="form-group">
												<label for="email2">Service/cellule  </label>
												<select class="form-control" name="service">
													
													<?php $req=$con->query("SELECT * FROM servic WHERE ets='$libelle_sd'");
                                                   while ($data_service=$req->fetch_assoc()){

                                                    ?>
                                                  

													<option value="<?php echo $data_service['lib'];?>">
                                                    <?php echo $data_service['lib'];?>
													</option>
                                                <?php } ?>
												</select>
												
												
											</div>


											
											<div class="form-group">
												<label for="email2">Selectionner l'année </label>
												<select class="form-control" name="annee_serv">
												<?php $req_annee=$con->query("SELECT * FROM annee_agent WHERE ets='$libelle_sd' AND statut='on' ");
                                                            $data_ann=$req_annee->fetch_assoc();
                                                            ?> 
												    <option value="<?php echo $data_ann['lib'];?>"> Année encours  </option> 
                                                   
                                                   <?php $req_an=$con->query("SELECT * FROM annee_agent WHERE ets='$libelle_sd' AND statut='off'  ORDER BY lib DESC");
                                                           while($data_an=$req_an->fetch_assoc()){

                                                        
                                                            ?>
				 	<option value="<?php echo $data_an['lib']??"";?>"> <?php echo $data_an['lib']??"";?>  </option>
				 	<!--<option value="03"> Mars  </option>
				 	<option value="04"> Avril  </option>
				 	<option value="05"> Mai  </option>
				 	<option value="06"> Juin  </option>
				 	<option value="07"> Juillet  </option>
				 	<option value="08"> Aout  </option>
				 	<option value="09"> Septembre  </option>
				 	<option value="10"> Octobre  </option>
				 	<option value="11"> Novembre  </option>
				 	<option value="12"> Décembre </option>-->
													
              <?php  }	?>
													
													
												</select>
												
												
											</div>
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Voir le rapport</button>
									<!--<button class="btn btn-danger" onclick="javascript:window.location.href='agent.php'">Annuler</button>
-->
								</div>
							</div>
						</div>
					</div>
				</form>
										</div>

										<div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
											<p>Pityful a rethoric question ran over her cheek, then she continued her way. On her way she met a copy. The copy warned the Little Blind Text, that where it came from it would have been rewritten a thousand times and everything that was left from its origin would be the word "and" and the Little Blind Text should turn around and return to its own, safe country.</p>

											<p> But nothing the copy said could convince her and so it didn’t take long until a few insidious Copy Writers ambushed her, made her drunk with Longe and Parole and dragged her into their agency, where they abused her for their</p>
										</div>
									</div>

								</div>
							</div>
						</div>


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
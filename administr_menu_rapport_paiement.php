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
require("variable_administratif.php");
//$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
?>
	<!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/atlantis.min.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">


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
					<br><br>

<div class="page-header">
						<h4 class="page-title">Paiement</h4>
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
								<a href="administr_smenu_paiement.php">Rapport</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Paiement frais scolaire</a>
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
									<h4 class="card-title">Choisir le rapport de paiement
                                    </h4>
								</div>
								<div class="card-body">
									<ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Périodique cycle</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#classep" role="tab" aria-controls="pills-contact" aria-selected="false">Périodique</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#tranche" role="tab" aria-controls="pills-contact" aria-selected="false">Par tranche</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#classe" role="tab" aria-controls="pills-contact" aria-selected="false">Par classe</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#detail" role="tab" aria-controls="pills-contact" aria-selected="false">Classe Détail</a>
										</li>
                                        <li class="nav-item">
											<a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#tous_cycle" role="tab" aria-controls="pills-profile" aria-selected="false">Par cycle</a>
										</li>
                                       <!-- <li class="nav-item">
											<a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#global" role="tab" aria-controls="pills-profile" aria-selected="false">Paiement Global</a>
										</li>-->
									</ul>

                                    <!--- debut education de base -->
									<div class="tab-content mt-2 mb-3" id="pills-tabContent">
										<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                        <form method="POST" action="administr_rap_pyment_per.php">
										<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-12 col-md-8">
										<?php if ($librole=="Caissier(e)") {
											?>
											<input type="hidden" name="caisse" value="<?php echo $id_admin; ?>">		
										<?php		
										}else{
											?>
									
										
											<div class="form-group">
												<label for="email2">Selectionner la caisse </label>
												<select class="form-control" name="caisse">
													<option value="tous">Pour tout le monde </option>
													<option value="<?php echo $id_ecole;?>">Administrateur </option>
													<?php $req=$con->query("SELECT * FROM administratif WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	
													 ?>
													<option value="<?php echo $data['id'] ?>">
														<?php echo $data['nom'] ?>  <?php echo $data['post'] ?> <?php echo $data['prenom'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>	
							<?php 

											}
											?>
                                        		<input type="hidden" name="id_ets" value="<?php echo $libelle_sous_division; ?>">		
												<div class="form-group">
												    <label for="email2">Date début </label>
												    <input type="date"   class="form-control" name="datdeb" required>
											    </div>
                                                <div class="form-group">
												    <label for="email2">Date fin </label>
												    <input type="date"   class="form-control" name="datfin" required>
											    </div>
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Voir le rapport périodique</button>
									<!--<button class="btn btn-danger" onclick="javascript:window.location.href='agent.php'">Annuler</button>
-->
								</div>
							</div>
						</div>
					</div>
				</form>
										
            </div>
<!--end education de base -->
<div class="tab-pane fade" id="classep" role="tabpanel" aria-labelledby="pills-profile-tab">
			
<form method="POST" action="administr_rap_pyment_per_tous.php">
										<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-12 col-md-8">
										<?php if ($librole=="Caissier(e)") {
											?>
											<input type="hidden" name="caisse" value="<?php echo $id_admin; ?>">		
										<?php		
										}else{
											?>
									
										
											<div class="form-group">
												<label for="email2">Selectionner la caisse </label>
												<select class="form-control" name="caisse">
													<option value="tous">Pour tout le monde </option>
													<option value="<?php echo $id_ecole;?>">Administrateur </option>
													<?php $req=$con->query("SELECT * FROM administratif WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	
													 ?>
													<option value="<?php echo $data['id'] ?>">
														<?php echo $data['nom'] ?>  <?php echo $data['post'] ?> <?php echo $data['prenom'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>	
							<?php 

											}
											?>
                                        		<input type="hidden" name="id_ets" value="<?php echo $libelle_sous_division; ?>">		
												<div class="form-group">
												    <label for="email2">Date début </label>
												    <input type="date"   class="form-control" name="datdeb" required>
											    </div>
                                                <div class="form-group">
												    <label for="email2">Date fin </label>
												    <input type="date"   class="form-control" name="datfin" required>
											    </div>
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Voir le rapport périodique</button>
									<!--<button class="btn btn-danger" onclick="javascript:window.location.href='agent.php'">Annuler</button>
-->
								</div>
							</div>
						</div>
					</div>
				</form>														
            </div>
<!-- rapport par tranche-->
 <div class="tab-pane fade" id="tranche" role="tabpanel" aria-labelledby="pills-profile-tab">
			
<form method="POST" action="pdf/admin_pymt_tranche.php">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
                                        		<input type="hidden" name="id" value="<?php echo $id; ?>">		
											
										<div class="form-group">
												<label for="email2">Selectionner la tranche </label>
												<select class="form-control" name="tranche">
													<option value="premiere">Première Tranche</option>
				<option value="deuxieme">Deuxième Tranche</option>
				<option value="troisieme">Troisième Tranche</option>
												</select>
												
												
											</div>

												<div class="form-group">
												<label for="email2">Cycle </label>
												<select class="form-control" name="cycle">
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
												<select class="form-control" name="classe">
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
												<select class="form-control" name="section">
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
												<select class="form-control" name="option">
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
																						
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Voir rapport par tranche</button>
									<!--<button class="btn btn-danger" onclick="javascript:window.location.href='agent.php'">Annuler</button>
-->
								</div>
							</div>
						</div>
					</div>
				</form>
										
            </div>

<!--end education de base -->
<div class="tab-pane fade" id="classe" role="tabpanel" aria-labelledby="pills-profile-tab">
			
<!--<form method="POST" action="administr_rap_pyment_classe.php">-->
<form method="GET" action="pdf_rapport/admin_paiement_classe.php">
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
												<select class="form-control" name="cycle">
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
												<select class="form-control" name="classe">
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
												<select class="form-control" name="section">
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
												<label for="email2">Options </label>
												<select class="form-control" name="options">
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
																						
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Voir liste par classe </button>
									<!--<button class="btn btn-danger" onclick="javascript:window.location.href='agent.php'">Annuler</button>
-->
								</div>
							</div>
						</div>
					</div>
				</form>
										
            </div>



<!--debuthumanite -->

            <div class="tab-pane fade" id="detail" role="tabpanel" aria-labelledby="pills-profile-tab">
										
           <!-- <form method="POST" action="administr_rap_pyment_detail.php">-->

					 <form method="GET" action="pdf_rapport/admin_paiement_detail.php">							
          <!--  <form method="POST" action="ecole_rap_pyment_detail.php">-->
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
												<select class="form-control" name="cycle">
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
												<select class="form-control" name="classe">
                                               <!-- <option value="toutes les classes">toutes les classes</option>-->
									
													<?php $req=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo addslashes($data['lib']); ?>">
														<?php echo addslashes($data['lib']); ?> / <?php echo addslashes($data['cycle']); ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Section </label>
												<select class="form-control" name="section">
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
												<select class="form-control" name="options">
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
																						
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Voir rapport détaillé </button>
									<!--<button class="btn btn-danger" onclick="javascript:window.location.href='agent.php'">Annuler</button>
-->
								</div>
							</div>
						</div>
					</div>
				</form>
			
										
            </div>

										<div class="tab-pane fade" id="tous_cycle" role="tabpanel" aria-labelledby="pills-profile-tab">
										<form method="POST" action="administr_rap_payment_cy.php">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
                                        		<input type="hidden" name="id" value="<?php echo $id; ?>">		
											
												<div class="form-group">
												<label for="email2">Selectionner Cycle </label>
												<select class="form-control" name="cycle">
													<?php $req=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo addslashes($data['lib']); ?>">
														<?php echo addslashes($data['lib']); ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Selectionner l'année scolaire </label>
												<select class="form-control" name="annee">
                                                <option value="<?php echo $annee_encours ?>">
														Année encours
													</option>
													<?php $req=$con->query("SELECT * FROM annee WHERE statut='off' AND ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<!--<div class="form-group">
												<label for="email2">Classe </label>
												<select class="form-control" name="classe">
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
												<select class="form-control" name="section">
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
												
												
											</div>-->
																						
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Voir liste tous les cycles </button>
									<!--<button class="btn btn-danger" onclick="javascript:window.location.href='agent.php'">Annuler</button>
-->
								</div>
							</div>
						</div>
					</div>
				</form>
										</div>

										<div class="tab-pane fade" id="global" role="tabpanel" aria-labelledby="pills-contact-tab">
                                        <form method="POST" action="administr_rap_pyment_global.php">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
									<div class="form-group">
												<label for="email2">Selectionnez l'année scolaire </label>
												<select class="form-control" name="annee">
                                                <option value="<?php echo $annee_encours ?>">
														Année encours
													</option>
													<?php $req=$con->query("SELECT * FROM annee WHERE statut='off' AND ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Voir le rapport global</button>
									<!--<button class="btn btn-danger" onclick="javascript:window.location.href='agent.php'">Annuler</button>
-->
								</div>
							</div>
						</div>
					</div>
				</form>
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
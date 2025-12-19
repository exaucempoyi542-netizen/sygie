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
require("variable.php");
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
<!-- code adsens pour les annonces-->
	
<script async src=https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874 crossorigin="anonymous"></script>
	
	<!-- code google set console pour diffusé les pages sur google-->
	<meta name="google-site-verification" content="dt_BkIuuHi-H1iQRfW4qVtbsRNXVatTKREzb2eLidxk" />

</head>
<body>
<?php  

if (isset($_POST['btn'])) {
	// code...
$eleve=addslashes($_POST['id']);
$dat=date("Y-m-d");
$statut=addslashes($_POST['statut']);
$option=addslashes($_POST['option']);

	// code...
	$update=$con->query("UPDATE fichexetat SET statut_ecole='$statut' WHERE id='$eleve' AND dat='$dat'");

   
echo "<script type='text/javascript'>
	swal(' Modifié !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
header("location: ecole_exetat_E01.php?option=$option");

}
if (isset($_POST['btn_malade'])) {
	// code...
$eleve=addslashes($_POST['eleve']);
$dat=date("Y-m-d");
$statut=addslashes($_POST['statut']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);
	// code...
	$update=$con->query("UPDATE presence SET statut='$statut' WHERE matricule='$eleve' AND dat='$dat'");

   
echo "<script type='text/javascript'>
	swal(' Modifié !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
header("location: ecole_registre_liste.php?cycle=$cycle&section=$section&classe=$classe");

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
<?php 
$option=addslashes($_GET['option']);?>
<div class="page-header">
						<h4 class="page-title">EXETAT</h4>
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
								<a href="ecole_exetat_E01_option.php">Liste effectif E01</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							<li class="nav-item">
								<a href=""><?php echo $option;?></a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                    <div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;">LISTE CANDIDAT EXETAT </span><br><hr>
Cycle: <span style="color:brown;">HUMANITE</span><br>
Classe:<span style="color:brown;">4 H</span><br>
Option:<span style="color:brown;"><?php echo $option; ?></span><br>
    </h4>
														
														
														</div>
										<div class="card-tools">
                                        
											<!--<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label">
													<i class="fa fa-pencil"></i>
												</span>
												Exporter
											</a>

											<a href="rapport/liste_eleve_classe.php" class="btn btn-info btn-border btn-round btn-sm">
												<span class="btn-label">
													<i class="fa fa-print"></i>
												</span>
												Imprimer
											</a>-->

											<form method="POST" action="rapport/ecole_exetat_E01.php">
					
						
							<input name="option" value="<?php echo $option;?>" type="hidden">
								
							
								
								<b><span style="color:blue"> Candidat valider</span></b><br>
									
											Total: 
											<?php $req_all_elev=$con->query("SELECT * FROM fichexetat  WHERE  ecole='$id_ecole' AND options='$option' AND annee='$annee_encours' AND statut_ecole='Valide'");
                                             $nbr_elev=0;
                                             while ($data_all_eleve=$req_all_elev->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>
														 <br>
														 <span>G:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM fichexetat  WHERE sexe='M' AND options='$option' AND annee='$annee_encours'AND ecole='$id_ecole' AND annee='$annee_encours' AND statut_ecole='Valide' ");
                                             $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                         }
                                                         echo $nbr_elev_M;

                                                         ?> </span></b>

														<span><br>F:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM fichexetat  WHERE sexe='F' AND options='$option' AND annee='$annee_encours' AND ecole='$id_ecole' AND annee='$annee_encours' AND statut_ecole='Valide' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b><br>
														 <button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-print"></i>
											</span> Imprimer</button><br>
									
														 
														
				</form>



										</div>
									</div>
								</div>
								</div>

		
					<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
                                        <tr>
								<th scope="col">N*</th>
								<th scope="col">Matricule</th>
								<th scope="col">Noms</th>
								<th scope="col">Sexe</th>
								<th scope="col">Etat</th>
								<th style="text-align: center;" scope="col">Selectionner</th>
								<th style="text-align: center;" scope="col">Souche E02</th>
								
							</tr>
										</thead>
										<tbody>
											
						<tbody>
							<?php  
							$dat=date("Y-m-d");
							$harriv=date("H:i:s");
							$jour=date("D");
							$mois=date("m");
							$req=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND options='$option' AND ecole='$id_ecole' ORDER BY nom ASC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								$id=addslashes($data['id']);
	$nom=addslashes($data['nom']);
	$post=addslashes($data['post']);
	$prenom=addslashes($data['prenom']);
	$sexe=addslashes($data['sexe']);
	$lienais=addslashes($data['lienais']);
	$datnais=addslashes($data['datnais']);
	$dat=date("Y-m-d");
	$option=addslashes($data['options']);
							?>
							<tr>
								<th><?php echo $n; ?> </th>
								<th><?php echo $data['id']; ?>
								<th><?php echo $data['nom']; ?> <?php echo $data['post']; ?> <?php echo $data['prenom']; ?> 
									</th>
									<th><?php echo $data['sexe']; ?> 
									</th>
									<th><?php $mtr=$data['id'];
									$statut="";
						$reqp=$con->query("SELECT * FROM fichexetat WHERE id='$id'");
								$dispo=$reqp->fetch_assoc();
								if (!isset($dispo['statut_ecole'])) {
									// code...
									$reqin=$con->query("INSERT INTO fichexetat (id, nom, post, prenom, sexe, lienais, datnais, options, ecole, annee, statut_ecole,statut_pool,statut_ipp,dat) VALUES ('$id', '$nom', '$post', '$prenom', '$sexe', '$lienais','$datnais','$option','$id_ecole','$annee_encours','Invalide','Invalide','Invalide','$dat')");
									echo "Invalide";

								}
								else{
									echo $dispo['statut_ecole']; 
								} 
								$reqp=$con->query("SELECT * FROM fichexetat WHERE id='$id' AND ecole='$id_ecole'");
								$dispo=$reqp->fetch_assoc();
if ($dispo['statut_ecole']=="Valide") {
	// code...
	$statut="Invalide";
}else{
	$statut="Valide";
}

							
							?> </th>		 
										 <?php  if ($dispo['statut_ecole']=='Valide') {
													 	// code...
													  ?>
													 
										<td>

											<form method="POST" action="">
													<input type="hidden" name="id" value="<?php echo $id;?>">
										<input type="hidden" name="statut" value="Invalide">
										<input name="option" value="<?php echo $option;?>" type="hidden">
								
							
										<button class="btn btn-warning" name="btn">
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
													 <input type="hidden" name="id" value="<?php echo $id;?>">
										<input type="hidden" name="statut" value="Valide">
										<input name="option" value="<?php echo $option;?>" type="hidden">
										<button class="btn btn-success" name="btn">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Valider
										</button>
									</form>
										</td>
										
										<?php }  ?>

										<td>

										<form method="POST" action="">
													<input type="hidden" name="eleve" value="<?php echo $mtr;?>">
										<input type="hidden" name="statut" value="Malade">
										<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
							<input name="classe" value="<?php echo $classe;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">

										<button  class="btn btn-danger" name="btn_malade">
											<span class="btn-label">
												<i class="fas fa-eye-slash"></i>
											</span>
											Voir
										</button>

												</form>		
</td>


							</tr>
							<?php $n++; } ?>
						
										</tbody>
									</table></div>
					
					
					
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
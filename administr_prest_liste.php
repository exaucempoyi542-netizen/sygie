<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
require("variable_administratif.php");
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
	
	<!-- code google set console pour diffusé les pages sur google
	<meta name="google-site-verification" content="dt_BkIuuHi-H1iQRfW4qVtbsRNXVatTKREzb2eLidxk" />
	-->

</head>
<body>
<?php  
$cycle=addslashes($_GET['cycle']);
$dat=addslashes($_GET['dat']);
 // $dat=date("Y-m-d");

  $harriv=date("H:i:s");
  $jour=date("D");
  $mois=date("m");

if (isset($_POST['btn_pres'])) {
	// code...
$enseignant=addslashes($_POST['enseignant']);
//$dat=date("Y-m-d");
$statut=addslashes($_POST['statut']);
$cycle=addslashes($_POST['cycle']);
$section=addslashes($_POST['section']);

$req_arr=$con->query("SELECT * FROM presence_ens WHERE matricule='$enseignant' AND dat='$dat' AND ecole='$id_ecole'");
		$dat_arr=$req_arr->fetch_assoc();
		if (isset($dat_arr['dat'])) {

			echo "<script type='text/javascript'>
			swal(' présence déja enregistré dans cette date !', {
								icon : 'success',
								buttons: {        			
									confirm: {
										className : 'btn btn-success'
									}
								},
							});
		
		</script>";	
		}else{

		$inser=$con->query("INSERT INTO presence_ens (matricule, dat, statut, cycle, heure_arriv, heure_depart, nbr_heur, jour,mois, annee, ecole,users) VALUES ('$enseignant', '$dat', '$statut','$cycle','$harriv','','0','$jour', '$mois', '$annee_encours','$id_ecole','Admin')");

	//$update=$con->query("UPDATE presence_ens SET statut='$statut' WHERE matricule='$enseignant' AND dat='$dat'");

   
echo "<script type='text/javascript'>
	swal(' Présence ajoutée !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
//header("location: ecole_prest_liste.php?cycle=$cycle&section=$section");
}
}


if (isset($_POST['btn_abs'])) {
	// code...
$enseignant=addslashes($_POST['enseignant']);
//$dat=date("Y-m-d");
$statut=addslashes($_POST['statut']);
$cycle=addslashes($_POST['cycle']);
$section=addslashes($_POST['section']);


$req_arr=$con->query("SELECT * FROM presence_ens WHERE matricule='$enseignant' AND dat='$dat' AND ecole='$id_ecole'");
		$dat_arr=$req_arr->fetch_assoc();
		if (isset($dat_arr['dat'])) {

			echo "<script type='text/javascript'>
			swal(' absence déja enregistré dans cette date !', {
								icon : 'success',
								buttons: {        			
									confirm: {
										className : 'btn btn-success'
									}
								},
							});
		
		</script>";	
		}else{

		$inser=$con->query("INSERT INTO presence_ens (matricule, dat, statut, cycle, heure_arriv, heure_depart, nbr_heur, jour,mois, annee, ecole,users) VALUES ('$enseignant', '$dat', '$statut','$cycle','$harriv','','0','$jour', '$mois', '$annee_encours','$id_ecole','Admin')");
	
	//$update=$con->query("UPDATE presence_ens SET statut='$statut' WHERE matricule='$enseignant' AND dat='$dat'");

   
	echo "<script type='text/javascript'>
			swal(' absence enregistré dans cette date !', {
								icon : 'success',
								buttons: {        			
									confirm: {
										className : 'btn btn-success'
									}
								},
							});
		
		</script>";
//header("location: ecole_prest_liste.php?cycle=$cycle&section=$section");
}
}
if (isset($_POST['btn'])) {
	// code...
$enseignant=addslashes($_POST['enseignant']);
//$dat=date("Y-m-d");
$statut=addslashes($_POST['statut']);
$cycle=addslashes($_POST['cycle']);
$section=addslashes($_POST['section']);

		

		//$inser=$con->query("INSERT INTO presence_ens (matricule, dat, statut, cycle, heure_arriv, heure_depart, nbr_heur, jour,mois, annee, ecole,users) VALUES ('$enseignant', '$dat', '$statut','$cycle','$harriv','','','$jour', '$mois', '$annee_encours','$id_ecole','Admin')");
	// code...
	$update=$con->query("UPDATE presence_ens SET statut='$statut' WHERE matricule='$enseignant' AND dat='$dat'");

   
	echo "<script type='text/javascript'>
			swal(' statut changé !', {
								icon : 'success',
								buttons: {        			
									confirm: {
										className : 'btn btn-success'
									}
								},
							});
		
		</script>";
//header("location: ecole_prest_liste.php?cycle=$cycle&section=$section");

}
if (isset($_POST['btn_malade'])) {
	// code...
$enseignant=addslashes($_POST['enseignant']);
//$dat=date("Y-m-d");
$statut=addslashes($_POST['statut']);
$cycle=addslashes($_POST['cycle']);
$section=addslashes($_POST['section']);

		

		//$inser=$con->query("INSERT INTO presence_ens (matricule, dat, statut, cycle, heure_arriv, heure_depart, nbr_heur, jour,mois, annee, ecole,users) VALUES ('$enseignant', '$dat', '$statut','$cycle','$harriv','','','$jour', '$mois', '$annee_encours','$id_ecole','Admin')");
	// code...
	$update=$con->query("UPDATE presence_ens SET statut='$statut' WHERE matricule='$enseignant' AND dat='$dat'");

   
	echo "<script type='text/javascript'>
			swal(' statut changé !', {
								icon : 'success',
								buttons: {        			
									confirm: {
										className : 'btn btn-success'
									}
								},
							});
		
		</script>";
//header("location: ecole_prest_liste.php?cycle=$cycle&section=$section");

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
<?php 

 ?>
					<div class="page-header">
						<h4 class="page-title"><?php echo $cycle;?></h4>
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
								<a href="administr_prest_ens.php">Préstation arrivée</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Enseignant</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                    <div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;">PRESTATION ENSEIGNANT HEURE D'ARRIVEE</span><br><hr>
Ecole: <span style="color:brown;"><?php echo $cycle; ?></span><br>
Date: <span style="color:brown;"><?php echo $dat; ?></span><br>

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

											<form method="POST" action="">
					
						
							<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
								
							
								
								
									
									<!--<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-print"></i>
											</span> Imprimer</button>
									<button class="btn btn-info btn-border btn-round btn-sm mr-2" onclick="javascript:window.location.href=''"><i class="fa fa-pencil">Exporter</i></button>
														-->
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
                                
								<th  scope="col">Etat</th>
								<?php    
								if ($cycle=="SECONDAIRE") { ?>

									<th style="text-align: center;" colspan="3"  scope="col">Actions</th>

							<?php	}else{

								
								?>
								<th style="text-align: center;" colspan="2" scope="col">Actions</th>
							<?php } ?>
							</tr>
										</thead>
										<tbody>
											
						
							<?php  
							
							$req=$con->query("SELECT * FROM affect_ecole WHERE annee='$annee_encours' AND cycle='$cycle' AND ecole='$id_ecole' ORDER BY id ASC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								$cycle=addslashes($data['cycle']);

								//$classe=addslashes($data['ecole']);
								//$section=addslashes($data['section']??"");
								$id_enseign=addslashes($data['id_enseignant']??"");
								

                            
							?>
                           <?php 
                           // $dat=date("Y-m-d");
                            $harriv=date("H:i:s");
                            $jour=date("D");
                            $mois=date("m");

                                        $req_ens=$con->query("SELECT * FROM enseignant WHERE id='$id_enseign'");
                                       
							$data_enseign=$req_ens->fetch_assoc();
								// code...
								
								$id_enseign=addslashes($data_enseign['id']??"");

								?>

								

							<tr>
								<th><?php echo $n; ?> </th>
								<th><?php echo $data_enseign['id']; ?> 
								<th>

                                <?php
                                echo $data_enseign['nom']??""; ?> <?php echo $data_enseign['post']??""; ?> <?php echo $data_enseign['prenom']??""; ?> 
									</th>
									<th><?php echo $data_enseign['sexe']; ?> 
									</th>
                                   
									</th>

									<?php if ($cycle=="SECONDAIRE") {?>
									<th><?php $mtr=$data_enseign['id'];




									$statut="";
						$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$mtr' AND dat='$dat'");
								$dispo=$reqp->fetch_assoc();
								$etat=$dispo['statut']??"";
								echo $etat;
							
							?> </th>		 	
											


												 <td>

												 	<form method="POST" action="">
													<input type="hidden" name="enseignant" value="<?php echo $mtr;?>">
										<input type="hidden" name="statut" value="Présent">
										<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">
														<button class="btn btn-success" name="btn_pres">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Présent
										</button>
									</form>
										</td>
										<td>

											<form method="POST" action="">
													<input type="hidden" name="enseignant" value="<?php echo $mtr;?>">
										<input type="hidden" name="statut" value="Absent">
										<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">

										<button class="btn btn-warning" name="btn_abs">
											<span class="btn-label">
												<i class="fas fa-eye-slash"></i>
											</span>
											Absent
										</button>

												</form>		
													
												 </td>
												 <td>

<form method="POST" action="">
<input type="hidden" name="enseignant" value="<?php echo $mtr;?>">
<input type="hidden" name="statut" value="Malade">
<input name="cycle" value="<?php echo $cycle;?>" type="hidden">

<input name="section" value="<?php echo $section;?>" type="hidden">
   <button class="btn btn-danger" name="btn_malade">
<span class="btn-label">
<i class="fa fa-plus"></i>
</span>
Malade
</button>
</form>
</td>

							</tr>
						<?php	 $n++; 
									
								}else{

								
								
								?>
									<th><?php $mtr=$data_enseign['id'];




									$statut="";
						$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$mtr' AND dat='$dat'");
								$dispo=$reqp->fetch_assoc();
								if (!isset($dispo['statut'])) {
									// code...
									$reqin=$con->query("INSERT INTO presence_ens (matricule, dat, statut, cycle, heure_arriv, heure_depart, nbr_heur, jour, mois, annee, ecole,users) VALUES ('$mtr', '$dat', 'Absent', '$cycle','$harriv','','0','$jour','$mois','$annee_encours','$id_ecole','Admin')");
									echo "Absent";

								}
								else{
									echo $dispo['statut']; 
								} 
								$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$mtr' AND dat='$dat'");
								$dispo=$reqp->fetch_assoc();
if ($dispo['statut']=="Présent") {
	// code...
	$statut="Absent";
}else{
	$statut="Présent";
}

							
							?> </th>		 
										 <?php  if ($dispo['statut']=='Présent') {
													 	// code...
													  ?>
													 
										<td>

											<form method="POST" action="">
													<input type="hidden" name="enseignant" value="<?php echo $mtr;?>">
										<input type="hidden" name="statut" value="Absent">
										<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">

										<button class="btn btn-warning" name="btn">
											<span class="btn-label">
												<i class="fas fa-eye-slash"></i>
											</span>
											Absent
										</button>

												</form>		
													
												 </td>
										<?php } else{   ?>
											


												 <td>

												 	<form method="POST" action="">
													<input type="hidden" name="enseignant" value="<?php echo $mtr;?>">
										<input type="hidden" name="statut" value="Présent">
										<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">
														<button class="btn btn-success" name="btn">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Présent
										</button>
									</form>
										</td>
										
										<?php }  ?>

										<td>

<form method="POST" action="">
<input type="hidden" name="enseignant" value="<?php echo $mtr;?>">
<input type="hidden" name="statut" value="Malade">
<input name="cycle" value="<?php echo $cycle;?>" type="hidden">

<input name="section" value="<?php echo $section;?>" type="hidden">
   <button class="btn btn-danger" name="btn_malade">
<span class="btn-label">
<i class="fa fa-plus"></i>
</span>
Malade
</button>
</form>
</td>


							</tr>
							<?php $n++; } } ?>


						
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
    
</body>
</html>
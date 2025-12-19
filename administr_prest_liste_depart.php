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

$cycle=addslashes($_GET['cycle']);
$dat=addslashes($_GET['dat']);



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
$enseignant=addslashes($_POST['enseignant']);
$hdepart=addslashes($_POST['heure_depart']);
$nbrh=addslashes($_POST['nbrdepart']);
$id=addslashes($_POST['id']);
$cycle=addslashes($_POST['cycle']);
	// code...
	$update=$con->query("UPDATE presence_ens SET heure_depart='$hdepart', nbr_heur='$nbrh' WHERE id='$id'");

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
header("location: administr_prest_liste_depart.php?cycle=$cycle&dat=$dat");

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

<?php require("menu_administratif.php");



?>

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
						<h4 class="page-title"><?php echo $cycle;?></h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="administratif.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							<li class="nav-item">
								<a href="administr_prest_ens.php">Préstation départ</a>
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
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;">PRESTATION ENSEIGNANT HEURE DEPART</span><br><hr>
ECOLE: <span style="color:brown;"><?php echo $cycle; ?></span><br>


Date: <span style="color:brown;"><?php echo $dat; ?></span>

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
								<th scope="col">Noms</th>
								<th scope="col">Jour</th>
								
								<th scope="col">Sexe</th>
                                <th scope="col">Etat</th>
                                <th scope="col">Heure arrivée</th>
                                <th scope="col">Heure départ</th>
								
								<th scope="col">Action</th>
								
							</tr>
						</thead>							
						<tbody>
							<?php  
							
                           // $dat=date("Y-m-d");
                            $harriv=date("H:i:s");
                            $jour=date("D");
                            $mois=date("m");
							$req=$con->query("SELECT * FROM presence_ens WHERE cycle='$cycle' AND ecole='$id_ecole' AND dat='$dat' ");
							 $n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								$heure_arriv=addslashes($data['heure_arriv']);
								$heure_depart=addslashes($data['heure_depart']);
								$jour_pres=addslashes($data['jour']);
								$nbr_h=addslashes($data['nbr_heur']);
								$statut=addslashes($data['statut']??"");
								$id_enseign=addslashes($data['matricule']??"");
								

                               
							
                          
                            //$dat=date("Y-m-d");
                            $hdepart=date("H:i:s");
                            $jour=date("D");
                            $mois=date("m");

                                        $req_ens=$con->query("SELECT * FROM enseignant WHERE id='$id_enseign'");
                                       
							$data_enseign=$req_ens->fetch_assoc();
								// code...
								
								$id_enseign=addslashes($data_enseign['id']??"");
 								?>

							<tr>
								<th><?php echo $n; ?> </th>
								
								<th>

                                <?php
                                echo $data_enseign['nom']??""; ?> <?php echo $data_enseign['post']??""; ?> <?php echo $data_enseign['prenom']??""; ?> 
									</th>
                                <th><?php echo $jour_pres; ?> </th>
								
								
									<th><?php //echo $data_enseign['sexe']; ?> 
									</th>
                                    <td><?php echo $statut; ?> 
									</td>
                                    <td><?php echo $heure_arriv; ?> 
									</td>
                                    <td>
										<?php echo $heure_depart;?><br>
						            </td> 
									<td>

										<form method="POST" action="">
					                   
													<input type="hidden" name="enseignant" value="<?php echo $id_enseign;?>">
										<input type="hidden" name="cycle" value="<?php echo $cycle;?>">
										<input type="hidden" name="id" value="<?php echo $data['id'];?>">

								<label> Heure départ</label>										<br>
										<input name="heure_depart" class="form-control"   type="time">
								<label>Nombre d'heure prestée</label><br>
							            <input name="nbrdepart"  class="form-control" value="<?php echo $nbr_h;?>" type="number">
                                       
                                       <br>

                                        <div class="input-group mb-0">
										<button class="btn btn-warning" name="btn">
											<span class="btn-label">
												<i class="fas fa-eye-slash"></i>
											</span>
											Signer heure
										</button>
                                        </div>
														
							</form>		
												 </td>
										<br>


							</tr>
							<?php $n++;
						

						}
						 ?>
						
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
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

</head>
<body>
<?php  
if (isset($_POST['valider'])) {
	// code...
$eleve=addslashes($_POST['eleve']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);

	// code...
	$insert=$con->query("UPDATE eleve SET statut='on' WHERE id='$eleve'");

   
echo "<script type='text/javascript'>
	swal(' Validé !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
}
if (isset($_POST['invalider'])) {
	// code...
$eleve=addslashes($_POST['eleve']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);

	// code...
	$insert=$con->query("UPDATE eleve SET statut='off' WHERE id='$eleve'");

   
echo "<script type='text/javascript'>
	swal(' Invalidé !', {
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
$annee=addslashes($_POST['annee']);
?>
<div class="page-header">
						<h4 class="page-title"><?php echo $annee;?></h4>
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
								<a href="ecole_menu_liste_eleve_sec.php">Liste</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							<li class="nav-item">
								<a href="">Elèves école secondaire
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                   <center> <h4     class="page-title">LISTE DE TOUS LES ELEVES ECOLE SECONDAIRE </h4>  </center>
				<?php $req_cycle=$con->query("SELECT * FROM cycle WHERE lib='EDUCATION DE BASE' AND ecole='$id_ecole'");
                $data_cycle=$req_cycle->fetch_assoc();
                $cycle_ebase=$data_cycle['lib']??"";

                    ?> 
                     <h4  style="color: blue;"   class="page-title"><?php echo $cycle_ebase;?> </h4>    
                   
					<!--<div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title">Total Elève:<b><span style="color: red;"> 
                                                
                                               							
                                                <?php $req_all_elev=$con->query("SELECT * FROM eleve  WHERE  ecole='$id_ecole' AND classe='$classe' AND annee='$annee_encours' AND cycle='$cycle' AND section='$section'");
                                             $nbr_elev=0;
                                             while ($data_all_eleve=$req_all_elev->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>		 <span>---M:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE sexe='M' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND ecole='$id_ecole' AND annee='$annee_encours'  ");
                                             $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                         }
                                                         echo $nbr_elev_M;

                                                         ?> </span></b>

														<span>---F:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM eleve  WHERE sexe='F' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND ecole='$id_ecole' AND annee='$annee_encours' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b>
														 
														
														
														</div>
										<div class="card-tools">
                                        
											<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label">
													<i class="fa fa-pencil"></i>
												</span>
												Exporter
											</a>
											<a href="" class="btn btn-info btn-border btn-round btn-sm">
												<span class="btn-label">
													<i class="fa fa-print"></i>
												</span>
												Imprimer
											</a>
										</div>
									</div>
								</div>
								</div>-->
                                <?php $req_classedbase=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle_ebase'");
                                $nbr=0;
                                while($data_classedbase=$req_classedbase->fetch_assoc()){
                                    $classbase=$data_classedbase['lib']??"";
                                    $nbr++;
                                    ?>
                               
                                <h4  style="color: red;"   class="page-title"><?php echo $classbase;?> </h4>    
                   
		
					<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th scope="col" >Categorie </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classbase' AND cycle='$cycle_ebase' AND annee='$annee' AND ecole='$id_ecole' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>

											<tr style="color: black;">
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
                                               
												<td><?php echo $data_all_users['categorie'];?> </td>
                                               
												
												  
												
													 
										
										
												
											</tr>
											<?php $num++; }  ?>
                                            <tr>

                                            <td colspan="5">  <h4     class="page-title">  Sous-Total <span style="red"><?php echo $classbase;?></span></h4> 

                                            </td>
                                            <?php
                                            $req_G=$con->query("SELECT * FROM eleve  WHERE classe='$classbase' AND sexe='M' AND cycle='$cycle_ebase' AND annee='$annee' AND ecole='$id_ecole'");
											$G=0;
											while ($datag=$req_G->fetch_assoc()) {

												$G++;
                                                

                                                }
											?>
                                            <td > <h4  style="color: red;"   class="page-title">G: <?php echo $G;?></h4>    
                                            </td>
                                            <?php
                                            $req_F=$con->query("SELECT * FROM eleve  WHERE classe='$classbase' AND sexe='F' AND cycle='$cycle_ebase' AND annee='$annee' AND ecole='$id_ecole' ");
											$F=0;
											while ($datag=$req_F->fetch_assoc()) {

												$F++;
                                                

                                                }
											?>
                                            <td ><h4  style="color: red;"   class="page-title">F:  <?php echo $F;?></h4>    
                                           </td>
                                           <?php $GF=$G+$F; ?>
                                           <td ><h4  style="color: red;"   class="page-title">GF:  <?php echo $GF;?>:</h4>    
                                           </td>
                                            </tr>
										</tbody>
									</table></div>
                               <?php }?>
					
					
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
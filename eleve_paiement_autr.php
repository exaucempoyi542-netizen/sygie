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
require("variable_eleve.php");
//$id=$id_eleve;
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


						

<?php require("raccourcis_eleve.php"); ?>
					
					



						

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

<?php require("menu_eleve.php"); ?>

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
								<a href="eleve.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="eleve_smenu_paiement.php">Frais scolaire </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"><?php 
                                $reqv=$con->query("SELECT * FROM eleve WHERE id='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
			$eleve=$reqv->fetch_assoc();
			ini_set('display_error', '0');

                                
                                
                                echo $nom_eleve." ".$postnom_eleve." ".$prenom_eleve;?></i>
							</li>
						</ul>
					</div>
				  
                                               							         
<br>
					
 <br>
             
  <h4 class="text-blue h4">GRILLE DE L'ELEVE <?php echo $eleve['nom']; ?> <?php echo $eleve['post'];
							$cycle=addslashes($eleve['cycle']);
							$classe=addslashes($eleve['classe']);
							$section=addslashes($eleve['section']);
							$options=addslashes($eleve['options']);
							$categorie=addslashes($eleve['categorie']??"Aucune categorie");



							 ?><br>Cycle    : <span style="color:blue;">  <?php echo $cycle;?></span><br>
							 Classe    : <span style="color:blue;">  <?php echo $classe;?></span><br>
							 Section    : <span style="color:blue;">  <?php echo $section;?></span><br>
							  Option    : <span style="color:blue;">  <?php echo $options;?></span><br>
							</h4>
							<marquee> <p>Le montant inseré sera converti à la devise du frais en cas de différence</p></marquee>
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            <th scope="col">N*</th>
								
								<th scope="col">Frais  </th>
                                <th scope="col">Montant  </th>
                               <!-- <th scope="col">Montant payé</th>
								<th scope="col">Reste à payé</th>-->
								<th scope="col">Montant payé</th>
                                <th scope="col">Reste à payé</th>
												
											</tr>
										</thead>
										<tbody>
                                       
							<?php  
								$req_all_users=$con->query("SELECT * FROM autres_frais WHERE ecole='$id_ecole' AND cycle='$cycle' AND section='$section' AND options='$options' AND classe='$classe' ORDER BY classe ASC ");
											$num_fr=1;
											$total_usd=0;
											$total_cdf=0;
											while ($data_all_users=$req_all_users->fetch_assoc()){

                                               /* $premiere=$data_all_users['premiere'];
                                                $deuxieme=$data_all_users['deuxieme'];
                                                $troisieme=$data_all_users['troisieme'];
                                                $ttfrais=$premiere+$deuxieme+$troisieme;*/
												$mont=$data_all_users['montant']??'0';
												$libfrais=$data_all_users['type_frais'];
                                                $id_frais=$data_all_users['id'];
												
										?>
                                           
							<tr>
								<th><?php echo $num_fr; ?> </th>
								<th><?php echo $libfrais; ?> </th>
								<!--<th><?php echo $data['categorie']??"Aucune categorie"; ?> </th>-->
								<th><?php echo $data_all_users['montant']??"Aucun frais"; ?> <?php echo $data_all_users['devise']??"Aucune devise"; ?></th>

								<?php 
								$reqpremiere=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours'  AND matricule='$id_eleve' AND ecole='$id_ecole' AND lib='$id_frais' ");
					$total_montant=0;
                    $total_frais=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {

						$montpercu=$paypremiere['montantpercu']??"0";
						$total_frais=$total_frais+$montpercu;
					}
						?>
					
					<td scope="col"><?php echo $total_frais;?> <?php echo $paypremiere['devise']??""; ?></td>

					<td scope="col"><?php
					$rest=round($mont-$total_frais,2);
					echo $rest." ".$data_all_users['devise']??"Aucune devise"; ?></td>
<!--
<?php //if($total_premiere==$mont){

?>
<td> <b><span style="color:blue"><?php echo "L'élève a déjà soldé Cette tranche";?></sapn></b></td>
<?php 

//}else{

?>
					-->		<td>

                    JJ
                    </td>

<?php //}?>



							</tr>
							     <?php $num_fr++; }?>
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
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
								<i class="flaticon-right-arrow"><?php echo $nom_eleve." ".$postnom_eleve." ".$prenom_eleve;?></i>
							</li>
						</ul>
					</div>
				  
                                               							         
<br>
					
 <br>
             
                    
<?php

                        $req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id_eleve' AND ecole='$id_ecole'");
		$data_elev=$req_eleve->fetch_assoc();
		$nom=addslashes($data_elev['nom']);
		$post=addslashes($data_elev['post']);
		$prenom=addslashes($data_elev['prenom']);
		$cycle=addslashes($data_elev['cycle']);
		$classe=addslashes($data_elev['classe']);
		$section=addslashes($data_elev['section']);
        $options=addslashes($data_elev['options']);
					?>


<div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;"> RELEVE DE PAIEMENT DE <?php echo $nom." ".$post." ".$prenom;?> </span><br>DE  L'ANNEE SCOLAIRE <?php echo $annee_encours;?><hr>
								Cycle: <span style="color:brown;"><?php echo $cycle; ?></span><br>
								Classe:<span style="color:brown;"><?php echo utf8_decode( $classe); ?></span><br>
								Section:<span style="color:brown;"><?php echo utf8_decode($section); ?></span><br>
                                Option:<span style="color:brown;"><?php echo utf8_decode($options); ?></span><br>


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
					
						
											<!--<form method="POST" action="rapport/rap_pyment_eleve.php">-->
					
							<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
							<input name="classe" value="<?php echo $classe;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">
							<input name="matricule" value="<?php echo $matricule;?>" type="hidden">
								
							
								
								<!--
									
									<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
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
								<th scope="col">Réf Paiement</th>
								<th scope="col">Libelle Paiement</th>
								<th scope="col">Montant</th>
								<th scope="col">Date paiement</th>
								<th scope="col">Agent</th>
                                <th scope="col">Recu</th>
											</tr>
										</thead>
										<tbody>
                                        <?php 
							$total_cdf=0;
							$total_usd=0; 



							
						$req=$con->query("SELECT * FROM recu WHERE matricule='$id_eleve' AND ecole='$id_ecole' AND annee='$annee_encours'");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								/*if ($data['devise']=="USD") {
									// code...
									$total_usd=$total_usd+$data['montantpercu'];
								}else{
									$total_cdf=$total_cdf+$data['montantpercu'];
								}*/
								$total_usd=$total_usd+$data['montantpercu'];
							?>
							<tr>
								<th><?php echo $n; ?> </th>
								<th><?php echo $data['ref']; ?> </th>
								<th><?php echo $data['lib']; ?> </th>
								
								<th><?php echo $data['montantpercu']; ?> <?php echo $data['devise']; ?></th>
								<th><?php echo $data['dat']; ?> /<br><?php echo $data['heure']; ?></th>
								<th>     
                                <?php
                                $id_admin=$data['users']; 
                                $req_admin=$con->query("SELECT * FROM administratif WHERE id='$id_admin'");
                                $data_admin=$req_admin->fetch_assoc();
                                $nom=$data_admin['nom']??"Admin";
                                echo $nom; ?></th>
                                <th><a href="recu_revoir/index_reimpr_eleve.php?id=<?php echo $data['ref']; ?>"><button style="margin-right: 20px;" type="button" class="btn btn-info btn-border btn-round btn-sms" data-bgcolor="royalblue" data-color="white"><i class="fa fa-print"></i> Voir reçu</button></a></th>
						
						
							</tr>
							<?php $n++; } 



							?>
							 <tr style="background-color: lawngreen;">  
        <th>TOTAL</th>
<th></th>
               <th><?php
			   
			   $reqfrais=$con->query("SELECT * FROM frais WHERE  cycle='$cycle' AND classe='$classe'  AND section='$section' AND annee='$annee_encours'  AND  ecole='$id_ecole'");
			   // load data frais
			   $datafrais=$reqfrais->fetch_assoc();
			   $premiere=$datafrais['premiere'];
			   $deuxieme=$datafrais['deuxieme'];
			   $troisieme=$datafrais['troisieme'];
			   $devise=$datafrais['devise'];
			 
			   $ttfrais=$premiere+$deuxieme+$troisieme;

			   //$conv=$total_cdf/$tx;
			   
               //$tt=$conv+$total_usd; ?> </th>
                <th>Frais à payer :<?php echo $ttfrais." ".$devise; ?></th>
                
                <th>Montant payé : <strong><?php echo round($total_usd,2)." ".$devise; ?> </strong></th>
                <th>Reste à payé : <?php echo round($ttfrais,2)-$total_usd." ".$devise; ?></th>
				<th> <?php 
					$p=$total_usd*100/$ttfrais;
					echo round($total_usd*100/$ttfrais, 1); ?> %</th>
              
			</tr>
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
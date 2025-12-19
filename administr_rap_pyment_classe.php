<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	} 
	
	$id_aff=addslashes($_SESSION['username']);
		require("base.php");
require("variable_administratif.php");
$t=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
              $taux=$t->fetch_assoc();
              $tx=(int)$taux['montant'];

	?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title><?php echo $nom_ecole;?></title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="logo_ecole/<?php echo $ecole_logo;?>"/>

	<!-- Fonts and icons -->
	<script src="assets/js/plugin/webfont/webfont.min.js"></script><!-- CSS Files -->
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
	<?php /*
if (isset($_POST['btn'])) {
	// code...
	        $lib=addslashes($_POST['lib']);
			$premiere=addslashes($_POST['premiere']);
			$deuxieme=addslashes($_POST['deuxieme']);
			$troisieme=addslashes($_POST['troisieme']);
			$devise=addslashes($_POST['devise']);
			$categorie=addslashes($_POST['categorie']);
			$cycle=addslashes($_POST['cycle']);
			$classe=addslashes($_POST['classe']);
			$section=addslashes($_POST['section']);

            $req_classe=$con->query("SELECT * FROM frais WHERE lib='$lib' AND cycle='$cycle' AND categorie='$categorie' AND premiere='$premiere' AND deuxieme='$deuxieme' AND troisieme='$troisieme' AND classe='$classe' AND section='$section' AND ecole='$id_ecole'");
            $data_classe=$req_classe->fetch_assoc();
            if (isset($data_classe['lib'])) {
                echo "<script type='text/javascript'>
            swal(' ce frais existe déjà veuillez modifier sur la liste!', {
                                icon : 'success',
                                buttons: {        			
                                    confirm: {
                                        className : 'btn btn-success'
                                    }
                                },
                            });
        
        </script>";
               
        
            }else{
            
	
    $req_insert=$con->query("INSERT INTO frais (lib,categorie, premiere, deuxieme, troisieme, devise, annee, cycle, classe, section, ecole) VALUES  ('$lib', '$categorie', '$premiere', '$deuxieme','$troisieme','$devise', '$annee_encours', '$cycle', '$classe', '$section', '$id_ecole')");


   
echo "<script type='text/javascript'>
	swal(' Frais ajouté !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
       

}
}*/
?>	

<?php /*
if (isset($_POST['btn_type'])) {
	// code...
	        $lib=addslashes($_POST['type_frais']);
			

            $req_classe=$con->query("SELECT * FROM frais WHERE lib='$lib' AND cycle='$cycle' AND categorie='$categorie' AND premiere='$premiere' AND deuxieme='$deuxieme' AND troisieme='$troisieme' AND classe='$classe' AND section='$section' AND ecole='$id_ecole'");
            $data_classe=$req_classe->fetch_assoc();
            if (isset($data_classe['lib'])) {
                echo "<script type='text/javascript'>
            swal(' ce type existe déjà veuillez modifier sur la liste!', {
                                icon : 'success',
                                buttons: {        			
                                    confirm: {
                                        className : 'btn btn-success'
                                    }
                                },
                            });
        
        </script>";
               
        
            }else{
            
	
    $req_insert=$con->query("INSERT INTO frais (lib,categorie, premiere, deuxieme, troisieme, devise, annee, cycle, classe, section, ecole) VALUES  ('$lib', '$categorie', '$premiere', '$deuxieme','$troisieme','$devise', '$annee_encours', '$cycle', '$classe', '$section', '$id_ecole')");


   
echo "<script type='text/javascript'>
	swal(' Frais ajouté !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
       

}
}*/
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
								<a href="administr_menu_rapport_paiement.php">Rapport</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Par classe</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							
						</ul>
					</div><br><br>
                    <br>
                    <?php
						$cycle=$_POST['cycle'];
						$section=$_POST['section'];
						$classe=$_POST['classe'];
						$option=$_POST['option'];
						?>


    
    <div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;">RAPPORT DES PAIEMENTS</span><br><hr>
Cycle: <span style="color:brown;"><?php echo $cycle; ?></span><br>
Classe:<span style="color:brown;"><?php echo $classe; ?></span><br>
Section:<span style="color:brown;"><?php echo $section; ?></span><br>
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

											<form method="POST" action="pdf/admin_pymt_class.php">
					
						
							<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
							<input name="classe" value="<?php echo $classe;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">
								
							<input name="option" value="<?php echo $option;?>" type="hidden">
								
							
								
								
									
									<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-print"></i>
											</span> Imprimer</button>
									<!--<button class="btn btn-info btn-border btn-round btn-sm mr-2" onclick="javascript:window.location.href=''"><i class="fa fa-pencil">Exporter</i></button>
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
                                            <th >N*</th>
											<th >Matricule</th>
								<th >Noms</th>
								<th >Total Frais</th>
								<th >Montant Payé</th>
								<th >Reste Payé</th>
								<th >%</th>
								<th >Relevé</th>
											</tr>
										</thead>
										<tbody>
            	<?php
							$cat="";
							$all_ttm=0;
							$all_ttp=0;
							$devise="";

							 $reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole' ORDER BY lib ASC");
								while ($cat=$reqcat->fetch_assoc()) {
									// code...
									$libcat=addslashes($cat['lib']);
									$cat=$libcat;
									?>
									<tr>
	<th  style="border: none;">Catégorie: <b><?php echo $libcat; ?></b></th>
	<td  style="border: none;"></td>
	<td  style="border: none;"></td>
	<td  style="border: none;"></td>
	<td  style="border: none;"></td>
	<td  style="border: none;"></td>
	<td  style="border: none;"></td>
	<td  style="border: none;"></td>
	
	
</tr>

									<?php
									$req=$con->query("SELECT * FROM eleve WHERE categorie='$libcat' AND  cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$option' AND annee='$annee_encours' AND ecole='$id_ecole' ORDER BY nom ASC");
										$ord=1;
									while ($dataeleve=$req->fetch_assoc()) {
										// code...
										$matricule=addslashes($dataeleve['id']);
										$cateleve=addslashes($dataeleve['categorie']);
										$nom=addslashes($dataeleve['nom']);
										$post=addslashes($dataeleve['post']);
										$prenom=addslashes($dataeleve['prenom']);

										 
										?>
								<tr>
					<th><?php echo $ord; ?></th>
					<th><?php echo $matricule; ?></th>	
					<th><?php echo $nom." ".$post." ".$prenom; ?></th>
					
					<?php 
					ini_set('display_errors', '0');
					$reqfrais=$con->query("SELECT * FROM frais WHERE categorie='$cateleve' AND  cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$option' AND annee='$annee_encours' OR categorie='$cateleve' AND  cycle='$cycle' AND classe='toutes les classes' AND section='$section'AND ecole='$id_ecole'");
					// load data frais
					$datafrais=$reqfrais->fetch_assoc();
					$premiere=$datafrais['premiere'];
					$deuxieme=$datafrais['deuxieme'];
					$troisieme=$datafrais['troisieme'];
					$devise=$datafrais['devise'];
					
					// tranches 
					$reqpremiere=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='premiere' AND matricule='$matricule' AND ecole='$id_ecole'");
					$total_premiere=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {
						// code...
						$total_premiere=$total_premiere+$paypremiere['montantpercu'];
					}
					$reqdeuxieme=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='deuxieme' AND matricule='$matricule'AND ecole='$id_ecole'");
					$total_deuxieme=0;
					while ($paydeuxieme=$reqdeuxieme->fetch_assoc()) {
						// code...
						$total_deuxieme=$total_deuxieme+$paydeuxieme['montantpercu'];
					}
					$reqtroisieme=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='troisieme' AND matricule='$matricule' AND ecole='$id_ecole'");
					$total_troisieme=0;
					while ($paytroisieme=$reqtroisieme->fetch_assoc()) {
						// code...
						$total_troisieme=$total_troisieme+$paytroisieme['montantpercu'];
					}
					$ttpay=$total_premiere+$total_deuxieme+$total_troisieme;
					$ttfrais=$premiere+$deuxieme+$troisieme;
					  ?>
					<th><?php echo $ttfrais." ".$devise; ?></th>
					<th><?php echo $ttpay." ".$devise; ?></th>
					<th><?php echo $ttfrais-$ttpay." ".$devise; ?></th>
					<th><?php 
					$p=$ttpay*100/$ttfrais;
					echo round($ttpay*100/$ttfrais, 1); ?> %</th>
					<th>
														<a title="Générer le Relevé" href="ecole_rap_pyment_eleve.php?matricule=<?php echo $matricule;?>"><i class="fas fa-th"></i></a>

														
													
				</th>

					
</tr>
<?php
$tt_premiere=$tt_premiere+$premiere;
$t_premiere=$t_premiere+$total_premiere;
$tt_deuxieme=$tt_deuxieme+$deuxieme;
$t_deuxieme=$t_deuxieme+$total_deuxieme;
$tt_troisieme=$tt_troisieme+$troisieme;
$t_troisieme=$t_troisieme+$total_troisieme;
$tt_ttfrais=$tt_ttfrais+$ttfrais;
$t_ttpay=$t_ttpay+$ttpay;
$pp=$pp+$p;
										
$ord++; 

}

?>


<?php }?>


<tr>
	<th  style="border: none;"></th>
	<th  style="border: none;"></th>
	<th  style="border: none;"></th>
	<th  style="border: none;"></th>
	<th  style="border: none;"></th>
	<th  style="border: none;"></th>
	<th  style="border: none;"></th>
	<th  style="border: none;"></th>
	
</tr>
<tr>
<th  style="border: none;"></th>
	<th  style="border: none;"> </th>
	<th style="border: none;">TOTAL GLOBAL</th>

	<th ><?php echo $tt_ttfrais??""." ".$devise; ?></th>
	<th ><?php echo $t_ttpay??""." ".$devise; ?></th>
	<th ><?php echo $tt_ttfrais-$t_ttpay." ".$devise; ?></th>
	<th ><?php echo round($t_ttpay*100/$tt_ttfrais, 1); ?>  %</th>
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
</body>
</html>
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
								<a href="administratif.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="administr_autr_menu_rapport_paiement.php">Rapport</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Périodique</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							
						</ul>
					</div><br>
                    <br>
					<?php
					$caisse=$_POST['caisse'];
						$datdeb=$_POST['datdeb'];
$datfin=$_POST['datfin'];
if ($caisse=="tous") {
	
}elseif($caisse==$id_ecole){
$admin="Administrateur";

}else{



$req_admin=$con->query("SELECT * FROM administratif WHERE id='$caisse'");
		$data_admin=$req_admin->fetch_assoc();
		$nom=addslashes($data_admin['nom'])??"";
		$post=addslashes($data_admin['post'])??"";
		$prenom=addslashes($data_admin['prenom'])??"";



	}

?>

						
    
<div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;">RAPPORT DES PAIEMENTS</span><br><hr>

                                                               Periode Du <span style="color:brown;"> <?php echo $datdeb;?></span> Au   <span style="color:brown;"><?php echo $datfin;?></span> <br>
															Caisse : <?php if($caisse=="tous"){
																?>
																<span style="color:brown;"> Pour tout le monde</span>
															<?php  

															}elseif($caisse==$id_ecole){

																?>
																<span style="color:brown;"> <?php echo $admin;?></span>
													<?php
															}else{

															
															?>
																<span style="color:brown;"> <?php echo $nom." ".$post." ".$prenom;?></span>
													<?php
															}
															?>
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

											<form method="POST" action="pdf/admin_autr_pymt_per_cycle.php">
					
						
							<input name="datdeb" value="<?php echo $datdeb;?>" type="hidden">
							<input name="datfin" value="<?php echo $datfin;?>" type="hidden">
							<input name="caisse" value="<?php echo $caisse;?>" type="hidden">
								
								
							
								
								
									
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
                                            <th scope="col">N*</th>
                                            <th scope="col">Ref</th>
								<th scope="col">Libéllé Frais</th>
								<th scope="col">Elève</th>
								<th scope="col">Classe</th>
								<th scope="col">Montant</th>
                                <th scope="col">Date</th>
								<?php if ($caisse=="tous") {
									?>
									<th scope="col">Agent</th>
									<?php
								}else{

								}

								?>
								<?php if ($librole=="Administrateur(ce)" OR $librole=="Coordinnateur" OR $librole=="Promoteur") {
									?>
								<th scope="col">Action</th>
<?php 
								}
								?>											</tr>

										</thead>
										
										<tbody>
<?php 
										$req_cycle=$con->query("SELECT * FROM cycle WHERE  ecole='$id_ecole'");
						
							$n_cycle=1;
							while ($data_cycle=$req_cycle->fetch_assoc()) {

								$lib_cycle=$data_cycle['lib'];
?>
										<tr>
	
	<th  style="border: none;">  </th>
	<th  style="border: none;"></th>
	<th  style="border: none;"></th>
	<th  style="border: none;"><?php echo $n_cycle.". CYCLE ".$data_cycle['lib']; ?><hr></th>
	<th  style="border: none;"></th>
	<th  style="border: none;"></th>
	<th  style="border: none;"></th>
</tr>
                                        <?php 


							$total_cdf=0;
							$total_usd=0; 
							if($caisse=="tous"){
								$req=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours' AND cycle='$lib_cycle' AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' ORDER BY ref DESC");
							
							}else{

							
							$req=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours' AND cycle='$lib_cycle' AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' AND users='$caisse' ORDER BY ref DESC");
						}
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								if ($data['devise']=="USD") {
									// code...
									$total_usd=$total_usd+$data['montantpercu'];
								}else{
									$total_cdf=$total_cdf+$data['montantpercu'];
								}
							?>

							<tr>
								<td><?php echo $n; ?> </td>
                                <td><?php echo $data['ref']; ?> </td>
								<td><?php echo $data['lib']; ?> </td>
								<td><?php echo $data['nom']; ?> </td>
								<td><?php echo $data['classe'];?>/<?php echo $data['cycle']; ?> </td>
								<td><?php echo $data['montantpercu']; ?> <?php echo $data['devise']; ?></td>
                                <td><?php echo $data['dat']; ?></td>
								<?php if ($caisse=="tous") {
									?>
								<td> <?php
                                $id_admin=$data['users']; 
                                $req_admin=$con->query("SELECT * FROM administratif WHERE id='$id_admin'");
                                $data_admin=$req_admin->fetch_assoc();
                                $nom=$data_admin['nom']??"Admin";
                                echo $nom; ?></td>
								<?php 

								}else{

										} ?>

									<?php if ($librole=="Administrateur(ce)" OR $librole=="Coordinnateur" OR $librole=="Promoteur") {
									?>
									     <td>
									
													
													<a href="delete_paiement_per.php?id=<?php echo $data['ref'];?>"><i class="fas fa-trash"></i></a>

													
												
											 </td>
											 <?php 

											 }
											 ?>

						
							</tr>

							<?php $n++; } ?>

							<tr style="background-color: lawngreen;">  
        <th>SOUS-TOTAL </th>
		<th  style="border: none;">CYCLE:</th>
        
		<th  style="border: none;"><?php echo $lib_cycle; ?></th>
               
		<?php if ($caisse=="tous") {
									?>
				
				 <?php

				}else{

				}
				?>
				
				 
				 
                <td><strong><?php echo round($total_usd,2); ?> USD</strong></td>
                <td><strong><?php echo round($total_cdf,2); ?> CDF</strong></td>
				<?php
				 $reqt=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
				 $taux=$reqt->fetch_assoc();
				 $tx=$taux['montant']??'0';
		   
				
				$total=$total_usd+$total_cdf/$tx; ?>
                <td></td>
				<?php if ($librole=="Administrateur(ce)" OR $librole=="Coordinnateur" OR $librole=="Promoteur") {
									?>
				<td></td>
				<?php 

				}?>
				
				<td>Total en USD:<strong><?php echo round($total,2); ?></strong></td>
              </tr>
							<?php $n_cycle++; } ?>


<br><br>
<?php 				$total_cdf_glo=0;
							$total_usd_glo=0;
							if($caisse=="tous"){
								$reqGLOBAL=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours'  AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' ORDER BY ref DESC");
							
							}else{

							
							$reqGLOBAL=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours'  AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' AND users='$caisse' ORDER BY ref DESC");
						}
							while ($dataGLOBAL=$reqGLOBAL->fetch_assoc()) {
								// code...
								if ($dataGLOBAL['devise']=="USD") {
									// code...
									$total_usd_glo=$total_usd_glo+$dataGLOBAL['montantpercu'];
								}else{
									$total_cdf_glo=$total_cdf_glo+$dataGLOBAL['montantpercu'];
								}
							}
							?>


							 <tr style="color: red;">  
        <th>TOTAL </th>
		<th>GLOBAL FRAIS<th>
			
		<?php if ($caisse=="tous") {
									?>
				<td> </td>
               
                <?php

				}else{

				}
				?>
				 
                <td><strong><?php echo round($total_usd_glo,2); ?> USD</strong></td>
                <td><strong><?php echo round($total_cdf_glo,2); ?> CDF</strong></td>
				<?php
				 $reqt=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
				 $taux=$reqt->fetch_assoc();
				 $tx=$taux['montant']??'0';
		   
				
				$total=$total_usd_glo+$total_cdf_glo/$tx; ?>
                <td></td>
				<?php if ($librole=="Administrateur(ce)" OR $librole=="Coordinnateur" OR $librole=="Promoteur") {
									?>
				<td></td>
				<?php 

				}?>
				<td>Total en USD:<strong><?php echo round($total,2); ?></strong></td>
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
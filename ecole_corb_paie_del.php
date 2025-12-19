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

<?php require("menu_ecole.php"); 

$datdeb=$_GET['datdeb'];
$datfin=$_GET['datfin'];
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
						<h4 class="page-title">Corbeil</h4>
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
								<a href="ecole_smenu_corbeil.php">Paiement</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="ecole_corb_paie.php">Corbeil frais scolaire</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"> Du <?php echo $datdeb;?> Au <?php echo $datfin;?> </i>
							</li>
							
							
						</ul>
					</div><br>
                    <br>
                    <?php
					$caisse=$_GET['caisse'];
						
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

<?php  
if (isset($_GET['delete'])) {
	// code...
$ref=addslashes($_GET['ref']);

 		$idfrais=addslashes($_GET['frais']);
      $matricule=addslashes($_GET['matricule']);
      $tranche=addslashes($_GET['tranche']);
      $montant=round($_GET['montantpercu'],2);
	     $noms=addslashes($_GET['nom']);
		  $dat=addslashes($_GET['dat']);
		   $heure=addslashes($_GET['heure']);
		   $motif=addslashes($_GET['lib']);
		   $tranche=addslashes($_GET['tranche']);
		   $devise_total=addslashes($_GET['devise']);
		   $users=addslashes($_GET['users']);
		   $cycle=addslashes($_GET['cycle']);
		   $classe=addslashes($_GET['classe']);
		   
		   $dat_del=date("Y-m-d");
		   $mois=date("m");
		 
		 $insert=$con->query("DELETE FROM  recu_del WHERE ref='$ref'");
	
      
	// code...
	$reqrecu=$con->query("INSERT INTO recu VALUES ('$ref', '$matricule', '$noms', '$annee_encours', '$dat','$heure', '$motif','$tranche', '$montant', '$difference', '$devise_total', '$users', '$cycle', '$classe','$id_ecole')");
	$reqins=$con->query("INSERT INTO caisse VALUES ('$ref','$matricule','$montant','$devise_total','Frais scolaire','$tranche', 'Entree', '$dat','$heure', '$users','$mois','$annee_encours','$id_ecole')");
 
	
echo "<script type='text/javascript'>
	swal($ref.' Restauré avec succès !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";

  header("location: ecole_corb_paie_del.php?datdeb=$datdeb&datfin=$datfin");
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

											<form method="POST" action="rapport/rap_payment_per.php">
					
						
							<input name="datdeb" value="<?php echo $datdeb;?>" type="hidden">
							<input name="datfin" value="<?php echo $datfin;?>" type="hidden">
							<input name="caisse" value="<?php echo $caisse;?>" type="hidden">
								
								
							
								
								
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
                                            <th scope="col">Ref</th>
								<th scope="col">Libéllé Frais</th>
								<th scope="col">Elève</th>
                               
                                <th scope="col">Classe</th>
								<th scope="col">Montant</th>
                                <th scope="col">Date paie</th>

								<?php if ($caisse=="tous") {
									?>
									<th scope="col">Percepteur</th>
									<?php
								}else{

								}
								?>
                                <th scope="col">Date sup</th>
                          
								<th scope="col">Action</th>
                                
											</tr>
										</thead>
										<tbody>
                                        <?php 
							$total_cdf=0;
							$total_usd=0; 
							if($caisse=="tous"){
								$req=$con->query("SELECT * FROM recu_del WHERE annee='$annee_encours'  AND dat_del BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' ORDER BY ref DESC");
							
							}else{

							
							$req=$con->query("SELECT * FROM recu_del WHERE annee='$annee_encours' AND dat_del BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' AND users='$caisse' ORDER BY ref DESC");
						}
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
							?>
							<tr>
								<th><?php echo $n; ?> </th>
                                <th><?php echo $data['ref']; ?> </th>
								<th><?php echo $data['lib']; ?> </th>
								<th><?php echo $data['nom']; ?> </th>
                                <th><?php echo $data['classe']; ?> <?php echo $data['cycle']; ?> </th>
                                
								<th><?php echo $data['montantpercu']; ?> <?php echo $data['devise']; ?></th>
                                <th><?php echo $data['dat']; ?></th>
								<?php if ($caisse=="tous") {
									?>
								<th> <?php
                                $id_admin=$data['users']; 
                                $req_admin=$con->query("SELECT * FROM administratif WHERE id='$id_admin'");
                                $data_admin=$req_admin->fetch_assoc();
                                $nom=$data_admin['nom']??"Admin";
                                echo $nom; ?></th>


<th><?php echo $data['dat_del']; ?></th>

								<?php 

								}else{

										} ?>

                                        <th> 
                                        <form method="GET" action="">
													<!--<input type="hidden" name="cycle" value="<?php echo $cycle;?>">-->
										<input type="hidden" name="ref" value="<?php echo $data['ref'];?>">
										<input type="hidden" name="lib" value="<?php echo $data['lib'];?>">
										<input type="hidden" name="nom" value="<?php echo $data['nom'];?>">
										<input type="hidden" name="montantpercu" value="<?php echo $data['montantpercu'];?>">
										<input type="hidden" name="dat" value="<?php echo $data['dat'];?>">
										<input type="hidden" name="classe" value="<?php echo $data['classe'];?>">
										<input type="hidden" name="devise" value="<?php echo $data['devise'];?>">
										<input type="hidden" name="users" value="<?php echo $data['users'];?>">
										<input type="hidden" name="annee" value="<?php echo $data['annee'];?>">
										<input type="hidden" name="heure" value="<?php echo $data['heure'];?>">
										<input type="hidden" name="tranche" value="<?php echo $data['tranche'];?>">
										<input type="hidden" name="rest" value="<?php echo $data['rest'];?>">
										<input type="hidden" name="cycle" value="<?php echo $data['cycle'];?>">
										<input type="hidden" name="matricule" value="<?php echo $data['matricule'];?>">
										
										
										
										
										
										
										
										
										
										
										
										
										
										
										<button class="btn btn-success" name="delete">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Restaurer 
										</button>

												</form>	
                                    </th>

										<!--<td>

													<button 
                                                    onclick="supprimer('1')">Supprimer</button>
                                                    <script>
                                                        function supprimer(id){

                                                            const userConfirmed=confirm("Voulez-vous vraiment supprimer ?");
                                                            if (userConfirmed) {
                                                                window.location.href="ecole_del_pymt_per.php?id="+id;
                                                           }else{
                                                                window.location.href="ecole_rap_pyment_per.php";
                                                            }
                                                        }
														
														</script>
													
												 </td>-->

								<!--<th>
									
													
													<a href="delete_paiement_per.php?id=<?php echo $data['ref'];?>"><i class="fas fa-trash"></i></a>

													
												
											 </th>-->

						
							</tr>
							<?php $n++; } ?>              
				
            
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
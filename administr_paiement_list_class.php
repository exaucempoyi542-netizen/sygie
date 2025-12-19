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

</head>
<body>
<meta name="google-site-verification" content="61Y_HfR106npyJidVrc1etwPrytg8YwAkCb-Y34GL_M" />

<?php  
if (isset($_POST['valider'])) {
	// code...
$eleve=addslashes($_POST['eleve']);
/*$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);*/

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
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']); ?>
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
								<a href="administr_smenu_paiement.php">Menu paiement</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>

                            <li class="nav-item">
								<a href="administr_new_rech.php">Recherche</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>

                            <li class="nav-item">
								<a href="administr_new_paiement3.php">Recherche par classe</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"><?php echo utf8_decode($classe);?> <?php if ($section=="Aucune") {
									// code...
								} else{
									 echo $section;
								}?></i>
							</li>

							
							
						</ul>
					</div>
				
					                        <div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title">Total Elève:<b><span style="color: red;"> 
                                                
                                               							
                                                <?php $req_all_elev=$con->query("SELECT * FROM eleve  WHERE  ecole='$id_ecole' AND classe='$classe' AND annee='$annee_encours' AND cycle='$cycle' AND options='$section'");
                                             $nbr_elev=0;
                                             while ($data_all_eleve=$req_all_elev->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>		 <span>---M:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE sexe='M' AND classe='$classe' AND cycle='$cycle' AND options='$section' AND ecole='$id_ecole' AND annee='$annee_encours'  ");
                                             $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                         }
                                                         echo $nbr_elev_M;

                                                         ?> </span></b>

														<span>---F:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM eleve  WHERE sexe='F' AND classe='$classe' AND cycle='$cycle' AND options='$section' AND ecole='$id_ecole' AND annee='$annee_encours' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b>
														 
														
														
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

											<form method="POST" action="pdf/administr_eleve_list_class.php">
					
						
							<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
							<input name="classe" value="<?php echo $classe;?>" type="hidden">
								
							<input name="option" value="<?php echo $section;?>" type="hidden">
								
							
								
								
									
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
												<th scope="col">#</th>
                                                <th scope="col">Noms 
                                                </th>
                                                
											    <th scope="col">Photo</th>
                                                <th scope="col">ID/ Catégorie</th>
                                                <th scope="col">Arriere</th>
                                                	<th scope="col">Situation frais</th>
                                                
												<th scope="col" colspan="2">Action </th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classe' AND cycle='$cycle' AND options='$section' AND ecole='$id_ecole' AND annee='$annee_encours' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												$id_eleve=$data_all_users['id'];
                                                $categorie=$data_all_users['categorie'];
                                                $matricule=$data_all_users['id'];
											?>
											<tr>
												<td><?php echo $num;?></td>
                                                <td><?php echo $data_all_users['nom'];?> <?php echo $data_all_users['post'];?>  <?php echo $data_all_users['prenom'];?> <br>Sexe: <?php echo $data_all_users['sexe'];?></td>
												 <?php $req_photo=$con->query("SELECT * FROM photo WHERE id='$id_eleve' ");
					                    $data_photo=$req_photo->fetch_assoc(); 
					                    $photo_eleve=$data_photo['logo']??"Vide";
					
					                      ?>
                                                <td><a href="photo_eleve/<?php echo $photo_eleve;?>"><img src="photo_eleve/<?php echo $photo_eleve;?>" alt="" id="image" style="height:50px; width: 50px; border-radius: 50px;" ></a> </td>
										
                                                <td><?php echo $data_all_users['id'];?><br>Catégorie : <?php echo $data_all_users['categorie'];?> </td>

                                   		
												<td> No activé</td>
                                                								<?php  
							$req_frais=$con->query("SELECT * FROM frais WHERE categorie='$categorie' AND annee='$annee_encours' AND cycle='$cycle' AND section='$section'  AND classe='$classe' AND ecole='$id_ecole' ");
							$n=1;
							$data_frais=$req_frais->fetch_assoc();

							$premiere=addslashes($data_frais['premiere']??"Aucun frais");
							$deuxieme=addslashes($data_frais['deuxieme']??"Aucun frais");
							$troisieme=addslashes($data_frais['troisieme']??"Aucun frais");	

							$reqpremiere=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='premiere' AND matricule='$matricule' AND ecole='$id_ecole'");
					$total_premiere=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {
						// code...
						$total_premiere=$total_premiere+$paypremiere['montantpercu']??'0';
						if ($total_premiere==$premiere) {
							$rest1="Solde";
						}elseif ($total_premiere>$premiere) {
							$rest1="Excedent";
						}else {
							$rest1=$premiere-$total_premiere;
						}
						
					}
					$reqdeuxieme=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='deuxieme' AND matricule='$matricule'AND ecole='$id_ecole'");
					$total_deuxieme=0;
					while ($paydeuxieme=$reqdeuxieme->fetch_assoc()) {
						// code...
						$total_deuxieme=$total_deuxieme+$paydeuxieme['montantpercu']??'0';
						if ($total_deuxieme==$deuxieme) {
							$rest2="Solde";
						}elseif ($total_deuxieme>$deuxieme) {
							$rest2="Excedent";
						}else {
							$rest2=$deuxieme-$total_deuxieme;
						}
					}
					$reqtroisieme=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='troisieme' AND matricule='$matricule' AND ecole='$id_ecole'");
					$total_troisieme=0;
					while ($paytroisieme=$reqtroisieme->fetch_assoc()) {
						// code...
						$total_troisieme=$total_troisieme+$paytroisieme['montantpercu']??'0';
						if ($total_troisieme==$troisieme) {
							$rest3="Solde";
						}elseif ($total_troisieme>$troisieme) {
							$rest3="Excedent";
						}else {
							$rest3=$troisieme-$total_troisieme;
						}
					}
					$ttpay=$total_premiere+$total_deuxieme+$total_troisieme;
					$ttfrais=$premiere+$deuxieme+$troisieme;
					
					if ($ttpay==$ttfrais) {
						$restT="Solde";
					}elseif ($ttpay>$ttfrais) {
						$restT="Excedent";
					}else {
						$restT=$ttfrais-$ttpay;
					}
					?>



								<th>
                                    1ere Tranche(trimestre) : <?php echo $premiere;?>/<?php echo $total_premiere;?>/<?php echo $rest1;?> <br> 
									2e Tranche(trimestre): <?php echo $deuxieme;?>/<?php echo $total_deuxieme;?>/<?php echo $rest2;?> <br>
									3e Tranche(trimestre) : <?php echo $troisieme;?>/<?php echo $total_troisieme;?>/<?php echo $rest3;?> <br>
                
                                    
                                    Total frais: <?php echo $ttfrais;?>/<?php echo $ttpay;?>/<?php echo $restT;?> <br>
								</th>

							<td>



								<form method="POST" enctype="multipart/form-data" action="administr_add_frais.php">
								<input type="hidden" name="id" value="<?php echo $matricule; ?>">
								<input type="hidden" name="categorie" value="<?php echo $data['categorie']; ?>">

	
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Tranche(trimestre)</label>
		<div class="col-sm-12 col-md-10">
			<select name="tranche" class="form-control">
				<option value="premiere">Première</option>
				<option value="deuxieme">Deuxième</option>
				<option value="troisieme">Troisième</option>
			</select>
		</div>
	</div>
	<div class="form-group row">
			<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_categorie" value="Suivant">
										
										
									</div>
									
									
								</div>
			</div>
	
</form>



							</td>

												



								
												 
												
											</tr>
											<?php $num++; }  ?>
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
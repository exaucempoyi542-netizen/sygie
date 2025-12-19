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
require 'fonction.php';
$affectation=!empty($_GET['affectation']) ? trim($_GET['affectation']) : '';
$trimestre=!empty($_GET['trimestre']) ? trim($_GET['trimestre']) : '';
$option=!empty($_GET['option']) ? trim($_GET['option']) : '';
$cycle=!empty($_GET['cycle']) ? trim($_GET['cycle']) : '';
$section=!empty($_GET['section']) ? trim($_GET['section']) : '';
$classe=!empty($_GET['classe']) ? trim($_GET['classe']) : '';
$etat=!empty($_GET['etat']) ? trim($_GET['etat']) : '';
require("head_ecole.php");
	?>
<body>
		<?php
if (isset($_POST['ajouter'])) {
	
	$eleve=addslashes($_POST['eleve']);
	$premier_periode=addslashes($_POST['premier_periode']);
	$deuxieme_periode=addslashes($_POST['deuxieme_periode']);
	$examen=addslashes($_POST['examen']);
	$cours=addslashes($_POST['cours']);
	$enseignant=addslashes($_POST['enseignant']);
	$dat=date("Y-m-d");

	$points=getPtCours($cours);
	$points_exam=getPtCours($cours)*2;

	if ($points>$premier_periode && $points>$deuxieme_periode && $points_exam>$examen) {
			$release=$con->query("DELETE FROM $trimestre WHERE cours='$cours' AND eleve='$eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
    $req_insert=$con->query("INSERT INTO $trimestre(cours,eleve,enseignant,annee,premiere,deuxieme,examen,dat, ecole) VALUES ('$cours','$eleve','$enseignant','$annee_encours','$premier_periode', '$deuxieme_periode', '$examen', '$dat', '$id_ecole')");


   
echo "<script type='text/javascript'>
	swal(' ajouté !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
       


	}else{


		echo "<script type='text/javascript'>
	swal(' Tes points sont supérieurs à la moyenne !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
	}




    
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
			<div class="page-header">
						<h4 class="page-title">Ecole</h4>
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
								<a href="administr_smenu_deliberation.php">Delibération </a>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Grille <?php echo $trimestre;
								$periode1=0;
								$periode2=0;
								if ($trimestre=="premier_trimestre") {
									// code...
								$periode1=1;
								$periode2=2;
								}
								if ($trimestre=="deuxieme_trimestre") {
									// code...
								$periode1=3;
								$periode2=4;
								}
								if ($trimestre=="troisieme_trimestre") {
									// code...
								$periode1=5;
								$periode2=6;
								}
								if ($trimestre=="premier_semestre") {
									// code...
								$periode1=1;
								$periode2=2;
								}
								if ($trimestre=="deuxieme_semestre") {
									// code...
								$periode1=3;
								$periode2=4;
								}

							?> </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>		
<br><br>


<h4  style="color: blue;"   class="page-title">Grille <?php echo $trimestre;?> <br> 

CYCLE: <span style="color:brown;"> <?php echo $cycle; ?></span><br>
CLASSE: <span style="color:brown;"> <?php echo $classe; ?></span><br>

<?php
if ($etat=="semestre") {
	?>
		SECTION: <span style="color:brown;"> <?php echo $section; ?></span><br>
OPTION: <span style="color:brown;"> <?php echo $option; ?></span><br>
				
	// code...
	<?php
								
								}else{


								}
								?>

</h4>
   <hr>               
<div style="overflow-x:auto;">

	
			
<table class="table table-head-bg-primary mt-4" style="width: 800px;">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col"> </th>
												<th scope="col">Période  <?php echo $periode1; ?> </th>
												<th scope="col">Période <?php echo $periode2; ?></th>
												<th scope="col">Examen</th>
												<th scope="col">Action</th>	
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM affectation  WHERE id='$affectation'");
											$num=1;
											$data_all_users=$req_all_users->fetch_assoc();
												// code...
											$id_enseignant=addslashes($data_all_users['enseignant']);
												$cours_id=addslashes($data_all_users['cours']);
												$cycle=addslashes($data_all_users['cycle']);
												$classe=addslashes($data_all_users['classe']);
												$section=addslashes($data_all_users['section']);
												$req_cours=$con->query("SELECT * FROM cours WHERE id='$cours_id'");
												$data_cours=$req_cours->fetch_assoc();

												?>
												<tr>
												
												<td></td>
												<td><?php echo $data_cours['lib']??"";?></td>
												<td> <?php echo $data_cours['points']??"";?></td>
												<td> <?php echo $data_cours['points']??"";?></td>
												<td><?php echo (int)$data_cours['points']*2;?></td>
												

											</tr>
											<tr>
												<td></td>
												<td></td>
												<td></td>
												
												
												
												

											</tr>
												<?php
												$req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole' AND annee='$annee_encours' AND cycle='$cycle' AND section='$section' AND classe='$classe' AND options='$option' AND statut='on' ORDER BY nom ASC");
												while ($data_eleve=$req_eleve->fetch_assoc()) {
													// code...
													$id_eleve=addslashes($data_eleve['id']??"");
													$req_cote=$con->query("SELECT * FROM $trimestre WHERE cours='$cours_id' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
													$data_cote=$req_cote->fetch_assoc();
												
											?>
											<form method="POST" action="">
												<input type="hidden" name="cours" value="<?php echo $cours_id;?>">
												<input type="hidden" name="eleve" value="<?php echo $data_eleve['id']??"";?>">
												<input type="hidden" name="enseignant" value="<?php echo $id_enseignant;?>">

											<tr>
												
												<td><?php echo $num;?></td>
												<td><a href="bulletin/prebulletin_administr.php?eleve=<?php echo $data_eleve['id']??"";?>" title="Voir la grille"><?php echo $data_eleve['nom']??"";?> <br> <?php echo $data_eleve['post']??"";?></a></td>
												
												<td><input type="number" class="form-control" name="premier_periode" value="<?php echo $data_cote['premiere']??'0';?>" style="width: 92px;"> </td>
												<td><input type="number" class="form-control" name="deuxieme_periode" value="<?php echo $data_cote['deuxieme']??'0';?>"  style="width: 92px;"></td>
												<td><input type="number" value="<?php echo $data_cote['examen']??'0';?>" class="form-control" name="examen"  style="width: 92px;"></td>
												
												
													<td>
														<button class="btn btn-success" name="ajouter">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Ajouter
										</button>
													</td>

											</tr></form>
											<?php $num++; }  ?>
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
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
require('head_ecole.php');
$enseignant=addslashes($_GET['enseignant']);
$cycle=addslashes($_GET['cycle']);
$classe=addslashes($_GET['classe']);
$section=addslashes($_GET['section']);
$option=addslashes($_GET['options']);
	?>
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

if (isset($_POST['delete_one'])) {
	// code...
$enseignant=addslashes($_POST['enseignant']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);
$option=addslashes($_POST['option']);

	// code...
	$cours=addslashes($_POST['cours']);
	$release=$con->query("DELETE FROM affectation WHERE cours='$cours' AND annee='$annee_encours'");

   
echo "<script type='text/javascript'>
	swal(' Ajouté !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
}

if (isset($_POST['add_one'])) {
	// code...
$enseignant=addslashes($_POST['enseignant']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);
$option=addslashes($_POST['option']);

	// code...
	$cours=addslashes($_POST['cours']);
	$insert=$con->query("INSERT INTO affectation (cours, enseignant, cycle, classe, section, options,ecole, annee) VALUES('$cours', '$enseignant', '$cycle', '$classe', '$section', '$option','$id_ecole', '$annee_encours')");

   
echo "<script type='text/javascript'>
	swal(' Ajouté !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
}


if (isset($_POST['all_add'])) {
	// code...
	echo "<script type='text/javascript'>
	swal(' Ajouté !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
$enseignant=addslashes($_POST['enseignant']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);
$option=addslashes($_POST['option']);
$req_all=$con->query("SELECT * FROM cours  WHERE ecole='$id_ecole' AND cycle='$cycle' AND section='$section' AND classe='$classe' AND options='$option' ORDER BY lib ASC");
while ($data_all=$req_all->fetch_assoc()) {
	// code...
	$cours=addslashes($data_all['id']);
	$release=$con->query("DELETE FROM affectation WHERE cours='$cours' AND annee='$annee_encours'");
	$insert=$con->query("INSERT INTO affectation (cours, enseignant, cycle, classe, section, options,ecole, annee) VALUES('$cours', '$enseignant', '$cycle', '$classe', '$section', '$option','$id_ecole', '$annee_encours')");
}
   

}

if (isset($_POST['all_delete'])) {
	// code...
	echo "<script type='text/javascript'>
	swal(' Ajouté !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
$enseignant=addslashes($_POST['enseignant']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);
$option=addslashes($_POST['option']);

$req_all=$con->query("SELECT * FROM cours  WHERE ecole='$id_ecole' AND cycle='$cycle' AND section='$section' AND classe='$classe' AND options='$option' ORDER BY lib ASC");
while ($data_all=$req_all->fetch_assoc()) {
	// code...
	$cours=addslashes($data_all['id']);
	$release=$con->query("DELETE FROM affectation WHERE cours='$cours' AND annee='$annee_encours'");
	
}
   

}


?>
<div class="page-header">
						<h4 class="page-title"><?php echo $cycle;?></h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="ecole_affectation.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="administr_smenu_cours.php">Cours & cotation</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="administr_affectation.php">Affection cours</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>

							<li class="nav-item">
								<a href=""><?php echo $classe;?> <?php if ($section=="Aucune") {
									// code...
								} else{
									 echo $cycle;
								}?></a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
					<?php $req_ens=$con->query("SELECT * FROM enseignant WHERE id='$enseignant'");
					$data_ens=$req_ens->fetch_assoc();
					$nom=addslashes($data_ens['nom']);
					$post=addslashes($data_ens['post']);
					$prenom=addslashes($data_ens['prenom']);
					?>
				
					<h4  style="color: blue;"   class="page-title">AFFECTATION COURS ENSEIGNANT: <?php echo $nom." ".$post." ".$prenom;?> <br> 

CYCLE: <span style="color:brown;"> <?php echo $cycle; ?></span><br>
CLASSE: <span style="color:brown;"> <?php echo $classe; ?></span><br>


		SECTION: <span style="color:brown;"> <?php echo $section; ?></span><br>
OPTION: <span style="color:brown;"> <?php echo $option; ?></span><br>
				
	
	

</h4>
			

			
					<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
											<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Libellé </th>
												<th scope="col">Cycle   </th>
												<th scope="col">Classe   </th>
												<th scope="col">Section    </th>
												<th scope="col">Option   </th>
												<th scope="col">Nombre de points    </th>

												<form method="POST" action="">
													<input type="hidden" name="cycle" value="<?php echo $cycle;?>">
										<input type="hidden" name="classe" value="<?php echo $classe;?>">
										<input type="hidden" name="section" value="<?php echo $section;?>">
										<input type="hidden" name="option" value="<?php echo $option;?>">
										<input type="hidden" name="enseignant" value="<?php echo $enseignant;?>">
												<th scope="col">	<button class="btn btn-success" name="all_add">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Tous les cours
										</button> </form></th>
												<form method="POST" action="">
													<input type="hidden" name="cycle" value="<?php echo $cycle;?>">
										<input type="hidden" name="classe" value="<?php echo $classe;?>">
										<input type="hidden" name="section" value="<?php echo $section;?>">
										<input type="hidden" name="option" value="<?php echo $option;?>">
										<input type="hidden" name="enseignant" value="<?php echo $enseignant;?>">
												<th scope="col">
													
													<button class="btn btn-success" name="all_delete">
											<span class="btn-label">
												<i class="fa fa-trash"></i>
											</span>
											Tous les cours
										</button></form>
												</th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM cours  WHERE ecole='$id_ecole' AND cycle='$cycle' AND section='$section' AND options='$option' AND classe='$classe' ORDER BY lib ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
												$cours_id=addslashes($data_all_users['id']);
											?>

											<tr>
												
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['lib'];?> </td>
												<td><?php echo $data_all_users['cycle'];?> </td>
												<td><?php echo $data_all_users['classe'];?> </td>
												<td><?php echo $data_all_users['section'];?> </td>
												<td><?php echo $data_all_users['options'];?> </td>
												<input type="hidden" name="option" value="<?php echo $option;?>">
												<td><?php echo $data_all_users['points'];?> </td>
												
													<?php $reqv=$con->query("SELECT * FROM affectation WHERE cours='$cours_id'");
													$data_v=$reqv->fetch_assoc();
													if (isset($data_v['id'])) {
													 	// code...
													  ?>
													 <td></td>
										<td>

											<form method="POST" action="">
													<input type="hidden" name="cycle" value="<?php echo $cycle;?>">
										<input type="hidden" name="classe" value="<?php echo $classe;?>">
										<input type="hidden" name="section" value="<?php echo $section;?>">
										<input type="hidden" name="option" value="<?php echo $option;?>">
										<input type="hidden" name="enseignant" value="<?php echo $enseignant;?>">
										<input type="hidden" name="cours" value="<?php echo $cours_id;?>">

										<button class="btn btn-warning" name="delete_one">
											<span class="btn-label">
												<i class="fa fa-trash"></i>
											</span>
											Supprimer
										</button>

												</form>		
													
												 </td>
										<?php } else{   ?>
											


												 <td>

												 	<form method="POST" action="">
													<input type="hidden" name="cycle" value="<?php echo $cycle;?>">
										<input type="hidden" name="classe" value="<?php echo $classe;?>">
										<input type="hidden" name="section" value="<?php echo $section;?>">
										<input type="hidden" name="option" value="<?php echo $option;?>">
										<input type="hidden" name="enseignant" value="<?php echo $enseignant;?>">
										<input type="hidden" name="cours" value="<?php echo $cours_id;?>">
														<button class="btn btn-success" name="add_one">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Ajouter
										</button>
									</form>
										</td>
										<td></td>

												 <?php }  ?>
												 <!--<td>
													
														<a href="admin_change_state.php?statut=on&users=<?php echo $data_all_users['lib'];?>"><i class="fas fa-edit"></i></a>

														
													
												 </td>-->

											</tr>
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
	<!--annonce adsens -->

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874"
     crossorigin="anonymous"></script>
<!-- SYGIE 
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-4214754254543874"
     data-ad-slot="1894645601"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>-->
</body>
</html>
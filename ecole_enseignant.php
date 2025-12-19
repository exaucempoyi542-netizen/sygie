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
require("head_ecole.php");
	?>
<body>
	<?php
if (isset($_POST['btn'])) {
	// code...
	$nom=addslashes($_POST['nom']);
	$id=substr($nom, 0,3).date("is");
	$id_majuscule=strtoupper($id);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lienais=addslashes($_POST['lienais']);
	$datnais=addslashes($_POST['datnais']);
	$dat=date("Y-m-d");
	$pswrd="1234";
	$req_eleve=$con->query ("SELECT * FROM enseignant WHERE nom='$nom' AND post='$post' AND prenom='$prenom' AND ecole='$id_ecole' AND sexe='$sexe' AND lienais='$lienais' AND datnais='$datnais'");
$data_eleve=$req_eleve->fetch_assoc();
if (isset($data_eleve['datnais'])) {
	
	echo "<script type='text/javascript'>
	swal(' Enseignant '.$nom.' existe déjà dans cette école !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
}else{
	$req_insert_user=$con->query("INSERT INTO users VALUES ('$id_majuscule', '$pswrd', 'enseignant')");
    $req_insert=$con->query("INSERT INTO enseignant VALUES ('$id_majuscule','$nom','$post','$prenom','$sexe','$lienais','$datnais','$id_ecole','$dat', 'on')");


   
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
       

}   
}
?>	
<?php  
if (isset($_POST['valider'])) {
	// code...
$enseignant=addslashes($_POST['enseignant']);


	// code...
	$insert=$con->query("UPDATE enseignant SET statut='on' WHERE id='$enseignant'");

   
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
$enseignant=addslashes($_POST['enseignant']);

	// code...
	$insert=$con->query("UPDATE enseignant SET statut='off' WHERE id='$enseignant'");

   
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

<div class="page-header">
						<h4 class="page-title">Enseignant</h4>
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
								<a href="ecole_smenu_enseignant.php">Menu enseignant </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Enseignant </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
					<form method="POST" action="">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
											<div class="form-group">
												<label for="email2">Nom</label>
												<input type="text" class="form-control"  placeholder="" name="nom" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Post-nom</label>
												<input type="text" class="form-control"  placeholder="" name="post" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Prénom</label>
												<input type="text" class="form-control"  placeholder="" name="prenom" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Sexe</label>
												<select class="form-control" name="sexe">
													<option value="M">M</option>
													<option value="F">F</option>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Lieu de naissance </label>
												<input type="text" class="form-control"  placeholder="" name="lienais" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Date de naissance </label>
												<input type="date" class="form-control"  placeholder="" name="datnais" required>
												
											</div>
											
												
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter </button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='ecole.php'">Annuler</button>
								</div>
							</div>
						</div>
					</div>
</form>
										
	<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Noms </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th style="text-align:center;" scope="col" colspan="5">Actions </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM enseignant  WHERE ecole='$id_ecole' ORDER BY nom ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?><br><?php echo $data_all_users['post'];?><br><?php echo $data_all_users['prenom'];?> </td>
												
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
												
												<td>
													
														<a onclick="javascript:confirm('voulez-vous supprimer?');"   href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=enseignant&return=ecole_enseignant"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												  <td>
													
														<a title="Connexion " href="admin_change_session.php?user=<?php echo $data_all_users['id'];?>&session=enseignant"><i class="fas fa-user"></i></a>

														
													
												 </td>
												 
							<td>



								<form method="GET" enctype="multipart/form-data" action="ecole_enseignant_info.php">
								<input type="hidden" name="id" value="<?php echo $data_all_users['id']; ?>">
								
	

	<div class="form-group row">
			<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_categorie" value="Editer profil">
										
										
									</div>
									
									
								</div>
			</div>
	
</form></td> <td>


									<form method="GET" action="ecole_enseignant_info_profil.php">
									<input type="hidden" name="id" value="<?php echo $data_all_users['id']; ?>">
										<button class="btn btn-warning" name="invalider">
											<span class="btn-label">
												<i class="fas fa-eye-slash"></i>
											</span>
											Voir profil
										</button>

												</form>	



							</td>
												 <?php  if ($data_all_users['statut']=='on') {
													 	// code...
													  ?>
													 
										<td>

											<form method="POST" action="">
													<input type="hidden" name="enseignant" value="<?php echo $data_all_users['id'];?>">
										

										<button class="btn btn-warning" name="invalider">
											<span class="btn-label">
												<i class="fas fa-eye-slash"></i>
											</span>
											Invalider
										</button>

												</form>		
													
												 </td>
										<?php } else{   ?>
											


												 <td>

												 	<form method="POST" action="">
													<input type="hidden" name="enseignant" value="<?php echo $data_all_users['id'];?>">
										
														<button class="btn btn-success" name="valider">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Valider
										</button>
									</form>
										</td>
										
										<?php }  ?>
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
	<!--annonce adsens 

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874"
     crossorigin="anonymous"></script>

<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-4214754254543874"
     data-ad-slot="1894645601"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
SYGIE -->
</body>
</html>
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
$id_cours=!empty($_GET['idcours']) ? trim($_GET['idcours']) : '';

	?>
<body>
	<?php
if (isset($_POST['btn'])) {
	// code...
	$lib=addslashes($_POST['lib']);
	$section=addslashes($_POST['section']);
	$classe=addslashes($_POST['classe']);
	$cycle=addslashes($_POST['cycle']);
	$option=addslashes($_POST['options']);
	$points=addslashes($_POST['points']);
	$domaine=addslashes($_POST['domaine']);
    $req_insert=$con->query("UPDATE cours SET lib='$lib', cycle='$cycle', classe='$classe', section='$section',options='$option', points='$points',domaine='$domaine' WHERE id='$id_cours'");


   
echo "<script type='text/javascript'>
	swal(' Cours ".$lib." Modifier !', {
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
						<h4 class="page-title">Cours</h4>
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
								<a href="ecole_smenu_cours.php">Menu cours </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="ecole_smenu_liste_cours_all.php">Liste cours </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="ecole_cours_liste.php">Liste selectionner </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<?php $req=$con->query("SELECT * FROM cours WHERE id='$id_cours'");
                            $req_cours=$req->fetch_assoc();
                            ?>
                            <li class="nav-item">
								<a href="">Modifier Cours:  <?php echo $req_cours['lib'];?> </a>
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
												<label for="email2">Libellé</label>
												<input type="text" value="<?php echo $req_cours['lib'];?>" class="form-control" id="lib" placeholder="Mathématiques" name="lib" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Nombre de points </label>
												<input type="number" value="<?php echo $req_cours['points'];?>" class="form-control" id="points" placeholder="" name="points" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Domaine du cours</label>
												<select class="form-control" name="domaine">
													<option value="<?php echo $req_cours['domaine'];?>"><?php echo $req_cours['domaine'];?></option>
													<?php $req=$con->query("SELECT * FROM domaine WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['id'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Cycle </label>
												<select class="form-control" name="cycle">
                                                <option value="<?php echo $req_cours['cycle'];?>"><?php echo $req_cours['cycle'];?></option>
													
													<?php $req=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Classe </label>
												<select class="form-control" name="classe">
                                                <option value="<?php echo $req_cours['classe'];?>"><?php echo $req_cours['classe'];?></option>
													
													<?php $req=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?> / <?php echo $data['cycle'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Section </label>
												<select class="form-control" name="section">
                                                <option value="<?php echo $req_cours['section'];?>"><?php echo $req_cours['section'];?></option>
													
													<?php $req=$con->query("SELECT * FROM section WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Option </label>
												<select class="form-control" name="options">
												<option value="<?php echo $req_cours['options'];?>"><?php echo $req_cours['options'];?></option>
													
													<?php $req=$con->query("SELECT * FROM options WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
												
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Modifier </button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='ecole_cours_liste.php'">Voir liste</button>
								</div>
							</div>
						</div>
					</div>
</form>

					
					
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

<iframe src="publicite_body.html" style="width:50%; height:70px;">

</body>
</html>
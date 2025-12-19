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
require("head_ecole.php");
require 'fonction.php';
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





<div class="page-header">
						<h4 class="page-title">Cours</h4>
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
								<a href="administr_smenu_cours.php">Menu cours </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="administr_cours_liste_valide.php">Liste cours all </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow">Editer un cours</i>
							</li>
							
						</ul>
					</div>
                    <h4  style="color: blue;"   class="page-title">MODIFIER LE COURS


</h4>     
<?php $id=$_GET['id'];

if (isset($_POST['btn'])) {
	$lib=addslashes($_POST['lib']);
	$point=addslashes($_POST['point']);
	$req=$con->query("UPDATE cours SET lib='$lib', points='$point' WHERE id='$id'");
	echo "<script>
	
	window.location.href='administr_cours_liste_valide.php';
	</script>";
}

 ?>

	 <h4 class="card-title">Sélectionner </h4>
					
					<div class="row">
						<div class="col-md-12">
							<form method="POST" action="">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
                                       
                                           
											<div class="form-group">
												<label for="email2">Libellé du cours</label>
												<input type="text" name="lib" value="<?php echo getCours($id); ?>" class="form-control" required>
											
												
											</div>

											<div class="form-group">
												<label for="email2">Points du cours</label>
												<input type="number" name="point" value="<?php echo getPoints($id); ?>" class="form-control" required>
											
												
											</div>

											<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="btn" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Modifier</button>
								</div>


											

												
											

											
                                            
                                            
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<!--<button style="margin-right: 25px;"  name="rec" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Rechercher </button>-->
									</div>
							</div>
							</form>
						</div>

<div class="col-md-12">


</div>



					</div>


<div style="overflow-x:auto;" id="table_cours">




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

<!--<iframe src="publicite_body.html" style="width:50%; height:70px;">-->

</body>
</html>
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
$enseignant=addslashes($_POST['enseignant']);
$dat=date("Y-m-d");
$hdepart=addslashes($_POST['heure_depart']);

	// code...
	$update=$con->query("UPDATE presence_admin SET heure_depart='$hdepart' , dat='$dat' WHERE matricule='$enseignant' ");

   
echo "<script type='text/javascript'>
	swal(' Modifié !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
header("location: ecole_pres_admin_depart.php?");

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
						<h4 class="page-title">Présence</h4>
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
								<a href="ecole_smenu_pres_admin.php">Heure départ</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Administratif</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                    <div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;">PRESTATION ENSEIGNANT HEURE DEPART</span><br><hr>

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
					                   
						
								
							
								
								
									
									<!--<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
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
								<th scope="col">Jour</th>
								<th scope="col">Noms</th>
								<th scope="col">Sexe</th>
                                <th scope="col">Etat</th>
                                <th scope="col">Heure arrivée</th>
                                <th scope="col">Heure départ</th>
								
								<th scope="col">Action</th>
								
							</tr>
										</thead>
										<tbody>
											
					
							<?php  
							
                            $dat=date("Y-m-d");
                            $harriv=date("H:i:s");
                            $jour=date("D");
                            $mois=date("m");
							$req=$con->query("SELECT * FROM presence_admin WHERE ecole='$id_ecole' AND statut='Présent' AND dat='$dat' ORDER BY heure_arriv ASC");
							
							while ($data=$req->fetch_assoc()) {
								// code...
								$heure_arriv=addslashes($data['heure_arriv']);
								$jour_pres=addslashes($data['jour']);
							
								$statut=addslashes($data['statut']??"");
								$id_admin=addslashes($data['matricule']??"");
								

                            
							?>
                           <?php 
                            $dat=date("Y-m-d");
                            $hdepart=date("H:i:s");
                            $jour=date("D");
                            $mois=date("m");

                                        $req_ens=$con->query("SELECT * FROM administratif WHERE id='$id_admin'");
                                        $n=1;
						$data_enseign=$req_ens->fetch_assoc();
								// code...
								
								$id_admin=addslashes($data_enseign['id']??"");

								?>

							<tr>
								<th><?php echo $n; ?> </th>
								
								
                                <th><?php echo $jour_pres; ?> </th>
								
								<th>

                                <?php
                                echo $data_enseign['nom']??""; ?> <?php echo $data_enseign['post']??""; ?> <?php echo $data_enseign['prenom']??""; ?> 
									</th>
									<th><?php echo $data_enseign['sexe']; ?> 
									</th>
                                    <th><?php echo $statut; ?> 
									</th>
                                    <th><?php echo $heure_arriv; ?> 
									</th>
                                    <th><?php echo $hdepart; ?> 
									</th> 
													 
										<th>

											<form method="POST" action="">
													<input type="hidden" name="enseignant" value="<?php echo $id_admin;?>">
										<input name="heure_depart" value="<?php echo $hdepart;?>" type="hidden">
							
							           
                                       <br>

                                        <div class="input-group mb-0">
										<button class="btn btn-warning" name="btn">
											<span class="btn-label">
												<i class="fas fa-eye-slash"></i>
											</span>
											Signer heure départ
										</button>
                                        </div>
												</form>		
													
												 </th>
										


							</tr>
							<?php $n++; } ?>
						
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
	<iframe src="publicite_body.html" style="width:100%; height:70px;">

</body>
</html>
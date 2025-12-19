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
if (isset($_POST['enregistrer'])) {
	$id=addslashes($_POST['id']);
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lienais=addslashes($_POST['lienais']);
	$datnais=addslashes($_POST['datnais']);
	$dat=date("Y-m-d");
	$option=addslashes($_POST['options']);
/*	
$req_eleve=$con->query("SELECT * FROM fichexetat WHERE id='$id' ");
$data_eleve=$req_eleve->fetch_assoc();
if (isset($data_eleve['datnais'])) {
	
	echo "<script type='text/javascript'>
	swal(' Eleve existe déjà dans cette école !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
}else{*/



	 $req_insert=$con->query("INSERT INTO fichexetat VALUES ('$id','$nom','$post','$prenom','$sexe','$lienais','$datnais','$option','$id_ecole', '$annee_encours', 'on', 'off','off','$dat')");


   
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
       
//}
//header("location: ecole_exetat_new_E01.php?option=$option");
   
}

if (isset($_POST['valider'])) {
	// code...
	$id=addslashes($_POST['id']);
	$option=addslashes($_POST['options']);
	

	// code...
	$insert=$con->query("UPDATE fichexetat SET statut_ecole='on' WHERE id='$id'");

   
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
	$id=addslashes($_POST['id']);
	$option=addslashes($_POST['options']);
	
	// code...
	$insert=$con->query("UPDATE fichexetat SET statut_ecole='off' WHERE id='$id'");

   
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
<?php 
$option=addslashes($_GET['option']);
 ?>
<div class="page-header">
						<h4 class="page-title">EXETAT</h4>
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
								<a href="ecole_exetat_E01_option.php">Candidat</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							<li class="nav-item">
								<a href=""><?php echo $option;?></a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
					<div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title">Candidat <?php echo $option;?>:<b><span style="color: red;"> 
                                                
                                               							
                                                <?php $req_all_elev=$con->query("SELECT * FROM eleve  WHERE  ecole='$id_ecole' AND options='$option' AND annee='$annee_encours'");
                                             $nbr_elev=0;
                                             while ($data_all_eleve=$req_all_elev->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>		 <span>---G:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE sexe='M' AND options='$option' AND annee='$annee_encours'AND ecole='$id_ecole' AND annee='$annee_encours'  ");
                                             $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                         }
                                                         echo $nbr_elev_M;

                                                         ?> </span></b>

														<span>---F:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM eleve  WHERE sexe='F' AND options='$option' AND annee='$annee_encours' AND ecole='$id_ecole' AND annee='$annee_encours' ");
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

											<form method="POST" action="rapport/rap_liste_eleve_classe.php">
					
						
							<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
							<input name="classe" value="<?php echo $classe;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">
								
							
								
								
									
									<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-print"></i>
											</span>Voir liste</button>
									<!--<button class="btn btn-info btn-border btn-round btn-sm mr-2" onclick="javascript:window.location.href=''"><i class="fa fa-pencil">Exporter</i></button>
														-->
				</form>



										</div>
									</div>
								</div>
								</div>
								<h4  style="color: blue;"   class="page-title">Ajouter Finaliste 4ème <?php echo $option;?> </h4>
                  
		
					<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">ID</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">Statut ecole</th>
												<th scope="col">Selectionner</th>
												<th style="text-align: center;" scope="col" >Souche</th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE options='$option' AND ecole='$id_ecole' AND annee='$annee_encours' AND  statut='on' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												
												$id_eleve=$data_all_users['id'];
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['id'];?> </td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												
												   

												 <?php 
												 $req=$con->query("SELECT * FROM fichexetat WHERE id='$id_eleve'");
												 $data=$req->fetch_assoc();

												 
												 if ($data['statut_ecole']=='on') {
													 	// code...
													  ?>
													 
										<td>

											<form method="POST" action="">
											<input type="hidden" name="options" value="<?php echo $data_all_users['options'];?>">
										
										<input type="hidden" name="id" value="<?php echo $data['id'];?>">
										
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
													 <input type="hidden" name="options" value="<?php echo $data_all_users['options'];?>">
										
										<input type="hidden" name="id" value="<?php echo $data_all_users['id'];?>">
											<button class="btn btn-success" name="valider">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Valider
										</button>
									</form>
										</td>
										
										<?php }  ?>
										<td> <form method="POST" action="">
													<input type="hidden" name="nom" value="<?php echo $data_all_users['nom'];?>">
													<input type="hidden" name="post" value="<?php echo $data_all_users['post'];?>">
										
										<input type="hidden" name="prenom" value="<?php echo $data_all_users['prenom'];?>">
										<input type="hidden" name="sexe" value="<?php echo $data_all_users['sexe'];?>">
										<input type="hidden" name="lienais" value="<?php echo $data_all_users['lienais'];?>">
										<input type="hidden" name="options" value="<?php echo $data_all_users['options'];?>">
										<input type="hidden" name="datnais" value="<?php echo $data_all_users['datnais'];?>">
										
										<input type="hidden" name="id" value="<?php echo $data_all_users['id'];?>">
														<button class="btn btn-success" name="enregistrer">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Ajouter
										</button>
									</form> </td>
												<td> <form method="POST" action="ecole_eleve_info.php">
													<input type="hidden" name="cycle" value="<?php echo $cycle;?>">
										<input type="hidden" name="classe" value="<?php echo $classe;?>">
										<input type="hidden" name="section" value="<?php echo $section;?>">
										<input type="hidden" name="enseignant" value="<?php echo $enseignant;?>">
										<input type="hidden" name="id" value="<?php echo $data_all_users['id'];?>">
														<button class="btn btn-success" name="valider">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Voir souche (E02)
										</button>
									</form> </td>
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
	<!--annonce adsens -->

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874"
     crossorigin="anonymous"></script>
<!-- SYGIE -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-4214754254543874"
     data-ad-slot="1894645601"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
</body>
</html>
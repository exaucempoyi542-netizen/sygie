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
if (isset($_POST['valider'])) {
	// code...
$eleve=addslashes($_POST['eleve']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);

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
$option=addslashes($_POST['option']);
 ?>
<div class="page-header">
						<h4 class="page-title"><?php echo $annee_encours;?></h4>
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
								<a href="ecole_exetat_E01_liste.php">Liste</a>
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
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;">LISTE CANDIDAT EXETAT </span><br><hr>
Cycle: <span style="color:brown;">HUMANITE</span><br>
Classe:<span style="color:brown;">4 H</span><br>
Option:<span style="color:brown;"><?php echo $option; ?></span><br>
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

											<form method="POST" action="rapport/ecole_exetat_E01.php">
					
						
							<input name="option" value="<?php echo $option;?>" type="hidden">
								
							
								
								<b><span style="color:blue"> Candidat valider</span></b><br>
									
											Total: 
											<?php $req_all_elev=$con->query("SELECT * FROM fichexetat  WHERE  ecole='$id_ecole' AND options='$option' AND annee='$annee_encours' AND statut_ecole='Valide'");
                                             $nbr_elev=0;
                                             while ($data_all_eleve=$req_all_elev->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>
														 <br>
														 <span>G:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM fichexetat  WHERE sexe='M' AND options='$option' AND annee='$annee_encours'AND ecole='$id_ecole' AND annee='$annee_encours' AND statut_ecole='Valide' ");
                                             $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                         }
                                                         echo $nbr_elev_M;

                                                         ?> </span></b>

														<span><br>F:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM fichexetat  WHERE sexe='F' AND options='$option' AND annee='$annee_encours' AND ecole='$id_ecole' AND annee='$annee_encours' AND statut_ecole='Valide' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b><br>
														 <button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-print"></i>
											</span> Imprimer</button><br>
									
														 
														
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
                                                <th scope="col">ID</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">Inspecteur   </th>
                                                <th scope="col">IPP   </th>

												<th style="text-align: center;" scope="col" colspan="2">Actions </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM fichexetat  WHERE options='$option' AND statut_ecole='Valide' AND ecole='$id_ecole' AND annee='$annee_encours' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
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
                                                <td><?php echo $data_all_users['statut_pool'];?> </td>
												<td><?php echo $data_all_users['statut_ipp'];?> </td>
												
												  <td>
													
														<a title="Connexion " href="admin_change_session.php?user=<?php echo $data_all_users['id'];?>&session=eleve"><i class="fas fa-user"></i></a>

														
													
												 </td>
												 <td>

										<form method="POST" action="">
													<input type="hidden" name="eleve" value="<?php echo $mtr;?>">
										<input type="hidden" name="statut" value="Malade">
										<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
							<input name="classe" value="<?php echo $classe;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">

										<button  class="btn btn-danger" name="bt">
											<span class="btn-label">
												<i class="fas fa-eye-slash"></i>
											</span>
											Voir souche
										</button>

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
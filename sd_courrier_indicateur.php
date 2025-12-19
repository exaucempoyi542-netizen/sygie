<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>SYGIE</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="assets/img/grise.jpg"/>

	<!-- Fonts and icons -->
	<script src="assets/js/plugin/webfont/webfont.min.js"></script>
	
<?php 
require("base.php");
require("variable.php");
require("variable_agent.php");
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
?>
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
	<?php
		/*$req_tr=$con->query("SELECT * info_agent WHERE id='$id_agent'");
							$data_sel=$req_tr->fetch_assoc();
							$pere=$data_sel['nom_pere']??"";
							$mere=$data_sel['nom_mere']??"";
							$prov=$data_sel['prov_origine']??"";
							$territoire=$data_sel	*/

if (isset($_POST['btn_famille'])) {
	
	$id=addslashes($_POST["id"]);
	$conjoint=addslashes($_POST["conjoint"]);
		
		$ets=addslashes($_POST["type_ets"]);

		$id_ets=addslashes($_POST["id_sd"]);

        $photo=$_FILES['photo'];
        $nomOrigine=$_FILES['photo']['name'];
        $nomDestination=date("Ydmhs").$nomOrigine;
        $repertoireDestination=dirname(__FILE__)."/photo_conjoint/";
        $result=move_uploaded_file($_FILES["photo"]["tmp_name"],$repertoireDestination.$nomDestination);

        $acte=$_FILES['acte'];
        $nomOrigineacte=$_FILES['acte']['name'];
        $nomDestinationacte=date("Ydmhs").$nomOrigineacte;
        $repertoireDestinationacte=dirname(__FILE__)."/acte_conjoint/";
        $resultacte=move_uploaded_file($_FILES["acte"]["tmp_name"],$repertoireDestinationacte.$nomDestinationacte);


		$reqtr=$con->query("TRUNCATE TABLE agent_conjoint WHERE id='$id'");
		//$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
		$req_insert=$con->query("INSERT INTO agent_conjoint  VALUES ('$id', '$conjoint','$nomDestination','$nomDestinationacte', '$ets', '$id_ets')");
    
	//$req_insert=$con->query("INSERT INTO info_agent (nom_pere, nom_mere, prov_origine, territoire_origine, secteur, adresse, tel, mail, situation_paie, ets, id_ets)  VALUES ('$id_agent', '$pere','$mere','$prov', '$territoire', '$secteur', '$adresse', '$tel', '$mail', '$paie', '$ets', '$id_ets')");
      
      //$req_insert=$con->query("UPDATE info_agent  SET nom_pere='$pere', nom_mere='$mere', prov_origine='$prov', territoire_origine='$territoire', secteur='$secteur', adresse='$adresse', tel='$tel', mail='$mail', situation_paie='$paie', ets='$ets', id_ets='$id_ets' WHERE id='$id_agent'");
      //header("location: sd_agent_info.php");
   
echo "<script type='text/javascript'>
	swal(' conjoint modifié !', {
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
					<img src="assets/img/logo.png" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">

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


						

<?php require("sd_raccourci_agent.php"); ?>
					
					



						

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

<?php require("menu_agent_sd.php"); ?>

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
						<h4 class="page-title">Courrier</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="agent.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="sd_menu_ind_courrier.php">Indicateur</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Indicateur entrant</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
			
						</ul>
					</div>
                          <br><br>
					

						
<h4 class="page-title"> Courrier entrant SD: <?php echo $libelle_sd;?></h4>
<?php $req_enfant=$con->query("SELECT * FROM agent_enfant WHERE id_agent='$id' ");
					$data_enfant=$req_enfant->fetch_assoc(); 
					
                    if (isset($_POST['btn_comm'])) {
	
                        $exp=addslashes($_POST["exp"]);
                        $ref=addslashes($_POST["ref"]);
						$objet=addslashes($_POST["objet"]);
                        $obs=addslashes($_POST["obs"]);
                       
						$dat=date("Y-m-s");
						$ets=addslashes($_POST["type_ets"]);
						$id_ets=addslashes($_POST["id_sd"]);
						
                        $fichier=$_FILES['fichier'];
                        $nomOrigine=$_FILES['fichier']['name'];
                        $nomDestination=date("Ydmhs").$nomOrigine;
                        $repertoireDestination=dirname(__FILE__)."/doc_courrier/";
                        $result_acte=move_uploaded_file($_FILES["fichier"]["tmp_name"],$repertoireDestination.$nomDestination);
                       // $reqtr=$con->query("TRUNCATE TABLE photo_agent WHERE id='$id_agent'");
                          //$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
						  $req_v=$con->query("SELECT * FROM ind_cour WHERE reference='$ref' AND id_ets='$id_ets' AND type_cour='Courier_entrant' ");
						  $data_v=$req_v->fetch_assoc(); 
			  
						  if (isset($data_v['reference'])) {
                            echo "<script type='text/javascript'>
					  swal(' ce courrier existe déjà!', {
										  icon : 'success',
										  buttons: {        			
											  confirm: {
												  className : 'btn btn-success'
											  }
										  },
									  });
				  
				  </script>"; 
                          }else{
                          $req_insert=$con->query("INSERT INTO ind_cour (type_cour, expediteur, reference, objet, observation, fichier, dat, users, ets, id_ets, statut)  VALUES ('Courier_entrant','$exp', '$ref','$objet','$obs', '$nomDestination', '$dat', '$id_agent', '$ets', '$id_ets', 'non_archivé')");
                      //header("location: ../ecole_info.php");
					  echo "<script type='text/javascript'>
					  swal(' Courrier entrant enregistrer !', {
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

<form method="POST" action="" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"> </div>
								</div>
								<div class="card-body">
									<div class="row">
										
                                    <div class="col-12 col-md-8">
										<input type="hidden" name="type_ets" value="sous_division" ?>
										<input type="hidden" name="id_sd" value="<?php echo $libelle_sd;?>" ?>
										<input type="hidden" name="id" value="<?php echo $id_agent;?>" ?>
										<!--<input type="hidden" name="destination" value="agent_tous" ?>-->
										

											<!--<div class="form-group">
												<label for="email2">Catégorie communication</label>
												<select class="form-control" name="cat_comm">
													
													<?php $req=$con->query("SELECT * FROM cat_comm	 WHERE id_ets='$libelle_sd'");
                                                   while ($data_element_scol=$req->fetch_assoc()){

                                                    ?>
                                                  

													<option value="<?php echo $data_element_scol['lib'];?>">
                                                    <?php echo $data_element_scol['lib'];?>
													</option>
                                                <?php } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Choisir la destination/service</label>
												<select class="form-control" name="destination">
													<option value="agent_tous">Pour tous les agents</option>
													<?php $req=$con->query("SELECT * FROM servic	 WHERE ets='$libelle_sd'");
                                                   while ($data_element_scol=$req->fetch_assoc()){

                                                    ?>
                                                  

													<option value="<?php echo $data_element_scol['lib'];?>">
                                                    <?php echo $data_element_scol['lib'];?>
													</option>
                                                <?php } ?>
												</select>
												
												
											</div>-->

											<div class="form-group">
												<label for="email2">Expéditeur</label>
												<input type="text"   class="form-control" name="exp" required>
												
											</div>
                                            <div class="form-group">
												<label for="email2">N° Réference</label>
												<input type="text"   class="form-control" name="ref" required>
												
											</div>

											<div class="form-group">
												<label for="password">Objet</label>
												<textarea     class="form-control" name="objet"  required></textarea>
												
											</div>
                                            <div class="form-group">
												<label for="password">Observation</label>
												<textarea     class="form-control" name="obs"  ></textarea>
												
											</div>

											
											
											<div class="col-12 col-md-8">

                                            	<div class="form-group">
													<label for="exampleFormControlFile1">Joindre le fichier (courrier)</label>
													<input type="file" class="form-control-file" id="fichier"    name="fichier">
												</div>
											</div>
										
										
								
								<div class="card-action">
									
									<button  class="btn btn-success" name="btn_comm">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Enregistrer
										</button>
										<!--<button class="btn btn-danger" onclick="javascript:window.location.href='delete_agent_enfant.php?id=<?php echo $id;?>'">Supprimer et créer</button>
												   -->
								</div>
							</div>
						</div>
					</div>
				</div>
</form>


<div class="col-12 col-md-8">
<h4 class="page-title">Liste courrier entrant</h4>
<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Expéditeur </th>
                                                <th scope="col">Réference courrier </th>
												<th scope="col">N°Réf Enregistré</th>
												<th scope="col">Objet </th>
												
												<th scope="col">Fichier </th>
												<th scope="col">Date </th>
												<th scope="col">Agent reception </th>
                                                <th scope="col">Statut </th>
												<th scope="col">Observation </th>
												<th scope="col" >Action</th>
											</tr>
										</thead>
										<tbody>
                                        <?php  
															$req_serv=$con->query("SELECT * FROM servic WHERE ets='$libelle_sd'");
																$data_serv=$req_serv->fetch_assoc();
																$lib_serv=$data_serv['lib']??"";
											$req_all_comm=$con->query("SELECT * FROM ind_cour WHERE  id_ets='$libelle_sd' AND type_cour='Courier_entrant'  ORDER BY id DESC");
											$num=1;
											while ($data_all_comm=$req_all_comm->fetch_assoc()) {
                                                $id_comm=$data_all_comm['users'];
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_comm['expediteur']??"";?> </td>
												<td><?php echo $data_all_comm['reference']??"";?> </td>
												<td><?php echo $data_all_comm['ref_courrier']??"";?><br><br><a href="sd_courrier_ref_entrant.php?id=<?php echo $data_all_comm['id'];?>"><i class="fas fa-edit"></i> Génerer N° enregistrement</a><br>
												</td>
												<td><?php echo $data_all_comm['objet']??"";?> </td>
							
												<td><a href="doc_courrier/<?php echo $data_all_comm['fichier']??"";?>">Voir le fichier </a> </td>
												<td><?php echo $data_all_comm['dat'];?> </td>
															<?php $req=$con->query("SELECT * FROM agent WHERE id='$id_comm'");
																$data_comm=$req->fetch_assoc();
																$nom=$data_comm['nom']??"";
																$post=$data_comm['post_nom']??"";
																$prenom=$data_comm['prenom']??"";
												?>
                                                 <td><?php echo $nom." ".$post." ".$prenom;?> </td>
												 <!--<td><?php echo $data_all_comm['ets'];?> </td>
												 <td><?php echo $data_all_comm['id_ets'];?> </td>-->
							
												 <td><?php echo $data_all_comm['statut'];?> </td>
                                                 <td><?php echo $data_all_comm['observation'];?> </td>
							
											
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_comm['id'];?>&table=ind_cour_entrant&return=sd_courrier_indicateur"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												<!-- <td>
													
														<a href=""><i class="fas fa-edit"></i></a>

														
													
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
</body>
</html>
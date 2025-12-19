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
require("variable_enseignant.php");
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
	
	    $conjoint=addslashes($_POST["conjoint"]);
		//$nbr=addslashes($_POST["nbr"]);
		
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


		$reqtr=$con->query("DELETE FROM agent_conjoint WHERE id='$id_enseignant'");
		//$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
		$req_insert=$con->query("INSERT INTO agent_conjoint  VALUES ('$id_enseignant', '$conjoint','$nomDestination','$nomDestinationacte', '$ets', '$id_ets')");
    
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


						

<?php require("raccourcis_enseignant.php"); ?>
					
					



						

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

<?php require("menu_enseignant.php"); ?>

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
								<a href="enseignant.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Situation famille </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                    <br>
                    <?php
                    $req=$con->query("SELECT * FROM info_enseignant WHERE id='$id_enseignant'");
						$data_famille=$req->fetch_assoc();
						if(isset($data_famille['etatcivil'])){
							?>


<?php if($data_famille['etatcivil']=="Marie" || $data_famille['etatcivil']=="vaif" || $data_famille['etatcivil']=="Divorce"){



?>
                    <h4 class="page-title">Situation familliale</h4>
					<?php $req_conjoint=$con->query("SELECT * FROM agent_conjoint WHERE id='$id_enseignant' ");
					$data_conjoint=$req_conjoint->fetch_assoc(); 
					
					
					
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
										<input type="hidden" name="type_ets" value="ecole" ?>
										<input type="hidden" name="id_sd" value="<?php echo $nom_ecole;?>" ?>
										<input type="hidden" name="id" value="<?php echo $id_enseignant;?>" ?>
										
											<div class="form-group">
												<label for="email2">Noms complet conjoint(e)</label>
												<input type="text"  value="<?php echo $data_conjoint['nom']??'';?>" class="form-control" name="conjoint" required>
												
											</div>
											<!--<div class="form-group">
												<label for="email2">Nombre enfant</label>
												<input type="number"  value="<?php echo $data_conjoint['nbr_enf']??'';?>" class="form-control" name="nbr" required>
												
											</div>-->
												
											</div>

											<div class="col-12 col-md-8">

											<div class="form-group">
												<label for="email2">joindre photo conjointe(e)</label>
												<div class="input-group">

													 <input type="file" id="pic" name="photo" onchange="previewPicture(this)" required accept="image/*" class="form-control" placeholder="" aria-label="" aria-describedby="basic-addon1">
													
													<div class="input-group-prepend">
														<img src="photo_conjoint/<?php echo $data_conjoint['photo'];?>" alt="" id="image" style="height:40px; width: 40px; border-radius: 40px;" >
<script type="text/javascript" >
    // L'image img#image
    var image = document.getElementById("image");
     
    // La fonction previewPicture
    var previewPicture  = function (e) {

        // e.files contient un objet FileList
        const [picture] = e.files

        // "picture" est un objet File
        if (logo) {
            // On change l'URL de l'image
            image.src = URL.createObjectURL(picture)
        }
    } 
</script>
													</div>
												</div>
											</div>
											</div>


											<div class="col-12 col-md-8">
                                            <div class="form-group">
												<label for="exampleFormControlFile1">Joindre l'acte de mariage</label>
												<input type="file" class="form-control-file" id="acte"    name="acte">
											</div>
											</div>

										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button  class="btn btn-success" name="btn_famille">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Ajouter
										</button>
										<!--<button class="btn btn-danger" onclick="javascript:window.location.href='sd_delete_info_agent.php?id=<?php echo $id_agent;?>'">Supprimer</button>
-->
								</div>
							</div>
						</div>
					</div>
</form>


<h4 class="page-title"> Ajouter les enfants</h4>
<?php $req_enfant=$con->query("SELECT * FROM agent_enfant WHERE id_agent='$id_enseignant' ");
					$data_enfant=$req_enfant->fetch_assoc(); 
					
                    if (isset($_POST['btn_enfant'])) {
                        $id=addslashes($_POST["id"]);
						//$nbr=addslashes($_POST["nbr"]);
                        $nom=addslashes($_POST["noms"]);
                        $lieu=addslashes($_POST["lieu"]);
                        $dat_naiss=addslashes($_POST["date_naiss"]);
		
                        $enfant=$_FILES['enfant'];
                        $nomOrigineenfant=$_FILES['enfant']['name'];
                        $nomDestinationenfant=date("Ydmhs").$nomOrigineenfant;
                        $repertoireDestinationenfant=dirname(__FILE__)."/acte_enfant/";
                        $result_acte=move_uploaded_file($_FILES["enfant"]["tmp_name"],$repertoireDestinationenfant.$nomDestinationenfant);
                       // $reqtr=$con->query("TRUNCATE TABLE photo_agent WHERE id='$id_agent'");
                          //$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
                          $req_v=$con->query("SELECT * FROM agent_enfant WHERE noms='$nom' AND id_agent='$id_enseignant' ");
						  $data_v=$req_v->fetch_assoc(); 
			  
						  
                           
                         
                          if (isset($data_v['noms'])) {
                            echo "<script type='text/javascript'>
					  swal(' Enfant existe déjà !', {
										  icon : 'success',
										  buttons: {        			
											  confirm: {
												  className : 'btn btn-success'
											  }
										  },
									  });
				  
				  </script>"; 
                          }else{
                            
                            $req_insert=$con->query("INSERT INTO agent_enfant (id_agent, noms, lieunaiss, dat_naiss, acte_enfant)  VALUES ('$id', '$nom','$lieu', '$dat_naiss','$nomDestinationenfant')");
                            //header("location: ../ecole_info.php");
                            echo "<script type='text/javascript'>
                            swal(' Enfant agent ajouté !', {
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
										<input type="hidden" name="type_ets" value="ecole" ?>
										<input type="hidden" name="id_sd" value="<?php echo $nom_ecole;?>" ?>
										<input type="hidden" name="id" value="<?php echo $id_enseignant;?>" ?>
										
											<div class="form-group">
												<label for="email2">Noms(ex:nom,post-nom, prenom)</label>
												<input type="text"   class="form-control" name="noms" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Lieu de naissance</label>
												<input type="text"   class="form-control" name="lieu" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Date de naissance</label>
												<input type="date"   class="form-control" name="date_naiss" required>
												
											</div>	
											</div>
											<div class="col-12 col-md-8">

                                            <div class="form-group">
												<label for="exampleFormControlFile1">Joindre l'acte de naissance ou composition familliale</label>
												<input type="file" class="form-control-file" id="enfant"    name="enfant">
											</div>

											<!--<div class="form-group"> 
						  							<?php $req_nbr=$con->query("SELECT * FROM agent_enfant WHERE id_agent='$id_enseignant'");
															$nbr=0;
															while($date_nbr=$req_nbr->fetch_assoc()){
																$nbr++;
															}?>

												<label for="email2" name="nbr">Nombre enfant :<?php echo $nbr;?> </label>
												<input type="number"  value="<?php echo $data_conjoint['nbr_enf']??'';?>" class="form-control" name="nbr" required>
												
											</div>-->
											</div>
										
										
								</div>
								<div class="card-action">
									
									<button  class="btn btn-success" name="btn_enfant">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Ajouter
										</button>
										<!--<button class="btn btn-danger" onclick="javascript:window.location.href='sd_delete_photo_agent.php?id=<?php echo $id_agent;?>'">Supprimer</button>
                -->
								</div>
							</div>
						</div>
					</div>
</form>


<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">
											<a href="photo_conjoint/<?php echo $data_conjoint['photo'];?>"><img src="photo_conjoint/<?php echo $data_conjoint['photo'];?>" alt="..." class="avatar-img rounded-circle"></a>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="user-profile text-center">
										<div class="name">Conjoint(e)  de l'Enseignant <?php echo $nom_enseignant;?></div>
										<div class="job"><?php echo $data_conjoint['nom'];?></div>
										
										<div class="social-media">
											<a class="btn btn-info btn-twitter btn-sm btn-link" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-twitter"></i> </span>
											</a>
											<a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-google-plus"></i> </span> 
											</a>
											<a class="btn btn-primary btn-sm btn-link" rel="publisher" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-facebook"></i> </span> 
											</a>
											<a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#"> 
												<span class="btn-label just-icon"><i class="flaticon-dribbble"></i> </span> 
											</a>
										</div>
										<div class="view-profile">
											<a href="agent_profil.php" class="btn btn-secondary btn-block">View Full Profile</a>
										</div>
									</div>
								</div>
								<div class="card-footer">
									<div class="row user-stats text-center">
										<div class="col">
											<div class="title">Nom du pere</div>
											<div class="title"><?php echo $data_sel['nom_pere']??'';?></div>
										</div>
										<div class="col">
											<div class="number">Nom de la mère</div>
											<div class="title"><?php echo $data_sel['nom_mere']??'';?></div>
										</div>
										<div class="col">
											<div class="number">Origine</div>
											<div class="title"><?php echo $data_sel['prov_origine']??'';?></div>
										</div>
									</div>
								</div>
							</div>
						</div>


                        <?php } 
                               
                               else { ?>
<br><br>
                                <h3   class="page-title"> Désole l'enseignant :<span style="color:dodgerblue;"><?php echo $nom_enseignant." ".$postnom_enseignant." ".$prenom_enseignant;?></span> est celibataire pas moyen d'enregistrer ta famille <br>
                            Si ton etat civil a changé veuillez contacter l'administrateur de votre etablissement pour modifié votre statut
                            </h3>
     				
                            
                        <?php  }?> 
                               
                               
                              
                            
                           <?php } 
                           
                           
                           ?>
					
					
					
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
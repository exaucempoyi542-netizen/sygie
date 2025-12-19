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
<meta name="google-site-verification" content="61Y_HfR106npyJidVrc1etwPrytg8YwAkCb-Y34GL_M" />

	<?php
		/*$req_tr=$con->query("SELECT * info_agent WHERE id='$id_agent'");
							$data_sel=$req_tr->fetch_assoc();
							$pere=$data_sel['nom_pere']??"";
							$mere=$data_sel['nom_mere']??"";
							$prov=$data_sel['prov_origine']??"";
							$territoire=$data_sel	*/

if (isset($_POST['btn_info'])) {
	
	$pere=addslashes($_POST["pere"]);
		$mere=addslashes($_POST['mere']);
		$prov=addslashes($_POST["province"]);
		$territoire=addslashes($_POST['territoire']);
		$secteur=addslashes($_POST["secteur"]);
		$adresse=addslashes($_POST["adresse"]);
		$tel=addslashes($_POST["tel"]);
		$mail=addslashes($_POST["mail"]);
		$paie=addslashes($_POST["paie"]);
		$ets=addslashes($_POST["type_ets"]);
		$id_ets=addslashes($_POST["id_sd"]);

		$reqtr=$con->query("TRUNCATE TABLE info_agent WHERE id='$id_agent'");
		//$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
		$req_insert=$con->query("INSERT INTO info_agent  VALUES ('$id_agent', '$pere','$mere','$prov', '$territoire', '$secteur', '$adresse', '$tel', '$mail', '$paie', '$ets', '$id_ets')");
    
	//$req_insert=$con->query("INSERT INTO info_agent (nom_pere, nom_mere, prov_origine, territoire_origine, secteur, adresse, tel, mail, situation_paie, ets, id_ets)  VALUES ('$id_agent', '$pere','$mere','$prov', '$territoire', '$secteur', '$adresse', '$tel', '$mail', '$paie', '$ets', '$id_ets')");
      
      //$req_insert=$con->query("UPDATE info_agent  SET nom_pere='$pere', nom_mere='$mere', prov_origine='$prov', territoire_origine='$territoire', secteur='$secteur', adresse='$adresse', tel='$tel', mail='$mail', situation_paie='$paie', ets='$ets', id_ets='$id_ets' WHERE id='$id_agent'");
      //header("location: sd_agent_info.php");
   
echo "<script type='text/javascript'>
	swal(' informations modifié !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
       

    
}

if (isset($_POST['btn'])) {
	
	
	  $logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/photo_agent/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $reqtr=$con->query("TRUNCATE TABLE photo_agent WHERE id='$id_agent'");
		//$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
		$req_insert=$con->query("INSERT INTO photo_agent  VALUES ('$id_agent', '$nomDestination')");
    //header("location: ../ecole_info.php");
   
echo "<script type='text/javascript'>
	swal(' Photo ajoutée !', {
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
						<h4 class="page-title">Agent</h4>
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
								<a href="sd_agent_menu_rech.php">Recherche</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							</li>
							<?php $req=$con->query("SELECT * FROM agent WHERE id='$id'");
                            $req_agent=$req->fetch_assoc();
                            $nom=$req_agent['nom']??"";
                            $post=$req_agent['post_nom']??"";
                            $prenom=$req_agent['prenom']??"";
                            ?>
							<li class="nav-item">
								<a href="">Profil agent:  <?php echo $req_agent['nom'];?></a>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
						</ul>
					</div>
                    <br>
                    <h4 class="page-title">Identité agent</h4>
					


<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">
                                        <?php $req=$con->query("SELECT * FROM photo_agent WHERE id='$id'");

$data_pswrd=$req->fetch_assoc();
$pswrd=$data_pswrd['fichier']??"";
?>
											<a href="">  <img src="photo_agent/<?php echo $pswrd;?>" alt="..." class="avatar-img rounded-circle"> </a>
										</div>
									</div>
								</div>
                                <?php $req=$con->query("SELECT * FROM users WHERE id='$id'");

                                                $data_pswrd=$req->fetch_assoc();
                                                $pswrd=$data_pswrd['pswrd'];
                                                ?>
								<div class="card-body">
									<div class="user-profile text-center">
										<div class="name"><?php echo $nom." ".$post." ".$prenom;?> </div>
										<div class="job"><?php echo "Né à ".$req_agent['lieunaiss']."  ".$req_agent['datenaiss'];?></div>
										<div class="job"><?php echo "Sexe: ".$req_agent['sexe']." identifiant: ".$req_agent['id']." Mot de passe:".$pswrd;?></div>
										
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
											<a href="" class="btn btn-secondary btn-block">Matricule: <?php echo $req_agent['matricule'];?> </a>
										</div>
									</div>
								</div>
								<div class="card-footer">
									<div class="row user-stats text-center">
										<div class="col">
											<div class="title">Etat_civil: <?php echo $req_agent['etatcivil'];?></div>
											<div class="title">Etude: <?php echo $req_agent['niveau_etude'];?></div>
										</div>
										<div class="col">
											<div class="number">Grade: <?php echo $req_agent['grade'];?></div>
											<div class="title">Fonction: <?php echo $req_agent['fonction'];?></div>
										</div>
										<div class="col">
											<div class="number">Date d'engagement</div>
											<div class="title"><?php echo $req_agent['dat_eng'];?></div>
										</div>
									</div>
								</div>
							</div>
						</div>


<!-- TimeLine -->
<h4 class="page-title">Autres informations</h4>
					<div class="row">
						<div class="col-md-12">
						<?php $req_sel=$con->query("SELECT * FROM info_agent WHERE id='$id' ");
					$data_sel=$req_sel->fetch_assoc(); 
					
					
					
					?>
							<ul class="timeline">
								<li>
									<div class="timeline-badge"><i class="flaticon-message"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Origine de l'agent</h4>
											<p><small class="text-muted"><i class="flaticon-message"></i>Parents </small></p>
										</div>
										<div class="timeline-body">
											<p>Nom du Père :<b><span style="color: blue;"> <?php echo $data_sel['nom_pere']??"";?></span> </b><br>         Nom de la Mère:<span style="color:blue;"> <?php echo $data_sel['nom_mere']??""."";?></span>   </p>
										</div>
									</div>
								</li>

								<li class="timeline-inverted">
									<div class="timeline-badge warning"><i class="flaticon-alarm-1"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Province d'origine: <span style="color: blue;"> <?php echo $data_sel['prov_origine']??"";?></span></h4>
										</div>
										<div class="timeline-body">
										<p>Territoire d'origine :<span style="color: blue;"> <?php echo $data_sel['territoire_orgine']??"";?></span> <br>         Secteur d'origine:<span style="color:blue;"> <?php echo $data_sel['secteur']??"";?></span>   </p>
										</div>
									</div>
								</li>
								<li>
									<div class="timeline-badge danger"><i class="flaticon-error"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Coordonnées Agent</h4>
										</div>
										<div class="timeline-body">
										<p>Adresse: <span style="color: blue;"> <?php echo $data_sel['adresse']??"";?></span> <br>Tél:<span style="color:blue;"> <?php echo $data_sel['tel']??"";?></span> <br>Mail:<span style="color:blue;"> <?php echo $data_sel['mail']??"";?></span>  </p>
										</div>
									</div>
								</li>
								<li class="timeline-inverted">
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Etablissement Agent</h4>
										</div>
										<div class="timeline-body">
										<p>Nature: <span style="color: blue;"> <?php echo $data_sel['ets']??"";?></span> Dénomination:  <span style="color:blue;"> <?php echo $data_sel['id_ets']??"";?></span> <br>Situation paie:<span style="color:blue;"> <?php echo $data_sel['situation_paie']??"";?></span>  </p>
										
									</div>
									</div>
								</li>
								<li>
									<div class="timeline-badge info"><i class="flaticon-price-tag"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Documents Administratif agent</h4>
										</div>
										<div class="timeline-body">
											<?php $req_doss=$con->query("SELECT * FROM doc_admin WHERE id_agent='$id'");
														while($data_doss=$req_doss->fetch_assoc()){

														
															?>
											<p> <a href="doc_admin_agent/<?php echo $data_doss['doc_admin']??"";?>"><?php echo $data_doss['element']??"";?></a> </p>
											<?php }?>
											<hr>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
													<span class="btn-label">
														<i class="fa fa-cog"></i>
													</span>
												</button>
												<ul class="dropdown-menu" role="menu">
													<li>
														<a class="dropdown-item" href="sd_agent_rech_dossier.php">Ajouter un document</a>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</li>
								<li>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Documents scolaire agent</h4>
										</div>
										<div class="timeline-body">
											<?php $req_doss=$con->query("SELECT * FROM doc_scol WHERE id_agent='$id'");
														while($data_doss=$req_doss->fetch_assoc()){

														
															?>
											<p> <a href="doc_scol_agent/<?php echo $data_doss['doc_scol']??"";?>"><?php echo $data_doss['element']??"";?></a> </p>
											<?php }?>
											<hr>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
													<span class="btn-label">
														<i class="fa fa-cog"></i>
													</span>
												</button>
												<ul class="dropdown-menu" role="menu">
													<li>
														<a class="dropdown-item" href="sd_agent_info_dossier.php">Ajouter un document</a>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</li>
								<!--<li class="timeline-inverted">
									<div class="timeline-badge success"><i class="flaticon-credit-card-1"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Mon archivage</h4>
										</div>

										<div class="timeline-body">
											<?php $req_doss=$con->query("SELECT * FROM archivage_document WHERE id_agent='$id_agent' ORDER BY id DESC LIMIT 3 ");
														while($data_doss=$req_doss->fetch_assoc()){

														
															?>
											<p> <a href="archivage_doc/<?php echo $data_doss['doc'];?>"><?php echo $data_doss['titre'];?></a> </p>
											<?php }?>
											<hr>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
													<span class="btn-label">
														<i class="fa fa-cog"></i>
													</span>
												</button>
												<ul class="dropdown-menu" role="menu">
													<li>
														<a class="dropdown-item" href="agent_archivage_document.php">Archivé un document</a>
														<a class="dropdown-item" href="agent_doc_rech.php">Rechercher un document</a>
												
													</li>
												</ul>
											</div>
										</div>

									</div>
								</li>-->
							</ul>
						</div>
					</div>



					
					<h4 class="page-title">Situation Familliale de l'agent <?php echo $nom;?></h4>
					<?php $req_conjoint=$con->query("SELECT * FROM agent_conjoint WHERE id='$id' ");
					$data_conjoint=$req_conjoint->fetch_assoc(); 
					
					
					
					?>



<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">
											<a href="">  <img src="photo_conjoint/<?php echo $data_conjoint['photo']??"";?>" alt="..." class="avatar-img rounded-circle"> </a>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="user-profile text-center">
										<div class="name">Conjoint(e):  </div>
										<div class="job"><?php echo $data_conjoint['nom']??"";?></div>

										
									<!--	<div class="job">Nombre enfant: <?php echo $nbr;?></div>-->
										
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
											<a href="acte_conjoint/<?php echo $data_conjoint['acte']??"";?>" class="btn btn-secondary btn-block">Voir l'acte de mariage </a>
										</div>
										<center><h4>Les enfants</h4></center>
									</div>
								</div>
								<div class="card-footer">
									<div class="row user-stats text-center">
										<?php $req_en=$con->query("SELECT * FROM agent_enfant WHERE id_agent='$id'");
													$nbr=0;
													while($data_enf=$req_en->fetch_assoc()){
                                                        $lieu=$data_enf['lieunaiss'];
                                                        $dat=$data_enf['dat_naiss'];
                                                        
															$nbr++;
													?>
										<div class="col">
											<div class="title"> <?php echo $nbr.".".$data_enf['noms']??"";?></div>
											<div class="number">Lieu naissance : <?php echo $lieu."  ".$dat;?></div>
											<div class="number"><a href="acte_enfant/<?php echo $data_enf['acte_enfant']??"";?>">Voir l'acte de naissance</a></div>
										
										</div>
											<?php 	} ?>			
											
									</div>
									<center><h4>Total enfants: <b><span style="color:red;" ><?php echo $nbr;?></span></b></h4></center>
								</div>
							</div>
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
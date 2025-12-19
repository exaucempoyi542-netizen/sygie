<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	?>
    <?php 
require("base.php");
require("variable.php");
require("variable_administratif.php");
require("head_ecole.php");
 $id=addslashes($_GET['id']);
 //$id_eleve=!empty($_GET['id']) ? trim($_GET['id']) : '';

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
						<h4 class="page-title">Eleve</h4>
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
								<a href="administr_smenu_enseignant.php">Gestion enseignant </a>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="administr_enseignant_rech.php">Rechercher enseignant </a>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<?php $req=$con->query("SELECT * FROM enseignant WHERE id='$id'");
                            $req_agent=$req->fetch_assoc();
                            $nom=$req_agent['nom']??"";
                            $post=$req_agent['post_nom']??"";
                            $prenom=$req_agent['prenom']??"";
                            ?>
							<li class="nav-item">
								<a href="">Profil:  </a>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"><?php echo $req_agent['nom'];?></i>
							</li>
						</ul>
					</div>
                    <br>
                    <h4 class="page-title">Identité enseignant</h4>
					


<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">
                                        <?php $req=$con->query("SELECT * FROM photo WHERE id='$id'");

$data_pswrd=$req->fetch_assoc();
$photo=$data_pswrd['logo']??"";
?>
											<a href="photo_enseignant/<?php echo $photo;?>">  <img src="photo_enseignant/<?php echo $photo;?>" alt="..." class="avatar-img rounded-circle"> </a>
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
										<div class="name"><?php echo "Né à ".$req_agent['lienais']."  ".$req_agent['datnais'];?></div>
										<div class="name"><?php echo "Sexe: ".$req_agent['sexe']." Statut: ".$req_agent['statut'];?></div>
                                        
                                        <div class="job"> <?php echo " Identifiant de la connexion : ".$req_agent['id']." Mot de passe:".$pswrd;?></div>
										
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
											<a href="" class="btn btn-secondary btn-block">Matricule: <?php echo $req_agent['id'];?> </a>
										</div>
									</div>
								</div>
								<div class="card-footer">
									
                               <!-- <div class="row user-stats text-center">
										<div class="col">
											<div class="title">Classe :<?php echo $req_agent['classe'];?></div>
											<div class="title">Cycle :<?php echo $req_agent['cycle'];?></div>
										</div>
										<div class="col">
											<div class="number">Section :<?php echo $req_agent['section'];?></div>
											<div class="title">Option    :<?php echo $req_agent['options'];?></div>
										</div>
										<div class="col">
											<div class="number">Date d'inscription</div>
											<div class="title"><?php echo $req_agent['dat'];?></div>
										</div>
									</div>
								</div>-->

							</div>
						</div>


<!-- TimeLine -->
<h4 class="page-title">Autres informations</h4>
					<div class="row">
						<div class="col-md-12">
						<?php $req_sel=$con->query("SELECT * FROM info_enseignant WHERE id='$id' ");
					$data_sel=$req_sel->fetch_assoc();
					?>
							<ul class="timeline">
								<li>
									<div class="timeline-badge"><i class="flaticon-message"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Origine de l'enseignant</h4>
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
											<h4 class="timeline-title">Coordonnées Enseignant</h4>
										</div>
										<div class="timeline-body">
										<p>Adresse: <span style="color: blue;"> <?php echo $data_sel['adresse']??"";?></span> <br>Tél:<span style="color:blue;"> <?php echo $data_sel['tel']??"";?></span> <br>Mail:<span style="color:blue;"> <?php echo $data_sel['mail']??"";?></span>  </p>
										</div>
									</div>
								</li>
                                <li class="timeline-inverted">
									<div class="timeline-badge warning"><i class="flaticon-alarm-1"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Etat-civil: <span style="color: blue;"> <?php echo $data_sel['etatcivil']??"";?></span></h4>
										</div>
										<div class="timeline-body">
										<p>Niveau d'etude :<span style="color: blue;"> <?php echo $data_sel['niveau_etude']??"";?></span> <br>         Filière:<span style="color:blue;"> <?php echo $data_sel['filiere']??"";?></span>   </p>
										</div>
									</div>
								</li>
								<li class="timeline-inverted">
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Situation paie</h4>
										</div>
										<div class="timeline-body">
										<p>ID secope (NC et CONV): <span style="color: blue;"> <?php echo $data_sel['id_secope']??"";?></span><br> Date d'engagement:  <span style="color:blue;"> <?php echo $data_sel['situation_paie']??"";?></span> <br>Situation paie:<span style="color:blue;"> <?php echo $data_sel['situation_paie']??"";?></span>  </p>
										
									</div>
									</div>
								</li>

								<!--<li>
									<div class="timeline-badge info"><i class="flaticon-price-tag"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Documents élève</h4>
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
								</li>-->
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


<!--
					
					<h4 class="page-title">Code QR de l'élève <?php echo $nom;?></h4>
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

										
									<div class="job">Nombre enfant: <?php echo $nbr;?></div>
										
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
						</div>-->

                        <h4 class="page-title"> <span style="color:blue;"> AFFECTATION ENSEIGNANT <?php echo utf8_decode($nom." ".$post." ".$prenom);?></span></h4>
                        
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
												<th scope="col">#</th>
												
												<th scope="col">Classe   </th>
												<th scope="col">Section    </th>
												<th scope="col">Option </th>
												
												<!--
												<th scope="col">Action </th>
                                                    -->
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT DISTINCT cycle, classe, options,section FROM affectation  WHERE enseignant='$id'  ORDER BY classe ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
												

											?>

											<tr>
												
												<td><?php echo $num;?></td>
												
												<td><?php echo $data_all_users['classe'];?> <?php echo $data_all_users['cycle'];?> </td>
												<td><?php echo $data_all_users['section'];?> </td>
												<td><?php echo $data_all_users['options'];?> </td>
											<!--	<td><a href="ecole_enseignant_cours_affectes_liste.php?classe=<?php echo $data_all_users['classe'];?>&section=<?php echo $data_all_users['section'];?>&option=<?php echo $data_all_users['options'];?>&cycle=<?php echo $data_all_users['cycle'];?>&id=<?php echo $id;?>"><i class="fas fa-edit"></i></a> </td>
                                            -->
												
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
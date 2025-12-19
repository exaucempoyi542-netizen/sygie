<?php 

require("header_agent_ig.php");
?>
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
require("ig_agt_logo.php");

require("raccourci_agent_ig.php");
?>	
	 
										
						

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

<?php require("menu_agent_ig.php"); ?>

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
								<a href="">Profil </a>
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
											<a href="">  <img src="photo_agent/<?php echo $pic;?>" alt="..." class="avatar-img rounded-circle"> </a>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="user-profile text-center">
										<div class="name"><?php echo $nom_agent." ".$post_agent." ".$prenom_agent;?> </div>
										<div class="job"><?php echo "Né à ".$lieu_agent."  ".$datenaiss_agent;?></div>
										<div class="job"><?php echo "Sexe: ".$sexe_agent." identifiant: ".$id_agent." Mot de passe:".$pswrd_agent;?></div>
										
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
											<a href="" class="btn btn-secondary btn-block">Matricule: <?php echo $matr_agent;?> </a>
										</div>
									</div>
								</div>
								<div class="card-footer">
									<div class="row user-stats text-center">
										<div class="col">
											<div class="title">Etat_civil: <?php echo $etatcivil_agent;?></div>
											<div class="title">Etude: <?php echo $etude_agent;?></div>
										</div>
										<div class="col">
											<div class="number">Grade: <?php echo $grade_agent;?></div>
											<div class="title">Fonction: <?php echo $fonction_agent;?></div>
										</div>
										<div class="col">
											<div class="number">Date d'engagement</div>
											<div class="title"><?php echo $dateng_agent;?></div>
										</div>
									</div>
								</div>
							</div>
						</div>


<!-- TimeLine -->
<h4 class="page-title">Autres informations</h4>
					<div class="row">
						<div class="col-md-12">
						<?php $req_sel=$con->query("SELECT * FROM info_agent WHERE id='$id_agent' ");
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
											<p>Nom du Père :<b><span style="color: blue;"> <?php echo $data_sel['nom_pere']??"Vide!";?></span> </b><br>         Nom de la Mère:<span style="color:blue;"> <?php echo $data_sel['nom_mere']??"Vide!";?></span>   </p>
										</div>
									</div>
								</li>

								<li class="timeline-inverted">
									<div class="timeline-badge warning"><i class="flaticon-alarm-1"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Province d'origine: <span style="color: blue;"> <?php echo $data_sel['prov_origine']??"Vide!";?></span></h4>
										</div>
										<div class="timeline-body">
										<p>Territoire d'origine :<span style="color: blue;"> <?php echo $data_sel['territoire_orgine']??"Vide!";?></span> <br>         Secteur d'origine:<span style="color:blue;"> <?php echo $data_sel['secteur']??"Vide!";?></span>   </p>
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
										<p>Adresse: <span style="color: blue;"> <?php echo $data_sel['adresse']??"Vide!";?></span> <br>Tél:<span style="color:blue;"> <?php echo $data_sel['tel']??"Vide!";?></span> <br>Mail:<span style="color:blue;"> <?php echo $data_sel['mail']??"Vide!";?></span>  </p>
										</div>
									</div>
								</li>
								<li class="timeline-inverted">
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Etablissement Agent</h4>
										</div>
										<div class="timeline-body">
										<p>Nature: <span style="color: blue;"> <?php echo $data_sel['ets']??"Vide!";?></span> Dénomination:  <span style="color:blue;"> <?php echo $data_sel['id_ets']??"Vide!";?></span> <br>Situation paie:<span style="color:blue;"> <?php echo $data_sel['situation_paie']??"Vide!";?></span>  </p>
										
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
											<?php $req_doss=$con->query("SELECT * FROM doc_admin WHERE id_agent='$id_agent'");
														while($data_doss=$req_doss->fetch_assoc()){

														
															?>
											<p> <a href="doc_admin_agent/<?php echo $data_doss['doc_admin']??"Vide!";?>"><?php echo $data_doss['element']??"Vide!";?></a> </p>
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
								<li>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Documents scolaire agent</h4>
										</div>
										<div class="timeline-body">
											<?php $req_doss=$con->query("SELECT * FROM doc_scol WHERE id_agent='$id_agent'");
														while($data_doss=$req_doss->fetch_assoc()){

														
															?>
											<p> <a href="doc_scol_agent/<?php echo $data_doss['doc_scol']??"Vide!";?>"><?php echo $data_doss['element']??"Vide!";?></a> </p>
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
								<li class="timeline-inverted">
									<div class="timeline-badge success"><i class="flaticon-credit-card-1"></i></div>
									<div class="timeline-panel">
										<div class="timeline-heading">
											<h4 class="timeline-title">Mon archivage</h4>
										</div>

										<div class="timeline-body">
											<?php $req_doss=$con->query("SELECT * FROM archivage_document WHERE id_agent='$id_agent' ORDER BY id DESC LIMIT 3 ");
														while($data_doss=$req_doss->fetch_assoc()){

														
															?>
											<p> <a href="archivage_doc/<?php echo $data_doss['doc']??"Vide!";?>"><?php echo $data_doss['titre']??"Vide!";?></a> </p>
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
														<!--<a class="dropdown-item" href="agent_doc_rech.php">Rechercher un document</a>-->
												
													</li>
												</ul>
											</div>
										</div>

									</div>
								</li>
							</ul>
						</div>
					</div>



					
					<h4 class="page-title">Situation Familliale de l'agent</h4>
					<?php $req_conjoint=$con->query("SELECT * FROM agent_conjoint WHERE id='$id_agent' ");
					$data_conjoint=$req_conjoint->fetch_assoc(); 
					
					
					
					?>



<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">
											<a href="">  <img src="photo_conjoint/<?php echo $data_conjoint['photo'];?>" alt="..." class="avatar-img rounded-circle"> </a>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="user-profile text-center">
										<div class="name">Conjoint(e):  </div>
										<div class="job"><?php echo $data_conjoint['nom']??"Vide!";?></div>

										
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
										<?php $req_en=$con->query("SELECT * FROM agent_enfant WHERE id_agent='$id_agent'");
													$nbr=0;
													while($data_enf=$req_en->fetch_assoc()){
															$nbr++;
													?>
										<div class="col">
											<div class="title"> <?php echo $nbr.".".$data_enf['noms']??"Vide!";?></div>
											<div class="number">Lieu naissance : <?php echo $data_enf['lieunaiss']." ".$data_enf['dat_naiss'];?></div>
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
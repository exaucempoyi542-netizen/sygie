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
 $id_eleve=addslashes($_GET['id']);
 //$id_eleve=!empty($_GET['id']) ? trim($_GET['id']) : '';

?>

<body>
	<?php
		if (isset($_POST['btn_ident'])) {
	// code...
	$nom=addslashes($_POST['nom']);


	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lienais=addslashes($_POST['lienais']);
	$datnais=addslashes($_POST['datnais']);
	$section=addslashes($_POST['section']);
	$option=addslashes($_POST['options']);
	$classe=addslashes($_POST['classe']);
	$cycle=addslashes($_POST['cycle']);



$req_update=$con->query("UPDATE eleve  SET nom='$nom', post='$post', prenom='$prenom', sexe='$sexe', lienais='$lienais', datnais='$datnais', cycle='$cycle', classe='$classe', section='$section', options='$option' WHERE id='$id_eleve'");
    
    // $req_insert=$con->query("INSERT INTO eleve VALUES ('$id_majuscule','$nom','$post','$prenom','$sexe','$lienais','$datnais','$cycle','$classe','$section','$option','$id_ecole','$dat', '$annee_encours', 'on', 'normal')");


   
echo "<script type='text/javascript'>
	swal('Identité  ".$nom." Modifié !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
       
}

if (isset($_POST['btn_info'])) {
	$ecole_prov=addslashes($_POST["ecole"]);
	$pere=addslashes($_POST["pere"]);
		$mere=addslashes($_POST['mere']);
		$prov=addslashes($_POST["province"]);
		$territoire=addslashes($_POST['territoire']);
		$secteur=addslashes($_POST["secteur"]);
		$village=addslashes($_POST["village"]);
		$adresse=addslashes($_POST["adresse"]);
		$tel=addslashes($_POST["tel"]);
		$mail=addslashes($_POST["mail"]);
        $tuteur=addslashes($_POST["tutel"]);
        $maladie=addslashes($_POST["maladie"]);
        $ets=addslashes($_POST["type_ets"]);
		$id_ets=addslashes($_POST["id_sd"]);

		$reqtr=$con->query("DELETE FROM info_elev WHERE id='$id_eleve'");
		//$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
		$req_insert=$con->query("INSERT INTO info_elev  VALUES ('$id_eleve', '$ecole_prov','$pere','$mere','$prov', '$territoire', '$secteur','$village', '$adresse','$tel','$mail','$tuteur','$maladie','$ets', '$id_ets')");
    
	//$req_insert=$con->query("INSERT INTO info_agent (nom_pere, nom_mere, prov_origine, territoire_origine, secteur, adresse, tel, mail, situation_paie, ets, id_ets)  VALUES ('$id_agent', '$pere','$mere','$prov', '$territoire', '$secteur', '$adresse', '$tel', '$mail', '$paie', '$ets', '$id_ets')");
      
      //$req_insert=$con->query("UPDATE info_agent  SET nom_pere='$pere', nom_mere='$mere', prov_origine='$prov', territoire_origine='$territoire', secteur='$secteur', adresse='$adresse', tel='$tel', mail='$mail', situation_paie='$paie', ets='$ets', id_ets='$id_ets' WHERE id='$id_agent'");
      //header("location: sd_agent_info.php");
   
echo "<script type='text/javascript'>
	swal(' informations  modifié !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
       

    
}

if (isset($_POST['btn_logo'])) {
    $id_eleve=addslashes($_POST['id']);
		// code...
		  $release=$con->query("DELETE FROM photo WHERE id='$id_eleve'");
	$logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/photo_eleve/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $req_insert=$con->query("INSERT INTO photo  VALUES ('$id_eleve', '$nomDestination')");
      header("location: administr_eleve_info.php?id=$id_eleve");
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
								<a href="administr_eleve.php">Gestion élève </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="administr_eleve_liste_info_classe.php">Editer profil </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                    <br>
                    	<?php $req_elev=$con->query("SELECT * FROM eleve WHERE id='$id_eleve' ");
					$data_elev=$req_elev->fetch_assoc(); 
					
					
					
					
					?>
                    <h4 class="page-title"> Modifier l'identité de l'élève <span style="color:blue;"><?php echo $data_elev['nom'];?> <?php echo $data_elev['post'];?> <?php echo $data_elev['prenom'];?> </span>  </h4>
				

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
										<input type="hidden" name="id_sd" value="<?php echo $id_ecole;?>" ?>
										<input type="hidden" name="id" value="<?php echo $id_eleve;?>" ?>
										
                                        <div class="form-group">
												<label for="email2">Nom</label>
												<input type="text"  value="<?php echo $data_elev['nom']??'';?>" class="form-control" name="nom" required>
												
											</div>

											<div class="form-group">
												<label for="email2">Post-nom</label>
												<input type="text"  value="<?php echo $data_elev['post']??'';?>" class="form-control" name="post" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Prenom</label>
												<input type="text"  value="<?php echo $data_elev['prenom']??'';?>"  class="form-control" name="prenom" required>
												
											</div>
											
											<div class="form-group">
												<label for="email2">Sexe</label>
												<select class="form-control" name="sexe">
												  <option value="<?php echo $data_elev['sexe']??'';?>">  <?php echo $data_elev['sexe']??'';?></option>
													<option value="M">M</option>
													<option value="F">F</option>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Lieu de naissance </label>
												<input type="text"   value="<?php echo $data_elev['lienais']??'';?>" class="form-control"  placeholder="" name="lienais" required>
												
											</div>
											
											<div class="form-group">
												<label for="email2">Date de naissance </label>
												<input type="date"  value="<?php echo $data_elev['datnais']??'';?>" class="form-control"  placeholder="" name="datnais" required>
												
											</div>
										<div class="form-group">
												<label for="email2">Cycle </label>
												<select class="form-control" name="cycle">
												     <option value="<?php echo $data_elev['cycle']??'';?>">  <?php echo $data_elev['cycle']??'';?></option>
												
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
												    <option value="<?php echo $data_elev['classe']??'';?>">  <?php echo $data_elev['classe']??'';?></option>
												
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
												    <option value="<?php echo $data_elev['section']??'';?>">  <?php echo $data_elev['section']??'';?></option>
												
													<option value="Aucune">Aucune</option>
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
												     <option value="<?php echo $data_elev['options']??'';?>">  <?php echo $data_elev['options']??'';?></option>
												
												<option value="Aucune">Aucune</option>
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


								</div>
								<div class="card-action">
									
									<button  class="btn btn-success" name="btn_ident">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Modifier
										</button>
										<button class="btn btn-danger" onclick="javascript:window.location.href='sd_delete_info_agent.php?id=<?php echo $id_agent;?>'">Supprimer</button>
							
								</div>
							</div>
						</div>
					</div>
</form>

                   <h4 class="page-title"> Completer l'information de l'élève  <span style="color:blue;"><?php echo $data_elev['nom'];?> <?php echo $data_elev['post'];?> <?php echo $data_elev['prenom'];?> </span>  </h4>
				
					<?php $req_sel=$con->query("SELECT * FROM info_elev WHERE id='$id_eleve' ");
					$data_sel=$req_sel->fetch_assoc(); 
					
					
					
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
										<input type="hidden" name="id_sd" value="<?php echo $id_ecole;?>" ?>
										<input type="hidden" name="id" value="<?php echo $id_eleve;?>" ?>
										
                                        <div class="form-group">
												<label for="email2">Ecole de provenance</label>
												<input type="text"  value="<?php echo $data_sel['ecole_prov']??'';?>" class="form-control" name="ecole" >
												
											</div>

											<div class="form-group">
												<label for="email2">Nom du père</label>
												<input type="text"  value="<?php echo $data_sel['nom_pere']??'';?>" class="form-control" name="pere" >
												
											</div>
											<div class="form-group">
												<label for="email2">Nom de la mère</label>
												<input type="text"  value="<?php echo $data_sel['nom_mere']??'';?>"  class="form-control" name="mere" >
												
											</div>
											<div class="form-group">
												<label for="email2">Province d'origine</label>
												<input type="text"  value="<?php echo $data_sel['prov_origine']??'';?>"  class="form-control" name="province" >
												
											</div>
											<div class="form-group">
												<label for="email2">Territoire d'origine </label>
												<input type="text"    value="<?php echo $data_sel['territoire_orgine']??'';?>" class="form-control" name="territoire" >
												
											</div>
											<div class="form-group">
												<label for="email2">Secteur d'origine </label>
												<input type="text"  value="<?php echo $data_sel['secteur']??'';?>"  class="form-control" name="secteur" >
												
											</div>
                                            <div class="form-group">
												<label for="email2">Village d'origine </label>
												<input type="text"  value="<?php echo $data_sel['village_origine']??'';?>"  class="form-control" name="village" >
												
											</div>
											<div class="form-group">
												<label for="password">Adresse</label>
												<textarea     class="form-control" name="adresse"  ><?php echo $data_sel['adresse']??'';?></textarea>
												
											</div>
											
											<div class="form-group">
												<label for="email2">Téléphone du responsable</label>
												<input name="tel"  type="text"  value="<?php echo $data_sel['tel']??'';?>"  class="form-control"  required>
												
											</div>
											<div class="form-group">
												<label for="email2">E-mail</label>
												<input name="mail"  type="text"   value="<?php echo $data_sel['mail']??'';?>" class="form-control">
												
											</div>
                                            
                                           
                                            

                                            <div class="form-group">
												<label for="email2">Personne à contacter </label>
												<input type="text"  value="<?php echo $data_sel['tuteur']??'';?>"  class="form-control" name="tutel" required>
												
											</div>

                              
                                            <div class="form-group">
												<label for="email2">Maladie chonique</label>
												<input type="text"  value="<?php echo $data_sel['maladie']??'';?>"  class="form-control" name="maladie">
												
											</div>
											
                                      
                                        </div>
                                       
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button  class="btn btn-success" name="btn_info">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Modifier
										</button>
										<button class="btn btn-danger" onclick="javascript:window.location.href='sd_delete_info_agent.php?id=<?php echo $id_agent;?>'">Supprimer</button>
							
								</div>
							</div>
						</div>
					</div>
</form>


<h4 class="page-title"> Modifier la photo de l'élève <span style="color:blue;"><?php echo $data_elev['nom'];?> <?php echo $data_elev['post'];?> <?php echo $data_elev['prenom'];?> </span>  </h4>
				
     						
		
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"> </div>
								</div>
								<div class="card-body">
									<div class="row">
									    
											<?php $req_photo=$con->query("SELECT * FROM photo WHERE id='$id_eleve' ");
					$data_photo=$req_photo->fetch_assoc(); 
					$photo_eleve=$data_photo['logo']??"";
					
					
					
					?>
											<div class="col-12 col-md-8">
												<center> <a href="photo_eleve/<?php echo $photo_eleve;?>"><img src="photo_eleve/<?php echo $photo_eleve;?>" alt="" id="image" style="height:140px; width: 140px; border-radius: 140px;" ></a><br></center>

											<div class="form-group">
												<label for="email2">Photo élève</label>
												<div class="input-group">
<form method="POST" action="" enctype="multipart/form-data">
    
													<input type="hidden" name="id" value="<?php echo $id_eleve;?>" ?>
									
													 <input accept="image/.png,.jpeg, .jpg" type="file" id="pic" name="logo" onchange="previewPicture(this)" required accept="image/*" class="form-control" placeholder="" aria-label="" aria-describedby="basic-addon1">
													
													<div class="input-group-prepend">
														
<script type="text/javascript" >
    // L'image img#image
    var image = document.getElementById("image");
     
    // La fonction previewPicture
    var previewPicture  = function (e) {

        // e.files contient un objet FileList
        const [picture] = e.files

        // "picture" est un objet File
        if (picture) {
            // On change l'URL de l'image
            image.src = URL.createObjectURL(picture)
        }
    } 
</script>
													</div>
												</div>
											</div>

											
											<div class="card-action">
									
									<button name="btn_logo" class="btn btn-success" name="btn">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Mettre à jour l'image eleve
										</button>
								</div>
											</div>
										
										</form>
										
					</div>
					
<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">

												<a href="photo_eleve/<?php echo $eleve_photo;?>"> <img src="photo_eleve/<?php echo $eleve_photo;?>" alt="..." class="avatar-img rounded-circle">
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="user-profile text-center">
										<div class="name">Ecole provenance: <?php echo $data_sel['ecole_prov']??""."/".$data_sel['prov_origine']??""."/ ".$data_sel['territoire_orgine']??'';?> </div>
										<div class="job">Personne a conctacter: <?php echo $data_sel['tuteur']??'';?></div>
										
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
											<a href="enseignant_profil.php" class="btn btn-secondary btn-block">View Full Profile</a>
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
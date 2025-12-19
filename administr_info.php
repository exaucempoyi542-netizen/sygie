<?php 

require("header_administr.php");
?>
<body>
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

		$reqtr=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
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
      $reqtr=$con->query("DELETE FROM photo_agent WHERE id='$id_agent'");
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
	
<?php 

require("administr_logo.php");

require("raccourcis_administratif.php");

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

<?php require("menu_adiministratif.php"); ?>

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
						<h4 class="page-title">Administratif</h4>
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
								<a href="">Editer profil </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                    <br>
                    <h4 class="page-title"> Completer vos informations</h4>
					<?php $req_sel=$con->query("SELECT * FROM info_agent WHERE id='$id_agent' ");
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
										<input type="hidden" name="type_ets" value="sous_division" ?>
										<input type="hidden" name="id_sd" value="<?php echo $libelle_sd;?>" ?>
										<input type="hidden" name="id" value="<?php echo $id_agent;?>" ?>
										
											<div class="form-group">
												<label for="email2">Nom du père</label>
												<input type="text"  value="<?php echo $data_sel['nom_pere']??'';?>" class="form-control" name="pere" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Nom de la mère</label>
												<input type="text"  value="<?php echo $data_sel['nom_mere']??'';?>"  class="form-control" name="mere" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Province d'origine</label>
												<input type="text"  value="<?php echo $data_sel['prov_origine']??'';?>"  class="form-control" name="province" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Territoire d'origine </label>
												<input type="text"    value="<?php echo $data_sel['territoire_orgine']??'';?>" class="form-control" name="territoire" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Secteur d'origine </label>
												<input type="text"  value="<?php echo $data_sel['secteur']??'';?>"  class="form-control" name="secteur" required>
												
											</div>
											<div class="form-group">
												<label for="password">Adresse</label>
												<textarea     class="form-control" name="adresse"  required><?php echo $data_sel['adresse']??'';?></textarea>
												
											</div>
											
											<div class="form-group">
												<label for="email2">Téléphone</label>
												<input name="tel"  type="text"  value="<?php echo $data_sel['tel']??'';?>"  class="form-control"  required>
												
											</div>
											<div class="form-group">
												<label for="email2">E-mail</label>
												<input name="mail"  type="text"   value="<?php echo $data_sel['mail']??'';?>" class="form-control">
												
											</div>
											<div class="form-group">
												
												<label for="email2">Situation paie </label>
												<select value="<?php echo $data_sel['situation_paie']??'';?>" class="form-control" name="paie">
													
													
                                                  

													<option value="PAYE">
                                                    PAYE
													</option>
													<option value="NP">
                                                    NON PAYER
													</option>
													<option value="NU">
                                                    N.U
													</option>
                                                
												</select>
												
												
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


<h4 class="page-title"> Editer votre photo</h4>
     						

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

											<div class="form-group">
												<label for="email2">joindre votre photo</label>
												<div class="input-group">

													 <input type="file" id="pic" name="logo" onchange="previewPicture(this)" required accept="image/*" class="form-control" placeholder="" aria-label="" aria-describedby="basic-addon1">
													
													<div class="input-group-prepend">
														<img src="photo_agent/<?php echo $pic;?>" alt="" id="image" style="height:40px; width: 40px; border-radius: 40px;" >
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
										
										
								</div>
								<div class="card-action">
									
									<button  class="btn btn-success" name="btn">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Ajouter
										</button>
										<button class="btn btn-danger" onclick="javascript:window.location.href='sd_delete_photo_agent.php?id=<?php echo $id_agent;?>'">Supprimer</button>
							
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
											<img src="photo_agent/<?php echo $pic;?>" alt="..." class="avatar-img rounded-circle">
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="user-profile text-center">
										<div class="name"><?php echo $nom_agent;?> </div>
										<div class="job"><?php echo $post_agent;?></div>
										<div class="job"><?php echo $id_agent;?></div>
										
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
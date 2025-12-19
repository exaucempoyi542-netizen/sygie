<?php require("header_ig.php");?>
<body>
	
	<?php
if (isset($_POST['btn_logo'])) {
    // code...
      $release=$con->query("DELETE FROM photo WHERE id='$identifiant'");
$logo=$_FILES['logo'];
  $nomOrigine=$_FILES['logo']['name'];
  $nomDestination=date("Ydmhs").$nomOrigine;
  $repertoireDestination=dirname(__FILE__)."/logo_coord/";
  $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
  $req_insert=$con->query("INSERT INTO photo  VALUES ('$identifiant', '$nomDestination')");
  
} 


if (isset($_POST['btn'])) {
	
	$province=addslashes($_POST['province']);
	$territoire=addslashes($_POST['territoire']);
		$commune=addslashes($_POST['commune']);
		$quartier=addslashes($_POST['quartier']);
		$adresse=addslashes($_POST['adresse']);
		$tel=addslashes($_POST['tel']);

        $nom=addslashes($_POST['nom']);
		
      $release=$con->query("DELETE FROM info_ecole WHERE id='$identifiant'");

	  
      
      $req_insert=$con->query("INSERT INTO info_ecole  VALUES ('$identifiant', '$province', '$territoire', '$commune', '$quartier','$adresse', '$tel','$nom','','')");
   
echo "<script type='text/javascript'>
	swal(' ajoutée !', {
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
					<img src="logo_coord/<?php echo $logo_ig;?>" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">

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


						

<?php require("raccourci_ig.php"); ?>
					
					



						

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

<?php require("menu_ig.php"); ?>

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
						<h4 class="page-title">INSPECTION GENERALE</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="inspection_generale.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Informations </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
						
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"> </div>
								</div>
								<div class="card-body">
									<div class="row">
										
											<div class="col-12 col-md-8">
												<center><img src="logo_coord/<?php echo $logo_ig;?>" alt="" id="image" style="height:140px; width: 140px; border-radius: 140px;" ><br></center>

											<div class="form-group">
												<label for="email2">Logo</label>
												<div class="input-group">
<form method="POST" action="" enctype="multipart/form-data">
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
									
									<button name="btn_logo" class="btn btn-success" >
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Mettre à jour l'image
										</button>
								</div>
											</div>
										
										</form>
										
										<div class="col-12 col-md-8">
											
											<form method="POST" action="" enctype="multipart/form-data">
											<div class="form-group">
												<label for="email2">Province </label>
												<select class="form-control" name="province">
                                                <!--<option value="<?php echo $coord_province; ?>">
                                                <?php echo $coord_province; ?>
													</option>-->
													<?php $req=$con->query("SELECT * FROM prov");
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
												<label for="email2">Teritoire/ville </label>
												<select class="form-control" name="territoire">
													<?php $req=$con->query("SELECT * FROM territoire");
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
												<label for="email2">Commune </label>
												<select class="form-control" name="commune">
													<?php $req=$con->query("SELECT * FROM commune");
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
												<label for="email2">Quartier/groupement</label>
												<input name="quartier" value="<?php echo $coord_quartier;?>"  type="text" class="form-control"  required>
												
											</div>
											<!--<div class="form-group">
												<label for="email2">Quartier/groupement </label>
												<select class="form-control" name="quartier">
													<?php $req=$con->query("SELECT * FROM quartier");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>-->
										
											<div class="form-group">
												<label for="password">Adresse</label>
												<textarea class="form-control" name="adresse"  required><?php echo $$coord_adresse=addslashes($data_info['adresse']??"");
;?></textarea>
												
											</div>
											<div class="form-group">
												<label for="email2">Nom de l'inspecteur général
												</label>
												<input name="nom" value="<?php echo $nom_resp;?>" type="text" class="form-control"  required>
												
											</div>
											<div class="form-group">
												<label for="email2">Téléphone ou E-mail</label>
												<input name="tel" value="<?php echo $coord_tel;?>" type="text" class="form-control"  required>
												
											</div>
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button name="btn" class="btn btn-success" name="btn">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Ajouter
										</button>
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
											<a href="logo_coord/<?php echo $logo_ig;?>"><img src="logo_coord/<?php echo $logo_ig;?>" alt="..." class="avatar-img rounded-circle"></a>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="user-profile text-center">
										<div class="name"><?php echo $libelle_ig;?> </div>
										<div class="job"><?php echo $nom_resp;?></div>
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
										<!--<div class="view-profile">
											<a href="#" class="btn btn-secondary btn-block">View Full Profile</a>
										</div>-->
									</div>
								</div>
								<!--<div class="card-footer">
									<div class="row user-stats text-center">
										<div class="col">
											<div class="number"><?php echo $nombre_section;?></div>
											<div class="title">Sections</div>
										</div>
										<div class="col">
											<div class="number"><?php echo $nombre_cycle;?></div>
											<div class="title">Cycles</div>
										</div>
										<div class="col">
											<div class="number"><?php echo $nombre_eleve;?></div>
											<div class="title">Elèves</div>
										</div>
									</div>
								</div>-->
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
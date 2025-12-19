<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
		require("base.php");
require("variable_administratif.php");
require('head_ecole.php');
	?>

<body>
	<?php
if (isset($_POST['btn'])) {
	// code...
	        $lib=addslashes($_POST['type']);
			$montant=addslashes($_POST['montant']);
			$devise=addslashes($_POST['devise']);
			$categorie=addslashes($_POST['categorie']);
			$cycle=addslashes($_POST['cycle']);
			$classe=addslashes($_POST['classe']);
			$section=addslashes($_POST['section']);

            $req_classe=$con->query("SELECT * FROM autres_frais WHERE type_frais='$lib' AND cycle='$cycle' AND categorie='$categorie'  AND classe='$classe' AND section='$section' AND ecole='$id_ecole'");
            $data_classe=$req_classe->fetch_assoc();
            if (isset($data_classe['type_frais'])) {
                echo "<script type='text/javascript'>
            swal(' ce frais existe déjà veuillez modifier sur la liste!', {
                                icon : 'success',
                                buttons: {        			
                                    confirm: {
                                        className : 'btn btn-success'
                                    }
                                },
                            });
        
        </script>";
               
        
            }else{
            
	
    $req_insert=$con->query("INSERT INTO autres_frais (type_frais, categorie, montant, devise, cycle, classe, section, annee, ecole) VALUES  ('$lib', '$categorie', '$montant','$devise',  '$cycle', '$classe', '$section', '$annee_encours', '$id_ecole')");


   
echo "<script type='text/javascript'>
	swal(' Frais ajouté !', {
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

<?php
if (isset($_POST['btn_type'])) {
	// code...
	        $lib=addslashes($_POST['type_frais']);
			

            $req_classe=$con->query("SELECT * FROM type_autre_frais WHERE lib='$lib'  AND ecole='$id_ecole'");
            $data_classe=$req_classe->fetch_assoc();
            if (isset($data_classe['lib'])) {
                echo "<script type='text/javascript'>
            swal(' ce type existe déjà veuillez modifier sur la liste!', {
                                icon : 'success',
                                buttons: {        			
                                    confirm: {
                                        className : 'btn btn-success'
                                    }
                                },
                            });
        
        </script>";
               
        
            }else{
            
	
    $req_insert=$con->query("INSERT INTO type_autre_frais (lib, ecole) VALUES  ('$lib', '$id_ecole')");


   
echo "<script type='text/javascript'>
	swal(' type frais ajouté !', {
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
								<a href="administr_smenu_caisse.php">Caisse</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Entrée </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                   

		

<br>

<h4 class="card-title">Entrée Caisse</h4>

<form method="POST" action="caisse/admin.php">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
                           
		
                                        <div class="form-group">
                                        
												<label for="email2">Motif sortie </label>
												<select class="form-control" name="motif">
													<?php $req=$con->query("SELECT * FROM motif_sortie WHERE ecole='$id_ecole'");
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
												<label for="email2">Montant</label>
                                                <input type="hidden" name="type" value="sortie">
												<input type="number" class="form-control" id="montant" placeholder="Ex: 20000fc" name="montant" required>
												
											</div>
                                            
											<div class="form-group">
												<label for="email2">Devise  </label>
												<select class="form-control" name="devise">
													<option value="CDF">CDF</option>
                                                    <option value="USD">USD</option>
												</select> 
											</div>

                                            <div class="form-group">
												<label for="email2">Béneficiaire</label>
            
												<input type="text" class="form-control" id="beneficiaire" placeholder="" name="beneficiaire" required>
												
											</div>
				
                                            
                                            
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter </button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='administratif.php'">Annuler</button>
								</div>
							</div>
						</div>
					</div>
</form>
		

					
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
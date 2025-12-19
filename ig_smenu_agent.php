
	
<?php 

require("header_ig.php");
?>
<body>
<?php
if (isset($_POST['btn'])) {
	// code...
	$matricule=addslashes($_POST['matr']);
	$nom=addslashes($_POST['nom']);
	$post_nom=addslashes($_POST['pst']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lieunaiss=addslashes($_POST['lieu']);
	$datenaiss=addslashes($_POST['datenaiss']);
	$dateng=addslashes($_POST['dateng']);
	$etatcivi=addslashes($_POST['etatcivil']);
	$etude=addslashes($_POST['etude']);
	$grade=addslashes($_POST['grade']);
	$fonction=addslashes($_POST['fonction']);
	$type_ets=addslashes($_POST['type_ets']);
	$id_ets=addslashes($_POST['id_sd']);
    $dat=date("Y-m-d");
	$pswrd="1234";
	$id=substr($nom, 0,3).date("is");
    $id_majuscule=strtoupper($id);
	$req_all_fonc=$con->query("SELECT * FROM agent WHERE matricule='$matricule' AND nom='$nom' AND post_nom='$post_nom' AND prenom='$prenom' AND sexe='$sexe' AND datenaiss='$datenaiss' AND dat_eng='$dateng' AND id_ets='$libelle_ig'");
											
											$data_all_fonct=$req_all_fonc->fetch_assoc();

                                            if (isset($data_all_fonct['matricule'])) {
                                                echo "<script type='text/javascript'>
												swal('Agent ".$nom." ".$post_nom." Existe déjà !', {
																	icon : 'success',
																	buttons: {        			
																		confirm: {
																			className : 'btn btn-success'
																		}
																	},
																});
											
											</script>";
                                               
                                            }else{

                                           

												
	
    $req_insert_user=$con->query("INSERT INTO users VALUES ('$id_majuscule', '$pswrd', 'ig_agent')");
    $req_insert_provlnce=$con->query("INSERT INTO agent VALUES ('$id_majuscule','$matricule', '$nom','$post_nom','$prenom','$sexe', '$lieunaiss','$datenaiss','$dateng','$etatcivi','$etude','$grade','$fonction','$type_ets','$id_ets','$pswrd')");


    echo "<script type='text/javascript'>
    swal('Agent ".$nom." ".$post_nom." Ajouté !', {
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
						<h4 class="page-title">Agent IG</h4>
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
								<a href="">Gestion Agent</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							
						</ul>
					</div>
				
                    <br>
                   
                    
                    <br><br> 

<h4  style="color: blue;"   class="page-title">Gestion Agent <?php echo $libelle_ig?></h4>
<div class="row">
   <div class="col-sm-6 col-lg-3">
       <div class="card p-3">
           <div class="d-flex align-items-center">
               <span class="stamp stamp-md bg-secondary mr-3">
                   <i class="fas fa-adjust
"></i>
               </span>
               <div>
                   <h5 class="mb-1"><b><a href="ig_new_agent.php">Ajouter Agent<small></small></a></b></h5>
                   <small class="text-muted">Add</small>
               </div>
           </div>
       </div>
   </div>
   <div class="col-sm-6 col-lg-3">
       <div class="card p-3">
           <div class="d-flex align-items-center">
               <span class="stamp stamp-md bg-secondary mr-3">
                   <i class="flaticon-box-3"></i>
               </span>
               <div>
                   <h5 class="mb-1"><b><a href="">Validation <small></small></a></b></h5>
                   <small class="text-muted">Agent</small>
               </div>
           </div>
       </div>
   </div>
   <div class="col-sm-6 col-lg-3">
       <div class="card p-3">
           <div class="d-flex align-items-center">
               <span class="stamp stamp-md bg-secondary mr-3">
                   <i class="fas fa-book"></i>
               </span>
               <div>
                   <h5 class="mb-1"><b><a href="ig_rech_agent_affect.php">Affectation   <small></small></a></b></h5>
                   <small class="text-muted">Agent</small>
               </div>
           </div>
       </div>
   </div>
   <div class="col-sm-6 col-lg-3">
       <div class="card p-3">
           <div class="d-flex align-items-center">
               <span class="stamp stamp-md bg-secondary mr-3">
                   <i class="fas fa-graduation-cap"></i>
               </span>
               <div>
                   <h5 class="mb-1"><b><a href="ig_rech_tache.php">Attribuer tâche <small></small></a></b></h5>
                   <small class="text-muted">Agent</small>
               </div>
           </div>
       </div>
   </div>
</div>
<!--
<div class="row">
   <div class="col-sm-6 col-lg-3">
       <div class="card p-3">
           <div class="d-flex align-items-center">
               <span class="stamp stamp-md bg-secondary mr-3">
                   <i class="fas fa-th-large"></i>
               </span>
               <div>
                   <h5 class="mb-1"><b><a href="">Rechercher  <small>Agent</small></a></b></h5>
                   <small class="text-muted">Update</small>
               </div>
           </div>
       </div>
   </div>
   <div class="col-sm-6 col-lg-3">
       <div class="card p-3">
           <div class="d-flex align-items-center">
               <span class="stamp stamp-md bg-secondary mr-3">
                   <i class="fas fa-user-graduate"></i>
               </span>
               <div>
                   <h5 class="mb-1"><b><a href="">Controle dossier <small></small></a></b></h5>
                   <small class="text-muted">Agent</small>
               </div>
           </div>
       </div>
   </div>
   
</div>

<h4 style="color: green;" class="page-title">Monitoring</h4>


<div class="row">
<div class="col-sm-6 col-lg-3">
       <div class="card p-3">
           <div class="d-flex align-items-center">
               <span class="stamp stamp-md bg-success mr-3">
                   <i class="flaticon-folder"></i>
               </span>
               <div>
                   <h5 class="mb-1"><b><a href="">Liste Agent  <small></small></a></b></h5>
                   <small class="text-muted">Reader</small>
               </div>
           </div>
       </div>
   </div>
   <div class="col-sm-6 col-lg-3">
       <div class="card p-3">
           <div class="d-flex align-items-center">
               <span class="stamp stamp-md bg-success mr-3">
                   <i class="flaticon-folder"></i>
               </span>
               <div>
                   <h5 class="mb-1"><b><a href="ecole_menu_liste_enseignant.php">Liste agents <small></small></a></b></h5>
                   <small class="text-muted">Effectif</small>
               </div>
           </div>
       </div>
   </div>-->
  <!-- <div class="col-sm-6 col-lg-3">
       <div class="card p-3">
           <div class="d-flex align-items-center">
               <span class="stamp stamp-md bg-success mr-3">
                   <i class="flaticon-envelope-1"></i>
               </span>
               <div>
                   <h5 class="mb-1"><b><a href="ecole_menu_liste_enseignant_affect.php">Liste affectation <small></small></a></b></h5>
                   <small class="text-muted">Print</small>
               </div>
           </div>
       </div>
   </div>
   <div class="col-sm-6 col-lg-3">
       <div class="card p-3">
           <div class="d-flex align-items-center">
               <span class="stamp stamp-md bg-success mr-3">
                   <i class="flaticon-inbox"></i>
               </span>
               <div>
                   <h5 class="mb-1"><b><a href="ecole_menu_liste_titulaire.php">Liste titulaire  <small></small></a></b></h5>
                   <small class="text-muted">Print</small>
               </div>
           </div>
       </div>
   </div>

</div>-->










                        
                               
                               
                              
                            
                          
                           
                           
                           
					
					
					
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
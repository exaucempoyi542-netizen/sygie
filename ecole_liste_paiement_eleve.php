<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	} $id_aff=addslashes($_SESSION['username']);
		require("base.php");
require("variable_ecole.php");
$t=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
              $taux=$t->fetch_assoc();
              $tx=(int)$taux['montant'];
require("head_ecole.php");
	?>
<body>
	<?php /*
if (isset($_POST['btn'])) {
	// code...
	        $lib=addslashes($_POST['lib']);
			$premiere=addslashes($_POST['premiere']);
			$deuxieme=addslashes($_POST['deuxieme']);
			$troisieme=addslashes($_POST['troisieme']);
			$devise=addslashes($_POST['devise']);
			$categorie=addslashes($_POST['categorie']);
			$cycle=addslashes($_POST['cycle']);
			$classe=addslashes($_POST['classe']);
			$section=addslashes($_POST['section']);

            $req_classe=$con->query("SELECT * FROM frais WHERE lib='$lib' AND cycle='$cycle' AND categorie='$categorie' AND premiere='$premiere' AND deuxieme='$deuxieme' AND troisieme='$troisieme' AND classe='$classe' AND section='$section' AND ecole='$id_ecole'");
            $data_classe=$req_classe->fetch_assoc();
            if (isset($data_classe['lib'])) {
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
            
	
    $req_insert=$con->query("INSERT INTO frais (lib,categorie, premiere, deuxieme, troisieme, devise, annee, cycle, classe, section, ecole) VALUES  ('$lib', '$categorie', '$premiere', '$deuxieme','$troisieme','$devise', '$annee_encours', '$cycle', '$classe', '$section', '$id_ecole')");


   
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
}*/
?>	

<?php /*
if (isset($_POST['btn_type'])) {
	// code...
	        $lib=addslashes($_POST['type_frais']);
			

            $req_classe=$con->query("SELECT * FROM frais WHERE lib='$lib' AND cycle='$cycle' AND categorie='$categorie' AND premiere='$premiere' AND deuxieme='$deuxieme' AND troisieme='$troisieme' AND classe='$classe' AND section='$section' AND ecole='$id_ecole'");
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
            
	
    $req_insert=$con->query("INSERT INTO frais (lib,categorie, premiere, deuxieme, troisieme, devise, annee, cycle, classe, section, ecole) VALUES  ('$lib', '$categorie', '$premiere', '$deuxieme','$troisieme','$devise', '$annee_encours', '$cycle', '$classe', '$section', '$id_ecole')");


   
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
}*/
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


						

<?php require("raccourcis_ecole.php"); ?>
					
					



						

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

<?php require("menu_ecole.php"); ?>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">
				
				<div class="page-inner mt--5">
					<br><br>
				<?php 
$matricule=!empty($_GET['matricule']) ? trim($_GET['matricule']): '';
					
$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$matricule' AND ecole='$id_ecole'");
		$data_elev=$req_eleve->fetch_assoc();
		$nom=addslashes($data_elev['nom']);
		$post=addslashes($data_elev['post']);
		$prenom=addslashes($data_elev['prenom']);
		$cycle=addslashes($data_elev['cycle']);
		$classe=addslashes($data_elev['classe']);
		$section=addslashes($data_elev['section']);
					?>

<div class="page-header">
						<h4 class="page-title">Paiement</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="ecole.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="ecole_menu_liste_paiement.php">Reimpression reçu</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href=""><?php echo $nom." ".$post." ".$prenom;?></a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							
						</ul>
					</div><br><br>
                    <br>
                    <?php
						//$cat=$con->query("SELECT * FROM categorie WHERE ")

						?>


    
    <div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;"> LISTE DE PAIEMENT DE <?php echo $nom." ".$post." ".$prenom;?></span><br><hr>
Cycle: <span style="color:brown;"><?php echo $cycle; ?></span><br>
Classe:<span style="color:brown;"><?php echo $classe; ?></span><br>
Section:<span style="color:brown;"><?php echo $section; ?></span><br>

    </h4>
														
														
														</div>
										<div class="card-tools">
                                        
											<!--<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label">
													<i class="fa fa-pencil"></i>
												</span>
												Exporter
											</a>

											<a href="rapport/liste_eleve_classe.php" class="btn btn-info btn-border btn-round btn-sm">
												<span class="btn-label">
													<i class="fa fa-print"></i>
												</span>
												Imprimer
											</a>-->

											<form method="POST" action="rapport/rap_pyment_eleve.php">
					
						
							<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
							<input name="classe" value="<?php echo $classe;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">
							<input name="matricule" value="<?php echo $matricule;?>" type="hidden">
								
							
								
								
									
									<!--<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-print"></i>
											</span> Imprimer</button>
									<button class="btn btn-info btn-border btn-round btn-sm mr-2" onclick="javascript:window.location.href=''"><i class="fa fa-pencil">Exporter</i></button>
														-->
				</form>



										</div>
									</div>
								</div>
								</div>


								<?php 
if (isset($_POST['btn'])) {
	// code...
	        $ref=addslashes($_POST['ref']);
			
			$req_add_statut=$con->query("DELETE FROM recu WHERE ref='$ref'");
            
                echo "<script type='text/javascript'>
            swal(' paiement supprimer avec succès!', {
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
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            <th scope="col">N*</th>
								<th scope="col">Libéllé Frais</th>
								<th scope="col">Date paiement</th>
                                <th scope="col">Heure</th>
								<th scope="col">Montant</th>

								
								<th scope="col">Agent</th>
								<th scope="col" colspan="2">Action</th>
											</tr>
										</thead>
										<tbody>
                                        <?php
                                        $req=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND matricule='$matricule' AND ecole='$id_ecole' ORDER BY ref DESC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
							?>
							<tr>
								<th><?php echo $n; ?> </th>
								<th><?php echo $data['lib']; ?> </th>
								<th><?php echo $data['dat']; ?> </th>
                                <th><?php echo $data['heure']; ?> </th>
								<th><?php echo $data['montantpercu']; ?> <?php echo $data['devise']; ?></th>
								
								<th><?php $id_admin=$data['users']; 
                                $req_admin=$con->query("SELECT * FROM administratif WHERE id='$id_admin'");
                                $data_admin=$req_admin->fetch_assoc();
                                $nom=$data_admin['nom']??"Admin";
                                echo $nom;
                                
                                ?></th>
								
							<td><a href="recu_revoir/index_reimpr.php?id=<?php echo $data['ref']; ?>"><button style="margin-right: 20px;" type="button" class="btn btn-info btn-border btn-round btn-sms" data-bgcolor="royalblue" data-color="white"><i class="fa fa-print"></i> Voir reçu</button></a></td>
							<td>
							<form method="POST" action="">
								<input name="ref" value="<?php echo $data['ref'];?>" type="hidden">
									<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-trash"></i>
											</span> Supprimer</button>
											</td>
							<!--<a href="ecole_delete_paiement.php?id=<?php echo $data['ref']; ?>&table=recu&return=ecole_liste_paiement_eleve& matricule=<?php echo $matricule;?>"><button    type="button" class="btn" data-bgcolor="red" data-color="white"><i class="fa fa-trash"></i> Supprimer</button></a>
                            -->
						</form>
						</tr>

							<?php $n++; } ?>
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
	
	<!--annonce

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874"
     crossorigin="anonymous"></script>
 <ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-4214754254543874"
     data-ad-slot="1894645601"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
SYGIE -->
</body>
</html>
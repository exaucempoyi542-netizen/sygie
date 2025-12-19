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
			$id=$_POST['id'];
			
			$reqv=$con->query("SELECT * FROM eleve WHERE id='$id' AND annee='$annee_encours' AND ecole='$id_ecole'");
			$eleve=$reqv->fetch_assoc();
			ini_set('display_error', '0');

			require('head_ecole.php');
	?>
<body>
	<?php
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

            $req_classe=$con->query("SELECT * FROM frais WHERE lib='$lib' AND cycle='$cycle' AND categorie='$categorie' AND classe='$classe' AND section='$section' AND ecole='$id_ecole'");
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
								<a href="administr_new_rech_autr.php">Autres Paiement</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="administr_autr_rech_nom.php">Rechercher l'élève </a>
							</li>
                            <li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="administr_autr_rech_nom.php">Selectionner frais pour  </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"><?php echo $eleve['nom']; ?> <?php echo $eleve['post']; ?>  <?php echo $eleve['prenom']; ?></i>
							</li>
							
						</ul>
					</div>
                     


                    

<h4 class="text-blue h4">GRILLE DE L'ELEVE <?php echo $eleve['nom']; ?> <?php echo $eleve['post'];
							$cycle=addslashes($eleve['cycle']);
							$classe=addslashes($eleve['classe']);
							$section=addslashes($eleve['section']);
							$options=addslashes($eleve['options']);
							$categorie=addslashes($eleve['categorie']??"Aucune categorie");



							 ?><br>Cycle    : <span style="color:blue;">  <?php echo $cycle;?></span><br>
							 Classe    : <span style="color:blue;">  <?php echo $classe;?></span><br>
							 Section    : <span style="color:blue;">  <?php echo $section;?></span><br>
							  Option    : <span style="color:blue;">  <?php echo $options;?></span><br>
							</h4>
							<marquee> <p>Le montant inseré sera converti à la devise du frais en cas de différence</p></marquee>
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            <th scope="col">N*</th>
								
								<th scope="col">Frais  </th>
                                <th scope="col">Montant  </th>
                               <!-- <th scope="col">Montant payé</th>
								<th scope="col">Reste à payé</th>-->
								<th scope="col">Action</th>
												
											</tr>
										</thead>
										<tbody>
                                       
							<?php  
								$req_all_users=$con->query("SELECT * FROM autres_frais WHERE ecole='$id_ecole' AND cycle='$cycle' AND section='$section' OR section='Toutes' AND options='$options' OR options='Toutes' AND classe='$classe' OR classe='Toutes' ORDER BY classe ASC ");
											$num_fr=1;
											$total_usd=0;
											$total_cdf=0;
											while ($data_all_users=$req_all_users->fetch_assoc()){

                                               /* $premiere=$data_all_users['premiere'];
                                                $deuxieme=$data_all_users['deuxieme'];
                                                $troisieme=$data_all_users['troisieme'];
                                                $ttfrais=$premiere+$deuxieme+$troisieme;*/
												$mont=$data_all_users['montant']??'0';
												$libfrais=$data_all_users['type_frais'];
												
										?>
                                           
							<tr>
								<th><?php echo $num_fr; ?> </th>
								<th><?php echo $libfrais; ?> </th>
								<!--<th><?php echo $data['categorie']??"Aucune categorie"; ?> </th>-->
								<th><?php echo $data_all_users['montant']??"Aucun frais"; ?> <?php echo $data_all_users['devise']??"Aucune devise"; ?></th>
<!--
								<?php /*
								$reqpremiere=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours'  AND matricule='$id' AND ecole='$id_ecole' AND lib='$libfrais' ");
					$total_premiere=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {

						$montpercu=$paypremiere['montantpercu']??"0";
						$total_premiere=$total_premiere+$montpercu;
					}
						*/?>
					
					<td scope="col"><?php echo $total_premiere." ".$paypremiere['devise']??"Aucune devise"; ?></td>

					<td scope="col"><?php
					$rest=round($mont-$total_premiere,2);
					echo $rest." ".$data_all_users['devise']??"Aucune devise"; ?></td>

<?php //if($total_premiere==$mont){

?>
<td> <b><span style="color:blue"><?php echo "L'élève a déjà soldé Cette tranche";?></sapn></b></td>
<?php 

//}else{

?>
					-->		<td><form method="POST" enctype="multipart/form-data" action="recu_revoir/admin_autr.php">
								<input type="hidden" name="matricule" value="<?php echo $id; ?>">
								<input type="hidden" name="frais" value="<?php echo $data_all_users['id']; ?>">
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Montant</label>
		<div class="col-sm-12 col-md-10">
			<input name="montant" class="form-control" type="text"  required>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Devise</label>
		<div class="col-sm-12 col-md-10">
			<select name="devise" class="form-control">
				<option value="CDF">CDF</option>
				<option value="USD">USD</option>
			</select>
		</div>
	</div>
	<div class="form-group row">
			<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_categorie" value="Enregistrer le paiement">
										
										
									</div>
									
									
								</div>
			</div>
	
</form></td>

<?php //}?>



							</tr>
							     <?php $num_fr++; }?>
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
	<!--annonce adsens 

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874"
     crossorigin="anonymous"></script>
SYGIE 
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-4214754254543874"
     data-ad-slot="1894645601"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>-->
</body>
</html>
   <?php 
require("base.php");


 $id=!empty($_GET['id']) ? trim($_GET['id']) : '';
$req=$con->query("SELECT * FROM eleve WHERE id='$id'");
                            $req_agent=$req->fetch_assoc();
                            $nom=$req_agent['nom']??"";
                            $post=$req_agent['post_nom']??"";
                            $prenom=$req_agent['prenom']??"";
                            $id_ecole=$req_agent['ecole']??"";
                            $annee_encours="";
                            $req_annee=$con->query("SELECT * FROM annee WHERE ecole='$id_ecole' AND statut='on'");
                            $annee=$req_annee->fetch_assoc();
                            if (isset($annee['id'])) {
                            	$annee_encours=$annee['lib'];
                            }
                            $req_ecole=$con->query("SELECT * FROM ecole WHERE id='$id_ecole'");
                            $ecole=$req_ecole->fetch_assoc();

$section=addslashes($req_agent['section']);
$classe=addslashes($req_agent['classe']);
$cycle=addslashes($req_agent['cycle']);
$options=addslashes($req_agent['options']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta charset="utf-8">
	<title>SYGIE</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="assets/img/grise.jpg"/>

	<!-- Fonts and icons -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

	<script src="assets/js/plugin/webfont/webfont.min.js">



WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['assets/css/fonts.min.css']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});

	</script>
	

	<!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/atlantis.min.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">
	<link rel="stylesheet" href="assets/css/bacground.css">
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
	<!-- code adsens pour les annonces-->
	
	<script async src=https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874 crossorigin="anonymous"></script>
	
	<!-- code google search console pour diffusé les pages sur google-->
	<meta name="google-site-verification" content="dt_BkIuuHi-H1iQRfW4qVtbsRNXVatTKREzb2eLidxk" />

</head>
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
						<form class="navbar-left navbar-form nav-search mr-md-3" method="POST" action="recherche.php">
							<div class="input-group">
								<div class="input-group-prepend">
									<button type="submit" class="btn btn-search pr-1">
										<i class="fa fa-search search-icon"></i>
									</button>
								</div>
								<input name="recherche" type="text" placeholder="Rechercher  ..." class="form-control">
							</div>
						</form>
					</div>
					<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
						<li class="nav-item toggle-nav-search hidden-caret">
							<a class="nav-link" data-toggle="collapse" href="#search-nav" role="button" aria-expanded="false" aria-controls="search-nav">
								<i class="fa fa-search"></i>
							</a>
						</li>


						

<?php require("raccourcis_externe.php"); ?>
					
					



						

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

			<?php require("menu_externe.php"); ?>

			<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->
<center>
		<div class="main-panel">
    <div class="content">
        
			<br><br><br>
				<div class="page-inner mt--5">
					

   
					


<div class="col-12 col-md-8">
							<div class="card card-profile">
								<div class="card-header" style="background-image: url('assets/img/blogpost.jpg')">
									<div class="profile-picture">
										<div class="avatar avatar-xl">
                                        <?php $req=$con->query("SELECT * FROM photo WHERE id='$id'");

$data_pswrd=$req->fetch_assoc();
$photo=$data_pswrd['logo']??"";
?>
											<a href="photo_eleve/<?php echo $photo;?>">  <img src="photo_eleve/<?php echo $photo;?>" alt="..." class="avatar-img rounded-circle"> </a>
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
										<div class="name"><?php echo "Sexe: ".$req_agent['sexe']."<br> Catégorie : ".$req_agent['categorie'];?></div>
                                        
                                        <div class="job"> <?php echo strtoupper($ecole['lib']??"");?></div>
										
										
										<div class="view-profile">
											<a href="" class="btn btn-secondary btn-block">Matricule: <?php echo $req_agent['id'];?> </a>
										</div>
									</div>
								</div>
								<div class="card-footer">
									<div class="row user-stats text-center">
										<div class="col">
											<div class="title"><?php echo utf8_decode($req_agent['classe']);?></div>
											<div class="title"><?php echo $req_agent['cycle'];?></div>
										</div>
										<div class="col">
											<div class="number"><?php 
											if ($req_agent['section']!="Aucune") {
												echo strtoupper($req_agent['section']);
											}

											?></div>
											<div class="title"><?php 

											if ($req_agent['options']!="Aucune") {


											echo $req_agent['options'];
										}?></div>
										</div>
										<div class="col">
											<div class="number">Date d'inscription</div>
											<div class="title"><?php echo $req_agent['dat'];?></div>
										</div>
									</div>
								</div>





<?php $req_sel=$con->query("SELECT * FROM info_elev WHERE id='$id' ");
					$data_sel=$req_sel->fetch_assoc();?>


								<div class="card-footer">
									<div class="row user-stats text-center">
										<div class="col">
											<div class="title">Nom du père: <?php echo strtoupper(utf8_decode($data_sel['nom_pere']??""));?></div>
											<div class="title">Nom de la mère: <?php echo strtoupper(utf8_decode($data_sel['nom_mere']??""));?></div>
										</div>
										<div class="col">
											<div class="number"><?php echo strtoupper(utf8_decode($data_sel['prov_origine']??""));?></div>
											<div class="title"><?php echo strtoupper(utf8_decode($data_sel['territoire_orgine']??""));?></div>
											<div class="title"><?php echo strtoupper(utf8_decode($data_sel['secteur']??""));?></div>
										</div>
										<div class="col">
											<div class="number">Provenance: <?php echo strtoupper(utf8_decode($data_sel['adresse']??""));?></div>
											<div class="title"><?php echo strtoupper(utf8_decode($data_sel['tel']??""));?></div>
										</div>
									</div>
								</div>






							</div>
						</div>


<br><br>



<div class="col-12 col-md-8" style="overflow-x:auto;">
				<h4 style="font-weight: bold; color: black;">Résultat scolaire</h4>
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            
								<th scope="col">Pré-bulletin</th>
								<th scope="col">Fiche de cotes</th>
								
								
								
											</tr>
										</thead>
										<tbody>
                                
							<tr>
								<th><a href="bulletin/prebulletin_eleve.php?eleve=<?php echo $id;?>"> <i style="font-size: 90px;" class="flaticon-arrows-1 fs-1"></i></a> </th>
								<th><a onclick="conf()"><i style="font-size: 90px;" class="flaticon-arrows-1 fs-1"></i> </a></th>
								
							</tr>


							

							
							
							 
										</tbody>

										
									</table>

									  <!-- Extra Large Modal -->
                <script type="text/javascript">
    function conf() {
      // body...
    const modal = new bootstrap.Modal(document.getElementById("ExtralargeModal"));
    modal.show();
    }
  </script>

              <div class="modal fade" id="ExtralargeModal" tabindex="-1">
                <div class="modal-dialog modal-xl">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Fiche de cotes</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
												
												<th scope="col">Cours </th>
                                               
												
												
												<th scope="col">Fiche </th>

												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM affectation  WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND ecole='$id_ecole' ORDER BY classe ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
												$cours_id=addslashes($data_all_users['cours']);

											?>

											<tr>
												
												
												<td><?php
												$nombre_trimestre=0; 
												$req_cours=$con->query("SELECT * FROM cours WHERE id='$cours_id'");
												$data_cours=$req_cours->fetch_assoc();
												$lib_cycle=addslashes($data_cours['cycle']);
								$req_cycle=$con->query("SELECT * FROM cycle WHERE lib='$lib_cycle' AND ecole='$id_ecole'");
								$data_cycle=$req_cycle->fetch_assoc();
												$nombre_trimestre=addslashes($data_cycle['trimestre']??"");
												echo $data_cours['lib']??""; 

												?> </td>
                                               
												
                                              
                                                
													<td>
														<a title="Générer la grille" href="bulletin/grille_cours_eleve.php?eleve=<?php echo $id;?>&cours=<?php echo $cours_id;?>&classe=<?php echo $classe;?>&cycle=<?php echo $cycle;?>&section=<?php echo $section;?>&options=<?php echo $options;?>"><i class="fas fa-th"></i></a>

														
													
												 </td>

											</tr>
											<?php $num++; }  ?>
										</tbody>
									</table>

</div>



                      




                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    </div>
                  </div>
                </div>
              </div><!-- End Extra Large Modal-->


</div>


                        
<?php

                        $req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id' AND ecole='$id_ecole'");
		$data_elev=$req_eleve->fetch_assoc();
		$nom=addslashes($data_elev['nom']);
		$post=addslashes($data_elev['post']);
		$prenom=addslashes($data_elev['prenom']);
		$cycle=addslashes($data_elev['cycle']);
		$classe=addslashes($data_elev['classe']);
		$section=addslashes($data_elev['section']);
        $options=addslashes($data_elev['options']);
        $categorie=addslashes($data_elev['categorie']);
$lib_categorie=$categorie;

        $req_frais=$con->query("SELECT * FROM frais WHERE ecole='$id_ecole' AND annee='$annee_encours' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND categorie='$lib_categorie'");
$data_frais=$req_frais->fetch_assoc();
$devise="";
$premiere=0;
$deuxieme=0;
$troisieme=0;
if (isset($data_frais['id'])) {
  $devise=$data_frais['devise'];
  $devise_total=$devise;
$premiere=$data_frais['premiere'];
$deuxieme=$data_frais['deuxieme'];
$troisieme=$data_frais['troisieme'];
}

$matricule=$id;
 $req_recu=$con->query("SELECT * FROM recu WHERE matricule='$matricule' AND annee='$annee_encours'");
    $premiere_paye=0;
    $deuxieme_paye=0;
    $troisieme_paye=0;
    while ($recu=$req_recu->fetch_assoc()) {
      if ($recu['tranche']=="premiere") {
        $premiere_paye=$premiere_paye+(int)$recu['montantpercu'];
      }
      if ($recu['tranche']=="deuxieme") {
        $deuxieme_paye=$deuxieme+(int)$recu['montantpercu'];
      }
      if ($recu['tranche']=="troisieme") {
        $troisieme_paye=$troisieme_paye+(int)$recu['montantpercu'];
      }
      
    }
					?>



					<div class="col-12 col-md-8" style="overflow-x:auto;">
						<h4 style="font-weight: bold; color: black;">Frais scolaire</h4>
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            
								<th colspan="2" scope="col">Première tranche</th>
								<th colspan="2" scope="col">Deuxième tranche</th>
								<th colspan="2" scope="col">Troisième tranche</th>
								
								
											</tr>
										</thead>
										<tbody>
                                
							<tr>
								<th>Payé </th>
								<th>Reste </th>
								<th>Payé </th>
								<th>Reste </th>
								<th>Payé </th>
								<th>Reste </th>
							</tr>


							<tr>
								<th><?php
								$reste=0;
								 echo $premiere_paye." ".$devise; ?></th>
								<th><?php echo (int)$premiere-(int)$premiere_paye." ".$devise;
								$reste=$reste+(int)$premiere-(int)$premiere_paye; 

							?></th>
								<th><?php echo $deuxieme_paye." ".$devise; ?></th>
								<th><?php echo (int)$deuxieme-(int)$deuxieme_paye." ".$devise; 

								$reste=$reste+(int)$deuxieme-(int)$deuxieme_paye;

							?></th>
								<th><?php echo $troisieme_paye." ".$devise; ?></th>
								<th><?php echo (int)$troisieme-(int)$troisieme_paye." ".$devise; 
								$reste=$reste+(int)$troisieme-(int)$troisieme_paye;
							?></th>
							</tr>

							
							
							 
										</tbody>

										
									</table>

									<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            
								<th  scope="col">Total payé</th>
								<th  scope="col">Total reste</th>
								
								
											</tr>
										</thead>
										<tbody>

											<tr>
								<th><?php

								$total_reste=$reste;
								if ($reste<0) {
									$total_reste=0;
								}


								 echo (int)$premiere_paye+(int)$deuxieme_paye+(int)$troisieme_paye." ".$devise; ?> </th>
								<th><?php echo $total_reste." ".$devise; ?></th>
								
							</tr>

										</tbody>
									</table>
					
</div>

<div class="col-12 col-md-8" style="overflow-x:auto;">
						<h4 style="font-weight: bold; color: black;">Autres frais</h4>

					<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            
								<th  scope="col">Type</th>
								<th  scope="col">Montant payé</th>
								<th  scope="col">Reste à payer</th>
								
								
											</tr>
										</thead>
										<tbody>
		<?php $req_autre=$con->query("SELECT * FROM autres_frais WHERE ecole='$id_ecole' AND cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$options' AND annee='$annee_encours' ");
		$montant=0;
		$devise="";
		$total_paye=0;
		$total_reste=0;
		$devise_x="";
				while ($autre=$req_autre->fetch_assoc()) {
						$id_autre=$autre['id'];
						$montant=(int)$autre['montant'];
						$devise=$autre['devise'];
						$devise_x=$devise;
						$req_p=$con->query("SELECT * FROM recu_autre WHERE lib='$id_autre' AND matricule='$id'");
						$paye=0;
						$devise_paye="";
						while ($dp=$req_p->fetch_assoc()) {
							$paye=$paye+(int)$dp['montantpercu'];
							$devise_paye=$dp['devise'];
						}
											 ?>
                                
							<tr>
								<th><?php echo $autre['type_frais'];?></th>
								<th><?php echo $paye." ".$devise_paye;?> </th>
								<th><?php echo $montant-$paye." ".$devise_paye;?> </th>
								
							</tr>
							<?php 
							$total_reste=$total_reste+$montant-$paye;
							$total_paye=$total_paye+$paye;
							 } ?>


							
							
							 
										</tbody>

										
									</table>

									<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            
								<th  scope="col"><?php echo $total_paye." ".$devise_x;?></th>
								<th  scope="col"><?php echo $total_reste." ".$devise_x;?></th>
								
								
											</tr>
										</thead>
										<tbody>

											<tr>
								<th> </th>
								<th></th>
								
							</tr>

										</tbody>
									</table>
					
</div>


        <?php 



$mois=date("m");
// $id=$_POST['id'];
     $mois_converti="";
     if($mois=="05"){
         $mois_converti="MAI";
     }else if($mois=="01"){
             $mois_converti="JANVIER";
     }else if(	$mois=="02"){
             $mois_converti="FEVRIER";
         }else if($mois=="O3"){
                 $mois_converti="MARS";
         }else if($mois=="04"){
                 $mois_converti="AVRIL";
         }else if($mois=="06"){
             $mois_converti="JUIN";
         }else if($mois=="07"){
             $mois_converti="JUILLET";
         }else if($mois=="08"){
             $mois_converti="AOUT";
         }else if($mois=="09"){
             $mois_converti="SEPTEMBRE";
         }else if($mois=="10"){
             $mois_converti="OCTOBRE";
         }else if($mois=="11"){
             $mois_converti="NOVEMBRE";
         }else if($mois=="12"){
             $mois_converti="DECEMBRE";
         }

       

$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id'");
$data=$req_eleve->fetch_assoc();
            $nom=addslashes($data['nom']);
            $post=addslashes($data['post']);
            $prenom=addslashes($data['prenom']);
            $cycle=addslashes($data['cycle']);
            $classe=addslashes($data['classe']);
            $section=addslashes($data['section']);
            $option=addslashes($data['options']);


?>


    
<div style="overflow-x:auto;">
	<h4 style="font-weight: bold; color: black;">Preuves des peiements</h4>
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            <th scope="col">N*</th>
								
								<th scope="col">Libelle Paiement</th>
								<th scope="col">Montant</th>
								<th scope="col">Date paiement</th>
								<th scope="col">Reçu</th>
											</tr>
										</thead>
										<tbody>
                                        <?php 
							$total_cdf=0;
							$total_usd=0; 



							
						$req=$con->query("SELECT * FROM recu WHERE matricule='$id'");
							$n=1;
							while ($data=$req->fetch_assoc()) {
							
								$total_usd=$total_usd+$data['montantpercu'];
							?>
							<tr>
								<th><?php echo $n; ?> </th>
								
								<th><?php echo $data['lib']; ?> </th>
								
								<th><?php echo $data['montantpercu']; ?> <?php echo $data['devise']; ?></th>
								<th><?php echo $data['dat']; ?> </th>
								<th><a href="recu_revoir/scan_recu.php?id=<?php echo $data['ref']; ?>"><button style="margin-right: 20px;" type="button" class="btn btn-info btn-border btn-round btn-sms" data-bgcolor="royalblue" data-color="white"><i class="fa fa-print"></i> Voir reçu</button></a></th>
						
							</tr>
							<?php $n++; } 

//index_reimpr_eleve

							?>
							 <tr style="background-color: lawngreen;">  
        <th>TOTAL</th>

               <?php
			   
			   $reqfrais=$con->query("SELECT * FROM frais WHERE  cycle='$cycle' AND classe='$classe'  AND section='$section' AND annee='$annee_encours'  AND  ecole='$id_ecole'");
			   // load data frais
			   $datafrais=$reqfrais->fetch_assoc();
			   $premiere=$datafrais['premiere'];
			   $deuxieme=$datafrais['deuxieme'];
			   $troisieme=$datafrais['troisieme'];
			   $devise=$datafrais['devise'];
			 
			   $ttfrais=$premiere+$deuxieme+$troisieme;

			   //$conv=$total_cdf/$tx;
			   
               //$tt=$conv+$total_usd; ?> 
                <th>Frais à payer :<?php echo $ttfrais." ".$devise; ?></th>
                
                <th>Montant payé : <strong><?php echo round($total_usd,2)." ".$devise; ?> </strong></th>
                <th>Reste à payé : <?php echo round($ttfrais,2)-$total_usd." ".$devise; ?></th>
				<th> <?php 
					$p=$total_usd*100/$ttfrais;
					echo round($total_usd*100/$ttfrais, 1); ?> %</th>
              
			</tr>
										</tbody>
									</table>
					
</div>






<div style="overflow-x:auto;">
	<h4 style="font-weight: bold; color: black;">Registre des présences</h4>
					<table class="table table-head-bg-primary mt-4">
										<thead>
                                        <tr>
                                        <th  style="text-align: center;"  colspan="5" scope="col"> JOURS DU MOIS  <?php echo $mois_converti;?> </th>
      
								
							</tr>
										</thead>
										
											
						<tbody>
                        <tr>
								<?php 
									$dat=date('Y-').$mois."-01";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
                                                                     $statut="";
																	 $reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										
									}elseif($ordreprs['statut']=="Malade"){

										$couleur="green";
										$couleurtext="white";
										$statut="M";
									 }
									



									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 1 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-02";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 2 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-03";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 3 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-04";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 4 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-05";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 5 <?php echo $statut;?></span></th>
								</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-06";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 6 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-07";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }  


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 7 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-08";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 8 <?php echo $statut;?></span></th>
							<?php 
									$dat=date('Y-').$mois."-09";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 9 <?php echo $statut;?></span></th>
							<?php 
									$dat=date('Y-').$mois."-10";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 10 <?php echo $statut;?></span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-11";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 11 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-12";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 12 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-13";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 13 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-14";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 14 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-15";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 15 <?php echo $statut;?></span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-16";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 16 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-17";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 17 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-18";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 18 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-19";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 19 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-20";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 20 <?php echo $statut;?></span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-21";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 21 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-22";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 22 <?php echo $statut;?></span></th>
							<?php 
									$dat=date('Y-').$mois."-23";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 23 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-24";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 24 <?php echo $statut;?></span></th>
						
								<?php 
									$dat=date('Y-').$mois."-25";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 25 <?php echo $statut;?></span></th>
						</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-26";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 26 <?php echo $statut;?></span></th>
								<?php 
									$dat=date('Y-').$mois."-27";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 27 <?php echo $statut;?></span></th>
									<?php 
									$dat=date('Y-').$mois."-28";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 28 <?php echo $statut;?></span></th>
						<?php 
									$dat=date('Y-').$mois."-29";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 29 <?php echo $statut;?></span></th>
						<?php 
								if ($mois=="02") {
									
								}else {
									
							
						
									$dat=date('Y-').$mois."-30";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 30 <?php echo $statut;?></span></th>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-31";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence WHERE matricule='$id' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<th style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 31 <?php echo $statut;?></span></th>
								<th> </th>
								<th></th>
								<th></th>
								<th></th>
							<?php }?>
							</tr>
						<?php

							$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='$mois'");
				$nbr_present=0;
				$nbr_absent=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
					}else{
						// code...
						$nbr_absent++;
					}
				}


					

							
							?> 		 
										
													 
										
										
								


							


							<tr>
								<th colspan="3" scope="col">TOTAL</th>

								<th>
										<?php echo $nbr_present; ?>	jour(s)/Présent

												 </th>
												 <th>
												 <?php echo $nbr_absent; ?>	jour(s)/Absent
												 </th>
								
							</tr>
							<tr>
								<th colspan="3" scope="col">MOYENNE</th>

								<th>
										<?php echo $nbr_present; ?>	

												 </th>
												 <th> Statut : 
												 <?php //echo $nbr_absent; ?>	Regulier
												 </th>
								
							</tr>						
						
										</tbody>
									</table></div>
















					
					
					
				
							

						</div>
					</div>
 


<br><br>

				</div>

				</center>
				
			</div>

			
			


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
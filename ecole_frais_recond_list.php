<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
		require("base.php");
require("variable_ecole.php");
	?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title><?php echo $nom_ecole;?></title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="logo_ecole/<?php echo $ecole_logo;?>"/>

	<!-- Fonts and icons -->
	<script src="assets/js/plugin/webfont/webfont.min.js"></script><!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/atlantis.min.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">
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

</head>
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
			$option=addslashes($_POST['options']);
			$annee=addslashes($_POST['annee']);

            $req_classe=$con->query("SELECT * FROM frais WHERE premiere='$premiere' AND deuxieme='$deuxieme' AND troisieme='$troisieme' AND lib='$lib' AND cycle='$cycle' AND categorie='$categorie' AND classe='$classe' AND section='$section' AND options='$option' AND ecole='$id_ecole' AND annee='$annee'");
            $data_classe=$req_classe->fetch_assoc();
            if (isset($data_classe['annee'])) {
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
            
	
    $req_insert=$con->query("INSERT INTO frais (lib,categorie, premiere, deuxieme, troisieme, devise, annee, cycle, classe, section, ecole,options) VALUES  ('$lib', '$categorie', '$premiere', '$deuxieme','$troisieme','$devise', '$annee', '$cycle', '$classe', '$section', '$id_ecole','$option')");


   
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
//header("location: ecole_frais_recond_list.php?");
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
$cycle=addslashes($_GET['cycle']);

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
								<a href="ecole_smenu_paiement.php">Configuration</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="ecole_menu_frais_scolaire.php">Frais Scolaire</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="ecole_frais_sco_menu.php">Liste  </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"><?php echo $cycle;?></i>
							</li>
							
						</ul>
					</div>
                    
<br>
			 <center> <h4     class="page-title">LISTE  FRAIS SCOLAIRE CYCLE <?php echo $cycle;?> </h4>  </center>

<?php if ($cycle=="HUMANITE") {

 $req_sect=$con->query("SELECT * FROM section WHERE cycle='$cycle' AND ecole='$id_ecole'");
	$num_sect=1;
while ($data_section=$req_sect->fetch_assoc()) {
 $lib_sect=$data_section['lib']??"";
 //$lib_option=$data_section['lib']??"";
 ?>

 <h4  style="color: black;"   class="page-title">Section: <?php echo $num_sect.".".$lib_sect;?> </h4>
 <?php
 $req_opt=$con->query("SELECT * FROM options WHERE section='$lib_sect' AND ecole='$id_ecole'");
			$num_opt=1;
		while ($data_opt=$req_opt->fetch_assoc()) {
			$lib_opt=$data_opt['lib'];
		


  ?>   
 <h4  style="color: black;"   class="page-title">Option: <?php echo $num_opt.".".$lib_opt;?> </h4>
	
    <?php  
$num_class=1;
 $reqcat=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle' ORDER BY lib ASC");
 while ($class=$reqcat->fetch_assoc()) {
    
     $libclass=addslashes($class['lib']);
     
     ?>
    <b> <span style="color:blue"> <?php echo $libclass." ".$lib_opt;?> </span> </b>	
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            <th scope="col">Categorie  </th>
                                            
												<th scope="col">Frais </th>
                                                <th scope="col">1 Tranche  </th>
                                                <th scope="col">2 Tranche  </th>
                                                <th scope="col">3 Tranche  </th>
                                                
                                                <th scope="col">Total </th>
												<th style="align-text:center;" colspan="2" scope="col">Actions </th>
												
											</tr>
										</thead>
										<tbody>
												 <?php
												 /*
											$req_all_users=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole'	  ORDER BY lib ASC ");
											$num_fr=1;
											$total_usd=0;
											$total_cdf=0;
											while ($data_all_users=$req_all_users->fetch_assoc()){

                                               /* $premiere=$data_all_users['premiere'];
                                                $deuxieme=$data_all_users['deuxieme'];
                                                $troisieme=$data_all_users['troisieme'];
                                                $ttfrais=$premiere+$deuxieme+$troisieme;*/
												
												/*if ($data_all_users['devise']=="USD") {
									// code...
												$total_usd=$total_usd+$data_all_users['montant']??'0';
												}else{
													$total_cdf=$total_cdf+$data_all_users['montant']??'0';
													} */
												//$id_cat=addslashes($data_all_users['lib']);

											?>
											<!--<tr>
                                             <th><span style="color:blue"> <?php echo $num_fr.". Catégorie ".$id_cat;?> </span> </b>	
											</th>
											</tr>-->
											<?php
											$num_fr=1;
                                            $req_all_users=$con->query("SELECT * FROM frais WHERE ecole='$id_ecole' AND cycle='$cycle' AND section='$lib_sect' AND options='$lib_opt' AND classe='$libclass' AND annee='$annee_encours' ");
									    while ($frais=$req_all_users->fetch_assoc()) {
											# code...
										
                                                
                                            ?>
											<tr>
												
                                              
												
                                                
											
												<td><?php echo $frais['categorie'];?> </td>
												
												<td><?php echo $frais['lib'];?> </td>
                                                <td><?php echo $frais['premiere']??'0';?> <?php echo $frais['devise']??"";?> </td>
												<td><?php echo $frais['deuxieme']??'0';?> <?php echo $frais['devise']??"";?></td>
												<td><?php echo $frais['troisieme']??'0';?> <?php echo $frais['devise']??"";?> </td>
												

                                                <td><?php
												$premiere=$frais['premiere']??'0';
												$deuxieme=$frais['deuxieme']??'0';
												$troisieme=$frais['troisieme']??'0';

												$total_frais=$premiere+$deuxieme+$troisieme;
												
												
												echo $total_frais??'0';?> <?php echo $frais['devise']??"";?> </td>

												  
												<td>
													
														<a href="admin_delete.php?id=<?php echo $frais['id'];?>&table=frais&return=ecole_frais_recond_list"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 <td style="text-align: center;">
                                        
											<form method="POST" action="">
													<input type="hidden" name="cycle" value="<?php echo $cycle;?>">
										<input type="hidden" name="classe" value="<?php echo $libclass;?>">
										<input type="hidden" name="section" value="<?php echo $frais['section'];?>">
										<input type="hidden" name="premiere" value="<?php echo $frais['premiere'];?>">
										<input type="hidden" name="deuxieme" value="<?php echo $frais['deuxieme'];?>">
										<input type="hidden" name="troisieme" value="<?php echo $frais['troisieme'];?>">
										<input type="hidden" name="devise" value="<?php echo $frais['devise'];?>">
										<input type="hidden" name="categorie" value="<?php echo $frais['categorie'];?>">
										<input type="hidden" name="option" value="<?php echo $frais['options'];?>">
										<input type="hidden" name="devise" value="<?php echo $frais['devise'];?>">
									
										
                                        <input type="hidden" name="id" value="<?php echo $frais['id'];?>">

                                       <div class="form-group">
												<label for="email2">Nouvelle année</label>

												<select class="form-control" name="annee">
													<?php $req=$con->query("SELECT * FROM annee WHERE ecole='$id_ecole' AND statut='on'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>

                                                <button class="btn btn-success" name="btn">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Reconduire
										</button>

												</form>		
                                               
												 </td>
											
											</tr>
                                       <?php $num_fr++; }?>
												
										</tbody>
										<!--<tr style="background-color:lawngreen;">  
        <th>SOUS-TOTAL </th>
		
        
		<th  colspan="2"><?php echo $libclass." ".$lib_opt; ?></th>
               
		
				
				 
			
                <td><strong><?php echo round($total_usd,2); ?> USD</strong></td>
                <td><strong><?php echo round($total_cdf,2); ?> CDF</strong></td>
				<?php
				 $reqt=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
				 $taux=$reqt->fetch_assoc();
				 $tx=$taux['montant']??'0';
		   
				
				$total=$total_usd+$total_cdf/$tx; ?>
                
				
				
				
				<td>Total en USD:<strong><?php echo round($total,2); ?></strong></td>
              </tr>-->
			  
			 
			  <br>

	
									</table>
									
						
</div>


<?php $num_class++; } 
 $num_opt++;}

$num_sect++;}
    
}else {
    ?>


             <?php 
                                            $num=1;
                                             $reqclass=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle' ORDER BY lib ASC");
                                             while ($class=$reqclass->fetch_assoc()) {
                                                
                                                 $libclass=addslashes($class['lib']);
                                                 $class=$libclass;
                                                 ?>
                                                <b> <span style="color:blue"> <?php echo $num.". ".$class." ".$cycle;?> </span> </b>	
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            	<th scope="col">N°  </th>
                                            	<th scope="col">Catégorie  </th>
												<th scope="col">1ère Tranche  </th>
												<th scope="col">2ème Tranche  </th>
												<th scope="col">3ème Tranche  </th>
												<th scope="col">Total  </th>
                                               
												<th style="align-text:center;" colspan="2" scope="col">Actions </th>
												
											</tr>
										</thead>
										<tbody>
											
                                                 <?php
											$req_all_users=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole'		  ORDER BY lib ASC ");
											$num_fr=1;
											$total_usd=0;
											$total_cdf=0;
											while ($data_all_users=$req_all_users->fetch_assoc()){

                                               /* $premiere=$data_all_users['premiere'];
                                                $deuxieme=$data_all_users['deuxieme'];
                                                $troisieme=$data_all_users['troisieme'];
                                                $ttfrais=$premiere+$deuxieme+$troisieme;*/
												
												/*if ($data_all_users['devise']=="USD") {
									// code...
												$total_usd=$total_usd+$data_all_users['montant']??'0';
												}else{
													$total_cdf=$total_cdf+$data_all_users['montant']??'0';
													} */
												$id_cat=addslashes($data_all_users['lib']);
											?>
                                           
											<tr>
												
                                                <td><?php echo $num_fr;?> </td>
												
												
                                                <td><?php echo $data_all_users['lib'];?> </td>
											<?php
                                             $reqfrais=$con->query("SELECT * FROM frais WHERE ecole='$id_ecole' AND cycle='$cycle' AND classe='$class'  AND categorie='$id_cat' ORDER BY lib ASC");
                                             $frais=$reqfrais->fetch_assoc();
                                                
                                            ?>
                                                <td><?php echo $frais['premiere']??'0';?> <?php echo $frais['devise']??"";?> </td>
												<td><?php echo $frais['deuxieme']??'0';?> <?php echo $frais['devise']??"";?></td>
												<td><?php echo $frais['troisieme']??'0';?> <?php echo $frais['devise']??"";?> </td>
												

                                                <td><?php
												$premiere=$frais['premiere']??'0';
												$deuxieme=$frais['deuxieme']??'0';
												$troisieme=$frais['troisieme']??'0';

												$total_frais=$premiere+$deuxieme+$troisieme;
												
												
												echo $total_frais??'0'." ".$frais['devise']??"";?> </td>

												  
												<td>
													
														<a href="admin_delete.php?id=<?php echo $frais['id'];?>&table=frais&return=ecole_frais_list"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 <td style="text-align: center;">
                                        
											<form method="POST" action="">
													<input type="hidden" name="cycle" value="<?php echo $cycle;?>">
										<input type="hidden" name="classe" value="<?php echo $libclass;?>">
										<input type="hidden" name="section" value="<?php echo $frais['section'];?>">
										<input type="hidden" name="premiere" value="<?php echo $frais['premiere'];?>">
										<input type="hidden" name="deuxieme" value="<?php echo $frais['deuxieme'];?>">
										<input type="hidden" name="troisieme" value="<?php echo $frais['troisieme'];?>">
										<input type="hidden" name="devise" value="<?php echo $frais['devise'];?>">
										<input type="hidden" name="categorie" value="<?php echo $frais['categorie'];?>">
										<input type="hidden" name="option" value="<?php echo $frais['options'];?>">
										<input type="hidden" name="devise" value="<?php echo $frais['devise'];?>">
										<div class="form-group">
												<label for="email2">Nouvelle année</label>

												<select class="form-control" name="annee">
													<?php $req=$con->query("SELECT * FROM annee WHERE ecole='$id_ecole' AND statut='on'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
										
										
                                        <input type="hidden" name="id" value="<?php echo $frais['id'];?>">
                                       

                                                <button class="btn btn-success" name="btn">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Reconduire
										</button>

												</form>		
                                               
												 </td>
	
											</tr>
                                       <?php $num_fr++; }?>
											
										</tbody>
										<tr style="background-color:lawngreen;">  
        <th>SOUS-TOTAL </th>
		
        
		<th  colspan="2"><?php echo $class." ".$cycle; ?></th>
               
		
				
				 <td></td>
				<td></td>
				
                <td><strong><?php echo round($total_usd,2); ?> USD</strong></td>
                <td><strong><?php echo round($total_cdf,2); ?> CDF</strong></td>
				<?php
				 $reqt=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
				 $taux=$reqt->fetch_assoc();
				 $tx=$taux['montant']??'0';
		   
				
				$total=$total_usd+$total_cdf/$tx; ?>
                
				
				
				
				<td>Total en USD:<strong><?php echo round($total,2); ?></strong></td>
              </tr><br>
	
									</table>
									
						
</div>

<?php $num++; } 

}?>
					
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
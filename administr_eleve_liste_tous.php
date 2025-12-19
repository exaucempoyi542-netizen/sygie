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
	?>
<!DOCTYPE html>s
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title><?php echo $nom_ecole;?></title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="logo_ecole/<?php echo $ecole_logo;?>"/>

	<!-- Fonts and icons -->
	<script src="assets/js/plugin/webfont/webfont.min.js"></script>
	<!-- CSS Files -->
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
<meta name="google-site-verification" content="61Y_HfR106npyJidVrc1etwPrytg8YwAkCb-Y34GL_M" />

<?php  
if (isset($_POST['valider'])) {
	// code...
$eleve=addslashes($_POST['eleve']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);

	// code...
	$insert=$con->query("UPDATE eleve SET statut='on' WHERE id='$eleve'");

   
echo "<script type='text/javascript'>
	swal(' Validé !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
}
if (isset($_POST['invalider'])) {
	// code...
$eleve=addslashes($_POST['eleve']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);

	// code...
	$insert=$con->query("UPDATE eleve SET statut='off' WHERE id='$eleve'");

   
echo "<script type='text/javascript'>
	swal(' Invalidé !', {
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
<?php 
$annee=addslashes($_POST['annee']);
?>
<div class="page-header">
						<h4 class="page-title"><?php echo $annee;?></h4>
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
								<a href="administr_menu_list_eleve_tous.php">Liste</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							<li class="nav-item">
								<a href="">Elèves tous les cycles
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                   <center> <h4     class="page-title">LISTE DES ELEVES DE TOUS LES CYCLES </h4>  </center>


                   <div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title">Total Elève ---GF:<b><span style="color: red;"> 
                                                
                                               							
                                                                <?php $req_all_elev=$con->query("SELECT * FROM eleve  WHERE  ecole='$id_ecole'  AND annee='$annee'");
                                             $nbr_elev=0;
                                             while ($data_all_eleve=$req_all_elev->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>		 <span>---G:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE sexe='M'  AND ecole='$id_ecole' AND annee='$annee'  ");
                                             $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                         }
                                                         echo $nbr_elev_M;

                                                         ?> </span></b>

														<span>---F:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM eleve  WHERE sexe='F'  AND ecole='$id_ecole' AND annee='$annee' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b>
														 
														
														
														</div>
										<div class="card-tools">
                                        
                                        <form method="POST" action="rapport/liste_eleve_tous.php">
					
						
					<input name="annee" value="<?php echo $annee;?>" type="hidden">
					
					
						
						
							
							<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
										<i class="fa fa-print"></i>
									</span> Imprimer</button>
							<!--<button class="btn btn-info btn-border btn-round btn-sm mr-2" onclick="javascript:window.location.href=''"><i class="fa fa-pencil">Exporter</i></button>
									-->
		                    </form>
										</div>
									</div>
								</div>
								</div>
				<?php $req_cycle=$con->query("SELECT * FROM cycle WHERE lib='MATERNELLE' AND ecole='$id_ecole'");
                $data_cycle=$req_cycle->fetch_assoc();
                $cycle_mat=$data_cycle['lib']??"";

                    ?> 
                     <h4  style="color: blue;"   class="page-title"><?php echo $cycle_mat;?> </h4>    
                   
					
                                <?php $req_classedbase=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle_mat'");
                                $nbr=0;
                                while($data_classedbase=$req_classedbase->fetch_assoc()){
                                    $classmat=$data_classedbase['lib']??"";
                                    $nbr++;
                                    ?>
                               
                                <h4  style="color: red;"   class="page-title"><?php echo $classmat;?> </h4>    
                   
		
					<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th scope="col" >Categorie </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classmat' AND cycle='$cycle_mat' AND annee='$annee' AND ecole='$id_ecole' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>

											<tr style="color: black;">
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
                                               
												<td><?php echo $data_all_users['categorie'];?> </td>
                                               
												
												  
												
													 
										
										
												
											</tr>
											<?php $num++; }  ?>
                                            
                                            <tr>

                                            <td colspan="2">  <h6     class="page-title">  S-Total <span style="color:red;"><?php echo $classmat;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_G=$con->query("SELECT * FROM eleve  WHERE classe='$classmat' AND sexe='M' AND cycle='$cycle_mat' AND annee='$annee' AND ecole='$id_ecole'");
											$Gmat=0;
											while ($datag=$req_G->fetch_assoc()) {

												$Gmat++;
                                                

                                                }
											?>
                                            <td > <h6   class="page-title">G: <span style="color:blue;"><?php echo $Gmat;?></span></h6>    
                                            </td>
                                            <?php
                                            $req_F=$con->query("SELECT * FROM eleve  WHERE classe='$classmat' AND sexe='F' AND cycle='$cycle_mat' AND annee='$annee' AND ecole='$id_ecole' ");
											$Fmat=0;
											while ($datag=$req_F->fetch_assoc()) {

												$Fmat++;
                                                

                                                }
											?>
                                            <td ><h6  class="page-title">F:  <span style="color:blue;"><?php echo $Fmat;?></span></h6>    
                                           </td>
                                           <?php $GFmat=$Gmat+$Fmat; ?>
                                           <td ><h6    class="page-title">GF:  <span style="color:blue;"><?php echo $GFmat;?></span></h6>    
                                           </td>
                                           
                                            </tr>

										</tbody>
									</table></div>
                               <?php }?>
                            
                               <div style="overflow-x:auto;">
                               <table class="table table-head-bg-primary mt-4">

                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">  <h6     class="page-title">  Total <span style="color:blue;"><?php echo $cycle_mat;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_Gedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_mat'  AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGmat=0;
											while ($datagedbase=$req_Gedbase->fetch_assoc()) {

												$TGmat++;
                                                

                                                }
											?>
                                            <td > <h4   class="page-title">G: <span style="color:blue;"><?php echo $TGmat;?></span></h4>    
                                            </td>
                                            <?php
                                            $req_Fedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_mat' AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFmat=0;
											while ($datagedbase=$req_Fedbase->fetch_assoc()) {

												$TFmat++;
                                                

                                                }
											?>
                                            <td ><h4  class="page-title">F:  <span style="color:blue;"><?php echo $TFmat;?></span></h4>    
                                           </td>
                                           <?php $TGFmat=$TGmat+$TFmat; ?>
                                           <td ><h4     class="page-title">GF:  <span style="color:blue;"><?php echo $TGFmat;?></span></h4>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table></div>
                               <hr>
                                    <!--primaire-->
                               <?php $req_cycle=$con->query("SELECT * FROM cycle WHERE lib='PRIMAIRE' AND ecole='$id_ecole'");
                $data_cycle=$req_cycle->fetch_assoc();
                $cycle_pri=$data_cycle['lib']??"";

                    ?> 
                     <h4  style="color: blue;"   class="page-title"><?php echo $cycle_pri;?> </h4>    
                   
                                <?php $req_classedbase=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle_pri'");
                                $nbr=0;
                                while($data_classedbase=$req_classedbase->fetch_assoc()){
                                    $classpri=$data_classedbase['lib']??"";
                                    $nbr++;
                                    ?>
                               
                                <h4  style="color: red;"   class="page-title"><?php echo $classpri;?> </h4>    
                   
		
					<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th scope="col" >Categorie </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classpri' AND cycle='$cycle_pri' AND annee='$annee' AND ecole='$id_ecole' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>

											<tr style="color: black;">
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
                                               
												<td><?php echo $data_all_users['categorie'];?> </td>
                                               
												
												  
												
													 
										
										
												
											</tr>
											<?php $num++; }  ?>
                                            
                                            <tr>

                                            <td colspan="2">  <h6     class="page-title">  S-Total <span style="color:red;"><?php echo $classpri;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_G=$con->query("SELECT * FROM eleve  WHERE classe='$classpri' AND sexe='M' AND cycle='$cycle_pri' AND annee='$annee' AND ecole='$id_ecole'");
											$Gpri=0;
											while ($datag=$req_G->fetch_assoc()) {

												$Gpri++;
                                                

                                                }
											?>
                                            <td > <h6   class="page-title">G: <span style="color:blue;"><?php echo $Gpri;?></span></h6>    
                                            </td>
                                            <?php
                                            $req_F=$con->query("SELECT * FROM eleve  WHERE classe='$classpri' AND sexe='F' AND cycle='$cycle_pri' AND annee='$annee' AND ecole='$id_ecole' ");
											$Fpri=0;
											while ($datag=$req_F->fetch_assoc()) {

												$Fpri++;
                                                

                                                }
											?>
                                            <td ><h6  class="page-title">F:  <span style="color:blue;"><?php echo $Fpri;?></span></h6>    
                                           </td>
                                           <?php $GFpri=$Gpri+$Fpri; ?>
                                           <td ><h6    class="page-title">GF:  <span style="color:blue;"><?php echo $GFpri;?></span></h6>    
                                           </td>
                                           
                                            </tr>

										</tbody>
									</table></div>
                               <?php }?>
                            
                               <div style="overflow-x:auto;">
                               <table class="table table-head-bg-primary mt-4">

                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">  <h6     class="page-title">  Total <span style="color:blue;"><?php echo $cycle_pri;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_Gedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_pri'  AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGpri=0;
											while ($datagedbase=$req_Gedbase->fetch_assoc()) {

												$TGpri++;
                                                

                                                }
											?>
                                            <td > <h4   class="page-title">G: <span style="color:blue;"><?php echo $TGpri;?></span></h4>    
                                            </td>
                                            <?php
                                            $req_Fedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_mat' AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFpri=0;
											while ($datagedbase=$req_Fedbase->fetch_assoc()) {

												$TFpri++;
                                                

                                                }
											?>
                                            <td ><h4  class="page-title">F:  <span style="color:blue;"><?php echo $TFpri;?></span></h4>    
                                           </td>
                                           <?php $TGFpri=$TGpri+$TFpri; ?>
                                           <td ><h4     class="page-title">GF:  <span style="color:blue;"><?php echo $TGFpri;?></span></h4>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table></div>
                               <hr>     
                               <!--education de base-->
                               <?php $req_cycle=$con->query("SELECT * FROM cycle WHERE lib='EDUCATION DE BASE' AND ecole='$id_ecole'");
                $data_cycle=$req_cycle->fetch_assoc();
                $cycle_ebase=$data_cycle['lib']??"";

                    ?> 
                     <h4  style="color: blue;"   class="page-title"><?php echo $cycle_ebase;?> </h4>    
                   
				
                                <?php $req_classedbase=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle_ebase'");
                                $nbr=0;
                                while($data_classedbase=$req_classedbase->fetch_assoc()){
                                    $classbase=$data_classedbase['lib']??"";
                                    $nbr++;
                                    ?>
                               
                                <h4  style="color: red;"   class="page-title"><?php echo $classbase;?> </h4>    
                   
		
					<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th scope="col" >Categorie </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classbase' AND cycle='$cycle_ebase' AND annee='$annee' AND ecole='$id_ecole' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>

											<tr style="color: black;">
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
                                               
												<td><?php echo $data_all_users['categorie'];?> </td>
                                               
												
												  
												
													 
										
										
												
											</tr>
											<?php $num++; }  ?>
                                            
                                            <tr>

                                            <td colspan="2">  <h6     class="page-title">  S-Total <span style="color:red;"><?php echo $classbase;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_G=$con->query("SELECT * FROM eleve  WHERE classe='$classbase' AND sexe='M' AND cycle='$cycle_ebase' AND annee='$annee' AND ecole='$id_ecole'");
											$G=0;
											while ($datag=$req_G->fetch_assoc()) {

												$G++;
                                                

                                                }
											?>
                                            <td > <h6   class="page-title">G: <span style="color:blue;"><?php echo $G;?></span></h6>    
                                            </td>
                                            <?php
                                            $req_F=$con->query("SELECT * FROM eleve  WHERE classe='$classbase' AND sexe='F' AND cycle='$cycle_ebase' AND annee='$annee' AND ecole='$id_ecole' ");
											$F=0;
											while ($datag=$req_F->fetch_assoc()) {

												$F++;
                                                

                                                }
											?>
                                            <td ><h6  class="page-title">F:  <span style="color:blue;"><?php echo $F;?></span></h6>    
                                           </td>
                                           <?php $GF=$G+$F; ?>
                                           <td ><h6    class="page-title">GF:  <span style="color:blue;"><?php echo $GF;?></span></h6>    
                                           </td>
                                           
                                            </tr>

										</tbody>
									</table></div>
                               <?php }?>
                            
                               <div style="overflow-x:auto;">
                               <table class="table table-head-bg-primary mt-4">

                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">  <h6     class="page-title">  Total <span style="color:blue;"><?php echo $cycle_ebase;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_Gedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_ebase'  AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$Gedbase=0;
											while ($datagedbase=$req_Gedbase->fetch_assoc()) {

												$Gedbase++;
                                                

                                                }
											?>
                                            <td > <h4   class="page-title">G: <span style="color:blue;"><?php echo $Gedbase;?></span></h4>    
                                            </td>
                                            <?php
                                            $req_Fedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_ebase' AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$Fedbase=0;
											while ($datagedbase=$req_Fedbase->fetch_assoc()) {

												$Fedbase++;
                                                

                                                }
											?>
                                            <td ><h4  class="page-title">F:  <span style="color:blue;"><?php echo $Fedbase;?></span></h4>    
                                           </td>
                                           <?php $GFedbase=$Gedbase+$Fedbase; ?>
                                           <td ><h4     class="page-title">GF:  <span style="color:blue;"><?php echo $GFedbase;?></span></h4>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table></div>
<hr>
                                <!--humanite-->
                                <?php $req_cycle=$con->query("SELECT * FROM cycle WHERE lib='HUMANITE' AND ecole='$id_ecole'");
                $data_cycle=$req_cycle->fetch_assoc();
                $cycle_hum=$data_cycle['lib']??"";

                    ?> 
                     <h4  style="color: blue;"   class="page-title"><?php echo $cycle_hum;?> </h4> 

                     <?php $req_sect=$con->query("SELECT * FROM section WHERE cycle='$cycle_hum' AND ecole='$id_ecole'");
                  
                  while ($data_section=$req_sect->fetch_assoc()) {
                    $lib_sect=$data_section['lib']??"";
                  
                  
                     ?>   
                        <h4  style="color: black;"   class="page-title">Section: <?php echo $lib_sect;?> </h4> 
                   <?php $req_option=$con->query("SELECT * FROM options WHERE section='$lib_sect' AND ecole='$id_ecole'");
                   $nbropt=0;
                   while ($data_option=$req_option->fetch_assoc()) {

                    $lib_opt=$data_option['lib']??"";
              $nbropt++;
                     ?>
            <center><h4  style="color: black;"   class="page-title">Option: <?php echo $nbropt.".".$lib_opt;?> </h4> </center>
                              <?php   $req_classedbase=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle_hum'");
                                $nbrh=0;
                                while($data_classedbase=$req_classedbase->fetch_assoc()){
                                    $classhum=$data_classedbase['lib']??"";
                                    $nbrh++;
                               
                             ?>
                                
                                <h4  style="color: red;"   class="page-title"><?php echo $classhum;?> </h4>    
                   
		
					<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th scope="col" >Categorie </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classhum'  AND options='$lib_opt' AND cycle='$cycle_hum' AND annee='$annee' AND ecole='$id_ecole' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>

											<tr style="color: black;">
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
                                               
												<td><?php echo $data_all_users['categorie'];?> </td>	
											</tr>
											<?php $num++; }  ?>

                                            
                                            <tr>

                                            <td colspan="2">  <h6     class="page-title">  S-Total <span style="color:red;"><?php echo $classhum;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_G=$con->query("SELECT * FROM eleve  WHERE classe='$classhum' AND sexe='M' AND cycle='$cycle_hum' AND section='$lib_opt'AND annee='$annee' AND ecole='$id_ecole'");
											$Gpri=0;
											while ($datag=$req_G->fetch_assoc()) {

												$Gpri++;
                                                

                                                }
											?>
                                            <td > <h6   class="page-title">G: <span style="color:blue;"><?php echo $Gpri;?></span></h6>    
                                            </td>
                                            <?php
                                            $req_F=$con->query("SELECT * FROM eleve  WHERE classe='$classhum' AND sexe='F' AND cycle='$cycle_hum' AND annee='$annee' AND ecole='$id_ecole' ");
											$Fpri=0;
											while ($datag=$req_F->fetch_assoc()) {

												$Fpri++;
                                                

                                                }
											?>
                                            <td ><h6  class="page-title">F:  <span style="color:blue;"><?php echo $Fpri;?></span></h6>    
                                           </td>
                                           <?php $GFpri=$Gpri+$Fpri; ?>
                                           <td ><h6    class="page-title">GF:  <span style="color:blue;"><?php echo $GFpri;?></span></h6>    
                                           </td>
                                           
                                            </tr>

										</tbody>
									</table></div>

                                    <?php    } ?>
									<!--total option-->
                                    <div style="overflow-x:auto;">
                               <table class="table table-head-bg-primary mt-4">
                                
                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">  <h6     class="page-title">  Total <span style="color:blue;"><?php echo $lib_opt;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_Gedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum' AND options='$lib_opt' AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGopt=0;
											while ($dataopt=$req_Gedbase->fetch_assoc()) {

												$TGopt++;
                                                

                                                }
											?>
                                            <td > <h4   class="page-title">G: <span style="color:blue;"><?php echo $TGopt;?></span></h4>    
                                            </td>
                                            <?php
                                            $req_Fedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum' AND options='$lib_opt'AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFopt=0;
											while ($dataopt=$req_Fedbase->fetch_assoc()) {

												$TFopt++;
                                                

                                                }
											?>
                                            <td ><h4  class="page-title">F:  <span style="color:blue;"><?php echo $TFopt;?></span></h4>    
                                           </td>
                                           <?php $TGFopt=$TGopt+$TFopt; ?>
                                           <td ><h4     class="page-title">GF:  <span style="color:blue;"><?php echo $TGFopt;?></span></h4>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table></div>
                               <?php    }?>
							        <!--total section-->
                             <div style="overflow-x:auto;">
                               <table class="table table-head-bg-primary mt-4">
                           
                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">  <h6     class="page-title">  Total section: <span style="color:blue;"><?php echo $lib_sect;?></span></h6> 

                                            </td>
                                            <?php
											
                                            $req_Gedbsec=$con->query("SELECT * FROM eleve  WHERE  section='$lib_sect' AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGsec=0;
											while ($dataopt=$req_Gedbsec->fetch_assoc()) {

												$TGsec++;
                                                

                                                }
											?>
                                            <td > <h4   class="page-title">G: <span style="color:blue;"><?php echo $TGsec;?></span></h4>    
                                            </td>
                                            <?php
                                            $req_Fedsect=$con->query("SELECT * FROM eleve  WHERE  section='$lib_sect'AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFsect=0;
											while ($datasect=$req_Fedsect->fetch_assoc()) {

												$TFsect++;
                                                

                                                }
											?>
                                            <td ><h4  class="page-title">F:  <span style="color:blue;"><?php echo $TFsect;?></span></h4>    
                                           </td>
                                           <?php $TGFsect=$TGsec+$TFsect; ?>
                                           <td ><h4     class="page-title">GF:  <span style="color:blue;"><?php echo $TGFsect;?></span></h4>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table></div>
							   <?php    }?>
                               <!--fin section-->
							   <!--DEBUT TOTAL CYCLE HUMANITE-->
                               <div style="overflow-x:auto;">
                               <table class="table table-head-bg-primary mt-4">

                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">  <h6     class="page-title">  Total <span style="color:red;"><?php echo $cycle_hum;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_hum=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum'  AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGhum=0;
											while ($datahum=$req_hum->fetch_assoc()) {

												$TGhum++;
                                                

                                                }
											?>
                                            <td > <h4   class="page-title">G: <span style="color:blue;"><?php echo $TGhum;?></span></h4>    
                                            </td>
                                            <?php
                                            $req_Fhum=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum' AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFhum=0;
											while ($datahumf=$req_Fhum->fetch_assoc()) {

												$TFhum++;
                                                

                                                }
											?>
                                            <td ><h4  class="page-title">F:  <span style="color:blue;"><?php echo $TFhum;?></span></h4>    
                                           </td>
                                           <?php $TGFhum=$TGhum+$TFhum; ?>
                                           <td ><h4     class="page-title">GF:  <span style="color:blue;"><?php echo $TGFhum;?></span></h4>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table></div>
                                   
					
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
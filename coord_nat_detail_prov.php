<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>SYGIE</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="assets/img/grise.jpg"/>

	<!-- Fonts and icons -->
	<script src="assets/js/plugin/webfont/webfont.min.js"></script>
	
<?php 
require("base.php");
require("variable.php");
require("variable_coordination.php");
$id_prov=!empty($_GET['id_prov']) ? trim($_GET['id_prov']) : '';
?>
	<!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/atlantis.min.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">


</head>
<body>
<meta name="google-site-verification" content="61Y_HfR106npyJidVrc1etwPrytg8YwAkCb-Y34GL_M" />
	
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


						

<?php require("racourci_coord_nat.php"); ?>
					
					



						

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

<?php require("menu_coord_nat.php"); ?>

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
                    $req_prov=$con->query("SELECT * FROM coord_prov WHERE id='$id_prov'");
                    $data_prov=$req_prov->fetch_assoc();
                    $lib_prov=$data_prov['lib'];
?>
<div class="page-header">
						<h4 class="page-title">Coordination provinciale</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="coord_nat.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href=""> <?php echo $lib_prov;?> </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                    <center> <h4   class="page-title">EFFECTIFS SOUS-COORDINATION PROVINCIALE DE<span style="color: blue;"> <?php echo $lib_prov;?></span></h4>  </center>
                    <?php
                   
                    $req_sprov=$con->query("SELECT * FROM coord_sprov WHERE prov='$id_prov'");
                                                    $num=1;
														while ($data_sprov=$req_sprov->fetch_assoc()) {
															$id_spr=$data_sprov['id'];
																$lib_sprov=$data_sprov['lib'];

																
                                                                 $req_all_users=$con->query("SELECT * FROM ecole  WHERE coor_sprov='$lib_sprov' ORDER BY lib ASC");
                                                                $nbrecole=0;
                                                                                        while ($data_all_users=$req_all_users->fetch_assoc()) {
                                                                                   $req_ecole=$data_all_users['id']??"";
                                                                                            $nbrecole++;
                                   

                                                                                                            }
                                                                                                         $req_all_cresant=$con->query("SELECT * FROM coord_cresidant  WHERE coord_sprov='$id_spr' ");
                                                                                                            $nbr_cresidant=0;
                                                                                                            while ($data_all_cresident=$req_all_cresant->fetch_assoc()) {
                                                                                                                        $nbr_cresidant++;
                                                                                                                       
                                                                
                                                                                                                        }

                                                                                                                        $req_all_agent=$con->query("SELECT * FROM agent  WHERE id_ets='$id_spr' ");
                                                                                                                        $nbr_agent=0;
                                                                                                                        while ($data_all_agent=$req_all_agent->fetch_assoc()) {
                                                                                                                                    $nbr_agent++;
                                                                                                                                   
                                                                            
                                                                                                                                    }
                                                                                                                   
                                                                                                       

                                                                                                                        
?>
                                             <center> <h4   class="page-title"><?php echo $num.". S-Coordination de";?><span style="color: blue;"> <?php echo $lib_sprov;?></span></h4>  </center>


                    <div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title">
                                                                   Agents:<b><span style="color: green;"> 
                                                
                                               							 <?php 
                                                                         
                                                                         
                                                                         echo $nbr_agent;
                                                        																	

                                                        																					 ?></span> </b>

														 <span>C résidant:</span><b><span style="color: green;"> <?php echo $nbr_cresidant;?></b>

														        
                                                                
                                                                Ecoles:<b><span style="color: green;"> 
                                                <?php echo $nbrecole;?>
                                               							 </span> </b>

														 <span>Elèves:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE ecole='$req_ecole' ");
                                             $nbr_elev=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>

														<span>Ens:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM enseignant  WHERE ecole='$req_ecole' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b>
														 <span>Admin:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_admin=$con->query("SELECT * FROM administratif  WHERE ecole='$req_ecole'  ");
                                             $nbr_adm=0;
                                             while ($data_all_users=$req_all_admin->fetch_assoc()) {
                                                         $nbr_adm++;
                                                        
 
                                                         }
                                                         echo $nbr_adm;

                                                         ?> </span></b>
														
														
														</div>
										<div class="card-tools">
                                        
											<!--<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label">
													<i class="fa fa-pencil"></i>
												</span>
												Exporter
											</a>-->
											<form method="POST" action="rapport/coord_nat_sprov.php">
					
						
					<input name="id_prov" value="<?php echo $id_prov;?>" type="hidden">
					<input name="lib_sprov" value="<?php echo $lib_sprov;?>" type="hidden">
					
					
						
						
							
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
                                <center> <h5   class="page-title"><span style="color: blue;"> lISTE DES ECOLES</span></h5>  </center>

                                <div style="overflow-x:auto;">
                                <table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
                                                <th scope="col">ID école </th>
												<th scope="col">Nom école</th>
												<th scope="col">Elèves   </th>
												<th scope="col">Enseignants</th>
												<th scope="col">Administratifs</th>
												<th scope="col" colspan="2"></th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM ecole  WHERE coor_sprov='$lib_sprov'  ORDER BY lib ASC");
                                            $numecole=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
                                              
											?>
											<tr>
												<td><?php echo $numecole++  ;?></td>
                                                <td><?php echo $data_all_users['id'];?></td>
												<td><?php echo $data_all_users['lib'];?> </td>

												<td><?php $id=$data_all_users['id'];
												$req=$con->query("SELECT * FROM eleve WHERE ecole ='$id'");
												$n=0;
									while($reqtotal=$req->fetch_assoc()){

										$n++;
									}
									echo $n;
                                   
								?>
                                 <a href="coord_sprov_ecole_all_eleve.php?id=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>

											 </td>
                                             <td><b></B><?php $id=$data_all_users['id'];
												$req=$con->query("SELECT * FROM enseignant WHERE ecole='$id'");
												$n_ens=0;
									while($reqtotal=$req->fetch_assoc()){

										$n_ens++;
									}
									echo $n_ens;
								?></b>

									<a href="coord_sprov__ecole_all_ens.php?id=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>

											 </td>
                                             <td><?php $id=$data_all_users['id'];
												$req=$con->query("SELECT * FROM administratif WHERE ecole   ='$id'");
												$n_admin=0;
									while($reqtotal=$req->fetch_assoc()){

										$n_admin++;
									}
									echo $n_admin;
								?>   <a href="coord_sprov_ecole_all_admin.php?id=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit">Détail</i></a>

											 </td>
												<!--<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=sous_prov&return=admin_conf_sous_prov_liste"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 <td>
													
														<a href="admin_change_state.php?statut=on&users=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>

														
													
												 </td>-->
											</tr>
											<?php $numecole++;}  ?>
										</tbody>
									</table></div>

                                        <?php $num++; }  ?>






				<!--<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">N°</th>
							 <th scope="col">ID</th>
							 <th scope="col">Nom CP  </th>
							 <th scope="col">Agent CP </th>
							 <th scope="col"> SCP</th>
							 <th scope="col"> C Resident</th>
							 <th scope="col"> Ecoles</th>
                             <th scope="col">Elèves</th>
                             <th scope="col">Enseignants</th>
                             <th scope="col">Administratif</th>
                             <th colspan="3" scope="col">Actions</th>
                            
                            
											</tr>
										</thead>
										<tbody>
											<?php  
                                             $nbr_provall=0;
											 $nbr_ecoleall=0;
                                             $nbr_eleveall=0;
                                             $nbr_ensall=0;
											 $nbr_prov=1;
											 $nbr_sprovall=0;
                                             $nbr_cresidentall=0;
                                             $nbr_adminall=0;
											

                                           
                                            $nbr_sprov=0;
														$req_sprov=$con->query("SELECT * FROM coord_sprov WHERE prov='$id_prov'");
														while ($data_sprov=$req_sprov->fetch_assoc()) {
															$id_spr=$data_sprov['id'];
																$id_sprov=$data_sprov['lib'];
																$nbr_sprov++;
                                                                $nbr_sprovall++;

                                                                $req_all_agt_prov=$con->query("SELECT * FROM agent  WHERE id_ets='$lib_prov' ORDER BY nom ASC");
                                                                $nbr_agt_prov=0;
                                                             while ($data_all_agt_prov=$req_all_agt_prov->fetch_assoc()) {
                                                                $req_agt_prov=$data_all_agt_prov['id'];
                                                                         $nbr_agt_prov++;
                    
                                                                        
                                                                        }
                    

                                                                $req_all_cresident=$con->query("SELECT * FROM coord_cresidant  WHERE coord_sprov='$id_spr'  ");
                                                                $nbr_cresident=0;
                                                    while ($data_all_cresident=$req_all_cresident->fetch_assoc()) {
                                                       $req_cresident=$data_all_cresident['id'];
                                                                $nbr_cresident++;
                                                               
                                                                $nbr_cresidentall++;
           }

																$req_all_users=$con->query("SELECT * FROM ecole  WHERE coor_sprov='$id_sprov'  ORDER BY lib ASC");
                                                                $nbr_ecole=0;
										 while ($data_all_users=$req_all_users->fetch_assoc()) {
											$req_ecole=$data_all_users['id'];
													 $nbr_ecole++;
                                                     $nbr_ecoleall++;

                                                     $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE ecole='$req_ecole' AND statut='on'  ");
                                                     $nbr_eleve=0;
										 while ($data_all_eleve=$req_all_eleve->fetch_assoc()) {
											$req_eleve=$data_all_eleve['id'];
													 $nbr_eleve=$nbr_eleve+1;
                                                    
                                                     $nbr_eleveall++;
}
                                            $req_all_ens=$con->query("SELECT * FROM enseignant  WHERE ecole='$req_ecole' AND statut='on'  ");
                                                     $nbr_ens=0;
										 while ($data_all_ens=$req_all_ens->fetch_assoc()) {
											$req_ens=$data_all_ens['id'];
													 $nbr_ens++;
                                                     $nbr_ensall++;


}
                            $req_all_admin=$con->query("SELECT * FROM administratif  WHERE ecole='$req_ecole' AND statut='on'  ");
                                                     $nbr_admin=0;
										 while ($data_all_admin=$req_all_admin->fetch_assoc()) {
											$req_admin=$data_all_admin['id'];
													 $nbr_admin++;
                                                     $nbr_adminall++;


}
								
								
													?>
													
													<?php }?>
													 
											
														
                                             <tr>
                                                     <td><?php echo $nbr_prov;?></td>
													 <td><?php echo $id_prov;?></td>
													 <td><?php echo $lib_prov;?> </td>
													 <td><?php echo $nbr_agt_prov;?> </td>
                                                     <td><?php echo $nbr_sprov;?> </td>
                                                     <td><?php echo $nbr_cresident;?></td>
													 <td><?php echo $nbr_ecole;?> </td>
													 <td><?php echo $nbr_eleve;?> </td>
                                                     <td><?php echo $nbr_ens;?></td>
                                                     <td><?php echo $nbr_admin;?></td>


                                                     <td>
														<a title="Voir plus" href="coord_nat_detail_prov.php?id_prov=<?php echo $id_prov;?>"><i class="fas fa-th"></i></a>

														
													
												        </td>

													
		
		 
													  <td>
														 
															 <a href="admin_change_session.php?user=<?php echo $id_prov;?>&session=coord_prov"><i class="fas fa-user"></i></a>
		 
															 
														 
													  </td>
												 </tr>
		 
											<?php $nbr_prov++; 
                                        $nbr_provall++;
                                        }  ?>
                                         <tr>
                                               <th > TOTAL</th>
                                               <td> </td>
                                               
                                                  
                                        <th style="color: blue;"><?php echo $nbr_provall;?></th>
													 
													
													 <th style="color: blue;"><?php echo $nbr_agt_prov;?> </th>
                                                     <th style="color: blue;"><?php echo $nbr_sprovall;?> </th>
                                                     <th style="color: blue;" ><?php echo $nbr_cresidentall;?></th>
													 <th style="color: blue;"><?php echo $nbr_ecoleall;?> </th>
													 <th style="color: blue;"><?php echo $nbr_eleveall;?> </th>
                                                     <th style="color: blue;"><?php echo $nbr_ensall;?></th>
                                                     <th style="color: blue;"><?php echo $nbr_adminall;?></th>


                                                    
												 </tr>
		 

										</tbody>
                                        
									</table></div>-->
                                    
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
</body>
</html>
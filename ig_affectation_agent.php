<?php require('header_ig.php');?>
<body>
<?php
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
	
if (isset($_POST['btn'])) {
	// code...
	$id=addslashes($_POST['id_service']);
	$lib=addslashes($_POST['service']);
	$ets=addslashes($_POST['type_ets']);
	$id_ets=addslashes($_POST['id_sd']);
    $dat=date("Y-m-s");
	
	$reqselct_matr=$con->query("SELECT * FROM affect_agent WHERE id='$id'  ");
		$ord_matr=$reqselct_matr->fetch_assoc();

if (isset($ord_matr['id'])) {//pour verifie s'il y a une information existe deja 
	echo "<script type='text/javascript'>
												swal('Agent Est déjà affecté à un service !', {
																	icon : 'success',
																	buttons: {        			
																		confirm: {
																			className : 'btn btn-success'
																		}
																	},
																});
											
											</script>";
	// code...
}else{

    $req_insert_provlnce=$con->query("INSERT INTO affect_agent VALUES ('$id','$lib', '$ets','$id_ets','$dat')");


   
	echo "<script type='text/javascript'>
												swal('Agent ".$lib." Est affecté !', {
																	icon : 'success',
																	buttons: {        			
																		confirm: {
																			className : 'btn btn-success'
																		}
																	},
																});
											
											</script>";
// code...
       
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
						<h4 class="page-title">IG</h4>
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
								<a href="ig_smenu_agent.php">Affection</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<?php $req=$con->query("SELECT * FROM agent WHERE id='$id'");
                            $req_agent=$req->fetch_assoc();
                            ?>
							<li class="nav-item">
								<a href="">Agent :  <?php echo $req_agent['nom'];?></a>
							</li>
							
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
					
					<form method="POST" action="">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
										<input type="hidden" name="type_ets" value="IG" ?>
										<input type="hidden" name="id_sd" value="<?php echo $libelle_ig;?>" ?>
										<input type="hidden" name="id_service" value="<?php echo $id;?>" ?>
										
											
											<div class="form-group">
												<label for="email2">Service/cellule/departement  </label>
												<select class="form-control" name="service">
													
													<?php $req=$con->query("SELECT * FROM servic WHERE ets='$libelle_ig'");
                                                   while ($data_service=$req->fetch_assoc()){

                                                    ?>
                                                  

													<option value="<?php echo $data_service['indice'];?>">
                                                    <?php echo $data_service['indice'];?>
													</option>
                                                <?php } ?>
												</select>
												
												
											</div>
											
											
												
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Affecter l'agent</button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='ig_smenu_agent.php'">Annuler</button>
								</div>
							</div>
						</div>
					</div>
                    </form>


				<br><br>
                    <h4 class="page-title">Liste affectation agent </h4>
     				
				
					<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Noms </th>
												<th scope="col">Service/cellule </th>
												<th scope="col">Indice </th>
                                                <th scope="col">Etablissement </th>
												
                                                <th scope="col">Date d'affectation </th>
												<th scope="col" colspan="2">Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM affect_agent WHERE ets='IG' AND id_ets='$libelle_ig'  ORDER BY lib ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
                                                $req_affect=$data_all_users['id'];

												$indice=$data_all_users['lib'];
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
                                               <td> <?php
                                                $req=$con->query("SELECT * FROM agent WHERE id='$req_affect'");
												$data=$req->fetch_assoc();
												echo $data['nom']." ".$data['post_nom']." ".$data['prenom'];
											?>
                                                    </td>
													
							
												
							<?php
												$req_serv=$con->query("SELECT * FROM servic WHERE indice='$indice'");
												$data_serv=$req_serv->fetch_assoc();

												?>
                                                <td><?php echo $data_serv['lib'];?> </td>
												<td><?php echo $data_all_users['lib'];?> </td>
												
							
												
                                                 <td><?php echo $data_all_users['id_ets'];?> </td>
							
                                                </td>
                                                <td><?php echo $data_all_users['dat'];?> </td>
							
												 </td>
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=affect_agent&return=ig_affectation_agent"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 <td>
													
														<a href="ig_affectation_agent_update.php?id=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>

														
													
												 </td>
											</tr>
											<?php $num++; }  ?>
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

	
</body>
</html>
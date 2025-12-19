<?php require('header_agent_ig.php');?>
<body>
	
	<div class="wrapper">
		<div class="main-header">
			<!-- Logo Header -->
			<div class="logo-header" data-background-color="blue">
				
				<a href="photo_agent/<?php echo $pic;?>" class="logo">
					<img src="photo_agent/<?php echo $pic;?>" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">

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


						

<?php require("raccourci_agent_ig.php"); ?>
					
					



						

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

<?php require("menu_agent_ig.php"); ?>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">

			
				<br>

                <div class="page-inner mt--5">
                
                <div class="page-header">
						<h4 class="page-title">IG</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="ig_agent.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="ig_smenu_config.php">Effectif finaliste</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							
						</ul>
					</div>
                    <br>
                    <h4 style="color:blue;" class="page-title"> EFFECTIF GLOBAL FINALISTE PAR ECOLE </h4>
				 
				<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Identifiant </th>
												<th scope="col">Nom </th>
												<th scope="col">ENAFEP  </th>
												<th scope="col">TENASSOP  </th>
												<th scope="col">EXETAT  </th>
												
											</tr>
										</thead>
										<tbody>
											<?php 
											
											$req_all_users=$con->query("SELECT * FROM ecole ORDER BY lib ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
												$id_ecole=$data_all_users['id'];
												$primaire=0;
												$edbase=0;
												$humanite=0;
												$primaire_devise="";
												$edbase_devise="";
												$humanite_devise="";
												$req_primaire=$con->query("SELECT * FROM paiement_primaire WHERE ecole='$id_ecole'");
							while ($data_primaire=$req_primaire->fetch_assoc()) {
													# code...
								$primaire=$primaire+$data_primaire['primaire'];
								$primaire_devise=$data_primaire['devise'];
												}
												$req_edbase=$con->query("SELECT * FROM paiement_edbase WHERE ecole='$id_ecole'");
							while ($data_edbase=$req_edbase->fetch_assoc()) {
													# code...
								$edbase=$edbase+$data_edbase['montant'];
								$edbase_devise=$data_edbase['devise'];
												}

													$req_humanite=$con->query("SELECT * FROM paiement_humanite WHERE ecole='$id_ecole'");
							while ($data_humanite=$req_humanite->fetch_assoc()) {
													# code...
								$humanite=$humanite+$data_humanite['montant'];
								$humanite_devise=$data_humanite['devise'];
												}
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['id'];?> </td>
												<td><?php echo $data_all_users['lib'];?> </td>
												<td>

												<?php echo number_format($primaire);?>  <?php echo $primaire_devise;?></td>
												<td><?php echo number_format($edbase);?> <?php echo $edbase_devise;?></td>
												<td><?php echo number_format($humanite);?> <?php echo $humanite_devise;?></td>
												
												
													
										
											</tr>
											<?php $num++; }  ?>
										</tbody>
									</table></div>
					<!-- Card With Icon States Color
					<div class="row">
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body ">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="flaticon-coins text-success"></i>
											</div>
										</div>
										<div class="col-7 col-stats">
											<div class="numbers">
												<p class="card-category">Frais Examen Primaire</p>
												<h4 class="card-title">150GB</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body ">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="flaticon-coins text-success"></i>
											</div>
										</div>
										<div class="col-7 col-stats">
											<div class="numbers">
												<p class="card-category">Frais Examen Ed.Base</p>
												<h4 class="card-title">$ 1,345</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="flaticon-coins text-success"></i>
											</div>
										</div>
										<div class="col-7 col-stats">
											<div class="numbers">
												<p class="card-category">Frais Examen d'Etat</p>
												<h4 class="card-title">23</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="flaticon-users text-success"></i>
											</div>
										</div>
										<div class="col-7 col-stats">
											<div class="numbers">
												<p class="card-category">Total des <br>eleves</p>
												<h4 class="card-title">+45K</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
 -->


					
					
					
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
<?php require('header_ig.php');?>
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
								<a href="">configuration</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							</li>
                            
                            
						</ul>
					</div>
                       <br><br> 

                       <h4  style="color: blue;"   class="page-title">Configuration</h4>    
                       <div class="row">
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="fas fa-adjust
"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ig_annee.php">Année scolaire <small></small></a></b></h5>
										<small class="text-muted">Update</small>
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
										<h5 class="mb-1"><b><a href="ig_grade.php">Grade <small> Agent</small></a></b></h5>
										<small class="text-muted">IG</small>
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
										<h5 class="mb-1"><b><a href="ig_fonction.php">Fonction   <small>Agent</small></a></b></h5>
										<small class="text-muted">IG</small>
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
										<h5 class="mb-1"><b><a href="ig_service.php">Service  <small>Agent</small></a></b></h5>
										<small class="text-muted">IG</small>
									</div>
								</div>
							</div>
						</div>
					</div>
                    <!--<div class="row">
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-secondary mr-3">
										<i class="fas fa-th-large"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ig_dossier.php">Dossier  <small>Agent</small></a></b></h5>
										<small class="text-muted">IG</small>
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
										<h5 class="mb-1"><b><a href="ecole_categorie.php">Emplacement <small>élève</small></a></b></h5>
										<small class="text-muted">Configuration</small>
									</div>
								</div>
							</div>
						</div>
						
					</div>-->
                    <h4 style="color: green;" class="page-title">Configuration gestion administrative</h4>


                  <div class="row">
						  <div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-success mr-3">
										<i class="flaticon-folder"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="ig_dossier.php">Dossier  <small>a déposer</small></a></b></h5>
										<small class="text-muted">Pour tous</small>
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
										<h5 class="mb-1"><b><a href="ig_emplacement.php">Emplacement  <small></small></a></b></h5>
										<small class="text-muted">Courrier & document</small>
									</div>
								</div>
							</div>
						</div>
					<!--	<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-warning mr-3">
										<i class="fa fa-comment-alt"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="#">Frais <small>scolaire</small></a></b></h5>
										<small class="text-muted">Par trimestre</small>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-lg-3">
							<div class="card p-3">
								<div class="d-flex align-items-center">
									<span class="stamp stamp-md bg-danger mr-3">
										<i class="fa fa-users"></i>
									</span>
									<div>
										<h5 class="mb-1"><b><a href="#">Taux <small>caisse</small></a></b></h5>
										<small class="text-muted">Frais & tresorerie</small>
									</div>
								</div>
							</div>
						</div>-->
						

					</div>
				
                    
					<h5  style="color: red;"   class="page-title">Configuration Gestion financière</h5>


<div class="row">
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="d-flex align-items-center">
            <span class="stamp stamp-md bg-danger mr-3">
                    <i class="fa fa-dollar-sign"></i>
            

                </span>
                <div>
                    <h5 class="mb-1"><b><a href="ig_taux.php">Taux <small>caisse</small></a></b></h5>
                    <small class="text-muted">Frais & caisse</small>
                </div>
            </div>
        </div>
    </div>
    
   <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <span class="stamp stamp-md bg-warning mr-3">
                    <i class="fa fa-comment-alt"></i>
                </span>
                <div>
                    <h5 class="mb-1"><b><a href="inspection_generale_examen_primaire.php">Frais <small>ENAFEP</small></a></b></h5>
                    <small class="text-muted">Primaire</small>
                </div>
            </div>
        </div>
    </div>
    
   <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <span class="stamp stamp-md bg-warning mr-3">
                    <i class="fa fa-comment-alt"></i>
                </span>
                <div>
				<h5 class="mb-1"><b><a href="inspection_generale_examen_edbase.php">Frais <small>TENASSOP</small></a></b></h5>
                    <small class="text-muted">ED. Base</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <span class="stamp stamp-md bg-danger mr-3">
                    <i class="fa fa-users"></i>
                </span>
                <div>
                    <h5 class="mb-1"><b><a href="inspection_generale_examen_humanite.php">Frais <small>EXETAT</small></a></b></h5>
                    <small class="text-muted">Humanite</small>
                </div>
            </div>
        </div>
    </div>
    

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

	<!-- Atlantis DEMO methods, don't include it in your project! 
	<script src="assets/js/setting-demo.js"></script>
	<script src="assets/js/demo.js"></script>

	-->	
	<iframe src="publicite_body.html" style="width:100%; height:70px;">

</body>
</html
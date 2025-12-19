
<?php require('header_ig.php');?>
<body>
	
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

			<?php
if (isset($_POST['btn'])) {
	// code...
	$lib=addslashes($_POST['lib']);
	$montant=addslashes($_POST['montant']);
	$devise=addslashes($_POST['devise']);
	
    $req_insert=$con->query("INSERT INTO frais_edbase(lib, montant, devise) VALUES('$lib', '$montant', '$devise')");


   
echo "<script type='text/javascript'>
	swal('".$lib."  ajouté !', {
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
				


				<div class="page-inner mt--5">
<br><br>
				<div class="page-header">
						<h4 class="page-title">IG</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="ig_smenu_config.php">Configuration</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Frais TENASSOP</a>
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
											<div class="form-group">
												<label for="email2">Libellé Frais</label>
												<input type="text" class="form-control" id="lib"  name="lib" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Montant</label>
												<input type="number" class="form-control" id="lib"  name="montant" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Devise</label>
												<select class="form-control"  name="devise">
													<option value="CDF">CDF</option>
													<option value="USD">USD</option>
												</select>
												
											</div>
												
											
										
										</div>


									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter</button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='admin_session.php'">Annuler</button>
								</div>
							</div>
						</div>
					</div>
</form>

<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4 "  style="width: 800px; ">
									<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">lib </th>
												<th scope="col">Montant </th>
												<th scope="col" colspan="2"></th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM frais_edbase ORDER BY lib ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['lib'];?> </td>
												<td><?php echo $data_all_users['montant'];?> <?php echo $data_all_users['devise'];?></td>
												<td>
													
										<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=frais_edbase&return=inspection_generale_examen_edbase"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 <td>
													
												 <a href="ig_fraisedbase_update.php?idfonction=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>

													
												 </td>
												 
											</tr>
											<?php $num++; }  ?>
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
	<iframe src="publicite_body.html" style="width:100%; height:70px;">

</body>
</html>
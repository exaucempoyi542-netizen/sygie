
	
<?php 

require("header_ig.php");
?>
<body>

<?php
if (isset($_POST['btn'])) {
	// code...
	$lib=addslashes($_POST['lib']);
	$proved=addslashes($_POST['province']);

	$pswrd="1234";
	$id=substr($lib, 0,3).date("is");
	$id_majuscule=strtoupper($id);

	$reqselct_matr=$con->query("SELECT * FROM ipp WHERE lib='$lib' AND proved='$proved' AND ig='$identifiant'  ");
		$ord_matr=$reqselct_matr->fetch_assoc();

if (isset($ord_matr['lib'])) {//pour verifie s'il y a une information qui conrneles champs de larequette selectionner 
	echo "<script type='text/javascript'>
	swal('IPP ".$lib." Existe déjà !', {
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
	$req_insert_user=$con->query("INSERT INTO users VALUES ('$id_majuscule', '$pswrd', 'ipp')");
    $req_insert_provlnce=$con->query("INSERT INTO ipp VALUES ('$id_majuscule','$lib', '$proved','$identifiant','$pswrd')");


   
echo "<script type='text/javascript'>
	swal('IPP ".$lib." ajoutée !', {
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
								<a href="">IPP</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Ajouter</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
                    <br>
                   
                    



                    <h4 style="color:blue" class="page-title">AJOUTER IPP <?php echo $libelle_ig;?></h4>
                    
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
												<label for="email2">Libellé IPP</label>
												<input type="text" class="form-control" id="lib" placeholder="EX. LUKUNGA" name="lib" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Province Ed. </label>
												<select class="form-control" name="province">
													<?php $req=$con->query("SELECT * FROM provincial");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['id'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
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
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Identifiant </th>
												<th scope="col">Libellé </th>
												<th scope="col">Proved </th>
												<th scope="col">IG </th>
												<th scope="col" colspan="3"></th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM ipp WHERE ig='$identifiant' ORDER BY lib ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['id'];?> </td>
												<td><?php echo $data_all_users['lib'];?> </td>
												<td><?php $id_prov=$data_all_users['proved'];
												$req=$con->query("SELECT * FROM provincial WHERE id='$id_prov'");
												$data=$req->fetch_assoc();
												echo $data['lib']??"";?>
											</td>
												<td><?php $id=$data_all_users['ig'];
												$req=$con->query("SELECT * FROM inspection_generale WHERE username='$id'");
												$data=$req->fetch_assoc();
												echo $data['lib']??"";
											?> </td>
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=ipp&return=ig_new_ipp"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 <td>
													
														<a href="admin_change_state.php?statut=on&users=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>

														
													
												 </td>
												  <td>
													
														<a href="admin_change_session.php?user=<?php echo $data_all_users['id'];?>&session=ipp"><i class="fas fa-user"></i></a>

														
													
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
</body>
</html>
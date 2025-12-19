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
	<?php
 if (isset($_POST['btn_souscrire'])) {
    // code...
	$lib=addslashes($_POST['lib']);
	$montant=addslashes($_POST['montant']);
	$devise=addslashes($_POST['devise']);
	$periode=addslashes($_POST['periode']);
$dat=date("Y-m-d");
$expire=date('Y-m-d', strtotime("$dat +$periode day"));

$req=$con->query("INSERT INTO paiement_service(ecole, lib, montant, devise, periode, expire, statut, dat) VALUES ('$id_ecole', '$lib', '$montant', '$devise', '$periode', '$expire', 'en attente', '$dat')");


  echo "<script type='text/javascript'>
	swal('Ajouté !', {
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
<script type="text/javascript">
  function payer() {
    // body...
   $.ajax({
  url: 'https://www.e-com-easypay.com/v1/payment/initialization?cid=Y05BeXZ4MEk0SlVMMXhJME9QS2dmYVRROU9YYTBzS3Axcm8wYm5yU0IwZDRObUxBSzZDZQ==&token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE3MTI2NzI5OTEsImp0aSI6IkpkVVwvc245QlhmSGx0QmI1S0tOMDVLSGFCcnQwK1ZwS2tTdXdWSWpZMERZPSIsImlzcyI6ImVDb21TQVMtU2VjdXJlZFNlcnZlciIsIm5iZiI6MTcxMjY3MzAwMSwiZXhwIjoxNzEyNjgwMjAxLCJkYXRhIjp7InVzZXJJZCI6MjIyOX19.Ksr5nBLqCw9evC-6XUhDEeHQZduoATovW_nqrewOnlo',
  method: 'POST',     
  contentType: "application/json; charset=utf-8",
  dataType: "json",
  data: JSON.stringify({
      order_ref: Math.random(1,9999),
      amount: document.getElementById('montant').value,
      currency:document.getElementById('devise').value,
      description:"Paiement Produits & Services",
       success_url:"https://www.sygie.net/rapport/paiement_service.php?id="+document.getElementById('id').value,
      error_url:"https://www.sygie.net/rapport/service_erreur.php?id="+document.getElementById('id').value,
      cancel_url:"https://www.sygie.net/ecole.php",
      language:"fr",
      channels:[{channel:"CREDIT CARD"},{channel:"MOBILE MONEY"}],
     customer_name:"<?php echo $nom_ecole; ?>",
      customer_email:"<?php echo $id_ecole; ?>"             
  }),
    success: function(response) { 
        if(response.code==1){
            window.location.href= "https://www.e-com-easypay.com/v1/payment/initialization?reference="+response.reference;
        }else{
            alert(response.message);                          
        } 
    },
    error: function(error_data) { 
        alert(error_data); 
    }
  });

  }
</script>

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

<div class="page-header">
						<h4 class="page-title">Achat</h4>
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
								<a href="ecole_service.php">Produits & services</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							
						</ul>
					</div>
				
					<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Libellé </th>
												<th scope="col">Montant </th>
												<th scope="col">Période de validité </th>
												<th scope="col"></th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM service  ORDER BY lib ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['lib'];?> </td>
												<td><?php echo $data_all_users['montant'];?> <br><?php echo $data_all_users['devise'];?> </td>
												<td><?php 

												if ($data_all_users['lib']=="A vie") {
													# code...
													echo " A vie";
												}else{
													echo $data_all_users['periode']." jours";
												}

												?> </td>
												
												<td>
												<?php 
												$lib=addslashes($data_all_users['lib']);

												$req_souscrire=$con->query("SELECT * FROM paiement_service WHERE lib='$lib' AND ecole='$id_ecole' AND statut='en attente'"); 
												$data_paiement=$req_souscrire->fetch_assoc();
												if (!isset($data_paiement['montant'])) {
													# code...
												
												?>
													<form method="POST" action="">
													
													<input type="hidden" name="lib" value="<?php echo $data_all_users['lib'];?>" />
													<input type="hidden" name="montant" value="<?php echo $data_all_users['montant'];?>" />
													<input type="hidden" name="devise" value="<?php echo $data_all_users['devise'];?>" />
													<input type="hidden" name="periode" value="<?php echo $data_all_users['periode'];?>" />
													   <div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn_souscrire" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Souscrire</button>
								</div> 

													</form>
														
<?php }else{
	# code...
	?>
													
													<input type="hidden" id="id" value="<?php echo $data_all_users['id'];?>" />
													<input type="hidden" id="montant" value="<?php echo $data_all_users['montant'];?>" />
													<input type="hidden" id="devise" value="<?php echo $data_all_users['devise'];?>" />
													<input type="hidden" id="periode" value="<?php echo $data_all_users['periode'];?>" />
													   <div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn_souscrire" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Payer <?php echo $data_paiement['montant']; ?>  <?php echo $data_paiement['devise']; ?></button>
								</div> 

												

	<?php
} ?>
														
													
												 </td>
												 <!--<td>
													
														<a href="admin_change_state.php?statut=on&users=<?php echo $data_all_users['lib'];?>"><i class="fas fa-edit"></i></a>

														
													
												 </td>-->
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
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
require('head_ecole.php');
	?>
<body>
	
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
      description:"Paiement Acquisition",
       success_url:"https://www.sygie.net/rapport/paiement_acquisition.php?ecole=<?php echo $id_ecole; ?>",
      error_url:"https://www.sygie.net/rapport/acquisition_erreur.php?ecole=<?php echo $id_ecole; ?>",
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
						<h4 class="page-title">Configuration</h4>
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
								<a href="ecole_abonnement.php">Acquisition</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							
						</ul>
					</div>
				
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										
									</div>

<?php
$req_acquisition=$con->query("SELECT * FROM acquisition WHERE ecole='$id_ecole'");
$data_acq=$req_acquisition->fetch_assoc();

 ?>
								</div>
								<div class="card-action">
								<h4>Voulez-vous payer <?php echo $data_acq['montant']; ?> <?php echo $data_acq['devise']; ?> pour l'acquisition du SYGIE? </h4>
									<input type="hidden" name="montant" id="montant" value="<?php echo $data_acq['montant']; ?>">
									<input type="hidden" name="devise" id="devise" value="<?php echo $data_acq['devise']; ?>">
									<button onclick="payer()" style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Payer </button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='ecole.php'">Annuler</button>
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
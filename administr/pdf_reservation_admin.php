<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	 require("base.php");
			$req=$con->query("SELECT * FROM organisation");
			$data=$req->fetch_assoc();
			$nom=$data['nom']??"";
			$description=$data['description']??"";
			$logo=$data['logo']??"";
			$adr=$data['adr']??"";
			$tel=$data['tel']??"";
?>

<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title><?php echo $_SESSION["username"]; ?></title>

	<!-- Site favicon -->
	<link rel="apple-touch-icon" sizes="180x180" href="logo/<?php echo $logo; ?>">
	<link rel="icon" type="image/png" sizes="32x32" href="logo/<?php echo $logo; ?>">
	<link rel="icon" type="image/png" sizes="16x16" href="logo/<?php echo $logo; ?>">
	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="vendors/styles/core.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'UA-119386393-1');
	</script>
</head>
<body>
	

	<div class="header">
		<div class="header-left">
			<div class="menu-icon dw dw-menu"></div>

		</div>
		<div class="header-right">
			<div class="dashboard-setting user-notification">
				<div class="dropdown">
					<a class="dropdown-toggle no-arrow" href="javascript:;" data-toggle="right-sidebar">
						<i class="dw dw-settings2"></i>
					</a>
				</div>
			</div>
		

		</div>
	</div>

	<div class="right-sidebar">
		<div class="sidebar-title">
			<h3 class="weight-600 font-16 text-blue">
				Layout Settings
				<span class="btn-block font-weight-400 font-12">User Interface Settings</span>
			</h3>
			<div class="close-sidebar" data-toggle="right-sidebar-close">
				<i class="icon-copy ion-close-round"></i>
			</div>
		</div>
		<div class="right-sidebar-body customscroll">
			<div class="right-sidebar-body-content">
				<h4 class="weight-600 font-18 pb-10">Header Background</h4>
				<div class="sidebar-btn-group pb-30 mb-10">
					<a href="javascript:void(0);" class="btn btn-outline-primary header-white active">White</a>
					<a href="javascript:void(0);" class="btn btn-outline-primary header-dark">Dark</a>
				</div>

				<h4 class="weight-600 font-18 pb-10">Sidebar Background</h4>
				<div class="sidebar-btn-group pb-30 mb-10">
					<a href="javascript:void(0);" class="btn btn-outline-primary sidebar-light ">White</a>
					<a href="javascript:void(0);" class="btn btn-outline-primary sidebar-dark active">Dark</a>
				</div>

				<h4 class="weight-600 font-18 pb-10">Menu Dropdown Icon</h4>
				<div class="sidebar-radio-group pb-10 mb-10">
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-1" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-1" checked="">
						<label class="custom-control-label" for="sidebaricon-1"><i class="fa fa-angle-down"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-2" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-2">
						<label class="custom-control-label" for="sidebaricon-2"><i class="ion-plus-round"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-3" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-3">
						<label class="custom-control-label" for="sidebaricon-3"><i class="fa fa-angle-double-right"></i></label>
					</div>
				</div>

				<h4 class="weight-600 font-18 pb-10">Menu List Icon</h4>
				<div class="sidebar-radio-group pb-30 mb-10">
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-1" name="menu-list-icon" class="custom-control-input" value="icon-list-style-1" checked="">
						<label class="custom-control-label" for="sidebariconlist-1"><i class="ion-minus-round"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-2" name="menu-list-icon" class="custom-control-input" value="icon-list-style-2">
						<label class="custom-control-label" for="sidebariconlist-2"><i class="fa fa-circle-o" aria-hidden="true"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-3" name="menu-list-icon" class="custom-control-input" value="icon-list-style-3">
						<label class="custom-control-label" for="sidebariconlist-3"><i class="dw dw-check"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-4" name="menu-list-icon" class="custom-control-input" value="icon-list-style-4" checked="">
						<label class="custom-control-label" for="sidebariconlist-4"><i class="icon-copy dw dw-next-2"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-5" name="menu-list-icon" class="custom-control-input" value="icon-list-style-5">
						<label class="custom-control-label" for="sidebariconlist-5"><i class="dw dw-fast-forward-1"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-6" name="menu-list-icon" class="custom-control-input" value="icon-list-style-6">
						<label class="custom-control-label" for="sidebariconlist-6"><i class="dw dw-next"></i></label>
					</div>
				</div>

				<div class="reset-options pt-30 text-center">
					<button class="btn btn-danger" id="reset-settings">Reset Settings</button>
				</div>
			</div>
		</div>
	</div>

	<div class="left-side-bar">
		<div class="brand-logo">
			<a href="">
				<img src="logo/<?php echo $logo; ?>" alt="" class="dark-logo" style="height: 50px; width: 50px;">
				<img src="logo/<?php echo $logo; ?>" alt="" class="light-logo" style="height: 50px; width: 50px;">
			</a>
			<div class="close-sidebar" data-toggle="left-sidebar-close">
				<i class="ion-close-round"></i>
			</div>
		</div>
		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			

			<?php require("menu_admin.php");
			 ?>
			</div>
		</div>
	</div>
	<div class="mobile-menu-overlay"></div>

<?php 
	
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
$req=$con->query("SELECT * FROM reservation WHERE id='$id'");
$data_reservation=$req->fetch_assoc();
$organisateur=$data_reservation['organisateur'];
$evenement=$data_reservation['evenement'];
$req_paiement=$con->query("SELECT * FROM reservation_paiement WHERE reservation='$id'");
$paiement=$req_paiement->fetch_assoc();

?>



<br><br><br>
		<div class="pd-ltr-20 xs-pd-20-10" onclick="imprimerDiv()" id="div">
			<div class="min-height-200px">
				
				<div class="invoice-wrap">
					<div class="invoice-box">
						<div class="invoice-header">
							<div class="logo" >
								<img src="2.png" alt="" style="height: 90px;">
							</div>
						</div>
						<h4 class="text-center mb-30 weight-600 text-success">Reçu de Paiement</h4>
						<hr style="border: 2px solid green;">
						<div class="row pb-30">
							<div class="col-md-6">
								<h5 class="mb-15">Client: <?php echo $organisateur ?></h5>
								<p class="font-14 mb-5">Téléphone: <?php echo $data_reservation['tel_organisateur'] ?><strong class="weight-600"></strong></p>
								<p class="font-14 mb-5">Lieu: <strong class="weight-600"> <?php echo $data_reservation['objectif']; ?></strong></p>
								<p class="font-14 mb-5">Période: <strong class="weight-600"> <?php echo $data_reservation['datdeb']; ?> / <?php echo $data_reservation['datfin']; ?></strong></p>
								<p class="font-14 mb-5">Date de paiement: <strong class="weight-600"> <?php echo date("d / m / Y  h:i:s"); ?></strong></p>
							</div>
							  


						</div>
						<div class="invoice-desc pb-30">
							<div class="invoice-desc-head clearfix">
								<div class="invoice-sub">Description</div>
								<div class="invoice-rate"> Net à payer</div>
								<div class="invoice-rate"> Montant perçu</div>
								<div class="invoice-rate">Reste à payer</div>
							</div>
							<div class="invoice-desc-body">
								<ul>
									<li class="clearfix">

										<div class="invoice-sub"><?php echo $evenement ?></div>

										<div class="invoice-rate"><?php 
										$xy=$con->query("SELECT * FROM reservation_montant WHERE reservation='$id'");
										$dr=$xy->fetch_assoc();

										echo $dr['montant']??0; ?> <?php echo $dr['devise']??''; ?> </div>
										<div class="invoice-rate"><?php echo $paiement['reste']??0; ?> <?php echo $paiement['devise']??''; ?> </div>

										<div class="invoice-subtotal"><span class="weight-600"><?php echo $paiement['montant']??0; ?> <?php echo $paiement['devise']??''; ?></span></div>
										
										
									</li>
									<hr style="border: 2px solid green;">
									<div class="invoice-subtotal"><span class="weight-600 font-24 text-success"><?php echo $paiement['montant']??0; ?> <?php echo $paiement['devise']??''; ?></span></div>
									<br><br>
									<p style="margin-left:177px;" class="text-center">Merci pour votre paiement.</p>
									

								</ul>
								
								
								<hr>
								<p  class="text-center">
								Nestor MULA<br>
Signature
								</p>
								
							</div>

							


							
						</div>
					</div>
				</div>
			

			
			
		

</div>
<script type="text/javascript">
	function imprimerDiv() {
    // Récupérer le contenu du div
    var contenu = document.getElementById("div").innerHTML;
    
    // Créer une nouvelle fenêtre
    var nouvelleFenetre = window.open('', '', 'height=600,width=800');
    
    // Ajouter le contenu et les styles à la nouvelle fenêtre
    nouvelleFenetre.document.write('<html><head><title>Impression</title>');
    nouvelleFenetre.document.write('<link rel="stylesheet" type="text/css" href="vendors/styles/core.css">'); // Lien vers votre fichier CSS
     nouvelleFenetre.document.write('<link rel="stylesheet" type="text/css" href="vendors/styles/core.css">');
      nouvelleFenetre.document.write('<link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css">');

      nouvelleFenetre.document.write('<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">');
    nouvelleFenetre.document.write('</head><body>');
    nouvelleFenetre.document.write(contenu);
    nouvelleFenetre.document.write('</body></html>');

    
    // Fermer le document pour que le navigateur puisse le rendre
    nouvelleFenetre.document.close();
    
    // Attendre que le contenu soit chargé avant d'imprimer
    nouvelleFenetre.onload = function() {
        nouvelleFenetre.print();
        nouvelleFenetre.close();
    };
}
</script>


	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
</body>
</html>
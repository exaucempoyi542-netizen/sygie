<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
	require("session_users.php");
	
	require("info_ese.php");	

            $id=!empty($_GET['id']) ? trim($_GET['id']) : '';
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
	

	<?php require("nav_admin.php");?>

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

	<div class="main-container">
		<div class="pd-ltr-20">
			
			
		<!-- Bordered table  start -->
				<div class="pd-20 card-box mb-30" style=" width: 2000px;">
					<div class="clearfix mb-20">
						<div class="pull-left">
							<h4 class="text-blue h4">FICHE DE PAIE </h4>
														<?php 
							$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
							$reqp=$con->query("SELECT * FROM pret WHERE annee='$annee_encours' AND matricule='$id'");
							$pret=0;
							while ($pretdata=$reqp->fetch_assoc()) {
								// code...
								$pret=$pret+$pretdata['montant']??"0";
							}
 
							$req=$con->query("SELECT * FROM salaire WHERE annee='$annee_encours' AND matricule='$id'  ORDER BY matricule ASC");
							$data=$req->fetch_assoc();
							
								$mtr=$data['matricule'];
								$reqmtr=$con->query("SELECT * FROM users WHERE id='$mtr'");
								$rep=$reqmtr->fetch_assoc();



							?>
							<h6><?php echo $rep['nom']; ?> <?php echo $rep['post']; ?> <?php echo $rep['prenom']; ?></h6>
						</div>
						
					</div>
					<table class="table table-bordered">
						<thead>
							<tr>
								
								<th scope="col">Brut</th>
								<!--<th scope="col">Dime</th>
								<th scope="col">Frais scol.</th>-->
								<th scope="col">Prime</th>
								<th scope="col">Cnss</th>
								<th scope="col">Dgi</th>
								
								
								<th scope="col">Kiosq</th>
								<th scope="col">Social</th>
								<th scope="col">Autres</th>
								<th scope="col">Pret</th>
								<th scope="col">Solde</th>
								<th scope="col">Opération </th>
								
							</tr>
						</thead>
						<tbody>
							<?php 
							$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
 
							$req=$con->query("SELECT * FROM salaire WHERE annee='$annee_encours' AND matricule='$id'  ORDER BY matricule ASC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								
								$mtr=$data['matricule'];
								$reqmtr=$con->query("SELECT * FROM users WHERE matricule='$mtr'");
								$rep=$reqmtr->fetch_assoc();
							?>
							<form method="POST" enctype="multipart/form-data" action="salaire/index.php">
							<tr>
								
								
								<th>
									<div class="form-group row">

		<div class="col-sm-12 col-md-10">
			<input name="montant" class="form-control" type="number" value="<?php echo $data['montant']; ?>"  required>
		</div>
	</div>
									</th>


							<!--	<th><div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Montant</label>
		<div class="col-sm-12 col-md-10">
			<input name="dime" class="form-control" type="number" value="<?php echo $data['dimes']; ?>"  required>
		</div>
	</div></th>


	<th><div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Montant</label>
		<div class="col-sm-12 col-md-10">
			<input name="frais_scol" class="form-control" type="number" value="<?php echo $data['frais_scol']; ?>"  required>
		</div>
	</div></th>-->



	<th><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="cnss" value="<?php echo $data['cnss']; ?>" class="form-control" type="number"  required>
		</div>
	</div></th>

	<th><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="dgi" class="form-control" value="<?php echo $data['dgi']; ?>" type="number"  required>
		</div>
	</div></th>

            <th><?php echo $pret; ?></th>
			


								<th><div class="form-group row">

		<div class="col-sm-12 col-md-10">
			<input name="kiosq" class="form-control" type="number" value="<?php echo $data['kiosq']; ?>"  required>
		</div>
	</div></th>





	<th><div class="form-group row">

		<div class="col-sm-12 col-md-10">
			<input name="social" value="<?php echo $data['social']; ?>" class="form-control" type="number"  required>
		</div>
	</div></th>

	<th><div class="form-group row">

		<div class="col-sm-12 col-md-10">
			<input name="autres" class="form-control" value="<?php echo $data['autres']; ?>" type="number"  required>
		</div>
	</div></th>


	<th><div class="form-group row">

		<div class="col-sm-12 col-md-10">
			<input name="prime" class="form-control" value="<?php echo $data['prime']; ?>" type="number"  required>
		</div>
	</div></th>
	
							<th>

							

	<input type="hidden" name="matricule" value="<?php echo $mtr; ?>">
<!--	<input type="hidden" name="type" value="<?php echo $type; ?>">-->
	<input type="hidden" name="devise" value="<?php echo $data['devise']; ?>">
	<input type="hidden" name="solde" value="<?php echo $data['montant']+$data['prime']-$prime-$data['cnss']-$data['dgi']-$data['kiosq']-$data['social']-$data['autres']; ?>">
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Mois</label>
		<div class="col-sm-12 col-md-10">
			<select name="mois" class="form-control">
				<option value="01">Janvier</option>
				<option value="02">Février</option>
				<option value="03">Mars</option>
				<option value="04">Avril</option>
				<option value="05">Mai</option>
				<option value="06">Juin</option>
				<option value="07">Juillet</option>
				<option value="08">Aoùt</option>
				<option value="09">Septembre</option>
				<option value="10">Octobre</option>
				<option value="11">Novembre</option>
				<option value="12">Décembre</option>
			</select>
		</div>
	</div>
	<div class="form-group row">
			<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_salaire" value="Enregistrer">
										
										
									</div>
									
									
								</div>
			</div>
	
</th>
							</tr>

						</form>
							<?php $n++; } ?>
						</tbody>
					</table>
					
				</div>
				<!-- Bordered table End -->


			




			<?php require("footer.php"); ?>
		</div>
	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/apexcharts/apexcharts.min.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<script src="vendors/scripts/dashboard.js"></script>
</body>
</html>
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
	$datdeb=$_POST['datdeb'];
$datfin=$_POST['datfin'];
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
        <div class="min-height-200px">
				<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Caisse & comptabilité</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="users.php">Accueil</a></li>
                                    <li class="breadcrumb-item"><a href="caisse_rapport.php">Rapport caisse</a></li>
									<li class="breadcrumb-item active" aria-current="page">Synthèse des recettes</li>
								</ol>
							</nav>
						</div>
						<?php require("caisse_menu.php");?>
					</div>
				</div>

                <div class="card-box mb-30">
                    
					<center><div class="pd-20">
						<h4 class="text-blue h4">Synthèse des Recettes  <br><span style="color: black;"> Période du </span><?php
						 echo $datdeb;?><span style="color:black;"> Au </span><?php echo $datfin;?></h4>
	                        <p class="mb-0"><a class="btn btn-primary dropdown-toggle" href="emp_new_agent.php" role="button" >
                                Imprimer 
								</a></p>
				
					</div></center>
                    
					<div class="pb-20">
						<!--<table class="table hover multiple-select-row data-table-export nowrap">-->
                        <div style="overflow-x:auto;">
                          <!--<table class="data-table table stripe hover nowrap">-->
                      <table class="table hover multiple-select-row data-table-export nowrap">
                        
								<tr>
                                    
									<th class="table-plus datatable-nosort">#</th>
									<th>N°Ref</th>
									<th>Date</th>
									<th>Opération</th>
									
									<th >Motif</th>
									
      <th >Montant</th>
	  <th >Dép/Bén</th>
	  <th >Caisse</th>
     <!-- <th >Lieu /date de naissance</th>
      
	  <th >Date d'engagement</th>
      <th >Etat-civil</th>
      <th >Grade</th>
      <th >Fonction</th>
	  <th >Actions</th>-->
                                   
								</tr>
							</thead>
							<tbody>
							<?php 
							$total_cdf=0;
							$total_usd=0; 
							$req=$con->query("SELECT * FROM caisse WHERE  dat BETWEEN '$datdeb' AND '$datfin' ORDER BY dat ASC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								if ($data['devise']=="USD") {
									// code...
									$total_usd=$total_usd+$data['montant'];
								}else{
									$total_cdf=$total_cdf+$data['montant'];
								}
							?>
							
							<tr>
								<td class="table-plus"><?php echo $n; ?> </td>
								<td>
									<?php echo $data['id']; ?>
									 </td>
									 <td><?php echo $data['dat']; ?> <?php echo $data['heure']; ?></td>
                                     <td>
									<?php echo $data['operation']; ?>
									 </td>
                                     <td>
									<?php echo $data['motif']; ?>
									 </td>
								<td>
									<?php echo $data['montant']; ?> <?php echo $data['devise']; ?>
									 </td>
								
								<td><?php echo $data['nom']; ?> </td>
								<td><?php 
                                $idcaisse=$data['caisse'];
                                $caisse=$con->query("SELECT * FROM users WHERE id='$idcaisse'");
                                $data_caisse=$caisse->fetch_assoc();

                                
                                echo $data_caisse['nom']; ?> </td>
								<!--<td><a href="<?php echo $data['qrcode']; ?>"><img src="<?php echo $data['qrcode']; ?>" > </a></td>
								<td><?php echo $data['adress']; ?> </td>
								<td><?php echo $data['lieunais']; ?><br> <?php echo $data['datnais']; ?></td>
								
								<td><?php echo $data['fonction']; ?> </td>
								<td><?php echo $data['grade']; ?> </td>-->

							<!--	<td>
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="icon-copy fi-clipboard-pencil"></i></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
												<a class="dropdown-item" href="emp_profil.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Profil</a>
												<a class="dropdown-item" href="caisse_entre_edit.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Edit</a>
												
                                                <a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=caisse&return=caisse_rap_entre"><i class="dw dw-delete-3"></i>Delete</a>
                                                
											</div>
										</div>
									</td>-->
							<!--<td><a href="delete_categorie.php?id=<?php echo $data['id']; ?>"><button type="button" class="btn" data-bgcolor="red" data-color="white"><i class="fa fa-trash"></i> Supprimer</button></a></td>
							--></tr>
							<?php $n++; } ?>
							<tr>
                                <td> dd</td>
                                <td>hh </td>
                                <td>hh </td>
                                <td>hh </td>
                                <td>hh </td>
                                <td> n</td>
                                <td>h </td>
                                <td>k </td>
                            </tr>
							</tbody>
						</table>
                            </div>
					</div>
				</div>

			
			</div>




			<?php require("footer.php"); ?>
		</div>
	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="vendors/scripts/datatable-setting.js"></script>
</body>
</html>
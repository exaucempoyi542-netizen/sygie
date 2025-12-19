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
	<script src="assets/js/plugin/webfont/webfont.min.js"></script><!-- CSS Files -->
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
if (isset($_POST['btn'])) {
	// code...
	        $lib=addslashes($_POST['lib']);
			$premiere=addslashes($_POST['premiere']);
			$deuxieme=addslashes($_POST['deuxieme']);
			$troisieme=addslashes($_POST['troisieme']);
			$devise=addslashes($_POST['devise']);
			$categorie=addslashes($_POST['categorie']);
			$cycle=addslashes($_POST['cycle']);
			$classe=addslashes($_POST['classe']);
			$section=addslashes($_POST['section']);
			$option=addslashes($_POST['options']);

            $req_classe=$con->query("SELECT * FROM frais WHERE premiere='$premiere' AND deuxieme='$deuxieme' AND troisieme='$troisieme' AND lib='$lib' AND cycle='$cycle' AND categorie='$categorie' AND classe='$classe' AND section='$section' AND options='$option' AND ecole='$id_ecole' AND annee='$annee_encours'");
            $data_classe=$req_classe->fetch_assoc();
            if (isset($data_classe['lib'])) {
                echo "<script type='text/javascript'>
            swal(' ce frais existe déjà veuillez modifier sur la liste!', {
                                icon : 'success',
                                buttons: {        			
                                    confirm: {
                                        className : 'btn btn-success'
                                    }
                                },
                            });
        
        </script>";
               
        
            }else{
            
	
    $req_insert=$con->query("INSERT INTO frais (lib,categorie, premiere, deuxieme, troisieme, devise, annee, cycle, classe, section, ecole,options) VALUES  ('$lib', '$categorie', '$premiere', '$deuxieme','$troisieme','$devise', '$annee_encours', '$cycle', '$classe', '$section', '$id_ecole','$option')");


   
echo "<script type='text/javascript'>
	swal(' Frais ajouté !', {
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
						<h4 class="page-title">Paiement</h4>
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
								<a href="ecole_smenu_paiement.php">paiement</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="ecole_menu_frais_scolaire.php">Frais scolaire  </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Nouvel frais  </a>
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
                                        <input name="lib" value="Frais scolaire" type="hidden" >
		
                                        <div class="form-group">
												<label for="email2">Categorie des élèves </label>
                                               
												<select class="form-control" name="categorie">
                                                
													<?php $req=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">1ere Tranche</label>
												<input type="text" class="form-control" id="premiere" placeholder="Première tranche" name="premiere" required>
												
											</div>
                                            <div class="form-group">
												<label for="email2">2ème Tranche</label>
												<input type="text" class="form-control" id="deuxieme" placeholder="Deuxième tranche" name="deuxieme" required>
												
											</div>
                                            <div class="form-group">
												<label for="email2">3eme Tranche</label>
												<input type="text" class="form-control" id="troisieme" placeholder="Traoisième tranche" name="troisieme" required>
											</div>
											<div class="form-group">
												<label for="email2">Devise  </label>
												<select class="form-control" name="devise">
													<option value="CDF">CDF</option>
                                                    <option value="USD">USD</option>
												</select>
											</div>
											<div class="form-group">
												<label for="email2">Cycle  </label>
												<select class="form-control" name="cycle">
													<?php $req=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
                                            <div class="form-group">
												<label for="email2">Classe </label>
												<select class="form-control" name="classe">
                                               <!-- <option value="toutes les classes">toutes les classes</option>-->
									
													<?php $req=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?> / <?php echo $data['cycle'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
                                            <div class="form-group">
												<label for="email2">Section  </label>
												<select class="form-control" name="section">
                                                <option value="aucune">Aucune</option>
												<!--<option value="toutes les sections">toutes les sections</option>-->
													<?php $req=$con->query("SELECT * FROM section WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Options  </label>
												<select class="form-control" name="options">
                                                <option value="aucune">Aucune</option>
												
												<!--<option value="toutes les sections">toutes les sections</option>-->
													<?php $req=$con->query("SELECT * FROM options WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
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
											</span> Ajouter </button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='ecole.php'">Annuler</button>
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
                                                <th scope="col">Libelle </th>
												<th scope="col">Categorie eleve </th>
												<th scope="col">1ere Tranche  </th>
                                                <th scope="col">2eme Tranche  </th>
                                                <th scope="col">3eme Tranche  </th>
                                                <th scope="col">Devise </th>
                                                <th scope="col">Cycle </th>
                                                <th scope="col">Classe  </th>
                                                <th scope="col">Section  </th>
												<th scope="col">Action </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM frais WHERE ecole='$id_ecole' AND annee='$annee_encours' ORDER BY id DESC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['lib'];?> </td>
												<td><?php echo $data_all_users['categorie'];?> </td>
                                                <td><?php echo $data_all_users['premiere'];?> </td>
                                                <td><?php echo $data_all_users['deuxieme'];?> </td>
                                                <td><?php echo $data_all_users['troisieme'];?> </td>
                                                <td><?php echo $data_all_users['devise'];?> </td>
                                                <td><?php echo $data_all_users['cycle'];?> </td>
                                                <td><?php echo $data_all_users['classe'];?> </td>
                                                <td><?php echo $data_all_users['section'];?>/<br><?php echo $data_all_users['options'];?> </td>
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=frais&return=ecole_new_frais"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 <!--<td>
													
														<a href="admin_change_state.php?statut=on&users=<?php echo $data_all_users['lib'];?>"><i class="fas fa-edit"></i></a>

														
													
												 </td>-->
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
</body>
</html>